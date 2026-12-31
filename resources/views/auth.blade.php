@extends('layout')
@section('isi')
<main class="belah">
  <section class="sisi">
    <span class="merek">Buku Tugas</span>
    <h1>Semua tenggat kuliah, di satu tempat.</h1>
    <p>Catat tugasnya, lihat mana yang paling dekat, lalu coret kalau sudah selesai.</p>
    <ul class="fitur"><li>Atur tenggat dan prioritas tiap tugas</li><li>Cari tugas berdasarkan judul atau mata kuliah</li><li>Pantau progres sampai semuanya selesai</li></ul>
  </section>
  <section class="tengah">
    <form method="POST" action="{{ url($daftar ? '/daftar' : '/masuk') }}" class="kolom">
      @csrf
      <h1>{{ $daftar ? 'Buat akun' : 'Masuk' }}</h1>
      @if($daftar)<label>Nama <input name="name" value="{{ old('name') }}" required></label>@endif
      <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
      <label>Kata sandi <input type="password" name="password" required></label>
      @if($daftar)<label>Ulangi kata sandi <input type="password" name="password_confirmation" required></label>
      @else<label><input type="checkbox" name="ingat"> Ingat saya</label>@endif
      <button class="utama">{{ $daftar ? 'Buat akun' : 'Masuk' }}</button>
      <a href="{{ route($daftar ? 'login' : 'register') }}">{{ $daftar ? 'Sudah punya akun? Masuk' : 'Belum punya akun? Daftar' }}</a>
    </form>
  </section>
</main>
@endsection
