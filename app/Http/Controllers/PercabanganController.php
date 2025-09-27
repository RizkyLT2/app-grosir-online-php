<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PercabanganController extends Controller
{
    public function tugas1 () {
        echo 'di buat dari controller';
        $usia = 18;
        $diskon = 0;
        $harga = 100000;
        $total_harga = 0;
        if ($usia === 18) {
            $diskon = 15;
            $total_harga = $harga - ($harga * 15/100);
        } elseif ($usia <= 60) {
            $diskon = 10;
            $total_harga = $harga - ($harga * 10/100);
        } else {
            $diskon =25;
            $total_harga = $harga - ($harga * 25/100);
        }

        return view('percabangan.tugas.tugas_1', compact('total_harga'));
    }

    public function tugas2 () {
        echo 'di buat dari controller';
        $umur = 14;
        $kategori = "";

        if ($umur <= 4) {
            $kategori = "Balita";
        } elseif ($umur <= 12) {
            $kategori = "Anak anak";
        } elseif ($umur <= 15) {
            $kategori = "Remaja";
        } elseif ($umur <= 64) {
            $kategori = "Dewasa";
        } else {
            $kategori = "Lansia";
        }

        return view('percabangan.tugas.tugas_2', compact('kategori'));
    }

    public function tugas3 () {
        echo 'di buat dari controller';
        $berat = 45;
        $kategori = "";

        if ($berat <= 20) {
            $kategori = "kurus";
        } elseif ($berat <= 45) {
            $kategori = "Normal";
        } elseif ($berat <= 70) {
            $kategori = "Gemuk";
        } else {
            $kategori = "Obesitas";
        }

        return view('percabangan.tugas.tugas_3', compact('kategori'));
    }

    public function tugas4 () {
        echo 'di buat dari controller';
        $pembelian = 120;
        $kategori = "";
    
        if ($pembelian <= 50) {
            $kategori = "Kecil";
        } elseif ($pembelian <= 150) {
            $kategori = "Sedang";
        } else {
            $kategori = "Besar";
        }

        return view('percabangan.tugas.tugas_4', compact('kategori'));
    }

    public function tugas5 () {
        echo 'di buat dari controller';
        $loyalitas = 150;
        $kategori = "";
        if ($loyalitas <= 50) {
            $kategori = "Bronze";
        } elseif ($loyalitas <= 100) {
            $kategori = "Silver";
        } else {
            $kategori = "Gold";
        }

        return view('percabangan.tugas.tugas_5', compact('kategori'));
    }
}
