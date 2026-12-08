
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PPLG</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="brand">
        <div class="logo">P</div>
        <div>
            <h3>Web PPLG SMKN 4 Tasikmalaya</h3>
            <p>Pengembangan Perangkat Lunak dan Gim</p>
        </div>
    </div>

    <nav>
    <a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a>

    <a href="<?php echo e(url('/data-guru')); ?>">Data Guru</a>

    <a href="<?php echo e(url('/about')); ?>">About/Profil</a>
     <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn-logout">
            Logout
        </button>
    </form>
</nav>
</header>

<main class="dashboard">

    <h2 class="judul">
        DASHBOARD INFORMASI JURUSAN
        <span>PPLG</span>
    </h2>

    <section class="hero">

        <div class="hero-content">
            <h3>Web Profil &amp; Informasi Jurusan</h3>

            <p>
                Kompetensi Keahlian Pengembangan Perangkat Lunak dan Gim
                (PPLG) membekali peserta didik dengan keterampilan
                merancang dan membangun website modern, aplikasi
                Mobile/Desktop, Basis Data, hingga Gim interaktif
                berbasis industri.
            </p>

        </div>

        <div class="kompetensi">
            <h4>Kompetensi Inti PPLG</h4>

            <div class="kompetensi-list">

                <div class="item web">
                    <span>◎</span>
                    <b>Web Dev</b>
                </div>

                <div class="item mobile">
                    <span>▣</span>
                    <b>Mobile App</b>
                </div>

                <div class="item game">
                    <span>🎮</span>
                    <b>Game Dev</b>
                </div>

            </div>

            <div class="keterangan">
                Terintegrasi dengan Kurikulum Merdeka &amp;
                Kebutuhan Industri Digital.
            </div>
        </div>

    </section>

    <h3 class="judul-fasilitas">
        Fasilitas &amp; Laboratorium Jurusan PPLG
    </h3>

    <section class="fasilitas">

        <div class="kartu-fasilitas">
            <div class="ikon">💻</div>
            <div>
                <small>Fasilitas 01</small>
                <h4>Lab Rekayasa Perangkat Lunak</h4>
                <p>
                    Laboratorium untuk praktik pemrograman
                    dan pembuatan aplikasi.
                </p>
            </div>
        </div>

        <div class="kartu-fasilitas">
            <div class="ikon">🖥️</div>
            <div>
                <small>Fasilitas 02</small>
                <h4>Lab Pengembangan Gim</h4>
                <p>
                    Lab pengembangan dan pengujian
                    permainan digital.
                </p>
            </div>
        </div>

        <div class="kartu-fasilitas">
            <div class="ikon">🗄️</div>
            <div>
                <small>Fasilitas 03</small>
                <h4>Ruang Diskusi &amp; Server</h4>
                <p>
                    Ruang diskusi, kolaborasi, dan
                    pengelolaan basis data.
                </p>
            </div>
        </div>

    </section>

    <footer>
        Dikembangkan oleh:
        <b>Adisti Fauzia Bilbina (XI PPLG 1)</b>
    </footer>

</main>

</body>
</html>
<?php /**PATH C:\Users\M S I\project-ujianadisti-laravel13\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>