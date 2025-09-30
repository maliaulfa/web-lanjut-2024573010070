<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    // menampilkan form
    public function index()
    {
        return view('calculator');
    }

    // memproses perhitungan
    public function calculate(Request $request)
    {
        // validasi sederhana
        $request->validate([
            'angka1'   => 'required|numeric',
            'angka2'   => 'required|numeric',
            'operator' => 'required|in:+,-,*,/',
        ]);

        $angka1 = $request->input('angka1');
        $angka2 = $request->input('angka2');
        $operator = $request->input('operator');

        // hitung
        if ($operator === '+') {
            $hasil = $angka1 + $angka2;
        } elseif ($operator === '-') {
            $hasil = $angka1 - $angka2;
        } elseif ($operator === '*') {
            $hasil = $angka1 * $angka2;
        } else { // '/'
            $hasil = $angka2 != 0 ? $angka1 / $angka2 : 'Error: pembagian dengan 0';
        }

        // kirim kembali ke view (tetap menampilkan form)
        return view('calculator', compact('angka1', 'angka2', 'operator', 'hasil'));
    }
}
