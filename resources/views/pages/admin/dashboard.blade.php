@extends('layouts.app')

@section('title', 'Dashboard Portofolio Azzahra')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="text-neon-blue font-bold">Dasbor Portofolio</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active text-neon-pink">Dasbor</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-text-light">Ringkasan</h1>
            </div>

            <div class="row">
                <!-- Total Project Card -->
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card card-neon h-100 py-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-xs font-weight-bold text-neon-blue text-uppercase mb-1">
                                    Total Proyek
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-text-light text-3xl">
                                    {{-- Pastikan variabel $totalProject tersedia dari controller --}}
                                    {{ $totalProject ?? 'N/A' }} 
                                </div>
                            </div>
                            <i class="fas fa-folder fa-3x text-neon-pink opacity-75"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Skill Card -->
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card card-neon h-100 py-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-xs font-weight-bold text-neon-blue text-uppercase mb-1">
                                    Total Skill
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-text-light text-3xl">
                                    {{-- Pastikan variabel $totalSkill tersedia dari controller --}}
                                    {{ $totalSkill ?? '6' }}
                                </div>
                            </div>
                            <i class="fas fa-tools fa-3x text-neon-pink opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->

            {{-- Anda bisa menambahkan bagian lain di sini, seperti daftar proyek terbaru atau skill dengan progress bar --}}

        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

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
            font-family: 'Rajdhani', sans-serif;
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

        /* Card Styles */
        .card-neon {
            background: var(--dark-card);
            border: 1px solid var(--neon-blue);
            border-radius: 12px;
            box-shadow: 0 0 10px var(--neon-blue), 0 0 20px var(--neon-pink);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden; /* Penting untuk efek pseudo-element */
        }
        .card-neon:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 0 20px var(--neon-blue), 0 0 40px var(--neon-pink);
            background-color: rgba(10, 10, 10, 0.8);
        }
        .card-neon::before {
            content: '';
            position: absolute;
            top: -2px; left: -2px; right: -2px; bottom: -2px;
            background: linear-gradient(45deg, var(--neon-blue), var(--neon-pink));
            z-index: -1;
            filter: blur(10px);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .card-neon:hover::before {
            opacity: 0.8;
            animation: neon-pulse 1.5s ease-in-out infinite alternate;
        }
        @keyframes neon-pulse {
            from { filter: blur(10px); opacity: 0.8; }
            to { filter: blur(15px); opacity: 1; }
        }

        /* AdminLTE Overrides for better dark mode compatibility */
        .card {
            background-color: var(--dark-card);
            color: var(--text-light);
            border: none; /* Hapus border default AdminLTE */
        }
        .card-header {
            border-bottom: 1px solid var(--neon-blue);
            background-color: rgba(8, 247, 254, 0.1); /* Sedikit aksen warna neon */
        }
        .card-title {
            color: var(--neon-blue);
        }
        .breadcrumb-item.active {
            color: var(--neon-pink);
        }
        .btn-primary {
            background-color: var(--neon-pink) !important;
            border-color: var(--neon-pink) !important;
            color: var(--black-bg) !important;
        }
        .btn-primary:hover {
            background-color: var(--neon-pink) !important;
            opacity: 0.9;
        }
        .btn-outline-primary {
            border-color: var(--neon-pink) !important;
            color: var(--neon-pink) !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--neon-pink) !important;
            color: var(--black-bg) !important;
        }
        .list-group-item {
            background-color: transparent !important;
            border-color: var(--text-dim) !important;
        }
        .badge {
            font-weight: normal; /* Badge terlihat lebih rapi */
        }
    </style>
@endsection
