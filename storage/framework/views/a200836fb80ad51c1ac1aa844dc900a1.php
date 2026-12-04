<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Jurusan PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #263449;
}

.container {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 250px;
    background: #123c78;
    color: white;
    padding: 25px 18px;
    flex-shrink: 0;
}

.logo {
    text-align: center;
    margin-bottom: 40px;
}

.logo img {
    width: 85px;
    height: 85px;
    object-fit: contain;
    margin-bottom: 12px;
}

.logo h2 {
    font-size: 20px;
}

.logo p {
    font-size: 11px;
    margin-top: 6px;
    color: #d5e3f8;
}

.menu a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.menu a:hover,
.menu a.active {
    background: #2d65ae;
}

.main-content {
    flex: 1;
    padding: 30px;
    min-width: 0;
}

.topbar {
    margin-bottom: 30px;
}

.topbar h3 {
    font-size: 23px;
    color: #123c78;
}

.topbar p {
    color: #718096;
    margin-top: 7px;
    font-size: 14px;
}

.hero {
    background: linear-gradient(120deg, #174b91, #367bc8);
    color: white;
    padding: 35px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    margin-bottom: 30px;
}

.hero-text {
    flex: 1;
}

.hero h1 {
    font-size: 28px;
    margin-bottom: 15px;
}

.hero p {
    line-height: 1.7;
    margin-bottom: 22px;
}

.hero a {
    display: inline-block;
    background: white;
    color: #174b91;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 7px;
    font-weight: bold;
}

.hero img {
    width: 230px;
    height: 170px;
    object-fit: cover;
    border-radius: 12px;
}

.section-title {
    color: #123c78;
    font-size: 22px;
    margin-bottom: 20px;
}

.facilities {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.facility-card {
    background: white;
    padding: 18px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.facility-card img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    border-radius: 9px;
    margin-bottom: 15px;
}

.facility-card h3 {
    color: #174b91;
    margin-bottom: 10px;
}

.facility-card p {
    color: #718096;
    line-height: 1.6;
    font-size: 14px;
}

footer {
    text-align: center;
    margin-top: 35px;
    padding: 18px;
    color: #718096;
    font-size: 13px;
}


@media(max-width: 768px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
    }

    .menu {
        display: flex;
        flex-wrap: wrap;
    }

    .menu a {
        margin-right: 5px;
    }

    .hero {
        flex-direction: column;
        align-items: flex-start;
    }

    .hero img {
        width: 100%;
        height: 200px;
    }

    .facilities {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="container">

   
    <aside class="sidebar">

        <div class="logo">
            <img src="https://website-sekolah-flame.vercel.app/"
                 alt="Logo PPLG">

            <h2>Jurusan PPLG</h2>
            <p>SMKN 4 TASIKMALAYA</p>
        </div>

        <nav class="menu">
            <a href="index.html" class="active">🏠 Dashboard</a>
            <a href="guru.html">👨‍🏫 Data Guru</a>
            <a href="profil.html">ℹ️ About / Profil</a>
        </nav>

    </aside>

    
    <main class="main-content">

        <header class="topbar">
            <h3>Dashboard</h3>
            <p>Pengembangan Perangkat Lunak dan Gim</p>
        </header>

        
        <section class="hero">

            <div class="hero-text">
                <h1>Selamat Datang di Jurusan PPLG</h1>

                <p>
                    Jurusan Pengembangan Perangkat Lunak dan Gim
                    merupakan jurusan yang mempelajari pembuatan
                    aplikasi, website, pemrograman, dan pengembangan gim.
                </p>

                <a href="guru.html">Lihat Data Guru</a>
            </div>

            <img
                src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600"
                alt="Kegiatan Pembelajaran Komputer">

        </section>

        <h2 class="section-title">Fasilitas Jurusan</h2>

        <section class="facilities">

            <div class="facility-card">

                <img
                    src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600"
                    alt="Laboratorium Komputer">

                <h3>Laboratorium Komputer</h3>

               

               

            </div>

            <div class="facility-card">

                <img
                    src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600"
                    alt="Jaringan Internet">

                <h3>Akses Internet Cepat</h3>

               

            </div>

        </section>

        <footer>
            © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
        </footer>

    </main>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\asas-nina-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>