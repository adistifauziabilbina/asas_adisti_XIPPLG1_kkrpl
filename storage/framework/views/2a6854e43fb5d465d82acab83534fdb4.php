
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru PPLG</title>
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

<main class="guru-page">

    <section class="judul-guru">
        <p>DIREKTORI PENDIDIK</p>
        <h2>Data Guru &amp; Mata Pelajaran PPLG</h2>
    </section>

    <section class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>FOTO &amp; IDENTITAS GURU</th>
                    <th>NIP</th>
                    <th>MATA PELAJARAN</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <div class="guru">
                            <img src="https://ui-avatars.com/api/?name=Pa+Andi&background=e5e5e5&color=555&rounded=true">
                            Pa Andi
                        </div>
                    </td>
                    <td>1987001</td>
                    <td>FIGMA</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>
                        <div class="guru">
                            <img src="https://ui-avatars.com/api/?name=Bu+Sumarni&background=e5e5e5&color=555&rounded=true">
                            Bu Suminar
                        </div>
                    </td>
                    <td>1987002</td>
                    <td>BRD</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>
                        <div class="guru">
                            <img src="https://ui-avatars.com/api/?name=Pa+Adi&background=e5e5e5&color=555&rounded=true">
                            Pa Adi
                        </div>
                    </td>
                    <td>1987003</td>
                    <td>CSS</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>
                        <div class="guru">
                            <img src="https://ui-avatars.com/api/?name=Bu+Liyne&background=e5e5e5&color=555&rounded=true">
                            Bu Liyse
                        </div>
                    </td>
                    <td>1987004</td>
                    <td>ANDROID</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>
                        <div class="guru">
                            <img src="https://ui-avatars.com/api/?name=Pa+Bintang&background=e5e5e5&color=555&rounded=true">
                            Pa Bintang
                        </div>
                    </td>
                    <td>1987005</td>
                    <td>LARAVEL</td>
                </tr>

                <tr>
                    <td>6</td>
                    <td>
                        <div class="guru">
                            <img src="https://ui-avatars.com/api/?name=Pa+Doni&background=e5e5e5&color=555&rounded=true">
                            Pa Deni
                        </div>
                    </td>
                    <td>1987006</td>
                    <td>DATABASE</td>
                </tr>
            </tbody>
        </table>

    </section>

</main>

</body>
</html>
<?php /**PATH C:\Users\M S I\project-ujianadisti-laravel13\resources\views/portofolio/data-guru.blade.php ENDPATH**/ ?>