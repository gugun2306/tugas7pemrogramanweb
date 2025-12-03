<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kartu Identitas Mahasiswa</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <?php 
    $nama = "Gugun Gunawan";
    $prodi = "S1 Teknik Informatika";
    $kelas = "D-2025";
    $ipk = 3.8;
    $predikat = "CUMLAUDE";
    $beasiswa = true;
    $status = false;
    $kampus = "STMIK MARDIRA INDONESIA";

    if ($beasiswa == true) {
        $beasiswa = "KIP-K";
    } else {
        $beasiswa = "MANDIRI";
    }
    if ($status == true) {
        $status = "BEKERJA";
    } else {
        $status = "TIDAK BEKERJA";
    }
    if ($ipk >= 3.5) {
        $predikat = "CUMLAUDE";
    } elseif ($ipk >= 3.0) {
        $predikat = "SANGAT MEMUASKAN";
    } elseif ($ipk >= 2.5) {
        $predikat = "MEMUASKAN";
    } else {
        $predikat = "KURANG";
    }

    ?>

    <div class="container">
      <div class="card">
        <h3>KARTU IDENTITAS MAHASISWA</h3>

        <div class="content">
          <div class="photo">
            <img src="pas-foto.jpg" alt="Foto Mahasiswa" />
          </div>

          <div class="info">
            <p><strong>NAMA</strong> : <?php echo "$nama" ?> </p>
            <p><strong>PRODI</strong> : <?php echo "$prodi" ?></p>
            <p><strong>KELAS</strong> : <?php echo "$kelas" ?></p>
            <p><strong>IPK</strong> : <?php echo "$ipk" ?></p>
            <p><strong>PREDIKAT</strong> : <?php echo "$predikat" ?></p>
            <p><strong>JALUR</strong> : <?php echo "$beasiswa" ?></p>
            <p><strong>STATUS</strong> : <?php echo "$status" ?></p>
          </div>
        </div>

        <h4 class="footer"><?php echo "$kampus" ?></h4>
      </div>
    </div>
  </body>
</html>
