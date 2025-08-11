@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')

<div class="container mt-5 py-5">
    <div class="card card-neon shadow-lg"> {{-- Menggunakan kelas card-neon untuk gaya cyberpunk elegan --}}
        <div class="card-header bg-dark-card py-3 border-bottom border-neon-blue/50"> {{-- Sesuaikan background dan border --}}
            <h4 class="mb-0 text-neon-blue card-header-glow">Tambah Project Baru</h4> {{-- Tambahkan kelas glow --}}
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger alert-neon-danger mb-4"> {{-- Tambahkan kelas alert-neon-danger --}}
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('project.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Nama Project --}}
                <div class="mb-3">
                    <label for="nama_project" class="form-label fw-semibold text-neon-blue">Nama Project</label>
                    <input type="text" name="nama_project" class="form-control form-control-neon @error('nama_project') is-invalid @enderror" id="nama_project" value="{{ old('nama_project') }}" required>
                    @error('nama_project')
                        <div class="invalid-feedback text-neon-pink">{{ $message }}</div>
                    @enderror
                </div>
                
                {{-- Link Project --}}
                <div class="mb-3">
                    <label for="link_project" class="form-label fw-semibold text-neon-blue">Link Project</label>
                    <input type="url" name="link_project" class="form-control form-control-neon @error('link_project') is-invalid @enderror" id="link_project" value="{{ old('link_project') }}" required>
                    @error('link_project')
                        <div class="invalid-feedback text-neon-pink">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold text-neon-blue">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-neon @error('deskripsi') is-invalid @enderror" id="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback text-neon-pink">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="mb-3">
                    <label for="foto" class="form-label fw-semibold text-neon-blue">Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control form-control-neon-file @error('foto') is-invalid @enderror" id="foto" accept="image/*">
                    @error('foto')
                        <div class="invalid-feedback text-neon-pink">{{ $message }}</div>
                    @enderror
                    <p class="text-text-dim small mt-2 mb-0">Format: jpg/jpeg/png • Maks: 2MB</p>
                    {{-- Preview Foto --}}
                    <div class="text-center p-3 border rounded-3 bg-dark-card border-neon-blue/50 mt-3">
                        <img 
                            src="https://placehold.co/200x120/0A0A0A/08F7FE?text=PREVIEW" {{-- Placeholder dengan warna tema --}}
                            class="img-fluid rounded project-img-neon" 
                            style="max-height: 150px; object-fit: cover; border: 3px solid var(--neon-pink);" 
                            alt="Foto Project Preview"
                            id="foto-preview">
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('project.index') }}" class="btn btn-secondary btn-outline-neon">
                        <i class="fas fa-arrow-left"></i> Kembali {{-- Ganti bi ke fas --}}
                    </a>
                    <button type="submit" class="btn btn-primary bg-neon-pink text-black hover:bg-neon-pink/80 border-0">
                        <i class="fas fa-save"></i> Simpan {{-- Ganti bi ke fas --}}
                    </button>
                </div>
            </form>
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

    /* Form Control Styles */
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

    /* Button Styles */
    .btn-primary {
        background-color: var(--neon-pink) !important;
        border-color: var(--neon-pink) !important;
        color: var(--black-bg) !important;
    }
    .btn-primary:hover {
        background-color: var(--neon-pink) !important;
        opacity: 0.9;
    }
    .btn-outline-neon { /* Kustom untuk tombol outline */
        background-color: transparent !important;
        border-color: var(--neon-blue) !important;
        color: var(--neon-blue) !important;
        transition: all 0.3s ease;
    }
    .btn-outline-neon:hover {
        background-color: var(--neon-blue) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(8, 247, 254, 0.5);
    }
    /* Tambahkan gaya untuk tombol edit/delete jika diperlukan di halaman lain */
    .btn-edit-neon {
        background-color: rgba(255, 193, 7, 0.1) !important;
        border-color: var(--neon-blue) !important;
        color: var(--neon-blue) !important;
        transition: all 0.3s ease;
    }
    .btn-edit-neon:hover {
        background-color: var(--neon-blue) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(8, 247, 254, 0.5);
    }
    .btn-delete-neon {
        background-color: rgba(220, 53, 69, 0.1) !important;
        border-color: var(--neon-pink) !important;
        color: var(--neon-pink) !important;
        transition: all 0.3s ease;
    }
    .btn-delete-neon:hover {
        background-color: var(--neon-pink) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(254, 83, 187, 0.5);
    }

    /* Table Styles (jika ada tabel di halaman ini) */
    .project-img-neon {
        border: 2px solid var(--neon-pink); /* Border untuk gambar project */
        box-shadow: 0 0 5px rgba(254, 83, 187, 0.5);
    }

    /* Alert Styles (jika ada alert di halaman ini) */
    .alert-neon-danger {
        background-color: rgba(254, 83, 187, 0.15) !important;
        color: var(--neon-pink) !important;
        border-color: var(--neon-pink) !important;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(254, 83, 187, 0.3);
    }
    .alert-neon-danger ul {
        margin-bottom: 0;
        padding-left: 20px;
    }
    .invalid-feedback { /* Gaya khusus untuk pesan error validasi form */
        color: var(--neon-pink) !important;
        font-size: 0.875em;
        margin-top: 0.25rem;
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
