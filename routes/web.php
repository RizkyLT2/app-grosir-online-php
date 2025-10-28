<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PercabanganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SubKategoriController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\Sale_itemsController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('Kategori', KategoriController::class);
    Route::resource('subkategori', SubKategoriController::class);
    Route::resource('Penjualan', PenjualanController::class);
    Route::resource('Products', ProductsController::class);
    Route::resource('Customers', CustomersController::class);
    Route::resource('Sales', SalesController::class);
    Route::resource('Sale_items', Sale_itemsController::class);
    Route::resource('Payments', PaymentsController::class);
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
})->middleware('auth');

// Percabangan Tugas 1 - 15

// Route::get('/percabangan/tugas/tugas-1', function () {
//     $usia = 18;
//     $diskon = 0;
//     $harga = 100000;
//     $total_harga = 0;
//     if ($usia === 18) {
//         $diskon = 15;
//         $total_harga = $harga - ($harga * 15/100);
//     } elseif ($usia <= 60) {
//         $diskon = 10;
//         $total_harga = $harga - ($harga * 10/100);
//     } else {
//         $diskon =25;
//         $total_harga = $harga - ($harga * 25/100);
//     }
//     return view('percabangan.tugas.tugas_1', compact('total_harga'));
// });

Route::get('/percabangan/tugas/tugas-1', [PercabanganController::class, 'tugas1']);

//Route::get('/percabangan/tugas/tugas-2', function () {
//    $umur = 14;
//    $kategori = "";
//
//    if ($umur <= 4) {
//        $kategori = "Balita";
//    } elseif ($umur <= 12) {
    //        $kategori = "Anak anak";
    //    } elseif ($umur <= 15) {
//        $kategori = "Remaja";
//    } elseif ($umur <= 64) {
//        $kategori = "Dewasa";
//    } else {
//        $kategori = "Lansia";
//    }
//    return view('percabangan.tugas.tugas_2', compact('kategori'));
//});

Route::get('/percabangan/tugas/tugas-2', [PercabanganController::class, 'tugas2']);

//Route::get('/percabangan/tugas/tugas-3', function () {
//    $berat = 45;
//    $kategori = "";
//
//    if ($berat <= 20) {
//        $kategori = "kurus";
//    } elseif ($berat <= 45) {
//        $kategori = "Normal";
//    } elseif ($berat <= 70) {
//        $kategori = "Gemuk";
//    } else {
//        $kategori = "Obesitas";
//    }
//    return view('percabangan.tugas.tugas_3', compact('kategori'));
//});

Route::get('/percabangan/tugas/tugas-3', [PercabanganController::class, 'tugas3']);

// Route::get('/percabangan/tugas/tugas-4', function () {
//     $pembelian = 120;
//     $kategori = "";
// 
//     if ($pembelian <= 50) {
//         $kategori = "Kecil";
//     } elseif ($pembelian <= 150) {
//         $kategori = "Sedang";
//     } else {
//         $kategori = "Besar";
//     }
//     return view('percabangan.tugas.tugas_4', compact('kategori'));
// }); 

Route::get('/percabangan/tugas/tugas-4', [PercabanganController::class, 'tugas4']);

//Route::get('/percabangan/tugas/tugas-5', function () {
//    $loyalitas = 150;
//    $kategori = "";

//    if ($loyalitas <= 50) {
//        $kategori = "Bronze";
//    } elseif ($loyalitas <= 100) {
//        $kategori = "Silver";
//    } else {
//        $kategori = "Gold";
//    }
//    return view('percabangan.tugas.tugas_5', compact('kategori'));
//}); 

Route::get('/percabangan/tugas/tugas-5', [PercabanganController::class, 'tugas5']);

Route::get('/percabangan/tugas/tugas-6', function () {
    $tipe = "Bus";
    $jenis = "";

switch ($tipe) {
    case "Mobil":
        $jenis = "Kendaraan pribadi";
        break;
    case "Bus":
        $jenis = "Kendaraan Komersial";
        break;
    case "Sepeda Motor":
        $jenis = "Kendaraan bermotor";
        break;
}
    return view('percabangan.tugas.tugas_6', compact('jenis'));
}); 

Route::get('/percabangan/tugas/tugas-7', function () {
    $nilai = 90;
    $hasil = "";

    if($nilai > 70){
        $hasil = "Lulus";
    } else {
        $hasil = "Tidak Lulus";
    }
    return view('percabangan.tugas.tugas_7', compact('hasil'));
}); 

Route::get('/percabangan/tugas/tugas-8', function () {
    $Point = 555;
    $kategori = "";

    if ($Point < 100) {
        $kategori = "Dasar";
    } elseif ($Point <= 500) {
        $kategori = "Menengah";
    } else {
        $kategori = "Premium";
    }
    return view('percabangan.tugas.tugas_8', compact('kategori'));
}); 

Route::get('/percabangan/tugas/tugas-9', function () {
    $jam = 20.00; 
    $menu = "";

    if ($jam < 10.00) {
        $menu = "Sarapan";
    } elseif ($jam <= 15.00) {
        $menu = "Makan Siang";
    } else {
        $menu = "Makan Malam";
    }
    return view('percabangan.tugas.tugas_9', compact('menu'));
}); 

Route::get('/percabangan/tugas/tugas-10', function () {
    $level = 2;
    $kategori = "";

    switch ($level) {
        case 1:
            echo "Admin";
            break;
        case 2:
            echo "Moderator";
            break;
        case 3:
            echo "Pengguna";
            break;
        default:
            $monthName = "Level Tidak Ada";
    }
    return view('percabangan.tugas.tugas_10', compact('kategori'));
}); 

Route::get('/percabangan/tugas/tugas-11', function () {
    $tanah = 250; 
    $kategori = "";

    if ($tanah < 100) {
        $kategori = "Kecil";
    } elseif ($tanah <= 15.00) {
        $kategori = "Sedang";
    } else {
        $kategori = "Besar";
    }
    return view('percabangan.tugas.tugas_11', compact('kategori'));
}); 

Route::get('/percabangan/tugas/tugas-12', function () {
    $Masa = 10;
    $kategori = "";

    if ($Masa <= 2){
        $kategori = "Junior";
    } elseif ($Masa <=5){
        $kategori = "Mid-Level";
    } else {
        $kategori = "Senior";
    }
    return view('percabangan.tugas.tugas_12', compact('kategori'));
}); 

Route::get('/percabangan/tugas/tugas-13', function () {
    $Pinjam = 10000;
    $kategori = "";

    if ($Pinjam <= 5000){
        $kategori = "Kecil";
    } elseif ($Pinjam <= 20000){
        $kategori = "Sedang";
    } else {
        $kategori = "Besar";
    }
    return view('percabangan.tugas.tugas_13', compact('kategori'));
}); 

Route::get('/percabangan/tugas/tugas-14', function () {
    $Tahun = 2018;
    $ketegori = "";

    if ($Tahun > 2020){
        $ketegori = "Balita";
    } elseif ($Tahun > 2015){
        $ketegori = "Anak-anak";
    } else {
        $ketegori = "Remaja";
    }
    return view('percabangan.tugas.tugas_14', compact('ketegori'));
}); 

Route::get('/percabangan/tugas/tugas-15', function () {
    $Daftar = 25;
    $kategori = "";
    
    if ($Daftar <= 18){
        $kategori = "Belum Terdaftar";
    } elseif ($Daftar <= 35){
        $kategori = "Terdaftar";
    } else {
        $kategori = "Pendaftaean Khusus";
    }
    return view('percabangan.tugas.tugas_15', compact('kategori'));
}); 

// Perulangan Tugas 1 - 20

Route::get('/perulangan/tugas-1', function () {
    $angka = [];
    for ($i = 1; $i <= 50; $i++) {
        $angka[] = $i;
    }
    return view('perulangan.tugas_1', compact('angka'));
});

Route::get('/perulangan/tugas-2', function () {
    $genap = [];
    for ($i=2; $i<=100; $i+=2) {
        $genap[] = $i;
    }
    return view('perulangan.tugas_2', compact('genap'));
});

Route::get('/perulangan/tugas-3', function () {
    $ganjil = 0;
    for ($i=1; $i<=50; $i+=2) {
        $ganjil += $i;
    }
    return view('perulangan.tugas_3', compact('ganjil'));
});

Route::get('/perulangan/tugas-4', function () {
    $hasil = [];
    for ($i=1; $i<=10; $i++) {
        $hasil[] = "7 x $i = ".(7*$i);
    }
    return view('perulangan.tugas_4', compact('hasil'));
});

Route::get('/perulangan/tugas-5', function () {
    $warna = ["Merah", "Hijau", "Biru"];
    return view('perulangan.tugas_5', compact('warna'));
});

Route::get('/perulangan/tugas-6', function () {
    $angka = [];
    $i = 1;
    while ($i <= 20) {
        $angka[] = $i;
        $i++;
    }
    return view('perulangan.tugas_6', compact('angka'));
});

Route::get('/perulangan/tugas-7', function () {
    $angka = [];
    $i = 3;
    while ($i <= 30) {
        $angka[] = $i;
        $i += 3;
    }
    return view('perulangan.tugas_7', compact('angka'));
});

Route::get('/perulangan/tugas-8', function () {
    $jumlah = 0;
    $i = 2;
    while ($i <= 50) {
        $jumlah += $i;
        $i += 2;
    }
    return view('perulangan.tugas_8', compact('jumlah'));
});

Route::get('/perulangan/tugas-9', function () {
    $buah = ["Apel", "Mangga", "Jeruk"];
    return view('perulangan.tugas_9', compact('buah'));
});

Route::get('/perulangan/tugas-10', function () {
    $angka = [];
    $i = 100;
    while ($i >= 1) {
        $angka[] = $i;
        $i--;
    }
    return view('perulangan.tugas_10', compact('angka'));
});

Route::get('/perulangan/tugas-11', function () {
    $angka = [];
    $i = 1;
    do {
        $angka[] = $i;
        $i++;
    } while ($i <= 15);
    return view('perulangan.tugas_11', compact('angka'));
});

Route::get('/perulangan/tugas-12', function () {
    $angka = [];
    $i = 5;
    do {
        $angka[] = $i;
        $i += 5;
    } while ($i <= 50);
    return view('perulangan.tugas_12', compact('angka'));
});

Route::get('/perulangan/tugas-13', function () {
    $jumlah = 0;
    $i = 1;
    do {
        $jumlah += $i;
        $i++;
    } while ($i <= 20);
    return view('perulangan.tugas_13', compact('jumlah'));
});

Route::get('/perulangan/tugas-14', function () {
    $tumbuhan = ["Padi", "Gandum", "Jagung"];
    return view('perulangan.tugas_14', compact('tumbuhan'));
});

Route::get('/perulangan/tugas-15', function () {
    $angka = [];
    $i = 50;
    do {
        $angka[] = $i;
        $i--;
    } while ($i >= 1);
    return view('perulangan.tugas_15', compact('angka'));
});

Route::get('/perulangan/tugas-16', function () {
    $hewan = ["kucing", "anjing", "burung"];
    return view('perulangan.tugas_16', compact('hewan'));
});

Route::get('/perulangan/tugas-17', function () {
    $angka = ["satu", "dua", "tiga"];
    return view('perulangan.tugas_17', compact('angka'));
});

Route::get('/perulangan/tugas-18', function () {
    $data = ["nama" => "Budi", "umur" => 25, "pekerjaan" => "Guru"];
    return view('perulangan.tugas_18', compact('data'));
});

Route::get('/perulangan/tugas-19', function () {
    $harga_asli = ["produk1" => 10000, "produk2" => 15000, "produk3" => 20000];
    $produk = [];
    foreach ($harga_asli as $nama => $harga) {
        $produk[$nama] = $harga - ($harga * 0.1);
    }
    return view('perulangan.tugas_19', compact('produk'));
});

Route::get('/perulangan/tugas-20', function () {
    $arr1 = ["matahari", "bulan"];
    $arr2 = ["bintang", "komet"];
    $gabung = array_merge($arr1, $arr2);
    return view('perulangan.tugas_20', compact('gabung'));
});