<h3>Tugas 19: Menambahkan 10% diskon ke setiap harga dalam array menggunakan foreach</h3>

@foreach ($produk as $nama => $harga)
  {{ $nama }}: {{ $harga }} <br>
@endforeach