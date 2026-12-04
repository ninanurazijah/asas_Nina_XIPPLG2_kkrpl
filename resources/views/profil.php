<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Profil - Jurusan PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #222;
}


.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #123c78;
    padding: 25px 18px;
    color: white;
}

.logo {
    text-align: center;
    margin-bottom: 40px;
}

.logo h2 {
    font-size: 23px;
    margin-bottom: 8px;
}

.logo p {
    font-size: 13px;
}

.menu a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.menu a:hover,
.menu a.active {
    background: #2862ad;
}


.main {
    margin-left: 250px;
    padding: 30px;
}

header {
    margin-bottom: 25px;
}

header h1 {
    color: #123c78;
    font-size: 27px;
}

header p {
    color: #777;
    margin-top: 8px;
}


.banner {
    background: linear-gradient(120deg, #123c78, #347bd0);
    padding: 30px;
    color: white;
    border-radius: 12px;
    margin-bottom: 25px;
}

.banner h2 {
    font-size: 25px;
    margin-bottom: 10px;
}

.banner p {
    font-size: 14px;
}


.content {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 20px;
}

.box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.box h2 {
    color: #123c78;
    font-size: 19px;
    margin-bottom: 20px;
}


.profile-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 25px;
}

.avatar {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #e6efff;
    color: #123c78;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
}

.profile-header h3 {
    color: #123c78;
    font-size: 20px;
    margin-bottom: 7px;
}

.profile-header p {
    color: #777;
    font-size: 14px;
}

.info-item {
    margin-bottom: 18px;
}

.info-item label {
    display: block;
    font-size: 13px;
    color: #888;
    margin-bottom: 7px;
}

.info-item p {
    font-size: 15px;
    color: #333;
    font-weight: bold;
    padding: 12px;
    background: #f5f7fb;
    border-radius: 7px;
}


.info-box {
    margin-bottom: 20px;
}

.info-box p {
    color: #666;
    line-height: 1.8;
    font-size: 14px;
}

.social {
    display: inline-block;
    margin-top: 15px;
    background: #e6efff;
    color: #123c78;
    padding: 12px 18px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 14px;
}


.web-box {
    grid-column: span 2;
}

.web-box p {
    color: #666;
    line-height: 1.8;
    font-size: 14px;
}


footer {
    text-align: center;
    color: #777;
    margin-top: 35px;
    padding: 20px;
    font-size: 14px;
}


@media(max-width: 800px) {
    .content {
        grid-template-columns: 1fr;
    }

    .web-box {
        grid-column: span 1;
    }
}

@media(max-width: 600px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .menu {
        display: flex;
        flex-wrap: wrap;
    }

    .menu a {
        padding: 10px;
        font-size: 13px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }
}
</style>
</head>

<body>


<aside class="sidebar">
    <div class="logo">
        <h2>Jurusan PPLG</h2>
        <p>SMKN 4 TASIKMALAYA</p>
    </div>

    <nav class="menu">
        <a href="index.html">▦ Dashboard</a>
        <a href="guru.html">♙ Data Guru</a>
        <a href="profil.html" class="active">ⓘ About / Profil</a>
    </nav>
</aside>


<main class="main">

    <header>
        <h1>About / Profil</h1>
        <p>Identitas pembuat web</p>
    </header>

    <div class="banner">
        <h2>Pengembangan Perangkat Lunak dan Gim</h2>
        <p>SMKN 4 TASIKMALAYA</p>
    </div>

    <div class="content">

       
        <div class="box">
            <h2>Profil Pembuat</h2>

            <div class="profile-header">
                <div class="avatar">👤</div>

                <div>
                    <h3>Nina Nur Azijah</h3>
                    <p>XI - PPLG 2</p>
                </div>
            </div>

            <div class="info-item">
                <label>Nama</label>
                <p>Nina Nur Azijah</p>
            </div>

            <div class="info-item">
                <label>Kelas / Jurusan</label>
                <p>XI - PPLG 2</p>
            </div>

            <div class="info-item">
                <label>Email</label>
                <p>ninanurazijah37@gmail.com</p>
            </div>
        </div>

       
        <div class="box">

            <div class="info-box">
                <h2>Info Singkat</h2>

                <p>
                    Pelajar SMKN 4 Tasikmalaya yang
                    kreatif dan suka belajar hal baru.
                </p>
            </div>

            <div class="info-box">
                <h2>Media Sosial</h2>

                <p>WhatsApp</p>

                <a href="https://wa.me/"
                   class="social"
                   target="_blank">
                    WhatsApp
                </a>
            </div>

        </div>

       
        <div class="box web-box">
            <h2>Tentang Web Ini</h2>

            <p>
                Web Profil & Informasi Jurusan PPLG,
                dibuat sebagai tugas ASAS. Dibangun dengan
                PHP dan database MySQL (db_jurusan),
                dirancang di Figma.
            </p>
        </div>

    </div>

    <footer>
        © 2026 Jurusan PPLG
    </footer>

</main>

</body>
</html>
