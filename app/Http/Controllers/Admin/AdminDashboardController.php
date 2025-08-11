<?php

namespace App\Http\Controllers\Admin;
use App\Models\informasi;
use App\Models\Skill;
use App\Models\buku;
use App\Models\KelolaPeminjaman;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{

    public function index()
    {
        $informasi = informasi::count();
          $skills = Skill::count();
          
         
        try {
           return view('pages.admin.dashboard', compact(
        'informasi',
 
        'skills',
        
        ));
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
