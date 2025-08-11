<?php
namespace App\Http\Controllers\Admin;
use App\Models\KelolaPeminjaman;
use App\Models\buku;
use App\Models\Anggota;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelolaPeminjamanController extends Controller
{
      /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $data = KelolaPeminjaman::with('buku');

    if ($request->has('search')) {
        $search = $request->input('search');
        $data->whereHas('buku', function ($query) use ($search) {
            $query->where('judul_buku', 'like', '%' . $search . '%');
        });
    }

    $data = $data->paginate(10); // Paginator, bukan Collection

    return view('pages.admin.peminjaman.index', compact('data'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $buku = buku::all();
        $anggota = Anggota::all();
        return view('pages.admin.peminjaman.create', compact('buku', 'anggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validated = $request->validate([
        'buku_id' => 'required|exists:buku,id',
        'anggota_id' => 'required|exists:anggota,id',
        'tgl_pinjam' => 'required|date',
        'tgl_wajib_kembali' => 'required|date',
        'status' => 'required|in:dipinjam,dikembalikan',
    ]);

    KelolaPeminjaman::create([
        'buku_id' => $request->buku_id,
        'anggota_id' => $request->anggota_id,
        'tgl_pinjam' => $request->tgl_pinjam,
        'tgl_wajib_kembali' => $request->tgl_wajib_kembali,
        'tgl_pengembalian' => $request->tgl_pengembalian,
        'denda' => $request->denda ?? 0,
        'status' => $request->status,
    ]);

    return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peminjaman = KelolaPeminjaman::findOrFail($id);
        $buku = buku::all();
        $anggota = Anggota::all();
        return view('pages.admin.peminjaman.edit', compact('peminjaman', 'buku', 'anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peminjaman = KelolaPeminjaman::findOrFail($id);

        $validated = $request->validate([
        'buku_id' => 'required|exists:buku,id',
        'anggota_id' => 'required|exists:anggota,id',
        'tgl_pinjam' => 'required|date',
        'tgl_wajib_kembali' => 'required|date',
        'tgl_pengembalian' => 'nullable|date',
        'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        $peminjaman->update($validated);

        return redirect()->route('peminjaman.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjaman = KelolaPeminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'buku berhasil dihapus.');
    }




    public function kembalikan($id)
{
    $peminjaman = KelolaPeminjaman::findOrFail($id);

    if ($peminjaman->status !== 'dikembalikan') {
        $tglKembali = now();
        $peminjaman->tgl_pengembalian = $tglKembali;
        $peminjaman->status = 'dikembalikan';

        // Hitung denda jika lewat tanggal wajib kembali
        $telat = $tglKembali->diffInDays($peminjaman->tgl_wajib_kembali, false); // negatif kalau lewat
        $dendaPerHari = 1000; // Ubah sesuai kebijakan

        $peminjaman->denda = $telat > 0 ? 0 : abs($telat) * $dendaPerHari;

        $peminjaman->save();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dikembalikan.');
    }

    return redirect()->route('peminjaman.index')->with('warning', 'Peminjaman sudah dikembalikan sebelumnya.');
}

}

