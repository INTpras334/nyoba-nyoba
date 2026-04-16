<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Rumahsasta</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    
    <style>
        /*1. BACKGROUND ANIMASI GRADIENT */
        body {
            background: linear-gradient(-45deg, #6a11cb, #2575fc, #ff758c);
            background-size: 400% 400%;
            animation: gerakTerus 10s ease infinite;
            min-height: 100vh; 
            margin: 0;
            font-family: sans-serif;
            padding-bottom: 50px; 
        }
        @keyframes gerakTerus {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        /* desain webnya */
        .banner-wrapper {
            background-image: linear-gradient(to bottom, rgba(255,255,255,0.3) 0%, #ffffff 75%),
            url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=800&auto=format&fit=crop');
            background-size: cover;
            background-position: center center;
            padding-top:120px;
            padding-bottom:50px;
            padding-left:30px;
            padding-right:30px;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        .google-shadow-style {
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            border: none;
            background-color: white;
            transition: transform 0.3s ease;
            cursor: pointer;
            overflow: hidden;
        }

        .google-shadow-style:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }

        .breadcrumb {
            background-color: rgba(255, 255, 255, 0.8); /* Putih transparan */
            border-radius: 12px;
        }
        
        .navbar-custom {
            background-color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .google-accent-bar {
            height: 8px;
            width: 100%;
            background-image: linear-gradient(to right, #4285F4 25%, #EA4335 25%, #EA4335 50%, #FBBC05 50%, #FBBC05 75%, #34A853 75%);
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        /* Tombol*/
        .btn-google-gradient {
            background: linear-gradient(to right, #FBBC05, #EA4335);
            border: none; color: white !important; border-radius: 50px;
            padding: 10px 25px; font-weight: bold; text-decoration: none;
            transition: all 0.3s ease; box-shadow: 0px 5px 15px rgba(234, 67, 53, 0.4);
        }
        .btn-google-gradient:hover { 
            transform: translateY(-3px); color: white; 
            box-shadow: 0px 10px 20px rgba(234, 67, 53, 0.6);
            text-decoration: none;
            cursor: pointer;
            
            
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <!-- <nav class="navbar navbar-expand-lg navbar-light navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand font-weight-bold text-primary" href="#">Rumahsasta</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active"><a class="nav-link" href="belajar.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                </ul>
            </div>
        </div>
    </nav> -->

    <div class="container">
        
        <nav aria-label="breadcrumb" class="mt-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="belajar.php">Rumahsasta</a></li>
                <li class="breadcrumb-item active" aria-current="page">Home</li>
            </ol>
        </nav>

        <div class="row justify-content-center mt-4">
            <div class="card google-shadow-style">
    <div class="google-accent-bar"></div>
    
    <div class="banner-wrapper text-center">
        
        <h1 class="card-title text-primary font-weight-bold mb-3">Welcome to Rumahsasta</h1>
        <p class="text-muted mb-4">
            Platform pencatatan data penginapan modern, cepat, dan mudah digunakan. 
            Kelola data penyewa Anda dengan satu sentuhan jari.
        </p>
        
        <a href="form.php" class="btn-google-gradient mr-2">Mulai Input Data</a>
        
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-toggle="modal" data-target="#infoModal">
            Info Detail
        </button>
    </div>
</div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-4 mb-3">
                <div class="card google-shadow-style h-100 p-3 text-center">
                    <h5 class="text-primary mt-2">📍 Lokasi Strategis</h5>
                    <p class="small text-muted">Dekat dengan pusat kota dan akses mudah.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card google-shadow-style h-100 p-3 text-center">
                    <h5 class="text-danger mt-2">⚡ Proses Cepat</h5>
                    <p class="small text-muted">Input data tamu kurang dari 1 menit.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card google-shadow-style h-100 p-3 text-center">
                    <h5 class="text-warning mt-2">🔒 Data Aman</h5>
                    <p class="small text-muted">Tersimpan lokal di browser Anda.</p>
                </div>
            </div>
        </div>

    </div>

    <footer class="text-center text-white mt-5">
        <p class="small">&copy; 2024 Rumahsasta Project. All rights reserved.</p>
    </footer>

    <div class="modal fade" id="infoModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title font-weight-bold">Tentang Rumahsasta</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body text-muted">
                    <p>Aplikasi ini dibuat sebagai tugas mata kuliah Pemrograman Web.</p>
                    <p>Menggunakan Bootstrap 4 dan Local Storage.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>