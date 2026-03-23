<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PageController extends Controller
{
    public function home()
    {
        $articles = Article::published()
            ->latest()
            ->take(3)
            ->get();

        return view('pages.home', compact('articles'));
    }

    public function profil()
    {
        return view('pages.profil');
    }

    public function visiMisi()
    {
        return view('pages.visi-misi');
    }

    public function galeri()
    {
        return view('pages.galeri');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }

    public function ppdb()
    {
        return view('pages.ppdb');
    }
}
