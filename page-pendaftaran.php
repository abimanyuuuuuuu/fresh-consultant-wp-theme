<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$selected_program = isset($_GET['program']) ? sanitize_text_field(wp_unslash($_GET['program'])) : '';
$ajax_nonce       = wp_create_nonce('fresh_consultant_pendaftaran_nonce');
?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="mb-8">
        <a href="<?php echo esc_url(home_url('/#katalog-pelatihan')); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-[#1D4ED8] hover:text-[#1E40AF]">
            ← Kembali ke Katalog Pelatihan
        </a>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm">
        <div class="mb-8 space-y-2">
            <span class="inline-block text-xs font-semibold uppercase tracking-widest text-[#1D4ED8] bg-blue-50 px-3.5 py-1 rounded-full">
                Pendaftaran Multi-Langkah
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#00183A]">
                Formulir Pendaftaran Pelatihan
            </h1>
            <p class="text-sm text-slate-600">
                Lengkapi informasi berikut secara bertahap untuk mendaftarkan diri atau tim Anda.
            </p>
        </div>

        <!-- Indikator Langkah -->
        <div class="grid grid-cols-3 gap-3 mb-8 text-xs sm:text-sm font-semibold">
            <div data-step-indicator="1" class="fc-step-indicator rounded-xl border border-[#1D4ED8] bg-[#1D4ED8] text-white px-4 py-3 text-center">
                1. Data Peserta
            </div>
            <div data-step-indicator="2" class="fc-step-indicator rounded-xl border border-slate-200 bg-slate-50 text-slate-500 px-4 py-3 text-center">
                2. Program &amp; Jadwal
            </div>
            <div data-step-indicator="3" class="fc-step-indicator rounded-xl border border-slate-200 bg-slate-50 text-slate-500 px-4 py-3 text-center">
                3. Konfirmasi
            </div>
        </div>

        <form id="pendaftaranMultiStepForm" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" class="space-y-6" novalidate>
            <input type="hidden" name="action" value="daftar_pelatihan">
            <input type="hidden" name="nonce" value="<?php echo esc_attr($ajax_nonce); ?>">

            <!-- Langkah 1: Data Peserta -->
            <div data-step-panel="1" class="fc-step-panel is-active space-y-4">
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-[#00183A] mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap peserta" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email_peserta" class="block text-sm font-semibold text-[#00183A] mb-1.5">Email Aktif *</label>
                        <input type="email" id="email_peserta" name="email_peserta" required placeholder="nama@perusahaan.com" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                    </div>
                    <div>
                        <label for="telepon_peserta" class="block text-sm font-semibold text-[#00183A] mb-1.5">Nomor WhatsApp / Telepon *</label>
                        <input type="tel" id="telepon_peserta" name="telepon_peserta" required placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="nama_perusahaan" class="block text-sm font-semibold text-[#00183A] mb-1.5">Perusahaan / Instansi</label>
                    <input type="text" id="nama_perusahaan" name="nama_perusahaan" placeholder="Nama perusahaan (opsional untuk peserta mandiri)" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="button" data-next-step="2" class="bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-semibold px-6 py-3 rounded-full transition">
                        Lanjut ke Program →
                    </button>
                </div>
            </div>

            <!-- Langkah 2: Program & Jadwal -->
            <div data-step-panel="2" class="fc-step-panel space-y-4">
                <div>
                    <label for="program_pelatihan" class="block text-sm font-semibold text-[#00183A] mb-1.5">Program Pelatihan *</label>
                    <input type="text" id="program_pelatihan" name="program_pelatihan" required value="<?php echo esc_attr($selected_program); ?>" placeholder="Contoh: Ahli K3 Umum Sertifikasi Kemnaker" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="jumlah_peserta" class="block text-sm font-semibold text-[#00183A] mb-1.5">Jumlah Peserta *</label>
                        <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" value="1" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                    </div>
                    <div>
                        <label for="catatan_jadwal" class="block text-sm font-semibold text-[#00183A] mb-1.5">Preferensi Jadwal / Catatan</label>
                        <input type="text" id="catatan_jadwal" name="catatan_jadwal" placeholder="Misal: Bulan depan / Batch terdekat" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#1D4ED8] focus:outline-none">
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-between">
                    <button type="button" data-prev-step="1" class="border border-slate-300 hover:border-[#00183A] text-slate-700 text-sm font-semibold px-6 py-3 rounded-full transition">
                        ← Kembali
                    </button>
                    <button type="button" data-next-step="3" class="bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-semibold px-6 py-3 rounded-full transition">
                        Lanjut ke Konfirmasi →
                    </button>
                </div>
            </div>

            <!-- Langkah 3: Konfirmasi & Kirim -->
            <div data-step-panel="3" class="fc-step-panel space-y-5">
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-2.5 text-sm">
                    <h2 class="font-bold text-[#00183A] text-base mb-2">Ringkasan Pendaftaran</h2>
                    <p><span class="text-slate-500">Nama:</span> <strong id="ringkasanNama" class="text-[#00183A]">-</strong></p>
                    <p><span class="text-slate-500">Email:</span> <strong id="ringkasanEmail" class="text-[#00183A]">-</strong></p>
                    <p><span class="text-slate-500">Telepon/WA:</span> <strong id="ringkasanTelepon" class="text-[#00183A]">-</strong></p>
                    <p><span class="text-slate-500">Perusahaan:</span> <strong id="ringkasanPerusahaan" class="text-[#00183A]">-</strong></p>
                    <p><span class="text-slate-500">Program:</span> <strong id="ringkasanProgram" class="text-[#00183A]">-</strong></p>
                    <p><span class="text-slate-500">Jumlah Peserta:</span> <strong id="ringkasanJumlah" class="text-[#00183A]">-</strong></p>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <button type="button" data-prev-step="2" class="border border-slate-300 hover:border-[#00183A] text-slate-700 text-sm font-semibold px-6 py-3 rounded-full transition">
                        ← Kembali
                    </button>
                    <button type="submit" id="submitPendaftaranBtn" class="bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-semibold px-7 py-3.5 rounded-full transition">
                        Kirim Pendaftaran
                    </button>
                </div>
            </div>

            <div id="pendaftaranFeedback" class="hidden rounded-xl p-4 text-sm font-medium"></div>
        </form>
    </div>
</main>

<?php
get_footer();