<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Guru - Jurusan PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #e9edfc;
    color: #222;
}

/* LAYOUT */
.layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 236px;
    min-height: 100vh;
    background: #1976c2;

    color: white;
    padding: 20px 12px;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 38px;
}

.logo {
    width: 43px;
    height: 43px;
    background: white;
    color: #1976c2;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: bold;
}

.brand h3 {
    font-size: 14px;
    margin-bottom: 4px;
}

.brand p {
    font-size: 10px;
}

/* MENU */
.menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 17px;
    text-decoration: none;
    color: white;
    font-size: 14px;
    font-weight: bold;
    border-radius: 8px;
}

.menu-item span {
    font-size: 22px;
    width: 25px;
    text-align: center;
}

.menu-item:hover,
.menu-item.active {
    background: #e6edff;
    color: #1976c2;
}

.sidebar-footer {
    margin-top: auto;
    padding: 15px 10px;
    font-size: 11px;
    font-weight: bold;
}

/* MAIN CONTENT */
.main-content {
    flex: 1;
    padding: 28px 30px;
    min-width: 0;
}

.page-header {
    margin-bottom: 20px;
}

.page-header h1 {
    font-size: 23px;
    margin-bottom: 8px;
}

.page-header p {
    color: #8991a1;
    font-size: 14px;
}

/* SEARCH */
.guru-search {
    margin: 20px 0;
}

.guru-search input {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: white;
    font-size: 14px;
    outline: none;
}

.guru-search input:focus {
    border-color: #1976c2;
}

/* GURU LIST */
.guru-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.guru-card {
    background: white;
    border-radius: 9px;
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-height: 100px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.06);
}

.guru-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    border-radius: 50%;
    background: #e5edf9;
    color: #1976c2;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 23px;
}

.guru-card h4 {
    font-size: 14px;
    margin-bottom: 7px;
}

.guru-card p {
    font-size: 12px;
    margin-bottom: 8px;
    color: #777;
}

.guru-card span {
    display: inline-block;
    background: #d9eff8;
    color: #1976c2;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
}

/* RESPONSIVE */
@media (max-width: 700px) {
    .sidebar {
        width: 190px;
    }

    .guru-list {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .layout {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        min-height: auto;
    }

    .sidebar-footer {
        display: none;
    }

    .main-content {
        padding: 20px 15px;
    }
}
</style>
</head>

<body>
    

<div class="layout">

    
    <aside class="sidebar">

        <div class="brand">
            <div class="logo">P</div>
            <div>
                <h3>Jurusan PPLG</h3>
                <p>SMKN 4 TASIKMALAYA</p>
            </div>
        </div>

        <nav class="menu">
            <a href="index.html" class="menu-item">
                <span>⌂</span>
                Dashboard
            </a>

            <a href="guru.html" class="menu-item active">
                <span>♧</span>
                Data Guru
            </a>

            <a href="profil.html" class="menu-item">
                <span>♙</span>
                About / Profil
            </a>
        </nav>

        <div class="sidebar-footer">
            © 2026 Jurusan PPLG
        </div>

    </aside>

    <!-- KONTEN DATA GURU -->
    <main class="main-content">

        <header class="page-header">
            <h1>Data Guru</h1>
            <p>Data guru beserta NIP dan mata pelajaran yang diampu</p>
        </header>

        <!-- PENCARIAN -->
        <div class="guru-search">
            <input
                type="text"
                id="search"
                placeholder="Cari nama atau NIP..."
            >
        </div>

        <!-- DAFTAR GURU -->
        <div class="guru-list">

            <div class="guru-card">
                <div class="guru-icon">♙</div>
                <div>
                    <h4>Lisye Diana Inggriani</h4>
                    <p>NIP : 121263283274</p>
                    <span>Mata Pelajaran / Produktif</span>
                </div>
            </div>

            <div class="guru-card">
                <div class="guru-icon">♙</div>
                <div>
                    <h4>Deni Maulana</h4>
                    <p>NIP : 142632832742</p>
                    <span>Data Base</span>
                </div>
            </div>

            <div class="guru-card">
                <div class="guru-icon">♙</div>
                <div>
                    <h4>Andi Moh Permadi</h4>
                    <p>NIP : 221263283274</p>
                    <span>Desain Digital</span>
                </div>
            </div>

            <div class="guru-card">
                <div class="guru-icon">♙</div>
                <div>
                    <h4>Bintang Anugrahina Widhi</h4>
                    <p>NIP : 411263283274</p>
                    <span>Literasi</span>
                </div>
            </div>

            <div class="guru-card">
                <div class="guru-icon">♙</div>
                <div>
                    <h4>Suminar</h4>
                    <p>NIP : 154263283274</p>
                    <span>RPL / Business Requirement Document</span>
                </div>
            </div>

            <div class="guru-card">
                <div class="guru-icon">♙</div>
                <div>
                    <h4>Adi Lasan</h4>
                    <p>NIP : 181263283274</p>
                    <span>Animasi & Back-End</span>
                </div>
            </div>

        </div>

    </main>
</div>

<!-- JAVASCRIPT PENCARIAN -->
<script>
document.getElementById("search").addEventListener("input", function() {

    let keyword = this.value.toLowerCase();

    document.querySelectorAll(".guru-card").forEach(function(card) {

        card.style.display =
            card.innerText.toLowerCase().includes(keyword)
            ? "flex"
            : "none";

    });

});
</script>

</body>
</html>
