<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyakit;
use App\Models\Probabilitas;
use App\Models\Gejala;   // kalau kamu pakai di form()

class DiagnosaController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function form()
    {
        $gejalas = Gejala::orderBy('kode')->get();
        return view('diagnosa', compact('gejalas'));
    }

   public function proses(Request $request)
{
    $request->validate([
        'gejala' => 'required|array|min:1'
    ]);

    $selectedGejala = $request->gejala;

    // Ambil semua penyakit
    $penyakits = Penyakit::all();

    $hasil = [];

    foreach ($penyakits as $p) {

        // Ambil prior dari tabel penyakit
        $score = $p->prior;

        foreach ($selectedGejala as $gid) {

            $nilai = Probabilitas::where('penyakit_id', $p->id)
                        ->where('gejala_id', $gid)
                        ->value('nilai') ?? 0.01;

            $score *= $nilai;
        }

        $hasil[$p->nama] = $score;
    }

    // 🔥 NORMALISASI
    $total = array_sum($hasil);

    foreach ($hasil as $nama => $value) {
        $hasil[$nama] = $total > 0
            ? round(($value / $total) * 100, 2)
            : 0;
    }

    arsort($hasil);

    return view('hasil_bayes', compact('hasil'));
}


}
