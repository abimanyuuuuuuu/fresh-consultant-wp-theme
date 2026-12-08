<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('fc_find_asset_url')) {
    function fc_find_asset_url(array $candidates)
    {
        foreach ($candidates as $file) {
            if (file_exists(get_theme_file_path($file))) {
                return get_theme_file_uri($file);
            }
        }
        return '';
    }
}

$logo_footer = fc_find_asset_url([
    'assets/images/logo.png',
    'assets/images/logo-white.png',
    'assets/images/logo.jpg',
    'assets/images/logo.jpeg',
    'assets/images/logo.webp',
    'assets/images/logo.svg',
    'assets/images/logo-fresh.png',
    'images/logo.png',
]);

$logo_alpk3 = fc_find_asset_url([
    'assets/images/alpk3.png',
    'assets/images/alpk3.jpg',
    'assets/images/alpk3.webp',
    'assets/images/alpk3-indonesia.png',
    'images/alpk3.png',
]);

$logo_iso_1 = fc_find_asset_url([
    'assets/images/iso-1.png',
    'assets/images/iso1.png',
    'assets/images/iso-9001.png',
    'assets/images/iso.png',
    'assets/images/iso.jpg',
    'images/iso-1.png',
    'images/iso.png',
]);

$logo_iso_2 = fc_find_asset_url([
    'assets/images/iso-2.png',
    'assets/images/iso2.png',
    'assets/images/iso-45001.png',
    'assets/images/iso-kedua.png',
    'images/iso-2.png',
]);

$url_beranda_reload  = home_url('/');
$url_ke_footer_bawah = home_url('/#footer-utama');
?>
<footer id="footer-utama" class="bg-[#03122B] text-white pt-14 pb-8 px-4 sm:px-6 lg:px-8 scroll-mt-20">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-10 border-b border-white/15">
            <!-- Kiri: Logo, Perusahaan, Alamat, Terdaftar & Tersertifikasi -->
            <div class="lg:col-span-6 space-y-4">
                <?php if (!empty($logo_footer)) : ?>
                    <img
                        src="<?php echo esc_url($logo_footer); ?>"
                        alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                        class="h-16 sm:h-20 w-auto object-contain brightness-0 invert drop-shadow-sm">
                <?php else : ?>
                    <div class="text-lg font-extrabold tracking-wide text-white">FRESH CONSULTANT</div>
                <?php endif; ?>

                <div class="pt-1 border-b border-white/15 pb-3 max-w-md">
                    <p class="text-xs font-bold tracking-wider uppercase text-white">
                        PT FRESH GALANG MANDIRI
                    </p>
                </div>

                <div class="border-b border-white/15 pb-4 max-w-md">
                    <p class="text-[11px] leading-relaxed text-slate-300">
                        No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
                    </p>
                </div>

                <div class="flex flex-wrap items-start gap-6 pt-1">
                    <div>
                        <p class="text-[11px] font-semibold text-white mb-2">Terdaftar di</p>
                        <?php if (!empty($logo_alpk3)) : ?>
                            <span class="inline-flex items-center justify-center rounded-full bg-white px-4 py-1.5">
                                <img
                                    src="<?php echo esc_url($logo_alpk3); ?>"
                                    alt="ALPK3 Indonesia"
                                    class="h-8 sm:h-9 w-auto object-contain">
                            </span>
                        <?php else : ?>
                            <span class="h-10 px-4 rounded-full bg-white inline-flex items-center justify-center">
                                <span class="text-[10px] font-extrabold text-emerald-700 tracking-tight">ALPK3 INDONESIA</span>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold text-white mb-2">Tersertifikasi</p>
                        <div class="flex items-center gap-2.5">
                            <?php if (!empty($logo_iso_1)) : ?>
                                <span class="inline-flex items-center justify-center rounded-full bg-white p-1">
                                    <img
                                        src="<?php echo esc_url($logo_iso_1); ?>"
                                        alt="Sertifikasi ISO 1"
                                        class="h-9 sm:h-10 w-auto object-contain rounded-full">
                                </span>
                            <?php else : ?>
                                <span class="h-10 w-10 rounded-full bg-white text-[#03122B] text-[9px] font-extrabold inline-flex items-center justify-center">ISO</span>
                            <?php endif; ?>

                            <?php if (!empty($logo_iso_2)) : ?>
                                <span class="inline-flex items-center justify-center rounded-full bg-white p-1">
                                    <img
                                        src="<?php echo esc_url($logo_iso_2); ?>"
                                        alt="Sertifikasi ISO 2"
                                        class="h-9 sm:h-10 w-auto object-contain rounded-full">
                                </span>
                            <?php else : ?>
                                <span class="h-10 w-10 rounded-full bg-white text-[#03122B] text-[9px] font-extrabold inline-flex items-center justify-center">ISO</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tengah: Navigasi -->
            <div class="lg:col-span-3 space-y-3">
                <h3 class="text-xs font-semibold text-blue-300">Navigasi</h3>
                <ul class="space-y-2.5 text-xs text-slate-200">
                    <li><a href="<?php echo esc_url($url_beranda_reload); ?>" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="<?php echo esc_url($url_beranda_reload); ?>" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="<?php echo esc_url($url_ke_footer_bawah); ?>" class="hover:text-white transition">Kontak</a></li>
                    <li><a href="<?php echo esc_url($url_beranda_reload); ?>" class="hover:text-white transition">Artikel</a></li>
                    <li><a href="<?php echo esc_url($url_beranda_reload); ?>" class="hover:text-white transition">Aktivitas</a></li>
                </ul>
            </div>

            <!-- Kanan: Butuh bantuan? -->
            <div class="lg:col-span-3 space-y-3">
                <h3 class="text-xs font-semibold text-blue-300">Butuh bantuan?</h3>
                <div class="space-y-3.5 text-xs">
                    <div class="flex items-start gap-2.5">
                        <span class="h-7 w-7 rounded-full bg-[#1E40AF] text-white inline-flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Kontak</p>
                            <p class="text-[11px] text-slate-300">(0274) 422-1986</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <span class="h-7 w-7 rounded-full bg-[#1E40AF] text-white inline-flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Email</p>
                            <p class="text-[11px] text-slate-300">fresh_consultant@yahoo.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-300">
            <p>Copyright 2026. PT FRESH GALANG MANDIRI</p>
            <div class="flex items-center gap-2">
                <!-- LinkedIn -->
                <a href="#" aria-label="LinkedIn" class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#2563EB] text-white inline-flex items-center justify-center transition">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z" />
                    </svg>
                </a>
                <!-- Instagram -->
                <a href="#" aria-label="Instagram" class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#2563EB] text-white inline-flex items-center justify-center transition">
                    <svg class="w-3.5 h-3.5 fill-none stroke-current" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                        <circle cx="12" cy="12" r="4"></circle>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
                    </svg>
                </a>
                <!-- Facebook -->
                <a href="#" aria-label="Facebook" class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#2563EB] text-white inline-flex items-center justify-center transition">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M13.5 21V12.8H16.2L16.6 9.6H13.5V7.56C13.5 6.63 13.76 6 15.1 6H16.7V3.14C16.42 3.1 15.47 3.02 14.36 3.02C12.04 3.02 10.45 4.44 10.45 7.04V9.6H7.8V12.8H10.45V21H13.5Z" />
                    </svg>
                </a>
                <!-- YouTube -->
                <a href="#" aria-label="YouTube" class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#2563EB] text-white inline-flex items-center justify-center transition">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M21.58 7.19C21.35 6.33 20.67 5.65 19.81 5.42C18.25 5 12 5 12 5C12 5 5.75 5 4.19 5.42C3.33 5.65 2.65 6.33 2.42 7.19C2 8.75 2 12 2 12C2 12 2 15.25 2.42 16.81C2.65 17.67 3.33 18.35 4.19 18.58C5.75 19 12 19 12 19C12 19 18.25 19 19.81 18.58C20.67 18.35 21.35 17.67 21.58 16.81C22 15.25 22 12 22 12C22 12 22 8.75 21.58 7.19ZM10 15V9L15.2 12L10 15Z" />
                    </svg>
                </a>
                <!-- TikTok -->
                <a href="#" aria-label="TikTok" class="h-7 w-7 rounded-full bg-[#1E40AF] hover:bg-[#2563EB] text-white inline-flex items-center justify-center transition">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M16.6 5.82C15.96 5.09 15.6 4.15 15.6 3.15H12.55V15.32C12.52 16.67 11.42 17.75 10.06 17.75C8.7 17.75 7.59 16.65 7.59 15.29C7.59 13.97 8.63 12.89 9.94 12.83V9.77C6.94 9.83 4.54 12.27 4.54 15.29C4.54 18.34 7.01 20.81 10.06 20.81C13.11 20.81 15.58 18.34 15.58 15.29V9.02C16.77 9.87 18.22 10.37 19.79 10.37V7.32C18.52 7.32 17.39 6.72 16.6 5.82Z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>