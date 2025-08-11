<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelolaPeminjaman extends Model
{
      /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kelola_peminjaman';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'buku_id',          
        'anggota_id',        
        'tgl_pinjam',        
        'tgl_wajib_kembali',
        'tgl_pengembalian',
        'denda',            
        'status',            
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function anggota()
{
    return $this->belongsTo(Anggota::class);
   
}
}
