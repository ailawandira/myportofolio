@extends('layouts.main')

@section('title', 'About')

@section('content')
<div style="max-width: 800px; margin: 0 auto; text-align: center; padding: 60px 40px; 
            background: linear-gradient(135deg, #f5e8ff, #e0e7ff); 
            border-radius: 20px; box-shadow: 0 6px 18px rgba(0,0,0,0.1);">

    <h2 style="font-size: 32px; color: #4a3f8f; font-weight: 700; margin-bottom: 20px;">
        Tentang Saya 💫
    </h2>

    <p style="font-size: 18px; color: #3a2e6e; line-height: 1.8; margin-bottom: 20px;">
        Halo! Saya <b style="color:#5a4ee5;">Aila Wandira</b>, siswi kelas <b>XI Rekayasa Perangkat Lunak</b> 
        di <b>SMKN 1 Purwosari</b>.
    </p>

    <p style="font-size: 17px; color: #3a2e6e; line-height: 1.8; margin-bottom: 20px;">
        Saya memiliki ketertarikan besar dalam dunia <b>teknologi</b>, terutama pada bidang 
        <b>pemrograman</b> dan <b>desain web</b>. Bagi saya, membuat tampilan web yang indah 
        sekaligus fungsional adalah cara seru untuk menggabungkan <b>logika</b> dan <b>kreativitas</b>.
    </p>

    <p style="font-size: 17px; color: #3a2e6e; line-height: 1.8; margin-bottom: 25px;">
        Saya senang terus belajar hal baru, mengeksplorasi framework seperti <b>Laravel</b>, 
        serta mengasah kemampuan dalam merancang antarmuka pengguna yang modern dan interaktif.
    </p>

    <a href="/skills" 
       style="background: linear-gradient(90deg, #b197fc, #91a7ff); 
              color: white; 
              padding: 12px 30px; 
              border-radius: 30px; 
              text-decoration: none; 
              font-weight: 600; 
              display: inline-block; 
              box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
              transition: all 0.3s ease;">
        Lihat Keahlian Saya
    </a>

    <!-- Bagian Informasi Tambahan di Bawah -->
    <div style="margin-top: 40px; line-height: 1.8;">
        <p style="color: #4a3f8f; font-size: 17px; margin: 5px 0;"><b>🏡 Alamat:</b> Dsn. Karangkepuh - Ds. Karangjati - Kec. Pandaan - Kab. Pasuruan</p>
        <p style="color: #4a3f8f; font-size: 17px; margin: 5px 0;"><b>🎂 Tanggal Lahir:</b> 8 April 2009</p>
        <p style="color: #4a3f8f; font-size: 17px; margin: 5px 0;"><b>👧 Umur:</b> 16 Tahun</p>
    </div>
</div>
@endsection
