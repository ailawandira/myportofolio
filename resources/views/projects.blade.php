@extends('layouts.main')

@section('title', 'Projects')

@section('content')
<div style="padding: 40px 80px; text-align: center;">
    
    <h2 style="font-size: 34px; font-weight: 700; color: #4a3f8f; margin-bottom: 20px;">
        Proyek yang Pernah Saya Buat 💻
    </h2>
    <p style="color: #3a2e6e; margin-bottom: 50px; font-size: 17px; max-width: 700px; margin-left: auto; margin-right: auto; line-height: 1.7;">
        Berikut adalah beberapa proyek sederhana yang saya kerjakan selama belajar di <b>SMKN 1 Purwosari</b> 
        dan dalam persiapan <b>Praktik Kerja Lapangan (PKL)</b>. Proyek ini membantu saya memahami alur kerja 
        dalam <b>pengembangan web</b> dan <b>desain aplikasi</b>.
    </p>

    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 25px;">
        
        <!-- Card 1 -->
        <div style="width: 280px; background: linear-gradient(180deg, #e8e2ff, #dfe3ff); padding: 25px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); transition: 0.3s;">
            <h3 style="color:#4a3f8f; font-weight:700; margin-bottom:10px;">🍔 Desain Figma Food Ordering</h3>
            <p style="color:#3a2e6e; font-size:15px; line-height:1.6;">
                Desain aplikasi sederhana untuk pemesanan makanan menggunakan <b>Figma</b> dengan tampilan modern dan mudah digunakan.
            </p>
        </div>

        <!-- Card 2 -->
        <div style="width: 280px; background: linear-gradient(180deg, #e8e2ff, #dfe3ff); padding: 25px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); transition: 0.3s;">
            <h3 style="color:#4a3f8f; font-weight:700; margin-bottom:10px;">🌶️ Web Toko Seblak</h3>
            <p style="color:#3a2e6e; font-size:15px; line-height:1.6;">
                Website sederhana yang menampilkan menu, harga, dan informasi toko seblak dengan desain menarik dan responsif.
            </p>
        </div>

        <!-- Card 3 -->
        <div style="width: 280px; background: linear-gradient(180deg, #e8e2ff, #dfe3ff); padding: 25px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); transition: 0.3s;">
            <h3 style="color:#4a3f8f; font-weight:700; margin-bottom:10px;">📏 Penghitung Luas & Volume</h3>
            <p style="color:#3a2e6e; font-size:15px; line-height:1.6;">
                Aplikasi berbasis PHP dan MySQL untuk menghitung luas dan volume bangun ruang dengan mudah.
            </p>
        </div>

        <!-- Card 4 -->
        <div style="width: 280px; background: linear-gradient(180deg, #e8e2ff, #dfe3ff); padding: 25px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); transition: 0.3s;">
            <h3 style="color:#4a3f8f; font-weight:700; margin-bottom:10px;">💼 Penghitung Gaji Karyawan</h3>
            <p style="color:#3a2e6e; font-size:15px; line-height:1.6;">
                Aplikasi berbasis PHP dan MySQL untuk menghitung gaji karyawan secara otomatis berdasarkan jam kerja dan bonus.
            </p>
        </div>

        <!-- Card 5 -->
        <div style="width: 280px; background: linear-gradient(180deg, #e8e2ff, #dfe3ff); padding: 25px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); transition: 0.3s;">
            <h3 style="color:#4a3f8f; font-weight:700; margin-bottom:10px;">🎆 Web Hari Kemerdekaan</h3>
            <p style="color:#3a2e6e; font-size:15px; line-height:1.6;">
                Website bertema kemerdekaan Indonesia yang berisi ucapan, galeri foto, dan animasi menarik bernuansa merah putih.
            </p>
        </div>

        <!-- Card 6 -->
        <div style="width: 280px; background: linear-gradient(180deg, #e8e2ff, #dfe3ff); padding: 25px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); transition: 0.3s;">
            <h3 style="color:#4a3f8f; font-weight:700; margin-bottom:10px;">🌐 Web Portofolio Laravel</h3>
            <p style="color:#3a2e6e; font-size:15px; line-height:1.6;">
                Website portofolio pribadi berbasis Laravel yang menampilkan profil, keahlian, proyek, dan kontak profesional.
            </p>
        </div>

    </div>

    <a href="/contact" 
       style="display: inline-block; margin-top: 50px; 
              background: linear-gradient(90deg, #b197fc, #91a7ff); 
              color: white; padding: 12px 30px; 
              border-radius: 30px; text-decoration: none; 
              font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
              transition: 0.3s;">
        Hubungi Saya 📩
    </a>
</div>
@endsection
