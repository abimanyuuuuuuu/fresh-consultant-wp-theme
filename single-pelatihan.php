<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();

    $post_id   = get_the_ID();
    $title     = get_the_title($post_id);
    $content   = get_the_content(null, false, $post_id);
    $jenis     = get_post_meta($post_id, 'jenis_sertifikasi', true);
    $kategori  = get_post_meta($post_id, 'kategori_pelatihan', true) ?: 'K3 & Safety';
    $metode    = get_post_meta($post_id, 'metode_pelatihan', true) ?: 'Tatap Muka (Offline)';
    $lokasi    = get_post_meta($post_id, 'lokasi_pelatihan', true) ?: 'Yogyakarta';
    $jadwal    = get_post_meta($post_id, 'jadwal_pelatihan', true) ?: '12 - 16 Agustus 2026';
    $tempat    = get_post_meta($post_id, 'tempat_jadwal_pelatihan', true);
    if ($tempat === '') {
        $tempat = '-';
    }

    $badge_custom = get_post_meta($post_id, 'badge_sertifikasi_detail', true);
    if (!empty($badge_custom)) {
        $badge_text = $badge_custom;
    } elseif ($jenis === 'non_sertifikasi') {
        $badge_text = 'Program Pelatihan Non Sertifikasi (Surat Keterangan / E-Certificate Kehadiran)';
    } else {
        $badge_text = 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
    }

    $hero_thumb = get_the_post_thumbnail_url($post_id, 'large');
    if (empty($hero_thumb)) {
        foreach (['hero-pelatihan.jpg', 'hero-pelatihan.png', 'card-pelatihan.jpg', 'card-pelatihan.png', 'pendaftaran-hero.png'] as $img_file) {
            $p = get_theme_file_path('assets/images/' . $img_file);
            if (file_exists($p)) {
                $hero_thumb = get_theme_file_uri('assets/images/' . $img_file);
                break;
            }
        }
    }

    $default_card_img = '';
    foreach (['card-pelatihan.jpg', 'card-pelatihan.png', 'pelatihan-default.jpg', 'pendaftaran-hero.png'] as $c_file) {
        $cp = get_theme_file_path('assets/images/' . $c_file);
        if (file_exists($cp)) {
            $default_card_img = get_theme_file_uri('assets/images/' . $c_file);
            break;
        }
    }

    $modul_raw = get_post_meta($post_id, 'modul_pelatihan_raw', true);
    $modul_groups = [];
    if (!empty($modul_raw)) {
        foreach (preg_split('/\r\n|\r|\n/', trim($modul_raw)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode('|', $line, 2);
            $grp_title = trim($parts[0]);
            $items_raw = isset($parts[1]) ? explode(';', $parts[1]) : [];
            $items = array_values(array_filter(array_map('trim', $items_raw)));
            $modul_groups[] = [
                'title' => $grp_title ?: 'Kelompok Materi',
                'items' => $items,
            ];
        }
    }
    if (empty($modul_groups)) {
        $modul_groups = [
            [
                'title' => 'Kelompok Dasar',
                'items' => [
                    'Peraturan Perundang-Undangan K3 dalam Pelaksanaan Program (2JP)',
                ],
            ],
            [
                'title' => 'Kelompok Inti',
                'items' => [
                    'Identifikasi Bahaya dan Pengendalian Risiko Operasional (2JP)',
                    'Penerapan Prosedur Kerja Aman dan Pengawasan Lapangan (4JP)',
                    'Evaluasi Kinerja dan Pelaporan Keselamatan Kerja (2JP)',
                ],
            ],
            [
                'title' => 'Kelompok Penunjang',
                'items' => [
                    'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
                ],
            ],
        ];
    }

    $parse_lines = function ($raw, $fallback) {
        if (!empty($raw)) {
            $arr = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', trim($raw)))));
            if (!empty($arr)) {
                return $arr;
            }
        }
        return $fallback;
    };

    $syarat_items = $parse_lines(get_post_meta($post_id, 'persyaratan_pelatihan_raw', true), [
        'Berpendidikan minimal SMA/SMK atau sederajat',
        'Berbadan sehat jasmani dan rohani',
        'Berkelakuan baik dan memiliki komitmen mengikuti pelatihan penuh',
        'Bekerja atau memiliki keterkaitan dengan bidang program terkait',
    ]);

    $fasilitas_items = $parse_lines(get_post_meta($post_id, 'fasilitas_pelatihan_raw', true), [
        'Training Kit',
        'Handout',
        'Sertifikat',
        '1x Makan Siang & 2x Coffee Break',
        'Souvenir',
    ]);

    $method_items = $parse_lines(get_post_meta($post_id, 'training_method_raw', true), [
        'Pre Test',
        'Presentation',
        'Discussion',
        'Case Study',
        'Post Test',
        'Evaluation',
    ]);

    $related_query = new WP_Query([
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => [$post_id],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    if ($related_query->post_count < 3) {
        $related_query = new WP_Query([
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
    }
?>

    <!-- Hero Detail Pelatihan -->
    <section class="bg-white pt-24 pb-8 px-6 sm:px-10 lg:px-14">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-bold text-[#0F172A] leading-[1.25] tracking-tight">
                    <?php echo esc_html($title); ?>
                </h1>

                <div class="inline-flex items-center gap-2 rounded-md bg-[#EEF4FF] border border-[#DCE8FF] px-3.5 py-2 text-xs sm:text-[13px] font-medium text-[#1E3A8A]">
                    <svg class="w-4 h-4 text-[#1E40AF] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span><?php echo esc_html($badge_text); ?></span>
                </div>

                <div class="pt-1">
                    <a
                        href="#form-pendaftaran-detail"
                        class="inline-flex items-center justify-center rounded-full bg-[#1E40AF] hover:bg-[#17328A] text-white text-xs sm:text-sm font-semibold px-6 py-2.5 transition">
                        Daftar Pelatihan Sekarang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-100 shadow-sm aspect-[16/10]">
                    <?php if (!empty($hero_thumb)) : ?>
                        <img
                            src="<?php echo esc_url($hero_thumb); ?>"
                            alt="<?php echo esc_attr($title); ?>"
                            class="w-full h-full object-cover object-top">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Bar Info Singkat (Jadwal, Metode, Lokasi) -->
    <section class="bg-white border-y border-slate-100 py-4 px-6 sm:px-10 lg:px-14">
        <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-4 text-center text-xs sm:text-[13px] text-slate-600">
            <div class="flex flex-col items-center justify-center gap-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span class="font-medium text-slate-700"><?php echo esc_html($jadwal); ?></span>
            </div>

            <div class="flex flex-col items-center justify-center gap-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
                <span class="font-medium text-slate-700"><?php echo esc_html($metode); ?></span>
            </div>

            <div class="flex flex-col items-center justify-center gap-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path>
                    <circle cx="12" cy="11" r="3"></circle>
                </svg>
                <span class="font-medium text-slate-700"><?php echo esc_html($lokasi); ?></span>
            </div>
        </div>
    </section>

    <!-- Tab Navigasi -->
    <div class="bg-white border-b border-slate-200 px-6 sm:px-10 lg:px-14 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto flex items-center gap-6 overflow-x-auto text-xs sm:text-sm font-medium text-slate-500">
            <a href="#tab-overview" class="fc-detail-tab py-3.5 border-b-2 border-[#1E40AF] text-[#1E40AF] font-semibold whitespace-nowrap">Overview</a>
            <a href="#tab-kurikulum" class="fc-detail-tab py-3.5 border-b-2 border-transparent hover:text-[#1E40AF] whitespace-nowrap">Kurikulum</a>
            <a href="#tab-persyaratan" class="fc-detail-tab py-3.5 border-b-2 border-transparent hover:text-[#1E40AF] whitespace-nowrap">Persyaratan</a>
            <a href="#tab-fasilitas" class="fc-detail-tab py-3.5 border-b-2 border-transparent hover:text-[#1E40AF] whitespace-nowrap">Fasilitas</a>
            <a href="#tab-metode" class="fc-detail-tab py-3.5 border-b-2 border-transparent hover:text-[#1E40AF] whitespace-nowrap">Training Method</a>
            <a href="#tab-jadwal" class="fc-detail-tab py-3.5 border-b-2 border-transparent hover:text-[#1E40AF] whitespace-nowrap">Jadwal</a>
        </div>
    </div>

    <!-- Konten Utama 2 Kolom (Kiri Detail + Kanan Form Pendaftaran) -->
    <section class="bg-white py-10 px-6 sm:px-10 lg:px-14">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-10">
                <!-- Tentang Pelatihan -->
                <div id="tab-overview" class="scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-3">
                        Tentang Pelatihan
                    </h2>
                    <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-3">
                        <?php
                        if (!empty(trim($content))) {
                            echo wp_kses_post(wpautop($content));
                        } else {
                            echo '<p>' . esc_html($title) . ' dirancang untuk membekali peserta dengan pemahaman teknis, kepatuhan regulasi, serta keterampilan praktis yang relevan dengan kebutuhan operasional dan keselamatan kerja di lapangan.</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Modul yang Dipelajari -->
                <div id="tab-kurikulum" class="scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-4">
                        Modul yang Dipelajari
                    </h2>
                    <div class="space-y-3.5">
                        <?php foreach ($modul_groups as $idx => $grp) : ?>
                            <div class="rounded-xl border border-slate-200/80 overflow-hidden bg-white fc-accordion">
                                <button
                                    type="button"
                                    class="fc-acc-trigger w-full flex items-center justify-between bg-[#F1F5F9] px-4 py-3 text-left text-xs sm:text-sm font-semibold text-[#0F172A] cursor-pointer"
                                    aria-expanded="true">
                                    <span><?php echo esc_html($grp['title']); ?></span>
                                    <svg class="w-4 h-4 text-slate-600 transition-transform fc-acc-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"></path>
                                    </svg>
                                </button>
                                <div class="fc-acc-panel divide-y divide-slate-100 bg-white">
                                    <?php foreach ($grp['items'] as $item) : ?>
                                        <div class="flex items-start gap-2.5 px-4 py-3 text-xs sm:text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span><?php echo esc_html($item); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Persyaratan Peserta -->
                <div id="tab-persyaratan" class="scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-4">
                        Persyaratan Peserta
                    </h2>
                    <div class="rounded-xl border border-slate-200/80 divide-y divide-slate-100 bg-[#FAFBFD]">
                        <?php foreach ($syarat_items as $s_item) : ?>
                            <div class="flex items-start gap-2.5 px-4 py-3 text-xs sm:text-[13px] text-slate-600">
                                <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span><?php echo esc_html($s_item); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Fasilitas -->
                <div id="tab-fasilitas" class="scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-4">
                        Fasilitas
                    </h2>
                    <div class="rounded-xl border border-slate-200/80 divide-y divide-slate-100 bg-[#FAFBFD]">
                        <?php foreach ($fasilitas_items as $f_item) : ?>
                            <div class="flex items-start gap-2.5 px-4 py-3 text-xs sm:text-[13px] text-slate-600">
                                <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span><?php echo esc_html($f_item); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Training Method -->
                <div id="tab-metode" class="scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-4">
                        Training Method
                    </h2>
                    <div class="rounded-xl border border-slate-200/80 divide-y divide-slate-100 bg-[#FAFBFD]">
                        <?php foreach ($method_items as $m_item) : ?>
                            <div class="flex items-start gap-2.5 px-4 py-3 text-xs sm:text-[13px] text-slate-600">
                                <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span><?php echo esc_html($m_item); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Jadwal Pelatihan Tersedia -->
                <div id="tab-jadwal" class="scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-4">
                        Jadwal Pelatihan Tersedia
                    </h2>
                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <table class="w-full text-left border-collapse text-xs sm:text-[13px]">
                            <thead>
                                <tr class="bg-[#081A3E] text-white">
                                    <th class="py-3 px-4 font-semibold">Tanggal</th>
                                    <th class="py-3 px-4 font-semibold">Tempat</th>
                                    <th class="py-3 px-4 font-semibold">Kota</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                <tr>
                                    <td class="py-3.5 px-4 font-semibold text-[#0F172A]"><?php echo esc_html($jadwal); ?></td>
                                    <td class="py-3.5 px-4 text-slate-500"><?php echo esc_html($tempat); ?></td>
                                    <td class="py-3.5 px-4 text-slate-500"><?php echo esc_html($lokasi); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Pendaftaran -->
            <div id="form-pendaftaran-detail" class="lg:col-span-4 lg:sticky lg:top-16 scroll-mt-24">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-[0_8px_28px_rgba(15,23,42,0.05)]">
                    <form id="fcDetailPendaftaranForm" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="nama_lengkap"
                                required
                                placeholder="Masukkan nama lengkap Anda"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama Perusahaan <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="nama_perusahaan"
                                required
                                placeholder="Masukkan nama perusahaan"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                name="email_peserta"
                                required
                                placeholder="Masukkan email Anda"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                No Hp <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="telepon_peserta"
                                required
                                placeholder="Masukkan nomor HP Anda"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Judul Pelatihan <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="program_pelatihan"
                                required
                                value="<?php echo esc_attr($title); ?>"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Pesan <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="catatan_jadwal"
                                required
                                placeholder="Tulis pesan Anda"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] text-slate-800 placeholder:text-slate-400 focus:border-[#1E40AF] focus:outline-none">
                        </div>

                        <div id="fcDetailFormFeedback" class="hidden rounded-lg px-3.5 py-2.5 text-xs font-medium"></div>

                        <button
                            type="submit"
                            class="w-full rounded-full bg-[#1E40AF] hover:bg-[#17328A] text-white text-xs sm:text-sm font-semibold py-3 transition cursor-pointer">
                            Daftar Pelatihan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Pelatihan yang Mungkin Anda Butuhkan -->
    <section class="relative bg-[#EFF5FC] py-14 px-6 sm:px-10 lg:px-14 overflow-hidden">
        <div class="pointer-events-none absolute -right-24 -bottom-28 w-80 h-80 rounded-full border-[20px] border-[#1E40AF]/[0.07]"></div>
        <div class="pointer-events-none absolute -right-44 -bottom-44 w-96 h-96 rounded-full border-[20px] border-[#1E40AF]/[0.05]"></div>

        <div class="relative z-10 max-w-6xl mx-auto">
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] mb-6">
                Pelatihan yang Mungkin Anda Butuhkan
            </h2>

            <?php if ($related_query->have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php
                    while ($related_query->have_posts()) :
                        $related_query->the_post();
                        $rel_id    = get_the_ID();
                        $rel_title = get_the_title($rel_id);
                        $rel_link  = get_permalink($rel_id);
                        $rel_met   = get_post_meta($rel_id, 'metode_pelatihan', true) ?: 'Online';
                        $rel_kat   = get_post_meta($rel_id, 'kategori_pelatihan', true);
                        $rel_lok   = get_post_meta($rel_id, 'lokasi_pelatihan', true);
                        $rel_tgl   = get_post_meta($rel_id, 'jadwal_pelatihan', true);
                        $rel_meta  = implode('  |  ', array_filter([$rel_kat, $rel_lok]));
                        $rel_img   = get_the_post_thumbnail_url($rel_id, 'medium') ?: $default_card_img;
                    ?>
                        <a href="<?php echo esc_url($rel_link); ?>" class="group block rounded-xl bg-white border border-slate-100 px-3.5 py-3 shadow-[0_8px_24px_rgba(15,23,42,0.06)] hover:border-[#1E40AF]/35 transition">
                            <div class="flex items-stretch gap-3.5">
                                <div class="w-24 sm:w-28 shrink-0 flex flex-col justify-between gap-1.5">
                                    <span class="inline-flex items-center justify-center rounded-md bg-[#1E40AF] text-white text-[11px] font-semibold px-2.5 py-0.5 w-fit leading-tight">
                                        <?php echo esc_html($rel_met); ?>
                                    </span>
                                    <div class="h-16 w-full rounded-lg bg-slate-100 overflow-hidden">
                                        <?php if (!empty($rel_img)) : ?>
                                            <img
                                                src="<?php echo esc_url($rel_img); ?>"
                                                alt="<?php echo esc_attr($rel_title); ?>"
                                                class="h-full w-full object-cover object-top group-hover:scale-105 transition duration-300">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1 flex flex-col justify-center py-0.5">
                                    <h3 class="text-[13px] sm:text-sm font-bold text-[#0F172A] group-hover:text-[#1E40AF] line-clamp-2 leading-snug transition">
                                        <?php echo esc_html($rel_title); ?>
                                    </h3>
                                    <?php if (!empty($rel_meta)) : ?>
                                        <p class="mt-1 text-[11px] text-slate-400 truncate">
                                            <?php echo esc_html($rel_meta); ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (!empty($rel_tgl)) : ?>
                                        <div class="mt-1 flex items-center gap-1.5 text-[11px] text-slate-400">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <span class="truncate"><?php echo esc_html($rel_tgl); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.fc-acc-trigger').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var box = btn.closest('.fc-accordion');
                    var panel = box ? box.querySelector('.fc-acc-panel') : null;
                    var icon = btn.querySelector('.fc-acc-icon');
                    if (!panel) return;
                    var isHidden = panel.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', String(!isHidden));
                    if (icon) {
                        icon.classList.toggle('rotate-180', isHidden);
                    }
                });
            });

            var tabs = document.querySelectorAll('.fc-detail-tab');
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    tabs.forEach(function(t) {
                        t.classList.remove('border-[#1E40AF]', 'text-[#1E40AF]', 'font-semibold');
                        t.classList.add('border-transparent');
                    });
                    tab.classList.add('border-[#1E40AF]', 'text-[#1E40AF]', 'font-semibold');
                    tab.classList.remove('border-transparent');
                });
            });

            var form = document.getElementById('fcDetailPendaftaranForm');
            var feedback = document.getElementById('fcDetailFormFeedback');
            if (form && window.fcConfig) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var formData = new FormData(form);
                    formData.append('action', 'daftar_pelatihan');
                    formData.append('nonce', fcConfig.nonce);

                    var submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Mengirim...';
                    }

                    fetch(fcConfig.ajaxUrl, {
                            method: 'POST',
                            body: formData,
                            credentials: 'same-origin'
                        })
                        .then(function(res) {
                            return res.json();
                        })
                        .then(function(data) {
                            if (feedback) {
                                feedback.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'bg-emerald-50', 'text-emerald-700');
                                if (data && data.success) {
                                    feedback.classList.add('bg-emerald-50', 'text-emerald-700');
                                    feedback.textContent = (data.data && data.data.message) ? data.data.message : 'Pendaftaran berhasil dikirim.';
                                    form.reset();
                                } else {
                                    feedback.classList.add('bg-red-50', 'text-red-700');
                                    feedback.textContent = (data && data.data && data.data.message) ? data.data.message : 'Gagal mengirim pendaftaran.';
                                }
                            }
                        })
                        .catch(function() {
                            if (feedback) {
                                feedback.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-700');
                                feedback.classList.add('bg-red-50', 'text-red-700');
                                feedback.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                            }
                        })
                        .finally(function() {
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.textContent = 'Daftar Pelatihan Sekarang';
                            }
                        });
                });
            }
        });
    </script>

<?php
endwhile;

get_footer();