<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<footer id="footer-kontak" class="bg-[#00183A] text-slate-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-4 gap-10 border-b border-white/10">
        <!-- Brand & Summary -->
        <div class="md:col-span-2 space-y-3">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block leading-none">
                <span class="block text-xl font-bold tracking-tight text-white">FRESH</span>
                <span class="block text-xs font-medium text-blue-400 italic">Consultant</span>
            </a>
            <p class="text-sm text-slate-300 max-w-md leading-relaxed">
                Lembaga konsultasi, pelatihan, dan sertifikasi keselamatan serta kesehatan kerja (K3) yang membantu perusahaan membangun budaya kerja aman dan patuh regulasi.
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Navigasi</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white transition">Beranda</a></li>
                <li><a href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="hover:text-white transition">Katalog Pelatihan</a></li>
                <li><a href="<?php echo esc_url(home_url('/pendaftaran')); ?>" class="hover:text-white transition">Pendaftaran Pelatihan</a></li>
                <li><a href="#tentang-kami" class="hover:text-white transition">Tentang Kami</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Kontak</h3>
            <ul class="space-y-2.5 text-sm text-slate-300">
                <li>Email: info@freshconsultant.id</li>
                <li>Telepon/WA: +62 812-0000-0000</li>
                <li>Jam Layanan: Senin – Jumat, 08.00 – 17.00 WIB</li>
            </ul>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
        <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. Seluruh hak cipta dilindungi.</p>
        <p>Katalog, Detail Program &amp; Pendaftaran Multi-Langkah</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>