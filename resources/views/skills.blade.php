@extends('layouts.main')

@section('title', 'Skills')

@section('content')
<div style="display: flex; align-items: center; justify-content: center; padding: 20px 100px; gap: 60px; flex-wrap: wrap;">

    <!-- Kolom Kiri: Skills -->
    <div style="flex: 1; max-width: 600px;">
        <h2 style="font-size: 32px; font-weight: 700; color: #4a3f8f; margin-bottom: 20px; text-align: center;">
            Keahlian Saya 💡
        </h2>
        <p style="color: #3a2e6e; text-align: center; margin-bottom: 40px;">
            Berikut adalah beberapa keahlian yang saya pelajari selama menempuh pendidikan di bidang 
            <b>Rekayasa Perangkat Lunak</b> dan pengalaman proyek pribadi saya.
        </p>

        <!-- Skill Bar -->
        <div style="margin-bottom: 25px;">
            <span style="font-weight: 600; color:#4a3f8f;">HTML, CSS, & JavaScript</span>
            <div style="position: relative; background:#e6e6fa; border-radius:20px; height:10px; margin-top:8px;">
                <div style="width:83%; height:10px; border-radius:20px; background:linear-gradient(90deg, #b197fc, #91a7ff);"></div>
                <span style="position:absolute; right:-50px; top:-5px; font-size:14px; color:#4a3f8f; font-weight:600;">83%</span>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <span style="font-weight: 600; color:#4a3f8f;">PHP & Laravel</span>
            <div style="position: relative; background:#e6e6fa; border-radius:20px; height:10px; margin-top:8px;">
                <div style="width:80%; height:10px; border-radius:20px; background:linear-gradient(90deg, #b197fc, #91a7ff);"></div>
                <span style="position:absolute; right:-50px; top:-5px; font-size:14px; color:#4a3f8f; font-weight:600;">80%</span>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <span style="font-weight: 600; color:#4a3f8f;">MySQL Database</span>
            <div style="position: relative; background:#e6e6fa; border-radius:20px; height:10px; margin-top:8px;">
                <div style="width:80%; height:10px; border-radius:20px; background:linear-gradient(90deg, #b197fc, #91a7ff);"></div>
                <span style="position:absolute; right:-50px; top:-5px; font-size:14px; color:#4a3f8f; font-weight:600;">80%</span>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <span style="font-weight: 600; color:#4a3f8f;">Desain UI/UX (Figma)</span>
            <div style="position: relative; background:#e6e6fa; border-radius:20px; height:10px; margin-top:8px;">
                <div style="width:86%; height:10px; border-radius:20px; background:linear-gradient(90deg, #b197fc, #91a7ff);"></div>
                <span style="position:absolute; right:-50px; top:-5px; font-size:14px; color:#4a3f8f; font-weight:600;">86%</span>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <span style="font-weight: 600; color:#4a3f8f;">Problem Solving</span>
            <div style="position: relative; background:#e6e6fa; border-radius:20px; height:10px; margin-top:8px;">
                <div style="width:82%; height:10px; border-radius:20px; background:linear-gradient(90deg, #b197fc, #91a7ff);"></div>
                <span style="position:absolute; right:-50px; top:-5px; font-size:14px; color:#4a3f8f; font-weight:600;">82%</span>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Foto lebih besar -->
    <div style="flex: 1; display: flex; justify-content: center; align-items: center;">
        <img src="Profile.MyPortofolio2.png" 
             alt="Foto Aila Wandira" 
             style="width: 320px; height: 520px; object-fit: cover; border-radius: 50px; 
                    box-shadow: 0 0 60px rgba(145,167,255,0.45);
                    background: linear-gradient(180deg, rgba(255,255,255,0.05), rgba(177,151,252,0.25));
                    border: none;">
    </div>
</div>
@endsection
