@extends('layouts.app')

@section('title', 'Pertemuan 14')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Pertemuan 14</h1>
    <p class="page-subtitle">Hasil pengujian Lighthouse dan perbaikannya</p>
  </div>
</div>

<div class="card p-4 border-light shadow-sm mb-4">
    <h2 class="h5 mb-3">Hasil Pengujian Lighthouse</h2>
    <p>Pengujian dilakukan dengan Lighthouse di Chrome DevTools pada website bpjsketenagakerjaan.go.id.</p>
    <img src="{{ asset('lighthouse/hasil-lighthouse.png') }}" alt="Hasil pengujian Lighthouse bpjsketenagakerjaan.go.id" class="img-fluid border rounded mb-3">

    <table class="table table-bordered mb-0">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Skor</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Performance</td><td>40</td></tr>
            <tr><td>Accessibility</td><td>79</td></tr>
            <tr><td>Best Practices</td><td>54</td></tr>
            <tr><td>SEO</td><td>92</td></tr>
        </tbody>
    </table>
</div>

<div class="card p-4 border-light shadow-sm mb-4">
    <h2 class="h5 mb-3">5 Hal yang Harus Diperbaiki</h2>
    <ol class="mb-0">
        <li><b>Gambar terlalu berat (Performance 40).</b> Gambar banner dan ikon dikompres, diubah ke format webp, dan ukurannya disesuaikan dengan tampilan. Gambar di bawah layar diberi lazy loading.</li>
        <li><b>CSS dan JavaScript memblokir tampilan (Performance 40).</b> File CSS dan JS di-minify, script diberi defer, dan file yang tidak terpakai dihapus.</li>
        <li><b>Tidak ada kompresi dan cache (Performance 40).</b> Aktifkan gzip/brotli di server dan beri header cache untuk file statis (css, js, gambar).</li>
        <li><b>Error di console (Best Practices 54).</b> Di DevTools terlihat 5 error dan 12 warning. Error diperbaiki satu per satu, misalnya file yang gagal dimuat atau script yang error, dan library lama diperbarui.</li>
        <li><b>Tombol ikon tanpa nama dan kontras warna (Accessibility 79).</b> Tombol yang hanya berisi ikon (search, menu, panah banner) ditambah aria-label, gambar ditambah alt, dan warna teks di atas banner dibuat lebih kontras.</li>
    </ol>
</div>

<div class="card p-4 border-light shadow-sm mb-4">
    <h2 class="h5 mb-3">Penerapan Perbaikan di Project Ini</h2>
    <p>Perbaikan yang sama saya terapkan di project ini dan diuji lagi di halaman Dashboard. Laporan lengkap:
        <a href="{{ asset('lighthouse/sebelum.html') }}" target="_blank">sebelum</a> dan
        <a href="{{ asset('lighthouse/sesudah.html') }}" target="_blank">sesudah</a>.
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Sebelum</th>
                <th>Sesudah</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Performance</td><td>63</td><td>67</td></tr>
            <tr><td>Accessibility</td><td>87</td><td>100</td></tr>
            <tr><td>Best Practices</td><td>96</td><td>96</td></tr>
            <tr><td>SEO</td><td>100</td><td>100</td></tr>
        </tbody>
    </table>

    <ul>
        <li>Font Google Fonts tidak lagi memakai @import di main.css (memblokir render), diganti link non-blocking.</li>
        <li>main.css, dashboard.js, bootstrap-icons.css dan apexcharts.css di-minify. main.css dari 73 KB jadi 50 KB, dashboard.js dari 14 KB jadi 4,5 KB.</li>
        <li>Semua script ditambah defer. CSS apexcharts dan flatpickr dimuat tanpa memblokir render.</li>
        <li>Foto avatar diganti dari png (26 KB) ke webp (1,8 KB).</li>
        <li>Ditambah aturan kompresi dan cache di public/.htaccess (jalan di Apache, tidak berpengaruh di php artisan serve).</li>
        <li>Tombol notifikasi diberi aria-label, warna teks yang kontrasnya kurang diperbaiki, dan tombol search diperbesar jadi minimal 24px.</li>
    </ul>

    <p class="mb-0">Nilai Performance naik tidak banyak karena server php artisan serve tidak ada kompresi dan cache, dan font Google tidak bisa dimuat saat pengujian.</p>
</div>
@endsection
