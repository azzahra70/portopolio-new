@extends('layouts.app')
@section('title', 'Informasi')
@section('content')

<div class="container py-5">
    <div class="card card-neon shadow-lg"> {{-- Menggunakan kelas card-neon --}}
        <div class="card-body p-4 p-lg-5">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-neon-blue/50">
                <h2 class="h4 fw-bold mb-0 text-neon-blue card-header-glow">Pengaturan Informasi</h2>
                <button form="form-informasi" type="submit" class="btn btn-primary bg-neon-pink text-black hover:bg-neon-pink/80 border-0">
                    <i class="fas fa-check-circle me-2"></i>Simpan Perubahan
                </button>
            </div>

            <div class="row g-4 g-lg-5">

                <!-- Form Informasi -->
                <div class="col-md-7">
                    <form id="form-informasi" action="{{ route('informasi.update', $informasi->id ?? 0) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nama_lengkap" class="form-label fw-semibold text-neon-blue">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control form-control-neon" id="nama_lengkap"
                                   value="{{ old('nama_lengkap', $informasi->nama_lengkap ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="nama_panggilan" class="form-label fw-semibold text-neon-blue">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" class="form-control form-control-neon" id="nama_panggilan"
                                   value="{{ old('nama_panggilan', $informasi->nama_panggilan ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="pekerjaan" class="form-label fw-semibold text-neon-blue">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control form-control-neon" id="pekerjaan"
                                   value="{{ old('pekerjaan', $informasi->pekerjaan ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="badge" class="form-label fw-semibold text-neon-blue">Badge</label>
                            <input type="text" name="badge" class="form-control form-control-neon" id="badge"
                                   value="{{ old('badge', $informasi->badge ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="lokasi" class="form-label fw-semibold text-neon-blue">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control form-control-neon" id="lokasi"
                                   value="{{ old('lokasi', $informasi->lokasi ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold text-neon-blue">Status</label>
                            <input type="text" name="status" class="form-control form-control-neon" id="status"
                                   value="{{ old('status', $informasi->status ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-neon-blue">Email</label>
                            <input type="text" name="email" class="form-control form-control-neon" id="email"
                                   value="{{ old('email', $informasi->email ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="no_hp" class="form-label fw-semibold text-neon-blue">Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control form-control-neon" id="no_hp"
                                   value="{{ old('no_hp', $informasi->no_hp ?? '') }}">
                        </div>

                         <div class="mb-4">
                            <label for="no_hp" class="form-label fw-semibold text-neon-blue">Nama ig</label>
                            <input type="text" name="nama_ig" class="form-control form-control-neon" id="nama_ig"
                                   value="{{ old('nama_ig', $informasi->nama_ig ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label fw-semibold text-neon-blue">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control form-control-neon" id="deskripsi" rows="5">{{ old('deskripsi', $informasi->deskripsi ?? '') }}</textarea>
                        </div>
                    </form>
                </div>

                <!-- Upload Foto -->
                <div class="col-md-5">
                    <label class="form-label fw-semibold text-neon-blue">Foto Profil</label>
                    <div class="text-center p-3 border rounded-3 bg-dark-card border-neon-blue/50">
                        {{-- Preview Foto --}}
                        <img 
                            src="{{ !empty($informasi?->foto) ? asset('image/' . $informasi->foto) : 'https://placehold.co/200x200/0A0A0A/08F7FE?text=PREVIEW' }}" 
                            class="rounded-circle mx-auto d-block shadow-sm mb-3"
                            style="width: 100%; max-width: 200px; height: auto; aspect-ratio: 1 / 1; object-fit: cover; border: 3px solid var(--neon-pink);" 
                            alt="Foto Profil"
                            id="foto-preview"> {{-- Tambahkan ID untuk JS preview --}}

                        {{-- Input Upload --}}
                        <input type="file" name="foto" id="foto" class="form-control form-control-neon-file mt-2" form="form-informasi">
                        <p class="text-text-dim small mt-2 mb-0">Format: 1:1 jpg/jpeg/png • Maks: 2MB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Custom CSS untuk tema Cyberpunk Neon --}}
<style>
    :root {
        --black-bg: #000000;
        --dark-card: #0A0A0A;
        --neon-blue: #08F7FE;
        --neon-pink: #FE53BB;
        --text-light: #E0E0E0;
        --text-dim: #888888;
    }

    body {
        background-color: var(--black-bg);
        color: var(--text-light);
        font-family: 'Rajdhani', sans-serif; /* Konsisten dengan admin layout */
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden;
    }

    /* Custom Scrollbar */
    body::-webkit-scrollbar { width: 8px; }
    body::-webkit-scrollbar-track { background: var(--black-bg); }
    body::-webkit-scrollbar-thumb {
        background-color: var(--neon-blue);
        border-radius: 4px;
        border: 2px solid var(--black-bg);
    }
    body::-webkit-scrollbar-thumb:hover { background-color: var(--neon-pink); }

    /* Card Styles (dari dashboard) */
    .card-neon {
        background: var(--dark-card);
        border: 1px solid var(--neon-blue);
        border-radius: 12px;
        box-shadow: 0 0 8px rgba(8, 247, 254, 0.5), 0 0 16px rgba(254, 83, 187, 0.5);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    .card-neon:hover {
        transform: translateY(-3px) scale(1.005);
        box-shadow: 0 0 15px var(--neon-blue), 0 0 30px var(--neon-pink);
        background-color: rgba(10, 10, 10, 0.8);
    }
    .card-neon::before {
        content: '';
        position: absolute;
        top: -2px; left: -2px; right: -2px; bottom: -2px;
        background: linear-gradient(45deg, var(--neon-blue), var(--neon-pink));
        z-index: -1;
        filter: blur(8px);
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .card-neon:hover::before {
        opacity: 0.6;
    }

    /* Form Control Styles (dari form tambah informasi) */
    .form-control-neon {
        background-color: rgba(10, 10, 10, 0.7);
        border: 1px solid var(--neon-blue);
        color: var(--text-light);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    .form-control-neon:focus {
        background-color: var(--dark-card);
        border-color: var(--neon-pink);
        box-shadow: 0 0 0 0.15rem rgba(254, 83, 187, 0.15);
        color: var(--text-light);
    }
    .form-control-neon::placeholder {
        color: var(--text-dim);
    }

    /* File Input Specific Styling */
    .form-control-neon-file {
        background-color: rgba(10, 10, 10, 0.7);
        border: 1px solid var(--neon-blue);
        color: var(--text-light);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    .form-control-neon-file:focus {
        border-color: var(--neon-pink);
        box-shadow: 0 0 0 0.15rem rgba(254, 83, 187, 0.15);
    }
    .form-control-neon-file::-webkit-file-upload-button {
        background-color: var(--neon-blue);
        color: var(--black-bg);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .form-control-neon-file::-webkit-file-upload-button:hover {
        background-color: var(--neon-pink);
    }

    /* Button Styles (dari form tambah informasi) */
    .btn-primary {
        background-color: var(--neon-pink) !important;
        border-color: var(--neon-pink) !important;
        color: var(--black-bg) !important;
    }
    .btn-primary:hover {
        background-color: var(--neon-pink) !important;
        opacity: 0.9;
    }
    .btn-outline-primary { /* Kustom untuk tombol outline, jika ada */
        border-color: var(--neon-blue) !important;
        color: var(--neon-blue) !important;
        transition: all 0.3s ease;
    }
    .btn-outline-primary:hover {
        background-color: var(--neon-blue) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(8, 247, 254, 0.5);
    }

    /* Custom style for header glow */
    .card-header-glow {
        text-shadow: 0 0 3px var(--neon-blue), 0 0 6px var(--neon-blue);
    }

    /* AdminLTE Overrides (dari layout utama) */
    .card {
        background-color: var(--dark-card);
        color: var(--text-light);
        border: none;
    }
    .card-header {
        border-bottom: 1px solid var(--neon-blue);
        background-color: rgba(8, 247, 254, 0.05);
    }
    .card-title {
        color: var(--neon-blue);
    }
    .breadcrumb-item.active {
        color: var(--neon-pink);
    }
    .text-body-secondary {
        color: var(--text-dim) !important;
    }
</style>

<script>
    // Script untuk preview gambar
    document.getElementById('foto').addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            document.getElementById('foto-preview').src = URL.createObjectURL(file);
        }
    });
</script>

@endsection
