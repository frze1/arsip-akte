@extends('layouts.app')

@section('title', 'Verifikasi & Serah Terima Akta Cerai Fisik - Meja III PA Sumber')

@section('content')
<div x-data="verifikasiPage()" x-init="syncPengambilByHubungan()" class="w-full px-4 sm:px-6 lg:px-8 py-6 max-w-7xl mx-auto flex flex-col gap-6">

    <!-- Top Context & Workflow Header (Matching Stitch UI) -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary text-on-secondary text-xs font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-surface-bright animate-ping"></span>
                    Tahap Akhir &bull; Serah Terima Fisik
                </span>
                <span class="text-xs text-on-surface-variant font-medium">Meja III Pelayanan Terpadu Satu Pintu (PTSP)</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight mt-1">
                Formulir Verifikasi &amp; Serah Terima Akta Cerai Fisik
            </h1>
        </div>

        <div class="flex items-center gap-2.5 bg-surface-container-high px-4 py-2.5 rounded-xl self-start md:self-auto border border-outline-variant/30">
            <span class="material-symbols-outlined text-secondary text-[24px]">verified_user</span>
            <div class="flex flex-col text-left">
                <span class="text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Petugas Verifikator Loket</span>
                <span class="text-xs font-bold text-on-surface">{{ Auth::user()->name ?? 'Bambang Hidayat, S.H.' }}</span>
            </div>
        </div>
    </div>

    @if ($selectedArsip)
        <!-- Case Selector Toolbar (If officer wants to switch which case to handover) -->
        <div class="p-3 bg-surface-container rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-bold text-on-surface flex items-center gap-1">
                    <span class="material-symbols-outlined text-secondary text-[18px]">inventory_2</span>
                    Pilih Berkas Akta yang Diambil:
                </span>
            </div>
            <div class="flex items-center gap-2">
                <select onchange="window.location.href='/verifikasi-pengambilan/' + this.value" class="bg-surface-container-lowest font-semibold text-on-surface py-2 px-3 rounded-lg border border-outline-variant text-xs focus:ring-2 focus:ring-secondary/40">
                    @foreach ($availableArsip as $item)
                        <option value="{{ $item->id }}" {{ $selectedArsip->id == $item->id ? 'selected' : '' }}>
                            {{ $item->nomor_akta_cerai }} - {{ $item->nomor_perkara }} ({{ $item->nama_suami }} / {{ $item->nama_istri }}) - {{ $item->lokasi_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Main Dossier Verification Card (Matching Stitch UI) -->
        <div class="w-full bg-surface-container-lowest rounded-2xl shadow-xl border border-outline-variant/30 overflow-hidden flex flex-col">
            
            <!-- Card Official Header Bar -->
            <div class="bg-secondary px-6 py-5 text-on-secondary flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-container/20 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-on-secondary text-[30px]">assignment_turned_in</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs bg-on-secondary-fixed/40 text-on-secondary px-2.5 py-0.5 rounded font-mono font-bold">
                                No. Perkara: {{ $selectedArsip->nomor_perkara }}
                            </span>
                            <span class="text-xs bg-surface-bright/20 text-on-secondary px-2.5 py-0.5 rounded font-mono font-bold">
                                Seri Akta: {{ $selectedArsip->nomor_akta_cerai }}
                            </span>
                        </div>
                        <span class="text-xs text-secondary-fixed opacity-95">
                            Gugatan {{ $selectedArsip->jenis_perkara }} &bull; Pihak Suami: <strong>{{ $selectedArsip->nama_suami }}</strong> &amp; Istri: <strong>{{ $selectedArsip->nama_istri }}</strong>
                        </span>
                    </div>
                </div>

                <!-- Archival Physical Storage Badge -->
                <div class="bg-on-secondary/15 px-4 py-2.5 rounded-xl flex items-center gap-3 shrink-0 border border-white/10">
                    <span class="material-symbols-outlined text-secondary-fixed text-[24px]">inventory_2</span>
                    <div class="flex flex-col">
                        <span class="text-[10px] text-secondary-fixed uppercase tracking-wider font-semibold">Posisi Fisik Blanko</span>
                        <span class="text-xs font-bold text-on-secondary font-mono">{{ $selectedArsip->lokasi_lengkap }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <form action="{{ route('pengambilan.store', $selectedArsip->id) }}" method="POST" enctype="multipart/form-data" @submit="validateVerifikasiForm($event)" class="p-6 sm:p-8 flex flex-col gap-6 text-on-surface">
                @csrf

                <!-- Inline Validation Alert -->
                <div x-show="formError" x-cloak class="flex items-start gap-2.5 p-3.5 rounded-xl bg-error-container text-on-error-container border border-error/30 text-xs font-semibold">
                    <span class="material-symbols-outlined text-[18px] shrink-0 text-error">error</span>
                    <span x-text="formError"></span>
                </div>

                <!-- SECTION 1: Kapasitas & Hak Penerima Dokumen -->
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        <label class="text-xs font-bold text-on-surface uppercase tracking-wide">
                            1. Kapasitas &amp; Hak Penerima Dokumen <span class="text-error">*</span>
                        </label>
                    </div>
                    <p class="text-xs text-on-surface-variant">
                        Pilihlah pihak yang secara hukum berwenang menerima kutipan asli Akta Cerai di loket Pengadilan Agama Sumber.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-1">
                        <!-- Option A: Prinsipal -->
                        <label class="relative flex items-start gap-3 p-4 rounded-xl cursor-pointer transition-all border shadow-xs"
                            :class="kapasitas === 'prinsipal' ? 'bg-primary-container border-secondary' : 'bg-surface-container border-transparent'">
                            <input type="radio" name="kapasitas_radio" value="prinsipal" x-model="kapasitas" @change="hubunganPengambil = 'Pihak Berperkara Langsung (Prinsipal - Istri)'; syncPengambilByHubungan()" class="mt-1 w-4 h-4 accent-secondary cursor-pointer">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-on-surface">Pihak Berperkara Langsung (Prinsipal)</span>
                                <span class="text-[11px] text-on-surface-variant mt-0.5">
                                    Penggugat atau Tergugat yang bersangkutan langsung dengan membawa KTP-el Asli.
                                </span>
                                <span class="mt-2 inline-flex items-center gap-1 text-[10px] text-secondary font-bold">
                                    <span class="material-symbols-outlined text-[15px]">verified</span> Terverifikasi pada data pihak perkara
                                </span>
                            </div>
                        </label>

                        <!-- Option B: Kuasa / Keluarga -->
                        <label class="relative flex items-start gap-3 p-4 rounded-xl cursor-pointer transition-all border shadow-xs"
                            :class="kapasitas === 'kuasa' ? 'bg-primary-container border-secondary' : 'bg-surface-container border-transparent'">
                            <input type="radio" name="kapasitas_radio" value="kuasa" x-model="kapasitas" @change="hubunganPengambil = 'Kuasa Hukum / Advokat (Surat Kuasa Khusus)'; syncPengambilByHubungan()" class="mt-1 w-4 h-4 accent-secondary cursor-pointer">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-on-surface">Kuasa Hukum / Keluarga (Surat Kuasa Khusus)</span>
                                <span class="text-[11px] text-on-surface-variant mt-0.5">
                                    Advokat terdaftar atau keluarga sedarah lurus dengan Surat Kuasa Insidentil resmi terdaftar.
                                </span>
                                <span class="mt-2 inline-flex items-center gap-1 text-[10px] text-on-surface-variant font-medium">
                                    <span class="material-symbols-outlined text-[15px]">info</span> Wajib melampirkan berkas surat kuasa fisik
                                </span>
                            </div>
                        </label>
                    </div>

                    <!-- Hidden text input for relationship based on selection -->
                    <div class="mt-2">
                        <label class="block text-[11px] font-bold text-on-surface mb-1">Rincian Hubungan / Kapasitas:</label>
                        <select name="hubungan_pengambil" x-model="hubunganPengambil" @change="syncPengambilByHubungan()" required class="block w-full px-3 py-2 text-xs border border-outline-variant rounded-xl bg-surface-container text-on-surface font-semibold focus:ring-2 focus:ring-secondary/40">
                            <template x-if="kapasitas === 'prinsipal'">
                                <optgroup label="Pihak Berperkara">
                                    <option value="Pihak Berperkara Langsung (Prinsipal - Suami)">Pihak Berperkara Langsung (Prinsipal - Suami)</option>
                                    <option value="Pihak Berperkara Langsung (Prinsipal - Istri)" selected>Pihak Berperkara Langsung (Prinsipal - Istri)</option>
                                </optgroup>
                            </template>
                            <template x-if="kapasitas === 'kuasa'">
                                <optgroup label="Pihak Kuasa">
                                    <option value="Kuasa Hukum / Advokat (Surat Kuasa Khusus)" selected>Kuasa Hukum / Advokat (Surat Kuasa Khusus)</option>
                                    <option value="Keluarga Berkuasa Resmi (Surat Kuasa Insidentil)">Keluarga Berkuasa Resmi (Surat Kuasa Insidentil)</option>
                                    <option value="Pihak Lain Berdasarkan Penetapan Pengadilan">Pihak Lain Berdasarkan Penetapan Pengadilan</option>
                                </optgroup>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- SECTION 2: Identitas Lengkap Penerima -->
                <div class="flex flex-col gap-3 pt-3 border-t border-surface-container">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        <label class="text-xs font-bold text-on-surface uppercase tracking-wide">
                            2. Identitas Lengkap Penerima Dokumen
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">
                            Nama Lengkap Pengambil (Sesuai KTP-el) <span class="text-error">*</span>
                        </label>
                        <input type="text" name="nama_pengambil" x-model="namaInput" :readonly="isPrinsipal" required placeholder="Ketik nama lengkap sesuai identitas fisik..."
                            class="block w-full px-4 py-2.5 text-xs font-bold border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary/40"
                            :class="isPrinsipal ? 'bg-surface-container text-on-surface-variant cursor-not-allowed pointer-events-none select-none' : 'bg-primary-container text-on-surface'">
                        <span x-show="isPrinsipal" class="text-[10px] text-secondary font-medium block mt-1">
                            *Otomatis terisi &amp; dikunci sesuai data arsip pihak perkara.
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- NIK 16 Digit -->
                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">
                                NIK Penerima (Tepat 16 Digit) <span class="text-error">*</span>
                            </label>
                            <input type="text" name="nik_pengambil" x-model="nikInput" @input="validateNik()" :readonly="isNikLocked" maxlength="16" required placeholder="3209xxxxxxxxxxxx"
                                class="block w-full font-mono font-bold text-xs px-3 py-2.5 border rounded-xl focus:ring-2 focus:ring-secondary/40"
                                :class="[(nikInput.length === 16 ? 'border-secondary' : 'border-outline-variant'), isNikLocked ? 'bg-surface-container text-on-surface-variant cursor-not-allowed pointer-events-none select-none' : 'bg-primary-container text-on-surface']">
                            <div class="flex items-center justify-between text-[10px] mt-1">
                                <span :class="nikInput.length === 16 ? 'text-secondary font-bold' : 'text-on-surface-variant'">
                                    <span x-text="nikInput.length">0</span> / 16 Digit
                                </span>
                                <span x-show="nikInput.length === 16" class="text-secondary font-bold">✓ Format NIK Sesuai</span>
                            </div>
                        </div>

                        <!-- No HP / WhatsApp -->
                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Nomor Kontak WhatsApp / HP</label>
                            <input type="tel" name="nomor_hp" placeholder="08xxxxxxxxxx"
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container text-on-surface focus:ring-2 focus:ring-secondary/40">
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: Dokumentasi Wajah Pengambil (Webcam & File) -->
                <div class="border border-outline-variant/40 rounded-2xl p-5 bg-surface-container-low/50 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <label class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-secondary text-[20px]">photo_camera</span>
                                3. Dokumentasi Foto Wajah Pengambil <span class="text-error">*</span>
                            </label>
                            <p class="text-[11px] text-on-surface-variant">Jepret langsung via Webcam PC/Laptop atau buka Kamera/Galeri di HP.</p>
                        </div>

                        <div class="flex items-center gap-1 bg-surface-container p-1 rounded-xl text-xs">
                            <button type="button" @click="cameraTab = 'webcam'; startWebcam()" :class="cameraTab === 'webcam' ? 'bg-primary-container font-bold text-on-surface shadow-xs' : 'text-on-surface-variant'" class="px-3 py-1 rounded-lg transition cursor-pointer">
                                Webcam PC
                            </button>
                            <button type="button" @click="cameraTab = 'file'; stopWebcam()" :class="cameraTab === 'file' ? 'bg-primary-container font-bold text-on-surface shadow-xs' : 'text-on-surface-variant'" class="px-3 py-1 rounded-lg transition cursor-pointer">
                                Unggah / Kamera HP
                            </button>
                        </div>
                    </div>

                    <!-- Webcam Section -->
                    <div x-show="cameraTab === 'webcam'" class="space-y-3">
                        <div x-show="!webcamCaptured" class="relative rounded-2xl overflow-hidden bg-black aspect-video max-h-64 flex items-center justify-center">
                            <video x-ref="videoElement" autoplay playsinline class="w-full h-full object-cover"></video>
                            <div x-show="!webcamActive" class="absolute inset-0 flex flex-col items-center justify-center bg-inverse-surface/85 text-on-surface p-4 text-center">
                                <span class="material-symbols-outlined text-[36px] text-secondary-fixed mb-2">videocam_off</span>
                                <span class="text-xs font-bold text-surface-bright">Webcam Belum Diaktifkan</span>
                                <button type="button" @click="startWebcam()" class="mt-3 px-4 py-2 bg-secondary text-on-secondary rounded-xl text-xs font-bold hover:bg-secondary/90 transition shadow cursor-pointer">
                                    Aktifkan Kamera Webcam Sekarang
                                </button>
                            </div>
                        </div>

                        <div x-show="webcamActive && !webcamCaptured" class="flex justify-center">
                            <button type="button" @click="captureWebcam()" class="px-5 py-2.5 bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-xs rounded-xl shadow flex items-center gap-2 cursor-pointer">
                                <span class="material-symbols-outlined text-[19px]">photo_camera</span>
                                <span>Ambil Jepretan Wajah</span>
                            </button>
                        </div>

                        <!-- Captured Snapshot Preview -->
                        <div x-show="webcamCaptured" class="space-y-3">
                            <div class="relative rounded-2xl overflow-hidden bg-surface-container aspect-video max-h-64 flex items-center justify-center border-2 border-secondary shadow-md">
                                <img :src="webcamSnapshotData" class="w-full h-full object-cover">
                                <span class="absolute top-3 right-3 bg-secondary text-on-secondary text-xs font-bold px-3 py-1 rounded-full shadow">
                                    Foto Wajah Tersimpan
                                </span>
                            </div>
                            <div class="flex justify-center">
                                <button type="button" @click="retakeWebcam()" class="px-4 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-xl flex items-center gap-1.5 cursor-pointer">
                                    <span class="material-symbols-outlined text-[17px]">refresh</span>
                                    <span>Ambil Foto Ulang</span>
                                </button>
                            </div>
                        </div>

                        <canvas x-ref="canvasElement" class="hidden"></canvas>
                        <input type="hidden" name="foto_wajah_webcam" :value="webcamSnapshotData">
                    </div>

                    <!-- File Upload Option -->
                    <div x-show="cameraTab === 'file'" class="space-y-2">
                        <input type="file" name="foto_wajah_file" x-ref="fotoWajahFile" accept="image/*" capture="user"
                            class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-primary-container file:text-on-surface hover:file:bg-secondary hover:file:text-on-secondary border border-outline-variant rounded-xl p-1 bg-surface-container-lowest">
                        <span class="text-[10px] text-on-surface-variant block">*Sistem backend otomatis memperkecil dan mengompresi foto &le; 2 MB.</span>
                    </div>
                </div>

                <!-- SECTION 4: Foto Berkas Identitas (KTP / Surat Kuasa) -->
                <div class="space-y-2">
                    <label class="text-xs font-bold text-on-surface uppercase tracking-wide flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        4. Foto Berkas Pendukung (KTP-el / Surat Kuasa) <span class="text-error">*</span>
                    </label>
                    <input type="file" name="foto_berkas_file" x-ref="fotoBerkasFile" accept="image/*,application/pdf" required
                        class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-surface-container file:text-on-surface hover:file:bg-surface-container-high border border-outline-variant rounded-xl p-1 bg-surface-container-lowest">
                    <span class="text-[10px] text-on-surface-variant block">*Wajib unggah scan/foto berkas fisik KTP-el asli atau Surat Kuasa resmi yang telah disahkan.</span>
                </div>

                <!-- SECTION 5: Catatan Verifikasi Meja Loket -->
                <div class="space-y-2">
                    <label class="text-xs font-bold text-on-surface uppercase tracking-wide flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        5. Catatan Verifikasi Meja Loket (Opsional)
                    </label>
                    <textarea name="catatan" rows="2" placeholder="Catatan khusus mengenai kondisi blanko fisik atau keterangan kuasa..."
                        class="block w-full px-3 py-2 text-xs border border-outline-variant rounded-xl bg-surface-container text-on-surface"></textarea>
                </div>

                <!-- Submit Toolbar -->
                <div class="pt-6 border-t border-surface-container flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <a href="{{ route('arsip.index') }}" class="px-4 py-2.5 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-xl transition text-center">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-secondary hover:bg-secondary/90 text-on-secondary text-xs font-bold rounded-xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                        <span>Sahkan &amp; Simpan Serah Terima Fisik</span>
                    </button>
                </div>

            </form>
        </div>
    @else
        <!-- No Available Cases Empty State -->
        <div class="py-16 px-4 text-center bg-surface-container-lowest rounded-2xl border border-outline-variant/30">
            <div class="w-16 h-16 rounded-2xl bg-surface-container text-on-surface-variant flex items-center justify-center mx-auto mb-3">
                <span class="material-symbols-outlined text-[32px]">task_alt</span>
            </div>
            <h3 class="text-base font-bold text-on-surface">Seluruh Berkas Telah Diambil</h3>
            <p class="text-xs text-on-surface-variant max-w-md mx-auto mt-1">
                Saat ini tidak ada berkas akta cerai fisik dengan status "Tersedia" di rak penyimpanan.
            </p>
            <a href="{{ route('arsip.index') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-secondary text-on-secondary hover:bg-secondary/90 shadow transition">
                Kembali ke Daftar Arsip
            </a>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function verifikasiPage() {
    return {
        kapasitas: 'prinsipal',
        hubunganPengambil: 'Pihak Berperkara Langsung (Prinsipal - Istri)',
        arsipData: {
            suami: @json($selectedArsip->nama_suami ?? ''),
            istri: @json($selectedArsip->nama_istri ?? ''),
            nik_suami: @json($selectedArsip->nik_suami ?? ''),
            nik_istri: @json($selectedArsip->nik_istri ?? ''),
        },
        namaInput: '',
        nikInput: '',
        formError: '',

        get isPrinsipal() {
            return this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Suami)'
                || this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Istri)';
        },

        get isNikLocked() {
            if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Suami)') {
                return Boolean(this.arsipData.nik_suami);
            }
            if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Istri)') {
                return Boolean(this.arsipData.nik_istri);
            }
            return false;
        },

        syncPengambilByHubungan() {
            if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Suami)') {
                this.namaInput = this.arsipData.suami || '';
                this.nikInput = (this.arsipData.nik_suami || '').replace(/[^0-9]/g, '').slice(0, 16);
            } else if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Istri)') {
                this.namaInput = this.arsipData.istri || '';
                this.nikInput = (this.arsipData.nik_istri || '').replace(/[^0-9]/g, '').slice(0, 16);
            } else {
                this.namaInput = '';
                this.nikInput = '';
            }
        },

        cameraTab: 'webcam',
        webcamActive: false,
        webcamCaptured: false,
        webcamSnapshotData: '',
        mediaStream: null,

        validateNik() {
            this.nikInput = this.nikInput.replace(/[^0-9]/g, '').slice(0, 16);
        },

        validateVerifikasiForm(event) {
            this.formError = '';

            if (this.nikInput.length !== 16) {
                event.preventDefault();
                this.formError = 'NIK Pengambil wajib diisi tepat 16 digit angka.';
                alert(this.formError);
                return;
            }

            const hasWajahFile = this.$refs.fotoWajahFile && this.$refs.fotoWajahFile.files && this.$refs.fotoWajahFile.files.length > 0;
            const hasWajahWebcam = Boolean(this.webcamSnapshotData);
            if (!hasWajahFile && !hasWajahWebcam) {
                event.preventDefault();
                this.formError = 'Foto Wajah Penerima Dokumen wajib diambil melalui webcam atau diunggah dari berkas.';
                alert(this.formError);
                return;
            }

            const hasBerkasFile = this.$refs.fotoBerkasFile && this.$refs.fotoBerkasFile.files && this.$refs.fotoBerkasFile.files.length > 0;
            if (!hasBerkasFile) {
                event.preventDefault();
                this.formError = 'Foto Berkas Pendukung (KTP-el / Surat Kuasa) wajib diunggah.';
                alert(this.formError);
                return;
            }
        },

        async startWebcam() {
            if (this.mediaStream) return;

            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: 'user' },
                    audio: false
                });
                this.mediaStream = stream;
                if (this.$refs.videoElement) {
                    this.$refs.videoElement.srcObject = stream;
                }
                this.webcamActive = true;
            } catch (err) {
                console.warn('Webcam tidak dapat diakses: ', err);
                this.webcamActive = false;
                this.cameraTab = 'file';
            }
        },

        stopWebcam() {
            if (this.mediaStream) {
                this.mediaStream.getTracks().forEach(track => track.stop());
                this.mediaStream = null;
            }
            this.webcamActive = false;
        },

        captureWebcam() {
            const video = this.$refs.videoElement;
            const canvas = this.$refs.canvasElement;
            if (!video || !canvas) return;

            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            this.webcamSnapshotData = canvas.toDataURL('image/jpeg', 0.85);
            this.webcamCaptured = true;
            this.stopWebcam();
        },

        retakeWebcam() {
            this.webcamCaptured = false;
            this.webcamSnapshotData = '';
            this.startWebcam();
        }
    };
}
</script>
@endpush

