<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$query_args = array(
    'post_type'      => post_type_exists('pelatihan') ? 'pelatihan' : 'post',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
);
$pelatihan_query = new WP_Query($query_args);
?>

<main>
    <!-- Hero Section -->
    <section class="bg-[#00183A] text-white py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-block text-xs font-semibold uppercase tracking-widest text-blue-300 bg-white/10 px-3.5 py-1.5 rounded-full">
                    Program Pelatihan &amp; Sertifikasi K3
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight tracking-tight">
                    Tingkatkan Kompetensi &amp; Kepatuhan Keselamatan Kerja Tim Anda
                </h1>
                <p class="text-slate-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                    Pilihan program pelatihan resmi, instruktur berpengalaman, dan proses pendaftaran terstruktur untuk kebutuhan individu maupun perusahaan.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="#katalog-pelatihan" class="bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-semibold px-6 py-3.5 rounded-full transition">
                        Lihat Katalog Pelatihan
                    </a>
                    <a href="<?php echo esc_url(home_url('/pendaftaran')); ?>" class="bg-white/10 hover:bg-white/20 text-white text-sm font-semibold px-6 py-3.5 rounded-full transition">
                        Daftar Sekarang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 sm:p-8 space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-300">Ringkasan Layanan</p>
                    <ul class="space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3">
                            <span class="text-blue-400 font-bold">✓</span>
                            <span>Katalog program pelatihan terstruktur &amp; mudah dicari</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-blue-400 font-bold">✓</span>
                            <span>Halaman detail silabus, jadwal, dan persyaratan peserta</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-blue-400 font-bold">✓</span>
                            <span>Formulir pendaftaran multi-langkah yang praktis</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Pelatihan -->
    <section id="katalog-pelatihan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#1D4ED8] mb-2">Katalog Program</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#00183A]">Katalog Pelatihan</h2>
            </div>

            <div class="w-full md:w-80">
                <label for="pelatihanSearchInput" class="sr-only">Cari pelatihan</label>
                <input
                    type="search"
                    id="pelatihanSearchInput"
                    placeholder="Cari nama pelatihan atau topik..."
                    class="w-full rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D4ED8] focus:outline-none">
            </div>
        </div>

        <div id="katalogPelatihanGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if ($pelatihan_query->have_posts()) : ?>
                <?php while ($pelatihan_query->have_posts()) : $pelatihan_query->the_post(); ?>
                    <article class="pelatihan-card rounded-2xl border border-slate-200 bg-white p-6 flex flex-col justify-between hover:border-[#1D4ED8]/50 hover:shadow-sm transition">
                        <div class="space-y-3">
                            <span class="inline-block text-xs font-semibold text-[#1D4ED8] bg-blue-50 px-3 py-1 rounded-full">
                                Program Pelatihan
                            </span>
                            <h3 class="text-lg font-bold text-[#00183A] leading-snug">
                                <a href="<?php the_permalink(); ?>" class="hover:text-[#1D4ED8] transition">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
                            </p>
                        </div>

                        <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                            <a href="<?php the_permalink(); ?>" class="text-sm font-semibold text-[#1D4ED8] hover:text-[#1E40AF]">
                                Lihat Detail →
                            </a>
                            <a href="<?php echo esc_url(add_query_arg('program', rawurlencode(get_the_title()), home_url('/pendaftaran'))); ?>" class="text-xs font-semibold text-slate-700 hover:text-[#00183A]">
                                Daftar
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <article class="pelatihan-card rounded-2xl border border-slate-200 bg-white p-6 flex flex-col justify-between">
                    <div class="space-y-3">
                        <span class="inline-block text-xs font-semibold text-[#1D4ED8] bg-blue-50 px-3 py-1 rounded-full">
                            Sertifikasi K3
                        </span>
                        <h3 class="text-lg font-bold text-[#00183A]">Ahli K3 Umum Sertifikasi Kemnaker</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pelatihan komprehensif penerapan sistem manajemen keselamatan dan kesehatan kerja di lingkungan industri.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                        <a href="<?php echo esc_url(home_url('/pendaftaran')); ?>" class="text-sm font-semibold text-[#1D4ED8]">
                            Daftar Program →
                        </a>
                    </div>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();