<?php
namespace App\Http\Controllers;

use App\Models\Kegiatan;

class HomeController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::latest()->get();
        return view('home', compact('kegiatan'));
    }

    public function galeri()
    {
        $kegiatan = Kegiatan::all();
        return view('galeri', compact('kegiatan'));
    }
}
