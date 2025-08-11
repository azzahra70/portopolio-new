@extends('layouts.app')

@section('title', 'Tambah Skill')

@section('content')

<div class="container mt-5 py-5">
    <div class="card card-neon shadow-lg"> {{-- Menggunakan kelas card-neon --}}
        <div class="card-header bg-dark-card py-3 border-bottom border-neon-blue/50"> {{-- Sesuaikan background dan border --}}
            <h4 class="mb-0 text-neon-blue card-header-glow">Tambah Skill</h4> {{-- Tambahkan kelas glow --}}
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

            <form action="{{ route('Skill.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold text-neon-blue">Nama Skill</label>
                    <input type="text" name="nama" id="nama" class="form-control form-control-neon" value="{{ old('nama') }}" required> {{-- Tambahkan form-control-neon --}}
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('Skill.index') }}" class="btn btn-secondary btn-outline-neon"> {{-- Tambahkan btn-outline-neon --}}
                        <i class="fas fa-arrow-left"></i> Kembali {{-- Ganti bi ke fas --}}
                    </a>
                    <button type="submit" class="btn btn-primary bg-neon-pink text-black hover:bg-neon-pink/80 border-0"> {{-- Sesuaikan gaya tombol --}}
                        <i class="fas fa-check-circle"></i> Simpan {{-- Ganti bi ke fas --}}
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
    .btn-outline-neon { /* Kustom untuk tombol outline */
        background-color: transparent !important; /* Pastikan transparan */
        border-color: var(--neon-blue) !important;
        color: var(--neon-blue) !important;
        transition: all 0.3s ease;
    }
    .btn-outline-neon:hover {
        background-color: var(--neon-blue) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(8, 247, 254, 0.5);
    }
    
    /* Alert Styles */
    .alert-neon-danger {
        background-color: rgba(254, 83, 187, 0.15) !important; /* Background alert danger */
        color: var(--neon-pink) !important;
        border-color: var(--neon-pink) !important;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(254, 83, 187, 0.3);
    }
    .alert-neon-danger ul {
        margin-bottom: 0; /* Hapus margin bawah default ul */
        padding-left: 20px; /* Sesuaikan padding agar bullet point terlihat */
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

@endsection
