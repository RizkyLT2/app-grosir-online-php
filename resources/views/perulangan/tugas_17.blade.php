<h3>Tugas 17: menampilkan setiap elemen beserta indeksnya dalam array foreach</h3>

@foreach ($angka as $index => $nilai)
  Indeks {{ $index }}: {{ $nilai }} <br>
@endforeach