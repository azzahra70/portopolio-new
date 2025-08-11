<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Informasi;

class SkillController extends Controller
{
   public function index(Request $request)
{
    $query = $request->input('search');

    $skills = Skill::query()
        ->when($query, function ($q) use ($query) {
            $q->where('nama', 'like', "%{$query}%");
        })
        ->latest()
        ->get(); // 🔁 ganti dari paginate() ke get()

    $informasi = Informasi::first();

    return view('pages.admin.Skill.index', compact('skills', 'informasi', 'query'));
}


    public function create()
    {
        $skills = Skill::first();

        return view('pages.admin.Skill.create', compact('skills'));
    }


    public function store(Request $request)
    {
        
        $request->validate([
            'nama' => 'required|string|max:100'
        ]);

        Skill::create([
            'nama' => $request->nama
        ]);

        return redirect()->route('Skill.index')->with('success', 'Skill berhasil ditambahkan!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Skill $skill)
    {
        $informasi = Informasi::first();

        return view('pages.admin.Skill.edit', compact('skill','informasi'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'nama' => 'required|string|max:100'
        ]);

        $skills->update([
            'nama' => $request->nama
        ]);

        return redirect()->route('Skill.index')->with('success', 'Skill berhasil diperbarui!');
    }

    public function destroy(Skill $skills)
    {
        $skills->delete();
        return redirect()->route('Skill.index')->with('success', 'Skill berhasil dihapus.');
    }
}