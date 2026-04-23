<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TailorController extends Controller
{
    public function home()
    {
        return view('tailor.home');
    }

    public function tentang()
    {
        return view('tailor.tentang');
    }

    public function layanan()
    {
        return view('tailor.layanan');
    }

    public function galeri()
    {
        return view('tailor.galeri');
    }

    public function harga()
    {
        return view('tailor.harga');
    }

    public function cara()
    {
        return view('tailor.cara');
    }

    public function kontak()
    {
        return view('tailor.kontak');
    }

    public function storeKontak(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'layanan' => 'required|string|max:255',
            'pesan' => 'required|string|max:1000',
        ]);

        // For now, we'll just redirect with a success message
        // You can add database storage here later if needed
        
        return redirect('/kontak')->with('success', 'Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.');
    }

    public function testimoni()
    {
        return view('tailor.testimoni');
    }

    public function faq()
    {
        return view('tailor.faq');
    }
}

