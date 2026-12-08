<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-white text-slate-800 antialiased'); ?>>
    <?php wp_body_open(); ?>

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="leading-none">
                <span class="block text-lg font-bold tracking-tight text-[#082348]">FRESH</span>
                <span class="block text-xs font-medium text-[#1D4ED8] italic">Consultant</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-700">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-[#1D4ED8] transition">Beranda</a>
                <a href="#tentang-kami" class="hover:text-[#1D4ED8] transition">Tentang Kami</a>
                <a href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="text-[#1D4ED8] font-semibold">Pelatihan ▾</a>
                <a href="#artikel" class="hover:text-[#1D4ED8] transition">Artikel</a>
                <a href="#aktivitas" class="hover:text-[#1D4ED8] transition">Aktivitas</a>
                <a href="#footer-kontak" class="hover:text-[#1D4ED8] transition">Kontak</a>
            </nav>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center gap-4">
                <button type="button" id="focusSearchBtn" aria-label="Cari pelatihan" class="p-2 text-slate-600 hover:text-[#1D4ED8] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                    </svg>
                </button>
                <a href="<?php echo esc_url(home_url('/pendaftaran')); ?>" class="bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium px-5 py-2.5 rounded-full transition">
                    Hubungi Kami
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" id="mobileMenuToggle" aria-label="Buka menu" class="md:hidden p-2 text-slate-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobileNavDrawer" class="hidden md:hidden bg-white border-b border-slate-100 px-6 py-4 space-y-3 text-sm">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="block py-1">Beranda</a>
            <a href="#tentang-kami" class="block py-1">Tentang Kami</a>
            <a href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="block py-1 font-semibold text-[#1D4ED8]">Pelatihan</a>
            <a href="#artikel" class="block py-1">Artikel</a>
            <a href="#aktivitas" class="block py-1">Aktivitas</a>
            <a href="#footer-kontak" class="block py-1">Kontak</a>
            <a href="<?php echo esc_url(home_url('/pendaftaran')); ?>" class="block text-center bg-[#1D4ED8] text-white py-2.5 rounded-full">
                Hubungi Kami
            </a>
        </div>
    </header>