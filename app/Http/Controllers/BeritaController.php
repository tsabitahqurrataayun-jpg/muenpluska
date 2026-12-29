<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::published()->with('kategori')->orderByDesc('published_at');

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', fn ($q) => $q->where('slug', $request->kategori));
        }
        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%'.$request->cari.'%');
        }

        return view('site.artikel', [
            'beritas' => $query->paginate(9)->withQueryString(),
            'kategoris' => Kategori::orderBy('nama')->get(),
            'totalArtikel' => Berita::published()->count(),
        ]);
    }

    public function show(Berita $berita)
    {
        abort_unless(
            $berita->status === 'published' && $berita->published_at && $berita->published_at->lte(now()),
            404
        );

        $berita->load('kategori', 'user');

        $terkait = Berita::published()
            ->with('kategori')
            ->where('id', '!=', $berita->id)
            ->when($berita->kategori_id, fn ($q) => $q->where('kategori_id', $berita->kategori_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('site.berita-show', compact('berita', 'terkait'));
    }
}
