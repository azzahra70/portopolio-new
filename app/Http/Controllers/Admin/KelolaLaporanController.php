<?php
namespace App\Http\Controllers\Admin;
use App\Models\KelolaPeminjaman;
use App\Models\KelolaLaporan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelolaLaporanController extends Controller
{
 public function index(Request $request)
{
    $query = KelolaPeminjaman::with(['anggota.user', 'buku']);

    if ($request->has('search')) {
        $search = $request->search;

        $query->whereHas('buku', function ($q) use ($search) {
            $q->where('judul_buku', 'like', '%' . $search . '%');
        })->orWhereHas('anggota', function ($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%');
        });
    }

    $data = $query->paginate(10); // PAGINATE, bukan get()

    return view('pages.admin.laporan.peminjaman', compact('data'));
}
}

