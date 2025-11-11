<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Portofolio Aila Wandira</title>
    <style>
        /* ====== Gaya Dasar ====== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8e1f4 0%, #e3f0ff 100%);
            color: #444;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ====== Header ====== */
        header {
            background: linear-gradient(to right, #c6d0ff, #f8e1f4);
            color: #3b3b58;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            border-bottom: 2px solid rgba(0,0,0,0.05);
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            background: linear-gradient(90deg, #4a3f8f, #2a7bbb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 10px rgba(0,0,0,0.25);
            transition: transform 0.3s ease;
        }

        header h1:hover {
            transform: scale(1.05);
        }

        /* ====== Navigasi ====== */
        nav a {
            background: linear-gradient(90deg, #3f3d56, #1a73e8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            margin: 0 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        nav a:hover {
            opacity: 0.85;
            text-shadow: 0 0 10px rgba(26,115,232,0.5);
        }

        /* ====== Konten Utama ====== */
        main {
            flex: 1;
            padding: 40px 20px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #7066ff;
            margin-bottom: 15px;
            font-size: 24px;
        }

        p, li {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }

        ul {
            list-style: none;
            margin-top: 15px;
        }

        li {
            background: linear-gradient(to right, #fff, #f3f5ff);
            margin: 10px auto;
            padding: 12px 20px;
            border-radius: 14px;
            width: 65%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s;
        }

        li:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* ====== Gambar Profil ====== */
        img.profile {
            width: 150px;
            border-radius: 50%;
            margin: 20px 0;
            border: 4px solid #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* ====== Tombol ====== */
        a.button {
            display: inline-block;
            background: linear-gradient(to right, #d8b4fe, #b5d8ff);
            color: #3b3b58;
            padding: 10px 25px;
            border-radius: 25px;
            margin-top: 20px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        a.button:hover {
            background: linear-gradient(to right, #b5d8ff, #d8b4fe);
            transform: scale(1.05);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* ====== Footer ====== */
        footer {
            background: linear-gradient(to right, #f8e1f4, #c6d0ff);
            color: #4e4e6e;
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
            box-shadow: 0 -3px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
   <header>
        <div class="header-left">
            <h1>My Portofolio</h1>
        </div>
        <nav class="header-right">
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/skills">Skills</a>
            <a href="/projects">Projects</a>
            <a href="/contact">Contact</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Aila Wandira | XI RPL | SMKN 1 Purwosari
    </footer>
</body>
</html>
