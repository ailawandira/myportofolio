@extends('layouts.main')

@section('title', 'Home')

@section('content')
<div style="display: flex; flex-direction: column; align-items: center; justify-content: center; 
            min-height: 70vh; padding: 40px 80px 60px; text-align: center;">

    <!-- Foto Profil -->
    <img src="Profil.Portofolio1.png" 
         alt="Foto Aila Wandira" 
         style="width: 230px; height: 230px; border-radius: 50%; object-fit: cover; 
                box-shadow: 0 6px 18px rgba(0,0,0,0.1); border: 5px solid rgba(255,255,255,0.6); 
                margin-bottom: 20px; margin-top: 10px;">

    <!-- Teks Perkenalan -->
    <div style="max-width: 750px; color: #3a2e6e; line-height: 1.8; text-align: justify; text-align-last: center;">
        <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 15px; color: #4a3f8f;">
            Perkenalkan, Saya <span style="color:#5a4ee5;">Aila Wandira</span> 👋
        </h2>

        <p style="font-size: 17px; margin-bottom: 10px;">
            Saya adalah siswi kelas <b>XI Rekayasa Perangkat Lunak</b> di <b>SMKN 1 Purwosari</b>.
        </p>

        <p style="font-size: 17px; margin-bottom: 10px;">
            Saat ini saya sedang mempersiapkan diri untuk melaksanakan 
            <b>Praktik Kerja Lapangan (PKL)</b> guna menambah pengalaman dan wawasan di dunia industri,
            khususnya dalam bidang <b>pengembangan web</b> menggunakan <b>Laravel</b> dan teknologi modern lainnya.
        </p>

        <p style="font-size: 17px; margin-bottom: 25px;">
            Saya memiliki minat besar dalam dunia <b>pemrograman</b>, 
            <b>desain antarmuka</b>, dan <b>pengembangan aplikasi</b> yang bermanfaat bagi banyak orang.
        </p>

        <a href="/projects" 
           style="background: linear-gradient(90deg, #b197fc, #91a7ff); 
                  color: white; 
                  padding: 10px 25px; 
                  border-radius: 25px; 
                  text-decoration: none; 
                  font-weight: 600; 
                  display: inline-block; 
                  box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
                  transition: 0.3s;">
            Lihat Proyek Saya
        </a>
    </div>
</div>
@endsection
