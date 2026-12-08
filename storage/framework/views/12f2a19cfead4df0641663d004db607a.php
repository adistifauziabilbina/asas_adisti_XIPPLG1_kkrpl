
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Profil PPLG</title>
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
</nav>
</header>

<main class="about-page">

    <section class="profil-card">

        <div class="profil-kiri">

            <div class="foto-profil">
                👩🏻‍💻
            </div>

            <span class="label-student">
                Student Developer
            </span>

            <h3>Adisti Fauzia Bilbina</h3>
            <p>XI PPLG 1</p>
            <p>SMKN 4 TASIKMALAYA</p>

            <div class="email">
                ✉ &nbsp; fauziabilbinaadisti@gmail.com
            </div>

        </div>

        <div class="profil-kanan">

            <p class="subjudul">
                About / Profil Pembuat Web
            </p>

            <h2>Tentang Proyek Web Jurusan PPLG</h2>

            <p class="deskripsi">
                Aplikasi Web Profil &amp; Informasi Jurusan PPLG
                ini dirancang sebagai media informasi digital
                yang membantu pengunjung mengenal jurusan PPLG,
                mulai dari profil jurusan, kompetensi keahlian,
                data guru, hingga fasilitas yang tersedia.
                Website ini dibuat sebagai proyek pembelajaran
                dan pengembangan keterampilan di bidang
                pemrograman web.
            </p>

            <div class="biodata">

                <div class="baris">
                    <span>Nama Lengkap</span>
                    <b>Adisti Fauzia Bilbina</b>
                </div>

                <div class="baris">
                    <span>Kelas / Jurusan</span>
                    <b>XI PPLG 1 – Pengembangan Perangkat Lunak &amp; Gim</b>
                </div>

                <div class="baris">
                    <span>NIS</span>
                    <b>25261013</b>
                </div>

                <div class="baris tahapan">
                    <span>Tahapan<br>Pengerjaan</span>
                    <b>
                        Hari 1 (BRD)<br>
                        Hari 2 (DATABASE)<br>
                        Hari 3 (FIGMA)<br>
                        Hari 4 (WEB)
                    </b>
                </div>

            </div>

        </div>

    </section>

</main>

</body>
</html>
<?php /**PATH C:\Users\M S I\project-ujianadisti-laravel13\resources\views/portofolio/about.blade.php ENDPATH**/ ?>