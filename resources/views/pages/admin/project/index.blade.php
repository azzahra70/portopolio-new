@extends('layouts.app')

@section('title', 'Data Project')

@section('content')

<div class="container mt-5 py-5">
    <div class="card card-neon shadow-lg"> {{-- Menggunakan kelas card-neon --}}
        <div class="card-header bg-dark-card py-3 border-bottom border-neon-blue/50"> {{-- Sesuaikan background dan border --}}
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-neon-blue card-header-glow">Data Project</h4> {{-- Tambahkan kelas glow --}}
                <a href="{{ route('project.create') }}" class="btn btn-primary bg-neon-pink text-black hover:bg-neon-pink/80 border-0">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Project {{-- Ganti bi ke fas untuk konsistensi Font Awesome --}}
                </a>
            </div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-neon mb-4"> {{-- Tambahkan kelas alert-neon --}}
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('project.index') }}" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-neon" placeholder="Cari nama project..." value="{{ request('search') }}"> {{-- Tambahkan form-control-neon --}}
                    <button class="btn btn-outline-primary btn-outline-neon" type="submit"> {{-- Tambahkan btn-outline-neon --}}
                        <i class="fas fa-search"></i> Cari {{-- Ganti bi ke fas --}}
                    </button>
                </div>
            </form>

            @if(request('search'))
                <p class="text-text-dim">Menampilkan hasil untuk: <strong class="text-neon-blue">{{ request('search') }}</strong></p>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle table-neon"> {{-- Tambahkan table-neon --}}
                    <thead class="table-dark-neon"> {{-- Tambahkan table-dark-neon --}}
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Nama Project</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Link Project</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $index => $project)
                            <tr>
                                <td class="text-text-dim">{{ $loop->iteration + ($projects->currentPage() - 1) * $projects->perPage() }}</td>
                                <td>
                                    @if($project->foto)
                                        <img src="{{ asset('image/' . $project->foto) }}" alt="{{ $project->nama_project }}" class="img-fluid rounded project-img-neon" style="width: 120px; height: 80px; object-fit: cover;"> {{-- Tambahkan project-img-neon --}}
                                    @else
                                        <img src="https://placehold.co/120x80/0A0A0A/08F7FE?text=No+Image" alt="No Image" class="img-fluid rounded project-img-neon" style="width: 120px; height: 80px; object-fit: cover;"> {{-- Placeholder dengan warna tema --}}
                                    @endif
                                </td>
                                <td class="fw-bold text-text-light">{{ $project->nama_project }}</td>
                                <td class="text-text-dim">{{ Str::limit($project->deskripsi, 100) }}</td>
                                <td>
                                    <a href="{{ $project->link_project }}" class="btn btn-outline-primary btn-sm btn-link-neon" target="_blank"> {{-- Tambahkan btn-link-neon --}}
                                        <i class="fas fa-link"></i> Lihat Project {{-- Ganti bi ke fas --}}
                                    </a>
                                </td>
                                <td>
                                    <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('project.destroy', $project->id) }}" method="POST">
                                        <a href="{{ route('project.edit', $project->id) }}" class="btn btn-warning btn-sm btn-edit-neon"><i class="fas fa-pencil-alt"></i> Edit</a> {{-- Ganti bi ke fas, tambahkan btn-edit-neon --}}
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-delete-neon"><i class="fas fa-trash-alt"></i> Hapus</button> {{-- Ganti bi ke fas, tambahkan btn-delete-neon --}}
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="alert alert-danger alert-neon-danger"> {{-- Tambahkan alert-neon-danger --}}
                                        Data project belum tersedia.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{-- Pastikan pagination::bootstrap-5 sesuai dengan yang Anda gunakan --}}
                {{ $projects->links('pagination::bootstrap-5') }}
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
    .btn-link-neon { /* Kustom untuk tombol link project */
        background-color: rgba(8, 247, 254, 0.1) !important; /* Biru transparan */
        border-color: var(--neon-blue) !important;
        color: var(--neon-blue) !important;
        transition: all 0.3s ease;
    }
    .btn-link-neon:hover {
        background-color: var(--neon-blue) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(8, 247, 254, 0.5);
    }
    .btn-edit-neon {
        background-color: rgba(255, 193, 7, 0.1) !important; /* Kuning transparan */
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
        background-color: rgba(220, 53, 69, 0.1) !important; /* Merah transparan */
        border-color: var(--neon-pink) !important;
        color: var(--neon-pink) !important;
        transition: all 0.3s ease;
    }
    .btn-delete-neon:hover {
        background-color: var(--neon-pink) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(254, 83, 187, 0.5);
    }

    /* Table Styles */
    .table-neon {
        color: var(--text-light);
        border: 1px solid var(--neon-blue); /* Border tabel utama */
        border-radius: 12px; /* Rounded corners for table */
        overflow: hidden; /* Ensure rounded corners apply */
    }
    .table-neon thead th {
        border-bottom: 2px solid var(--neon-pink); /* Garis bawah header lebih tebal */
    }
    .table-dark-neon {
        background-color: rgba(8, 247, 254, 0.1) !important; /* Background header tabel */
        color: var(--neon-blue) !important;
    }
    .table-neon tbody tr {
        transition: background-color 0.3s ease;
    }
    .table-neon tbody tr:hover {
        background-color: rgba(254, 83, 187, 0.05) !important; /* Hover effect pink */
    }
    .table-neon td, .table-neon th {
        border-color: rgba(8, 247, 254, 0.1) !important; /* Border cell */
    }
    .project-img-neon {
        border: 2px solid var(--neon-pink); /* Border untuk gambar project */
        box-shadow: 0 0 5px rgba(254, 83, 187, 0.5);
    }

    /* Alert Styles */
    .alert-neon {
        background-color: rgba(8, 247, 254, 0.15) !important; /* Background alert success */
        color: var(--neon-blue) !important;
        border-color: var(--neon-blue) !important;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(8, 247, 254, 0.3);
    }
    .alert-neon-danger {
        background-color: rgba(254, 83, 187, 0.15) !important; /* Background alert danger */
        color: var(--neon-pink) !important;
        border-color: var(--neon-pink) !important;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(254, 83, 187, 0.3);
    }

    /* Custom style for header glow */
    .card-header-glow {
        text-shadow: 0 0 3px var(--neon-blue), 0 0 6px var(--neon-blue);
    }

    /* Pagination Styles */
    .pagination .page-item .page-link {
        background-color: var(--dark-card);
        border-color: var(--neon-blue);
        color: var(--neon-blue);
        transition: all 0.3s ease;
    }
    .pagination .page-item .page-link:hover {
        background-color: var(--neon-blue);
        color: var(--black-bg);
        border-color: var(--neon-blue);
    }
    .pagination .page-item.active .page-link {
        background-color: var(--neon-pink) !important;
        border-color: var(--neon-pink) !important;
        color: var(--black-bg) !important;
        box-shadow: 0 0 8px rgba(254, 83, 187, 0.5);
    }
    .pagination .page-item.disabled .page-link {
        background-color: var(--dark-card);
        border-color: var(--text-dim);
        color: var(--text-dim);
        opacity: 0.5;
    }
</style>

@endsection
