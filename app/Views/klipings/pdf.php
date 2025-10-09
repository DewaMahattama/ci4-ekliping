<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kliping Edisi <?= esc($kliping->tanggal ?? '') ?></title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 40px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 80px;
            margin-bottom: 5px;
        }
        .judul-header {
            font-weight: bold;
            font-size: 30px;
            text-transform: uppercase;
        }
        .table-info {
            width: 100%;
            margin: 15px 0;
            font-size: 22px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            border-collapse: collapse;
            
        }
        .table-info td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .table-info td:nth-child(3) {
            padding-left: 300px; /* Geser hanya label */
        }
        .judul-berita {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 4px;
        }
        .tanggal-berita {
            font-size: 20px;
            margin-top: 2px;
            text-align: center;
            font-weight: bold;
        }
        .konten {
            font-size: 16pt;
            text-align: justify;
        }
        .konten p {
            text-indent: 1cm;
            margin: 0;
            line-height: 1.15;  
            margin-bottom: 20px; 
        }
        .konten .img-center {
            display: block;
            margin: 50px auto;
            width: 80%;
            height: auto;
            page-break-inside: avoid;
        }

        .konten .sumber {
            text-indent: 0;
            margin: 0;
            padding-left: 0;
        }
        .footer {
            position: absolute;
            bottom: 0;
            text-align: center;
            font-size: 24px;
            margin-top: 40px;
            padding-top: 10px;
            font-weight: bold;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
        }
        .sumber {
            line-height: 1.15;  
        }
    </style>

</head>
<body>
    <!-- Header -->
    <div class="header">
        <?php
        $path = FCPATH . 'images/lambang.png';
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        ?>
        <img src="<?= $base64 ?>" alt="Logo Kabupaten Buleleng" style="width:100px;">
        <div class="judul-header">
            KLIPING BERITA MEDIA CETAK-ONLINE KABUPATEN BULELENG
        </div>
    </div>

    <!-- Info -->
    <table class="table-info">
        <tr>
            <td width="130"><strong>Nama Media</strong></td>
            <td>: <?= esc($kliping->nama_media ?? '') ?></td>
            <td width="130"><strong>Kategori</strong></td>
            <td>: <?= esc($kliping->kategori ?? '') ?></td>
        </tr>
        <tr>
            <td><strong>Klasifikasi Berita</strong></td>
            <td>: <?= esc($kliping->klasifikasi ?? '') ?></td>
            <td><strong>Sub. Kategori</strong></td>
            <td>: <?= esc($kliping->sub_kategori ?? '') ?></td>
        </tr>
    </table>

    <!-- Judul -->
    <?php if ($kliping->media_type === 'online' && !empty($kliping->judul)): ?>
        <div class="judul-berita">
            <?= esc($kliping->judul) ?>
        </div>
    <?php endif; ?>

    <!-- Tanggal -->
    <?php if ($kliping->media_type === 'online' && !empty($kliping->tanggal)): ?>
        <div class="tanggal-berita">
            <?php
                $date = new \DateTime($kliping->tanggal);
                $formatter = new \IntlDateFormatter('id_ID', \IntlDateFormatter::FULL, \IntlDateFormatter::NONE);
                echo $formatter->format($date);
            ?>
        </div>
    <?php endif; ?>

    <!-- Konten -->
    <div class="konten">
        <?php if ($kliping->media_type === 'online'): ?>
            <?php if (isset($base64Images) && is_array($base64Images)): ?>
            <?php foreach ($base64Images as $img): ?>
                <div style="text-align: center;">
                    <img src="<?= $img ?>" alt="Gambar Berita" class="img-center">
                </div>
            <?php endforeach; ?>
            <?php endif; ?>

            <?php
                // Pecah isi berdasarkan newline agar tiap paragraf rapi
                $paragraphs = preg_split('/\r\n|\r|\n/', trim($kliping->isi));
                foreach ($paragraphs as $para):
                    if (trim($para) !== ''):
            ?>
                <p><?= esc($para) ?></p>
            <?php
                    endif;
                endforeach;
            ?>
            <p class="sumber"><strong>Sumber:</strong> <a href="<?= esc($kliping->link) ?>"><?= esc($kliping->link) ?></a></p>

        <?php elseif ($kliping->media_type === 'offline'): ?>
            <?php if (isset($base64Images) && is_array($base64Images)): ?>
                <?php foreach ($base64Images as $img): ?>
                <div style="text-align: center;">
                    <img src="<?= $img ?>" alt="Scan Koran" class="img-center">
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>


    <div class="footer">
        <p>Bidang Pengelolaan dan Layanan Informasi Publik<br>
        DINAS KOMUNIKASI, INFORMATIKA, PERSANDIAN DAN STATISTIK KABUPATEN BULELENG</p>
    </div>
</body>
</html>
