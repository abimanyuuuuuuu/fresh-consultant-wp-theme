<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$search_q      = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
$filter_kat    = isset($_GET['kategori']) ? sanitize_text_field(wp_unslash($_GET['kategori'])) : '';
$filter_metode = isset($_GET['metode']) ? sanitize_text_field(wp_unslash($_GET['metode'])) : '';
$filter_sert   = isset($_GET['sertifikasi']) ? sanitize_text_field(wp_unslash($_GET['sertifikasi'])) : '';
$filter_lokasi = isset($_GET['lokasi']) ? sanitize_text_field(wp_unslash($_GET['lokasi'])) : '';
$filter_urutan = isset($_GET['urutan']) ? sanitize_text_field(wp_unslash($_GET['urutan'])) : 'terbaru';

$paged_sert    = isset($_GET['page_sert']) ? max(1, intval($_GET['page_sert'])) : 1;
$paged_nonsert = isset($_GET['page_nonsert']) ? max(1, intval($_GET['page_nonsert'])) : 1;
$per_page      = 12;

$post_type_target = post_type_exists('pelatihan') ? 'pelatihan' : 'post';

$has_active_filter = (
    $search_q !== '' ||
    $filter_kat !== '' ||
    $filter_metode !== '' ||
    $filter_sert !== '' ||
    $filter_lokasi !== ''
);

/**
 * Mengambil daftar nilai unik meta_value secara dinamis dari post published
 * pada post type target agar opsi filter hanya muncul jika datanya ada.
 */
$get_dynamic_meta_options = function ($meta_key) use ($post_type_target) {
    global $wpdb;

    $results = $wpdb->get_col(
        $wpdb->prepare(
            "SELECT DISTINCT pm.meta_value
             FROM {$wpdb->postmeta} pm
             INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
             WHERE pm.meta_key = %s
               AND pm.meta_value != ''
               AND p.post_type = %s
               AND p.post_status = 'publish'
             ORDER BY pm.meta_value ASC",
            $meta_key,
            $post_type_target
        )
    );

    if (!is_array($results)) {
        return [];
    }

    $clean = [];
    foreach ($results as $val) {
        $trimmed = trim(sanitize_text_field($val));
        if ($trimmed !== '' && !in_array($trimmed, $clean, true)) {
            $clean[] = $trimmed;
        }
    }

    return $clean;
};

$opsi_kategori = $get_dynamic_meta_options('kategori_pelatihan');
$opsi_metode   = $get_dynamic_meta_options('metode_pelatihan');
$opsi_lokasi   = $get_dynamic_meta_options('lokasi_pelatihan');

$hero_img = '';
foreach (['hero-pelatihan.jpg', 'hero-pelatihan.png', 'hero.jpg', 'hero.png', 'banner.jpg', 'banner.png', 'pendaftaran-hero.png'] as $img_file) {
    $img_path = get_theme_file_path('assets/images/' . $img_file);
    if (file_exists($img_path)) {
        $hero_img = get_theme_file_uri('assets/images/' . $img_file);
        break;
    }
}

$default_card_img = '';
foreach (['card-pelatihan.jpg', 'card-pelatihan.png', 'pelatihan-default.jpg', 'pelatihan-default.png', 'pendaftaran-hero.png'] as $card_file) {
    $card_path = get_theme_file_path('assets/images/' . $card_file);
    if (file_exists($card_path)) {
        $default_card_img = get_theme_file_uri('assets/images/' . $card_file);
        break;
    }
}

$build_query_args = function ($type_mode, $paged_num) use ($post_type_target, $per_page, $search_q, $filter_kat, $filter_metode, $filter_lokasi, $filter_urutan) {
    global $wpdb;

    $args = [
        'post_type'      => $post_type_target,
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $paged_num,
    ];

    if ($filter_urutan === 'judul_asc') {
        $args['orderby'] = 'title';
        $args['order']   = 'ASC';
    } elseif ($filter_urutan === 'judul_desc') {
        $args['orderby'] = 'title';
        $args['order']   = 'DESC';
    } else {
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
    }

    $meta_query = [];
    if ($type_mode === 'sertifikasi') {
        $meta_query[] = [
            'relation' => 'OR',
            [
                'key'     => 'jenis_sertifikasi',
                'value'   => 'non_sertifikasi',
                'compare' => '!=',
            ],
            [
                'key'     => 'jenis_sertifikasi',
                'compare' => 'NOT EXISTS',
            ],
        ];
    } elseif ($type_mode === 'non_sertifikasi') {
        $meta_query[] = [
            'key'     => 'jenis_sertifikasi',
            'value'   => 'non_sertifikasi',
            'compare' => '=',
        ];
    }

    if (!empty($filter_kat)) {
        $meta_query[] = [
            'key'     => 'kategori_pelatihan',
            'value'   => $filter_kat,
            'compare' => '=',
        ];
    }
    if (!empty($filter_metode)) {
        $meta_query[] = [
            'key'     => 'metode_pelatihan',
            'value'   => $filter_metode,
            'compare' => '=',
        ];
    }
    if (!empty($filter_lokasi)) {
        $meta_query[] = [
            'key'     => 'lokasi_pelatihan',
            'value'   => $filter_lokasi,
            'compare' => '=',
        ];
    }

    if (!empty($search_q)) {
        $like = '%' . $wpdb->esc_like($search_q) . '%';

        $meta_ids = $wpdb->get_col(
            $wpdb->prepare(
                "SELECT DISTINCT pm.post_id
                 FROM {$wpdb->postmeta} pm
                 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
                 WHERE p.post_type = %s
                   AND p.post_status = 'publish'
                   AND pm.meta_key IN ('kategori_pelatihan', 'metode_pelatihan', 'lokasi_pelatihan', 'jadwal_pelatihan')
                   AND pm.meta_value LIKE %s",
                $post_type_target,
                $like
            )
        );

        $post_ids = $wpdb->get_col(
            $wpdb->prepare(
                "SELECT ID
                 FROM {$wpdb->posts}
                 WHERE post_type = %s
                   AND post_status = 'publish'
                   AND (post_title LIKE %s OR post_content LIKE %s OR post_excerpt LIKE %s)",
                $post_type_target,
                $like,
                $like,
                $like
            )
        );

        $matched_ids = array_values(array_unique(array_map('intval', array_merge((array) $meta_ids, (array) $post_ids))));
        $args['post__in'] = !empty($matched_ids) ? $matched_ids : [0];
    }

    if (!empty($meta_query)) {
        $args['meta_query'] = $meta_query;
    }

    return $args;
};

$query_sert    = new WP_Query($build_query_args('sertifikasi', $paged_sert));
$query_nonsert = new WP_Query($build_query_args('non_sertifikasi', $paged_nonsert));

$render_card = function ($post_id) use ($default_card_img) {
    $title     = get_the_title($post_id);
    $permalink = get_permalink($post_id);
    $metode    = get_post_meta($post_id, 'metode_pelatihan', true);
    $kategori  = get_post_meta($post_id, 'kategori_pelatihan', true);
    $lokasi    = get_post_meta($post_id, 'lokasi_pelatihan', true);
    $tanggal   = get_post_meta($post_id, 'jadwal_pelatihan', true);

    $meta_parts = array_filter([$kategori, $lokasi]);
    $meta_line  = implode('  |  ', $meta_parts);

    $thumb_url = get_the_post_thumbnail_url($post_id, 'medium');
    if (empty($thumb_url)) {
        $thumb_url = $default_card_img;
    }
?>
    <a href="<?php echo esc_url($permalink); ?>" class="group block rounded-xl bg-white border border-slate-100 px-3.5 py-3 shadow-[0_8px_24px_rgba(15,23,42,0.06)] hover:border-[#1E40AF]/35 hover:shadow-[0_12px_28px_rgba(30,64,175,0.11)] transition">
        <div class="flex items-stretch gap-3.5">
            <div class="w-24 sm:w-28 shrink-0 flex flex-col justify-between gap-1.5">
                <?php if (!empty($metode)) : ?>
                    <span class="inline-flex items-center justify-center rounded-md bg-[#1E40AF] text-white text-[11px] font-semibold px-2.5 py-0.5 w-fit leading-tight">
                        <?php echo esc_html($metode); ?>
                    </span>
                <?php endif; ?>
                <div class="h-16 w-full rounded-lg bg-slate-100 overflow-hidden flex items-end justify-center">
                    <?php if (!empty($thumb_url)) : ?>
                        <img
                            src="<?php echo esc_url($thumb_url); ?>"
                            alt="<?php echo esc_attr($title); ?>"
                            class="h-full w-full object-cover object-top group-hover:scale-105 transition duration-300">
                    <?php endif; ?>
                </div>
            </div>

            <div class="min-w-0 flex-1 flex flex-col justify-center py-0.5">
                <h3 class="text-[13px] sm:text-sm font-bold text-[#0F172A] group-hover:text-[#1E40AF] line-clamp-2 leading-snug transition">
                    <?php echo esc_html($title); ?>
                </h3>
                <?php if (!empty($meta_line)) : ?>
                    <p class="mt-1 text-[11px] text-slate-400 truncate">
                        <?php echo esc_html($meta_line); ?>
                    </p>
                <?php endif; ?>
                <?php if (!empty($tanggal)) : ?>
                    <div class="mt-1 flex items-center gap-1.5 text-[11px] text-slate-400">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span class="truncate"><?php echo esc_html($tanggal); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </a>
<?php
};

$render_pagination = function ($total_pages, $current_page, $param_name, $anchor_id = '') {
    $total = intval($total_pages);
    if ($total <= 1) {
        return;
    }
    $prev_page = max(1, $current_page - 1);
    $next_page = min($total, $current_page + 1);
    $hash      = !empty($anchor_id) ? '#' . ltrim($anchor_id, '#') : '';
?>
    <nav class="mt-8 flex items-center justify-center gap-2 fc-pagination" aria-label="Paginasi">
        <a
            href="<?php echo esc_url(add_query_arg($param_name, $prev_page) . $hash); ?>"
            class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#17328A] text-white inline-flex items-center justify-center transition"
            aria-label="Halaman sebelumnya">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>

        <?php for ($i = 1; $i <= $total; $i++) : ?>
            <?php
            $is_active = ($i === $current_page);
            $btn_cls   = $is_active
                ? 'bg-[#1E40AF] text-white font-semibold'
                : 'bg-transparent text-slate-500 hover:bg-slate-200/70 font-medium';
            ?>
            <a
                href="<?php echo esc_url(add_query_arg($param_name, $i) . $hash); ?>"
                class="h-7 w-7 rounded-full inline-flex items-center justify-center text-xs transition <?php echo esc_attr($btn_cls); ?>">
                <?php echo intval($i); ?>
            </a>
        <?php endfor; ?>

        <a
            href="<?php echo esc_url(add_query_arg($param_name, $next_page) . $hash); ?>"
            class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#17328A] text-white inline-flex items-center justify-center transition"
            aria-label="Halaman berikutnya">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </nav>
<?php
};
?>

<!-- Hero Banner -->
<section class="relative w-full h-[440px] sm:h-[510px] bg-[#061A3A] overflow-hidden flex items-center pt-14">
    <?php if (!empty($hero_img)) : ?>
        <img
            src="<?php echo esc_url($hero_img); ?>"
            alt="Program Pelatihan Fresh Consultant"
            class="absolute inset-0 h-full w-full object-cover object-top opacity-85">
    <?php endif; ?>
    <div class="absolute inset-0 bg-gradient-to-r from-[#051530]/65 via-[#071D42]/45 to-[#051530]/15"></div>

    <div class="relative z-10 max-w-6xl mx-auto w-full px-6 sm:px-10 lg:px-14">
        <p class="text-xs sm:text-sm font-medium text-white/95 mb-2.5">
            Program Pelatihan
        </p>
        <div class="border-l-[3px] border-[#2563EB] pl-4 sm:pl-5 max-w-2xl lg:max-w-3xl">
            <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold text-white leading-[1.2] tracking-tight">
                Kembangkan Kompetensi, Siapkan<br class="hidden sm:inline"> Diri untuk Tantangan Profesional
            </h1>
        </div>
    </div>
</section>

<!-- Search & Filter Bar -->
<section id="katalog-pelatihan" class="bg-white pt-8 pb-4 px-6 sm:px-10 lg:px-14">
    <div class="max-w-6xl mx-auto">
        <form method="get" action="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="space-y-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"></path>
                        </svg>
                    </span>
                    <input
                        id="searchPelatihanInput"
                        type="text"
                        name="q"
                        value="<?php echo esc_attr($search_q); ?>"
                        placeholder="Cari pelatihan atau kompetensi..."
                        class="w-full rounded-lg border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1E40AF]/10">
                </div>
                <button
                    type="submit"
                    class="rounded-lg bg-[#1E40AF] hover:bg-[#17328A] text-white text-xs sm:text-sm font-semibold px-6 py-2.5 transition shrink-0 cursor-pointer">
                    Cari Pelatihan
                </button>
                <?php if ($has_active_filter) : ?>
                    <a
                        href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>"
                        class="rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs sm:text-sm font-medium px-4 py-2.5 transition shrink-0 text-center">
                        Reset
                    </a>
                <?php endif; ?>
            </div>

            <div class="flex flex-wrap items-center gap-4 pt-0.5">
                <?php
                $select_cls = 'appearance-none rounded-lg border border-slate-200 bg-white pl-4 pr-9 py-2 text-xs font-medium text-slate-600 hover:border-slate-300 focus:border-[#1E40AF] focus:outline-none cursor-pointer';
                ?>
                <div class="relative inline-flex items-center">
                    <select name="kategori" onchange="this.form.submit()" class="<?php echo esc_attr($select_cls); ?>">
                        <option value="">Kategori</option>
                        <?php foreach ($opsi_kategori as $kat_opt) : ?>
                            <option value="<?php echo esc_attr($kat_opt); ?>" <?php selected($filter_kat, $kat_opt); ?>>
                                <?php echo esc_html($kat_opt); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <svg class="pointer-events-none w-3.5 h-3.5 text-slate-500 -ml-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                <div class="relative inline-flex items-center">
                    <select name="metode" onchange="this.form.submit()" class="<?php echo esc_attr($select_cls); ?>">
                        <option value="">Metode</option>
                        <?php foreach ($opsi_metode as $met_opt) : ?>
                            <option value="<?php echo esc_attr($met_opt); ?>" <?php selected($filter_metode, $met_opt); ?>>
                                <?php echo esc_html($met_opt); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <svg class="pointer-events-none w-3.5 h-3.5 text-slate-500 -ml-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                <div class="relative inline-flex items-center">
                    <select name="sertifikasi" onchange="this.form.submit()" class="<?php echo esc_attr($select_cls); ?>">
                        <option value="">Sertifikasi</option>
                        <option value="sertifikasi" <?php selected($filter_sert, 'sertifikasi'); ?>>Sertifikasi</option>
                        <option value="non_sertifikasi" <?php selected($filter_sert, 'non_sertifikasi'); ?>>Non Sertifikasi</option>
                    </select>
                    <svg class="pointer-events-none w-3.5 h-3.5 text-slate-500 -ml-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                <div class="relative inline-flex items-center">
                    <select name="lokasi" onchange="this.form.submit()" class="<?php echo esc_attr($select_cls); ?>">
                        <option value="">Lokasi</option>
                        <?php foreach ($opsi_lokasi as $lok_opt) : ?>
                            <option value="<?php echo esc_attr($lok_opt); ?>" <?php selected($filter_lokasi, $lok_opt); ?>>
                                <?php echo esc_html($lok_opt); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <svg class="pointer-events-none w-3.5 h-3.5 text-slate-500 -ml-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                <div class="relative inline-flex items-center">
                    <select name="urutan" onchange="this.form.submit()" class="<?php echo esc_attr($select_cls); ?>">
                        <option value="terbaru" <?php selected($filter_urutan, 'terbaru'); ?>>Urutan</option>
                        <option value="judul_asc" <?php selected($filter_urutan, 'judul_asc'); ?>>Nama A - Z</option>
                        <option value="judul_desc" <?php selected($filter_urutan, 'judul_desc'); ?>>Nama Z - A</option>
                    </select>
                    <svg class="pointer-events-none w-3.5 h-3.5 text-slate-500 -ml-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Section Sertifikasi -->
<?php if ($filter_sert !== 'non_sertifikasi') : ?>
    <section id="section-sertifikasi" class="bg-white pt-6 pb-14 px-6 sm:px-10 lg:px-14 scroll-mt-20">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-5">
                Sertifikasi
            </h2>

            <?php if ($query_sert->have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php
                    while ($query_sert->have_posts()) :
                        $query_sert->the_post();
                        $render_card(get_the_ID());
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
                <?php $render_pagination($query_sert->max_num_pages, $paged_sert, 'page_sert', 'section-sertifikasi'); ?>
            <?php elseif ($has_active_filter) : ?>
                <p class="text-xs sm:text-sm text-slate-500">Tidak ada program sertifikasi yang cocok dengan pencarian atau filter.</p>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<!-- Section Non Sertifikasi -->
<?php if ($filter_sert !== 'sertifikasi') : ?>
    <section id="section-non-sertifikasi" class="relative bg-[#EFF5FC] py-14 px-6 sm:px-10 lg:px-14 overflow-hidden scroll-mt-20">
        <div class="pointer-events-none absolute -right-24 -bottom-28 w-80 h-80 rounded-full border-[20px] border-[#1E40AF]/[0.07]"></div>
        <div class="pointer-events-none absolute -right-44 -bottom-44 w-96 h-96 rounded-full border-[20px] border-[#1E40AF]/[0.05]"></div>

        <div class="relative z-10 max-w-6xl mx-auto">
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-5">
                Non Sertifikasi
            </h2>

            <?php if ($query_nonsert->have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php
                    while ($query_nonsert->have_posts()) :
                        $query_nonsert->the_post();
                        $render_card(get_the_ID());
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
                <?php $render_pagination($query_nonsert->max_num_pages, $paged_nonsert, 'page_nonsert', 'section-non-sertifikasi'); ?>
            <?php elseif ($has_active_filter) : ?>
                <p class="text-xs sm:text-sm text-slate-500">Tidak ada program non sertifikasi yang cocok dengan pencarian atau filter.</p>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<script>
    (function() {
        var scrollKey = 'fc_pagination_scroll_y';
        var savedY = sessionStorage.getItem(scrollKey);

        if (savedY !== null) {
            sessionStorage.removeItem(scrollKey);
            var targetY = parseInt(savedY, 10);
            if (!isNaN(targetY) && targetY > 0) {
                if ('scrollRestoration' in history) {
                    history.scrollRestoration = 'manual';
                }
                window.scrollTo({
                    top: targetY,
                    behavior: 'instant'
                });
                window.addEventListener('load', function() {
                    window.scrollTo({
                        top: targetY,
                        behavior: 'instant'
                    });
                });
            }
        }

        document.addEventListener('click', function(e) {
            var link = e.target.closest('.fc-pagination a');
            if (link) {
                sessionStorage.setItem(scrollKey, String(window.scrollY || window.pageYOffset || 0));
            }
        });
    })();

    document.addEventListener('DOMContentLoaded', function() {
        var focusBtn = document.getElementById('focusSearchBtn');
        var searchInp = document.getElementById('searchPelatihanInput');
        var mobileBtn = document.getElementById('mobileMenuToggle');
        var mobileDrawer = document.getElementById('mobileNavDrawer');

        if (focusBtn && searchInp) {
            focusBtn.addEventListener('click', function() {
                searchInp.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                setTimeout(function() {
                    searchInp.focus();
                }, 250);
            });
        }

        if (mobileBtn && mobileDrawer) {
            mobileBtn.addEventListener('click', function() {
                mobileDrawer.classList.toggle('hidden');
            });
        }
    });
</script>

<?php
get_footer();