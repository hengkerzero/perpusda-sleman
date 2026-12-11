<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
    }

    public function buku(): View
    {
        return $this->index();
    }
    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
        ]);
        
        Buku::create($data);
        return redirect()->route('buku');
    }

        public function edit(string $id)
    {
        return view('buku.edit');
    }

    public function show(string $id)
    {
        return 'Detail buku '.$id;
    }
    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku');
    }

}