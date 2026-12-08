<?php
if (!defined('ABSPATH')) {
    exit;
}

$is_hero_header = is_front_page();

$header_logo = '';
$logo_candidates = [
    'assets/images/logo.png',
    'assets/images/logo-white.png',
    'assets/images/logo.jpg',
    'assets/images/logo.jpeg',
    'assets/images/logo.webp',
    'assets/images/logo.svg',
    'assets/images/logo-dark.png',
    'assets/images/logo-fresh.png',
    'images/logo.png',
    'images/logo.jpg',
];

foreach ($logo_candidates as $logo_file) {
    if (file_exists(get_theme_file_path($logo_file))) {
        $header_logo = get_theme_file_uri($logo_file);
        break;
    }
}

$logo_color_class = $is_hero_header
    ? 'brightness-0 invert drop-shadow-sm'
    : '';

$url_beranda_reload         = home_url('/');
$url_ke_footer_bawah        = home_url('/#footer-utama');
$url_program_pelatihan      = home_url('/#katalog-pelatihan');
$url_pendaftaran_individu   = home_url('/index.php/pendaftaran/');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-white text-slate-800 antialiased overflow-x-hidden'); ?>>
    <?php wp_body_open(); ?>

    <header class="<?php echo $is_hero_header
                        ? 'fc-hero-header absolute top-0 inset-x-0 z-50 bg-transparent text-white'
                        : 'sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100 text-slate-700'; ?>">
        <div class="max-w-6xl mx-auto px-6 sm:px-10 lg:px-14 h-28 sm:h-32 flex items-center justify-between gap-4">
            <!-- Logo -->
            <a href="<?php echo esc_url($url_beranda_reload); ?>" class="inline-flex items-center shrink-0">
                <?php if (!empty($header_logo)) : ?>
                    <img
                        src="<?php echo esc_url($header_logo); ?>"
                        alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                        class="h-24 sm:h-28 w-auto object-contain transition <?php echo esc_attr($logo_color_class); ?>">
                <?php else : ?>
                    <span class="leading-none">
                        <span class="block text-base sm:text-lg font-extrabold tracking-tight <?php echo $is_hero_header ? 'text-white' : 'text-[#071D42]'; ?>">FRESH</span>
                        <span class="block text-[11px] font-semibold italic -mt-0.5 <?php echo $is_hero_header ? 'text-blue-200' : 'text-[#1E40AF]'; ?>">Consultant</span>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-7 lg:gap-8 text-xs lg:text-[13px] font-medium <?php echo $is_hero_header ? 'text-white/95' : 'text-slate-700'; ?>">
                <a href="<?php echo esc_url($url_beranda_reload); ?>" class="<?php echo $is_hero_header ? 'hover:text-white' : 'hover:text-[#1E40AF]'; ?> transition">Beranda</a>
                <a href="<?php echo esc_url($url_beranda_reload); ?>" class="<?php echo $is_hero_header ? 'hover:text-white' : 'hover:text-[#1E40AF]'; ?> transition">Tentang Kami</a>

                <!-- Dropdown Pelatihan -->
                <div class="relative group" id="pelatihanDropdown">
                    <button
                        type="button"
                        id="pelatihanDropdownBtn"
                        aria-expanded="false"
                        aria-haspopup="true"
                        class="inline-flex items-center gap-1 font-semibold py-2 cursor-pointer <?php echo $is_hero_header ? 'text-white' : 'text-[#1E40AF]'; ?>">
                        <span>Pelatihan</span>
                        <svg id="pelatihanDropdownIcon" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div
                        id="pelatihanDropdownMenu"
                        class="hidden group-hover:block absolute left-0 top-full pt-1 w-56 z-50">
                        <div class="rounded-xl bg-white py-1.5 shadow-lg border border-slate-100 text-slate-700">
                            <a
                                href="<?php echo esc_url($url_program_pelatihan); ?>"
                                class="block px-4 py-2 text-xs font-medium hover:bg-blue-50 hover:text-[#1E40AF] transition">
                                Program Pelatihan
                            </a>
                            <a
                                href="<?php echo esc_url($url_pendaftaran_individu); ?>"
                                class="block px-4 py-2 text-xs font-medium hover:bg-blue-50 hover:text-[#1E40AF] transition">
                                Pendaftaran Individu
                            </a>
                        </div>
                    </div>
                </div>

                <a href="<?php echo esc_url($url_beranda_reload); ?>" class="<?php echo $is_hero_header ? 'hover:text-white' : 'hover:text-[#1E40AF]'; ?> transition">Artikel</a>
                <a href="<?php echo esc_url($url_beranda_reload); ?>" class="<?php echo $is_hero_header ? 'hover:text-white' : 'hover:text-[#1E40AF]'; ?> transition">Aktivitas</a>
                <a href="<?php echo esc_url($url_ke_footer_bawah); ?>" class="<?php echo $is_hero_header ? 'hover:text-white' : 'hover:text-[#1E40AF]'; ?> transition">Kontak</a>
            </nav>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center gap-3 shrink-0">
                <button
                    type="button"
                    id="focusSearchBtn"
                    aria-label="Cari pelatihan"
                    class="w-8 h-8 rounded-full inline-flex items-center justify-center transition cursor-pointer <?php echo $is_hero_header ? 'border border-white/60 text-white hover:bg-white/10' : 'border border-slate-200 text-slate-600 hover:text-[#1E40AF] hover:border-[#1E40AF]/40'; ?>">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"></path>
                    </svg>
                </button>
                <a href="<?php echo esc_url($url_ke_footer_bawah); ?>" class="bg-[#1E40AF] hover:bg-[#17328A] text-white text-xs font-semibold px-5 py-2 rounded-full transition">
                    Hubungi Kami
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" id="mobileMenuToggle" aria-label="Buka menu" class="md:hidden p-2 <?php echo $is_hero_header ? 'text-white' : 'text-slate-700'; ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobileNavDrawer" class="hidden md:hidden bg-[#061A3A] text-white border-t border-white/10 px-6 py-4 space-y-2.5 text-sm">
            <a href="<?php echo esc_url($url_beranda_reload); ?>" class="block py-1">Beranda</a>
            <a href="<?php echo esc_url($url_beranda_reload); ?>" class="block py-1">Tentang Kami</a>
            <div class="py-1">
                <button
                    type="button"
                    id="mobilePelatihanToggle"
                    aria-expanded="false"
                    class="w-full flex items-center justify-between font-semibold text-blue-300 py-1 cursor-pointer">
                    <span>Pelatihan</span>
                    <svg id="mobilePelatihanIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="mobilePelatihanSubmenu" class="hidden pl-4 pt-1.5 pb-1 space-y-2 text-xs text-slate-200">
                    <a
                        href="<?php echo esc_url($url_program_pelatihan); ?>"
                        class="block py-1 hover:text-white transition">
                        Program Pelatihan
                    </a>
                    <a
                        href="<?php echo esc_url($url_pendaftaran_individu); ?>"
                        class="block py-1 hover:text-white transition">
                        Pendaftaran Individu
                    </a>
                </div>
            </div>
            <a href="<?php echo esc_url($url_beranda_reload); ?>" class="block py-1">Artikel</a>
            <a href="<?php echo esc_url($url_beranda_reload); ?>" class="block py-1">Aktivitas</a>
            <a href="<?php echo esc_url($url_ke_footer_bawah); ?>" class="block py-1">Kontak</a>
            <a href="<?php echo esc_url($url_ke_footer_bawah); ?>" class="block text-center bg-[#1E40AF] text-white text-xs font-semibold py-2.5 rounded-full mt-2">
                Hubungi Kami
            </a>
        </div>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var deskBtn = document.getElementById('pelatihanDropdownBtn');
            var deskMenu = document.getElementById('pelatihanDropdownMenu');
            var deskIcon = document.getElementById('pelatihanDropdownIcon');

            if (deskBtn && deskMenu) {
                deskBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var isHidden = deskMenu.classList.contains('hidden');
                    deskMenu.classList.toggle('hidden', !isHidden);
                    deskBtn.setAttribute('aria-expanded', String(isHidden));
                    if (deskIcon) {
                        deskIcon.classList.toggle('rotate-180', isHidden);
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!deskMenu.contains(e.target) && !deskBtn.contains(e.target)) {
                        deskMenu.classList.add('hidden');
                        deskBtn.setAttribute('aria-expanded', 'false');
                        if (deskIcon) {
                            deskIcon.classList.remove('rotate-180');
                        }
                    }
                });
            }

            var mobBtn = document.getElementById('mobilePelatihanToggle');
            var mobSub = document.getElementById('mobilePelatihanSubmenu');
            var mobIcon = document.getElementById('mobilePelatihanIcon');

            if (mobBtn && mobSub) {
                mobBtn.addEventListener('click', function() {
                    var isOpen = !mobSub.classList.contains('hidden');
                    mobSub.classList.toggle('hidden', isOpen);
                    mobBtn.setAttribute('aria-expanded', String(!isOpen));
                    if (mobIcon) {
                        mobIcon.classList.toggle('rotate-180', !isOpen);
                    }
                });
            }
        });
    </script>