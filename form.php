<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data penginap</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
    <style>
        body{
            background: linear-gradient(-45deg, #6a11cb, #2575fc, #ff758c);
            background-size: 400% 400%;
            animation: gerakTerus 10s ease infinite;
            min-height: 100vh;
            font-family: sans-serif;
            margin: 0;
            padding-bottom: 50px;
        }
        @keyframes gerakTerus {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
        }
        .card-header {
            background: linear-gradient(to right, #6a11cb, #2575fc) !important;
            border-bottom: 2px solid #f1f3f4 !important;
        }
        .btn-primary{
            background: linear-gradient(to right, #6a11cb, #2575fc);
            border: none;
            transition: all 0.4s ease-in-out;
        }
        .btn-primary:hover{
            background: linear-gradient(to right, #8c36e9, #1350ba);
            transform: translateY(-3px);
            box-shadow: 0px 10px 20px rgba(106, 17, 203, 0.4);
        }
    </style>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-5">
           <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="belajar.php">Belajar</a></li>
                <li class="breadcrumb-item"><a href="tabel.php">Tabel</a></li>
                <li class="breadcrumb-item active" aria-current="page">Input</li>
            </ol>
        </nav>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-1">Form Input Data penginap</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="nama">Nama penginap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama penginap" required>
                            </div>

                            <div class="form-group">
                                <label for="telepon">nomor telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Masukkan nomor telepon penginap" required>
                            </div>

                            <div class="form-group">
                                <label for="Durasi">Lama menginap</label>
                                <select class="form-control" id="Durasi" name="Durasi" required>
                                    <option value="">-- Pilih Lama Menginap --</option>
                                    <option value="1 hari">1 hari</option>
                                    <option value="2 hari">2 hari</option>
                                    <option value="3 hari">3 hari</option>
                                    <option value="4 hari">4 hari</option>
                                    <option value="5 hari">5 hari</option>
                                    <option value="6 hari">6 hari</option>
                                    <option value="7 hari">7 hari "wes kakean"</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block mb-2">Simpan Data</button>
                                <button type="reset" class="btn btn-secondary btn-block">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="belajar.php" class="btn btn-primary">Kembali ke Halaman Belajar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>

<?php
// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. TANGKAP DATA (Sesuaikan dengan name="..." di HTML atas)
    // Gunakan fungsi isset() biar aman kalau kosong
    $nama   = isset($_POST['nama']) ? $_POST['nama'] : '-';
    $no_hp  = isset($_POST['no_hp']) ? $_POST['no_hp'] : '-';
    $lama   = isset($_POST['lama']) ? $_POST['lama'] : '0';
    $alamat = isset($_POST['alamat']) ? $_POST['alamat'] : '-';

    // 2. TAMPILKAN DATA
    echo "<div class='container mt-3'><div class='alert alert-success'>";
    echo "<h4 class='alert-heading'>✅ Data Berhasil Ditangkap!</h4>";
    echo "<hr>";
    echo "<strong>Nama Penginap:</strong> $nama <br>";
    echo "<strong>Nomor Telepon:</strong> $no_hp <br>";
    
    // Perhatikan baris ini, kita panggil $lama, BUKAN $prodi lagi
    echo "<strong>Lama Menginap:</strong> $lama Hari <br>"; 
    
    echo "<strong>Alamat Asal:</strong> $alamat <br>";
    echo "</div></div>";
}
?>


