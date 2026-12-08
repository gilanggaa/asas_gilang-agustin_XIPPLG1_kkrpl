<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('portofolio.dashboard');
    }

    public function dataGuru()
    {
        // 10 kartu sesuai desain Figma (ganti dengan data asli / model Guru bila sudah ada tabelnya)
        $gurus = collect(range(1, 10))->map(fn () => [
            'nama'  => 'lorem s.PD',
            'nip'   => '00876539127868',
            'mapel' => 'Figma',
        ]);

        return view('portofolio.data-guru', compact('gurus'));
    }

    public function about()
    {
        return view('portofolio.about');
    }
}
