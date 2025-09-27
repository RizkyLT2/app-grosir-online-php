<h3>Tugas 18: Menampilkan setiap kunci dan nilai dalam array asosiatif menggunakan foreach</h3>

@foreach ($data as $kunci => $nilai)
  {{ $kunci }}: {{ $nilai }} <br>
@endforeach