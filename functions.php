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

function fc_buat_tabel_pendaftaran()
{
    global $wpdb;
    $table_name      = $wpdb->prefix . 'fc_pendaftaran';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        program_pelatihan varchar(255) NOT NULL DEFAULT '',
        nama_perusahaan varchar(255) NOT NULL DEFAULT '',
        nama_lengkap varchar(255) NOT NULL DEFAULT '',
        email_peserta varchar(255) NOT NULL DEFAULT '',
        telepon_peserta varchar(100) NOT NULL DEFAULT '',
        jumlah_peserta int(11) NOT NULL DEFAULT 1,
        catatan_jadwal text,
        tanggal_daftar datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
add_action('init', 'fc_buat_tabel_pendaftaran');

function fc_handle_pendaftaran_ajax()
{
    global $wpdb;

    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (
        !wp_verify_nonce($nonce, 'fresh_consultant_pendaftaran_nonce') &&
        !wp_verify_nonce($nonce, 'fc_pendaftaran_nonce')
    ) {
        wp_send_json_error([
            'message' => 'Verifikasi keamanan gagal. Silakan muat ulang halaman lalu coba lagi.'
        ]);
    }

    $program    = sanitize_text_field(wp_unslash($_POST['program_pelatihan'] ?? $_POST['program'] ?? ''));
    $perusahaan = sanitize_text_field(wp_unslash($_POST['nama_perusahaan'] ?? $_POST['perusahaan'] ?? ''));
    $nama       = sanitize_text_field(wp_unslash($_POST['nama_lengkap'] ?? $_POST['nama'] ?? ''));
    $email      = sanitize_email(wp_unslash($_POST['email_peserta'] ?? $_POST['email'] ?? ''));
    $telepon    = sanitize_text_field(wp_unslash($_POST['telepon_peserta'] ?? $_POST['telepon'] ?? ''));
    $peserta    = max(1, absint($_POST['jumlah_peserta'] ?? 1));
    $catatan    = sanitize_textarea_field(wp_unslash($_POST['catatan_jadwal'] ?? $_POST['pesan'] ?? ''));

    if (empty($nama) || empty($email) || !is_email($email)) {
        wp_send_json_error([
            'message' => 'Harap lengkapi nama dan alamat email yang valid.'
        ]);
    }

    fc_buat_tabel_pendaftaran();
    $table_name = $wpdb->prefix . 'fc_pendaftaran';

    $inserted = $wpdb->insert(
        $table_name,
        [
            'program_pelatihan' => $program,
            'nama_perusahaan'   => $perusahaan,
            'nama_lengkap'      => $nama,
            'email_peserta'     => $email,
            'telepon_peserta'   => $telepon,
            'jumlah_peserta'    => $peserta,
            'catatan_jadwal'    => $catatan,
            'tanggal_daftar'    => current_time('mysql'),
        ],
        ['%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s']
    );

    if ($inserted === false) {
        wp_send_json_error([
            'message' => 'Gagal menyimpan ke database: ' . $wpdb->last_error
        ]);
    }

    wp_send_json_success([
        'message' => 'Pendaftaran berhasil dikirim dan tersimpan. Tim kami akan segera menghubungi Anda.'
    ]);
}
add_action('wp_ajax_daftar_pelatihan', 'fc_handle_pendaftaran_ajax');
add_action('wp_ajax_nopriv_daftar_pelatihan', 'fc_handle_pendaftaran_ajax');
add_action('wp_ajax_fc_submit_pendaftaran', 'fc_handle_pendaftaran_ajax');
add_action('wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_handle_pendaftaran_ajax');

function fc_register_menu_pendaftar_admin()
{
    add_menu_page(
        'Data Pendaftar',
        'Data Pendaftar',
        'manage_options',
        'fc-data-pendaftar',
        'fc_render_halaman_data_pendaftar',
        'dashicons-groups',
        26
    );
}
add_action('admin_menu', 'fc_register_menu_pendaftar_admin');

function fc_render_halaman_data_pendaftar()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'fc_pendaftaran';
    $rows       = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");
?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Data Pendaftar Pelatihan</h1>
        <hr class="wp-header-end">
        <table class="widefat fixed striped" style="margin-top:16px;">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Tanggal</th>
                    <th>Nama Lengkap</th>
                    <th>Perusahaan</th>
                    <th>Email &amp; No. HP</th>
                    <th>Program Pelatihan</th>
                    <th style="width:90px;">Peserta</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)) : ?>
                    <tr>
                        <td colspan="8">Belum ada data pendaftar yang masuk.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($rows as $index => $row) : ?>
                        <tr>
                            <td><?php echo esc_html($index + 1); ?></td>
                            <td><?php echo esc_html($row->tanggal_daftar); ?></td>
                            <td><strong><?php echo esc_html($row->nama_lengkap); ?></strong></td>
                            <td><?php echo esc_html($row->nama_perusahaan ?: 'Peserta Mandiri'); ?></td>
                            <td>
                                <?php echo esc_html($row->email_peserta); ?><br>
                                <span style="color:#64748b;"><?php echo esc_html($row->telepon_peserta); ?></span>
                            </td>
                            <td><?php echo esc_html($row->program_pelatihan); ?></td>
                            <td><?php echo esc_html($row->jumlah_peserta . ' orang'); ?></td>
                            <td><?php echo esc_html($row->catatan_jadwal ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
}

function fc_add_pelatihan_metabox()
{
    add_meta_box(
        'fc_pelatihan_detail_box',
        'Detail Program Pelatihan',
        'fc_render_pelatihan_metabox',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_add_pelatihan_metabox');

function fc_render_pelatihan_metabox($post)
{
    wp_nonce_field('fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce');

    $jenis    = get_post_meta($post->ID, 'jenis_sertifikasi', true);
    $kategori = get_post_meta($post->ID, 'kategori_pelatihan', true);
    $metode   = get_post_meta($post->ID, 'metode_pelatihan', true);
    $lokasi   = get_post_meta($post->ID, 'lokasi_pelatihan', true);
    $jadwal   = get_post_meta($post->ID, 'jadwal_pelatihan', true);
?>
    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding-top:6px;">
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Jenis Sertifikasi</label>
            <select name="fc_jenis_sertifikasi" style="width:100%;">
                <option value="sertifikasi" <?php selected($jenis, 'sertifikasi'); ?>>Sertifikasi</option>
                <option value="non_sertifikasi" <?php selected($jenis, 'non_sertifikasi'); ?>>Non Sertifikasi</option>
            </select>
        </div>

        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Kategori</label>
            <input type="text" name="fc_kategori_pelatihan" value="<?php echo esc_attr($kategori); ?>" placeholder="Contoh: K3 &amp; Safety" style="width:100%;">
        </div>

        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Metode</label>
            <input type="text" name="fc_metode_pelatihan" value="<?php echo esc_attr($metode); ?>" placeholder="Contoh: Online / Offline / Hybrid" style="width:100%;">
        </div>

        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Lokasi</label>
            <input type="text" name="fc_lokasi_pelatihan" value="<?php echo esc_attr($lokasi); ?>" placeholder="Contoh: Yogyakarta" style="width:100%;">
        </div>

        <div style="grid-column:span 2;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Tanggal / Jadwal Pelatihan</label>
            <input type="text" name="fc_jadwal_pelatihan" value="<?php echo esc_attr($jadwal); ?>" placeholder="Contoh: 12 September 2026" style="width:100%;">
        </div>
    </div>
<?php
}

function fc_save_pelatihan_meta($post_id)
{
    if (!isset($_POST['fc_pelatihan_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_pelatihan_meta_nonce'])), 'fc_save_pelatihan_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        'fc_jenis_sertifikasi'   => 'jenis_sertifikasi',
        'fc_kategori_pelatihan' => 'kategori_pelatihan',
        'fc_metode_pelatihan'   => 'metode_pelatihan',
        'fc_lokasi_pelatihan'   => 'lokasi_pelatihan',
        'fc_jadwal_pelatihan'   => 'jadwal_pelatihan',
    ];

    foreach ($fields as $input_name => $meta_key) {
        if (isset($_POST[$input_name])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$input_name])));
        }
    }
}
add_action('save_post_pelatihan', 'fc_save_pelatihan_meta');

function fc_add_duplicate_pelatihan_link($actions, $post)
{
    if ($post->post_type !== 'pelatihan') {
        return $actions;
    }

    if (!current_user_can('edit_posts')) {
        return $actions;
    }

    $url = wp_nonce_url(
        admin_url('admin.php?action=fc_duplicate_pelatihan&post=' . $post->ID),
        'fc_duplicate_pelatihan_' . $post->ID
    );

    $actions['fc_duplicate'] = '<a href="' . esc_url($url) . '">Duplikat</a>';

    return $actions;
}
add_filter('post_row_actions', 'fc_add_duplicate_pelatihan_link', 10, 2);

function fc_handle_duplicate_pelatihan()
{
    $post_id = isset($_GET['post']) ? absint($_GET['post']) : 0;
    if (!$post_id) {
        wp_die('ID pelatihan tidak valid.');
    }

    check_admin_referer('fc_duplicate_pelatihan_' . $post_id);

    if (!current_user_can('edit_posts')) {
        wp_die('Anda tidak memiliki izin untuk menduplikat data ini.');
    }

    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'pelatihan') {
        wp_die('Data pelatihan tidak ditemukan.');
    }

    $new_post_id = wp_insert_post([
        'post_title'   => $post->post_title,
        'post_content' => $post->post_content,
        'post_excerpt' => $post->post_excerpt,
        'post_status'  => 'publish',
        'post_type'    => $post->post_type,
        'post_author'  => get_current_user_id(),
    ]);

    if (is_wp_error($new_post_id) || !$new_post_id) {
        wp_die('Gagal menduplikat data pelatihan.');
    }

    $meta_keys = [
        'jenis_sertifikasi',
        'kategori_pelatihan',
        'metode_pelatihan',
        'lokasi_pelatihan',
        'jadwal_pelatihan',
        '_thumbnail_id',
    ];

    foreach ($meta_keys as $meta_key) {
        $meta_val = get_post_meta($post_id, $meta_key, true);
        if ($meta_val !== '') {
            update_post_meta($new_post_id, $meta_key, $meta_val);
        }
    }

    $taxonomies = get_object_taxonomies($post->post_type);
    foreach ($taxonomies as $taxonomy) {
        $terms = wp_get_object_terms($post_id, $taxonomy, ['fields' => 'slugs']);
        if (!is_wp_error($terms) && !empty($terms)) {
            wp_set_object_terms($new_post_id, $terms, $taxonomy);
        }
    }

    wp_safe_redirect(admin_url('edit.php?post_type=pelatihan'));
    exit;
}
add_action('admin_action_fc_duplicate_pelatihan', 'fc_handle_duplicate_pelatihan');

function fc_add_pelatihan_detail_metabox()
{
    add_meta_box(
        'fc_pelatihan_lengkap_box',
        'Konten Lengkap Halaman Detail Pelatihan',
        'fc_render_pelatihan_detail_metabox',
        'pelatihan',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'fc_add_pelatihan_detail_metabox');

function fc_render_pelatihan_detail_metabox($post)
{
    wp_nonce_field('fc_save_pelatihan_detail_meta', 'fc_pelatihan_detail_nonce');

    $badge_sert     = get_post_meta($post->ID, 'badge_sertifikasi_detail', true);
    $tempat_jadwal  = get_post_meta($post->ID, 'tempat_jadwal_pelatihan', true);
    $modul_raw      = get_post_meta($post->ID, 'modul_pelatihan_raw', true);
    $syarat_raw     = get_post_meta($post->ID, 'persyaratan_pelatihan_raw', true);
    $fasilitas_raw  = get_post_meta($post->ID, 'fasilitas_pelatihan_raw', true);
    $metode_lat_raw = get_post_meta($post->ID, 'training_method_raw', true);
?>
    <p style="color:#64748b;margin-top:0;">
        Format daftar per baris: <code>Judul Kelompok | Item 1 (2JP); Item 2 (1JP)</code> untuk Modul. Untuk Persyaratan, Fasilitas, dan Training Method, tulis satu item per baris. Kosongkan jika ingin memakai bawaan otomatis sesuai program.
    </p>
    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Teks Badge Sertifikasi</label>
            <input type="text" name="fc_badge_sertifikasi_detail" value="<?php echo esc_attr($badge_sert); ?>" placeholder="Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)" style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Tempat / Venue Jadwal</label>
            <input type="text" name="fc_tempat_jadwal_pelatihan" value="<?php echo esc_attr($tempat_jadwal); ?>" placeholder="Contoh: Hotel / Training Center atau -" style="width:100%;">
        </div>
        <div style="grid-column:span 2;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Modul yang Dipelajari (Kelompok | Item 1; Item 2)</label>
            <textarea name="fc_modul_pelatihan_raw" rows="4" style="width:100%;"><?php echo esc_textarea($modul_raw); ?></textarea>
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Persyaratan Peserta (1 baris = 1 poin)</label>
            <textarea name="fc_persyaratan_pelatihan_raw" rows="4" style="width:100%;"><?php echo esc_textarea($syarat_raw); ?></textarea>
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Fasilitas (1 baris = 1 poin)</label>
            <textarea name="fc_fasilitas_pelatihan_raw" rows="4" style="width:100%;"><?php echo esc_textarea($fasilitas_raw); ?></textarea>
        </div>
        <div style="grid-column:span 2;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Training Method (1 baris = 1 poin)</label>
            <textarea name="fc_training_method_raw" rows="3" style="width:100%;"><?php echo esc_textarea($metode_lat_raw); ?></textarea>
        </div>
    </div>
<?php
}

function fc_save_pelatihan_detail_meta($post_id)
{
    if (!isset($_POST['fc_pelatihan_detail_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_pelatihan_detail_nonce'])), 'fc_save_pelatihan_detail_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $text_map = [
        'fc_badge_sertifikasi_detail' => 'badge_sertifikasi_detail',
        'fc_tempat_jadwal_pelatihan' => 'tempat_jadwal_pelatihan',
    ];
    foreach ($text_map as $input => $key) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$input])));
        }
    }

    $area_map = [
        'fc_modul_pelatihan_raw'       => 'modul_pelatihan_raw',
        'fc_persyaratan_pelatihan_raw' => 'persyaratan_pelatihan_raw',
        'fc_fasilitas_pelatihan_raw'   => 'fasilitas_pelatihan_raw',
        'fc_training_method_raw'       => 'training_method_raw',
    ];
    foreach ($area_map as $input => $key) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $key, sanitize_textarea_field(wp_unslash($_POST[$input])));
        }
    }
}
add_action('save_post_pelatihan', 'fc_save_pelatihan_detail_meta');