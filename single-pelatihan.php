<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <div class="mb-8">
                <a href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-[#1D4ED8] hover:text-[#1E40AF]">
                    ← Kembali ke Katalog Pelatihan
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <!-- Konten Utama Program -->
                <article class="lg:col-span-8 space-y-6">
                    <div class="space-y-3 border-b border-slate-200 pb-6">
                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-[#1D4ED8] bg-blue-50 px-3.5 py-1 rounded-full">
                            Detail Program Pelatihan
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-bold text-[#00183A] leading-tight">
                            <?php the_title(); ?>
                        </h1>
                    </div>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="rounded-2xl overflow-hidden border border-slate-200">
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto object-cover')); ?>
                        </div>
                    <?php endif; ?>

                    <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4">
                        <?php the_content(); ?>
                    </div>
                </article>

                <!-- Sidebar Ringkasan & CTA Daftar -->
                <aside class="lg:col-span-4">
                    <div class="sticky top-28 rounded-2xl border border-slate-200 bg-slate-50/70 p-6 sm:p-7 space-y-5">
                        <h2 class="text-lg font-bold text-[#00183A]">Informasi Pendaftaran</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Daftarkan diri Anda atau tim perusahaan untuk mengikuti program <strong><?php the_title(); ?></strong> dengan proses pendaftaran yang cepat.
                        </p>

                        <ul class="space-y-2.5 text-sm text-slate-700 border-t border-slate-200 pt-4">
                            <li>• Status: <strong class="text-emerald-700">Pendaftaran Dibuka</strong></li>
                            <li>• Metode: <strong class="text-[#00183A]">Pelatihan &amp; Sertifikasi</strong></li>
                            <li>• Dukungan: <strong class="text-[#00183A]">Individu &amp; Korporat</strong></li>
                        </ul>

                        <div class="pt-2 space-y-3">
                            <a
                                href="<?php echo esc_url(add_query_arg('program', rawurlencode(get_the_title()), home_url('/pendaftaran'))); ?>"
                                class="block w-full text-center bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-semibold px-6 py-3.5 rounded-full transition">
                                Daftar Program Ini
                            </a>
                            <a
                                href="#footer-kontak"
                                class="block w-full text-center border border-slate-300 hover:border-[#00183A] text-slate-700 text-sm font-semibold px-6 py-3 rounded-full transition">
                                Konsultasi Jadwal
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <div class="rounded-2xl border border-slate-200 p-10 text-center space-y-4">
            <h1 class="text-2xl font-bold text-[#00183A]">Program Pelatihan Tidak Ditemukan</h1>
            <p class="text-sm text-slate-600">Silakan kembali ke katalog untuk melihat program pelatihan yang tersedia.</p>
            <a href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="inline-block bg-[#1D4ED8] text-white text-sm font-semibold px-6 py-3 rounded-full">
                Kembali ke Katalog
            </a>
        </div>
    <?php endif; ?>
</main>

<?php
get_footer();