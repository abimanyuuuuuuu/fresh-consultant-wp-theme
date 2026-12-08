<?php
if (!defined('ABSPATH')) {
    exit;
}

function fc_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary_menu' => __('Menu Utama', 'fresh-consultant'),
        'footer_menu'  => __('Menu Footer', 'fresh-consultant'),
    ]);
}
add_action('after_setup_theme', 'fc_theme_setup');

function fc_enqueue_assets()
{
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', [], null, false);
    wp_enqueue_style(
        'google-font-inter',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'fc-custom-css',
        get_template_directory_uri() . '/assets/css/custom.css',
        [],
        '1.0.0'
    );
    wp_enqueue_script(
        'fc-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0.0',
        true
    );

    wp_localize_script('fc-main-js', 'fcConfig', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('fc_pendaftaran_nonce'),
    ]);
}
add_action('wp_enqueue_scripts', 'fc_enqueue_assets');

function fc_register_cpt_pelatihan()
{
    register_post_type('pelatihan', [
        'labels' => [
            'name'          => __('Program Pelatihan', 'fresh-consultant'),
            'singular_name' => __('Pelatihan', 'fresh-consultant'),
            'add_new_item'  => __('Tambah Pelatihan', 'fresh-consultant'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite'      => ['slug' => 'pelatihan'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('jenis_program', 'pelatihan', [
        'labels' => [
            'name'          => __('Jenis Program', 'fresh-consultant'),
            'singular_name' => __('Jenis', 'fresh-consultant'),
        ],
        'hierarchical' => true,
        'public'       => true,
        'show_in_rest' => true,
    ]);
}
add_action('init', 'fc_register_cpt_pelatihan');

function fc_handle_pendaftaran_ajax()
{
    check_ajax_referer('fc_pendaftaran_nonce', 'nonce');

    $program    = sanitize_text_field($_POST['program'] ?? '');
    $perusahaan = sanitize_text_field($_POST['perusahaan'] ?? '');
    $nama       = sanitize_text_field($_POST['nama'] ?? '');
    $email      = sanitize_email($_POST['email'] ?? '');
    $telepon    = sanitize_text_field($_POST['telepon'] ?? '');
    $peserta    = absint($_POST['jumlah_peserta'] ?? 0);

    if (empty($nama) || empty($email) || !is_email($email)) {
        wp_send_json_error([
            'message' => 'Harap lengkapi nama dan alamat email yang valid.'
        ]);
    }

    $admin_email = get_option('admin_email');
    $subject     = 'Pendaftaran Pelatihan Baru - ' . ($program ?: 'Program Pelatihan');
    $message     = "Program: {$program}\nPerusahaan: {$perusahaan}\nJumlah Peserta: {$peserta}\nNama PIC: {$nama}\nEmail: {$email}\nTelepon/WA: {$telepon}";

    wp_mail($admin_email, $subject, $message);

    wp_send_json_success([
        'message' => 'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.'
    ]);
}
add_action('wp_ajax_fc_submit_pendaftaran', 'fc_handle_pendaftaran_ajax');
add_action('wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_handle_pendaftaran_ajax');