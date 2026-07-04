<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="resorce/css/style.css" rel="stylesheet">
      <meta name="title" content="Sistem Pengurusan Cuti Pekerja (myCleave)">
    <meta name="description" content="Sistem Pengurusan Cuti Pekerja Pembersihan untuk memohon cuti">
    <link rel="shortcut icon" href="iconlogo.png" type="image/x-icon">

    <title>Sistem MyCleave</title> <!--mycleave System-->
    <style>
      body, html {
        height: 100%;
        margin: 0;
      }

      .bg {
        height: 100%; 
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
      }

      /* Default styles for desktop */
      body {
        font-size: 16px;
      }

      h2, h5 {
        font-size: 1.3rem;
      }

      .btn-lg {
        font-size: 1rem;
        padding: 0.70rem 1.20rem;
      }

      .marquee {
        font-size: 1rem;
      }

      /* Tablet styles (768px - 1024px) */
      @media (min-width: 768px) and (max-width: 1024px) {
        body {
          font-size: 14px;
        }

        h2 {
          font-size: 1.3rem;
        }

        h5 {
          font-size: 1rem;
        }

        .btn-lg {
          font-size: 0.9rem;
          padding: 0.65rem 1rem;
        }

        .marquee {
          font-size: 0.9rem;
        }
      }

      /* Phone styles (less than 768px) */
      @media (max-width: 767px) {
        body {
          font-size: 12px;
        }

        h2 {
          font-size: 1.1rem;
        }

        h5 {
          font-size: 0.9rem;
        }

        .btn-lg {
          font-size: 0.8rem;
          padding: 0.5rem 0.75rem;
        }

        .marquee {
          font-size: 0.8rem;
        }

        img {
          width: 100%; /* Full-width image for smaller screens */
          height: auto;
        }
      }
    </style>
  </head>
  <body>
    <div class="bg border">
      <div class="login-form-bg h-100">
        <div class="container h-100">
          <div class="row justify-content-center h-100">
            <div class="col-xl-6">
              <div class="form-input-content">
                <div class="card login-form mt-10">
                  <div class="card-body shadow">
                    <marquee class="p-3 text-bg-danger">Sebarang masalah sila laporkan kepada pembangun. 013-3463246 / 016-9591725</marquee>
                    <br><br>
                    <h2 class="text-center pb-4">Selamat Datang Ke Sistem Cuti Pekerja Pembersihan</h2>
                    <img src="image/logomyCleave.png" width="500" height="280" alt="Logo">
                    <h5 class="text-center pb-4">Sila <b>"Daftar Masuk"</b> Mengikut Kategori Anda</h5>
                    <div class="container mt-4">
                      <div class="btn-toolbar justify-content-between">
                        <div class="btn-group">
                          <a href="employee/login.php" class="btn btn-primary btn-lg">PEKERJA</a>
                        </div>
                        <div class="btn-group">
                          <a href="admin/dashboard.php" class="btn btn-primary btn-lg">PENYELIA</a>
                        </div>
                      </div>
                    </div>   
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="./resorce/plugins/common/common.min.js"></script>
    <script src="./resorce/js/custom.min.js"></script>
    <script src="./resorce/js/settings.js"></script>
    <script src="./resorce/js/gleek.js"></script>
    <script src="./resorce/js/styleSwitcher.js"></script>
  </body>
</html>
