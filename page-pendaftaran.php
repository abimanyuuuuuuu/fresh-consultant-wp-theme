<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$selected_program = isset($_GET['program']) ? sanitize_text_field(wp_unslash($_GET['program'])) : '';
$ajax_nonce       = wp_create_nonce('fresh_consultant_pendaftaran_nonce');

$candidate_images = [
    get_theme_file_path('assets/images/pendaftaran-hero.png') => get_theme_file_uri('assets/images/pendaftaran-hero.png'),
    get_theme_file_path('assets/images/pendaftaran.jpg')      => get_theme_file_uri('assets/images/pendaftaran.jpg'),
    get_theme_file_path('assets/images/hero.jpg')             => get_theme_file_uri('assets/images/hero.jpg'),
    get_theme_file_path('assets/img/pendaftaran-hero.jpg')    => get_theme_file_uri('assets/img/pendaftaran-hero.jpg'),
];

$panel_photo_url = '';
foreach ($candidate_images as $path => $uri) {
    if (file_exists($path)) {
        $panel_photo_url = $uri;
        break;
    }
}

if (empty($panel_photo_url)) {
    $sample_post = get_posts([
        'post_type'      => 'pelatihan',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    ]);
    if (!empty($sample_post) && has_post_thumbnail($sample_post[0]->ID)) {
        $panel_photo_url = get_the_post_thumbnail_url($sample_post[0]->ID, 'large');
    }
}
?>

<section class="min-h-[calc(100vh-140px)] bg-[#F5F8FC] py-10 sm:py-14 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_14px_40px_rgba(15,23,42,0.06)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Panel Kiri: Biru Gelap + Foto Bawah -->
            <aside class="lg:col-span-4 relative bg-[#061D42] text-white pt-8 px-8 pb-0 sm:pt-10 sm:px-9 flex flex-col justify-between min-h-[300px] lg:min-h-[540px] overflow-hidden">
                <!-- Dekorasi lingkaran tipis -->
                <div class="pointer-events-none absolute -right-24 bottom-12 w-72 h-72 rounded-full border-[18px] border-white/[0.06]"></div>
                <div class="pointer-events-none absolute -right-12 -bottom-16 w-64 h-64 rounded-full border-[18px] border-white/[0.05]"></div>

                <div class="relative z-10 space-y-2.5 pb-4">
                    <h1 class="text-3xl sm:text-[32px] font-bold leading-[1.18] tracking-tight text-white">
                        Pendaftaran Pelatihan
                    </h1>
                    <p class="text-[13px] sm:text-sm text-slate-200/90 leading-relaxed">
                        Lengkapi data secara bertahap
                    </p>
                </div>

                <?php if (!empty($panel_photo_url)) : ?>
                    <div class="relative z-10 mt-auto -mx-8 sm:-mx-9 flex justify-center items-end overflow-hidden">
                        <img
                            src="<?php echo esc_url($panel_photo_url); ?>"
                            alt="Pendaftaran Pelatihan Fresh Consultant"
                            class="w-full h-[335px] sm:h-[375px] object-cover object-[8%_bottom] scale-100 origin-bottom select-none">
                    </div>
                <?php endif; ?>
            </aside>

            <!-- Panel Kanan: Form Multi-Langkah -->
            <div class="lg:col-span-8 p-7 sm:p-10 lg:p-11 flex flex-col justify-between bg-white">
                <div>
                    <h2 class="text-xl sm:text-[22px] font-bold text-[#0F172A] tracking-tight">
                        Daftarkan kebutuhan pelatihan Anda
                    </h2>

                    <!-- Progress Bar 3 Langkah (Batang di ATAS, teks di BAWAH) -->
                    <div class="mt-4 mb-6">
                        <div class="grid grid-cols-3 gap-2.5">
                            <div data-step-bar="1" class="fc-step-bar h-1 rounded-full bg-[#16A34A] transition-all duration-300"></div>
                            <div data-step-bar="2" class="fc-step-bar h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div data-step-bar="3" class="fc-step-bar h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] sm:text-xs mt-2">
                            <span id="fcStepCounterText" class="text-slate-400 font-normal">Langkah 1 dari 3</span>
                            <span id="fcStepLabelRight" class="text-slate-400 font-normal">Kebutuhan Pelatihan</span>
                        </div>
                    </div>

                    <form id="pendaftaranMultiStepForm" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" class="space-y-5" novalidate>
                        <input type="hidden" name="action" value="daftar_pelatihan">
                        <input type="hidden" name="nonce" value="<?php echo esc_attr($ajax_nonce); ?>">

                        <!-- Langkah 1: Informasi Pelatihan -->
                        <div data-step-panel="1" class="fc-step-panel is-active space-y-5">
                            <h3 class="text-[15px] font-bold text-[#1E3A8A] pb-2.5 border-b border-slate-200/90">
                                Informasi Pelatihan
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="program_pelatihan" class="block text-xs sm:text-[13px] font-semibold text-slate-800 mb-1.5">
                                        Judul Pelatihan
                                    </label>
                                    <input
                                        type="text"
                                        id="program_pelatihan"
                                        name="program_pelatihan"
                                        required
                                        value="<?php echo esc_attr($selected_program); ?>"
                                        placeholder="Masukan judul pelatihan"
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]/10">
                                </div>

                                <div>
                                    <label for="jumlah_peserta" class="block text-xs sm:text-[13px] font-semibold text-slate-800 mb-1.5">
                                        Jumlah Peserta
                                    </label>
                                    <input
                                        type="number"
                                        id="jumlah_peserta"
                                        name="jumlah_peserta"
                                        min="1"
                                        required
                                        placeholder="Contoh : 10 Peserta"
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]/10">
                                </div>
                            </div>

                            <div>
                                <label for="nama_perusahaan" class="block text-xs sm:text-[13px] font-semibold text-slate-800 mb-1.5">
                                    Nama Perusahaan <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="nama_perusahaan"
                                    name="nama_perusahaan"
                                    placeholder="Masukan nama perusahaan"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]/10">
                            </div>

                            <div class="pt-14 flex justify-end">
                                <button
                                    type="button"
                                    data-next-step="2"
                                    class="inline-flex items-center gap-2 rounded-lg bg-[#1E3A8A] hover:bg-[#172E6E] text-white text-sm font-semibold px-6 py-2.5 transition cursor-pointer">
                                    <span>Selanjutnya</span>
                                    <span aria-hidden="true">&gt;</span>
                                </button>
                            </div>
                        </div>

                        <!-- Langkah 2: Data Peserta / PIC -->
                        <div data-step-panel="2" class="fc-step-panel space-y-5">
                            <h3 class="text-[15px] font-bold text-[#1E3A8A] pb-2.5 border-b border-slate-200/90">
                                Data Peserta / Penanggung Jawab
                            </h3>

                            <div>
                                <label for="nama_lengkap" class="block text-xs sm:text-[13px] font-semibold text-slate-800 mb-1.5">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="nama_lengkap"
                                    name="nama_lengkap"
                                    required
                                    placeholder="Masukkan nama lengkap peserta"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]/10">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="email_peserta" class="block text-xs sm:text-[13px] font-semibold text-slate-800 mb-1.5">
                                        Email Aktif <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="email_peserta"
                                        name="email_peserta"
                                        required
                                        placeholder="nama@perusahaan.com"
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]/10">
                                </div>

                                <div>
                                    <label for="telepon_peserta" class="block text-xs sm:text-[13px] font-semibold text-slate-800 mb-1.5">
                                        Nomor WhatsApp / Telepon <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="tel"
                                        id="telepon_peserta"
                                        name="telepon_peserta"
                                        required
                                        placeholder="0812xxxxxxxx"
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]/10">
                                </div>
                            </div>

                            <div class="pt-10 flex items-center justify-between">
                                <button
                                    type="button"
                                    data-prev-step="1"
                                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 hover:border-slate-400 text-slate-700 text-sm font-semibold px-5 py-2.5 transition cursor-pointer">
                                    <span aria-hidden="true">&lt;</span>
                                    <span>Sebelumnya</span>
                                </button>

                                <button
                                    type="button"
                                    data-next-step="3"
                                    class="inline-flex items-center gap-2 rounded-lg bg-[#1E3A8A] hover:bg-[#172E6E] text-white text-sm font-semibold px-6 py-2.5 transition cursor-pointer">
                                    <span>Selanjutnya</span>
                                    <span aria-hidden="true">&gt;</span>
                                </button>
                            </div>
                        </div>

                        <!-- Langkah 3: Konfirmasi & Kirim -->
                        <div data-step-panel="3" class="fc-step-panel space-y-5">
                            <h3 class="text-[15px] font-bold text-[#1E3A8A] pb-2.5 border-b border-slate-200/90">
                                Konfirmasi Pendaftaran
                            </h3>

                            <div class="rounded-xl bg-slate-50 border border-slate-200 p-5 space-y-2 text-sm">
                                <p><span class="text-slate-500">Judul Pelatihan:</span> <strong id="ringkasanProgram" class="text-[#0F172A]">-</strong></p>
                                <p><span class="text-slate-500">Jumlah Peserta:</span> <strong id="ringkasanJumlah" class="text-[#0F172A]">-</strong></p>
                                <p><span class="text-slate-500">Perusahaan:</span> <strong id="ringkasanPerusahaan" class="text-[#0F172A]">-</strong></p>
                                <p><span class="text-slate-500">Nama Lengkap:</span> <strong id="ringkasanNama" class="text-[#0F172A]">-</strong></p>
                                <p><span class="text-slate-500">Email Aktif:</span> <strong id="ringkasanEmail" class="text-[#0F172A]">-</strong></p>
                                <p><span class="text-slate-500">Telepon/WA:</span> <strong id="ringkasanTelepon" class="text-[#0F172A]">-</strong></p>
                            </div>

                            <div class="pt-4 flex items-center justify-between">
                                <button
                                    type="button"
                                    data-prev-step="2"
                                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 hover:border-slate-400 text-slate-700 text-sm font-semibold px-5 py-2.5 transition cursor-pointer">
                                    <span aria-hidden="true">&lt;</span>
                                    <span>Sebelumnya</span>
                                </button>

                                <button
                                    type="submit"
                                    id="submitPendaftaranBtn"
                                    class="inline-flex items-center justify-center rounded-lg bg-[#1E3A8A] hover:bg-[#172E6E] text-white text-sm font-semibold px-7 py-2.5 transition cursor-pointer">
                                    Kirim Pendaftaran
                                </button>
                            </div>
                        </div>

                        <div id="pendaftaranFeedback" class="hidden rounded-xl p-4 text-sm font-medium"></div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
get_footer();
