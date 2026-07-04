<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
    <link href="../resorce/css/style.css" rel="stylesheet">

    <title>myCleave Sistem</title>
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

      label {
        color: #333333; /* Warna label */
      }

      .form-control {
        font-weight: normal;
        color: #333333; /* Warna teks input */
      }

      .form-group {
        margin-bottom: 1rem; /* Jarak antara elemen */
      }

      .btn {
        font-size: 1rem; /* Saiz teks butang asas */
      }

      h4 {
        font-size: 1.8rem;
      }

      /* Responsif untuk telefon bimbit */
      @media (max-width: 576px) {
    

        img {
          width: 100%; /* Logo memenuhi lebar */
          height: auto;
        }

        .btn {
          font-size: 0.9rem;
          padding: 0.7rem;
        }

        h4 {
          font-size: 1.2rem;
        }
        
      }

      /* Responsif untuk tablet */
      @media (min-width: 577px) and (max-width: 768px) {
       
        img {
          width: 80%;
          height: auto;
        }

        .btn {
          font-size: 1rem;
          padding: 0.8rem;
        }

        h4 {
          font-size: 1.5rem;
        }
      }

      /* Responsif untuk desktop */
      @media (min-width: 769px) {
     

        img {
          width: 70%;
          height: auto;
        }

        .btn {
          font-size: 1rem;
          padding: 0.8rem;
        }

        h4 {
          font-size: 1.2rem;
        }
      }
    </style>
  </head>
  <body>

    <!-- PHP Script -->
    <?php 
      $email_err = $pass_err = $login_Err = "";
      $email = $pass = "";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_REQUEST["email"])) {
          $email_err = " <p style='color:red'> * Email Tidak Boleh Kosong</p>";
        } else {
          $email = $_REQUEST["email"];
        }

        if (empty($_REQUEST["password"])) {
          $pass_err = "<p style='color:red'> * Kata Laluan Tidak Boleh Kosong</p>";
        } else {
          $pass = $_REQUEST["password"];
        }

        if (!empty($email) && !empty($pass)) {
          require_once "../connection.php";

          $sql_query = "SELECT * FROM admin WHERE email='$email' && password = '$pass'";
          $result = mysqli_query($conn, $sql_query);

          if (mysqli_num_rows($result) > 0) {
            while ($rows = mysqli_fetch_assoc($result)) {
              session_start();
              session_unset();
              $_SESSION["email"] = $rows["email"];
              header("Location: dashboard.php?login-success");
            }
          } else {
            $login_Err = "<div class='alert alert-warning alert-dismissible fade show'>
              <strong>Email / Kata Laluan Tidak Sah</strong>
              <button type='button' class='close' data-dismiss='alert'>
                <span aria-hidden='true'>&times;</span>
              </button>
            </div>";
          }
        }
      }
    ?>
    <!-- PHP Script End -->

    <div class="bg">
      <div class="login-form-bg h-100">
        <div class="container h-100">
          <div class="row justify-content-center h-100">
            <div class="col-xl-6">
              <div class="form-input-content">
                <div class="card login-form mb-0">
                  <div class="card-body pt-5 shadow">
                    <img src="../image/logomyCleave.png" alt="Logo myCleave" class="d-block mx-auto">
                    <h4 class="text-center">HELLO!! PENYELIA</h4>
                    <div class="text-center my-2"> <?php echo $login_Err; ?> </div>

                    <form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                      <div class="form-group">
                        <label>Email :</label>
                        <input type="email" class="form-control" value="<?php echo $email; ?>" name="email"> 
                        <?php echo $email_err; ?>            
                      </div>

                      <div class="form-group">
                        <label>Kata Laluan :</label>
                        <input type="password" class="form-control" name="password">
                        <?php echo $pass_err; ?>            
                      </div>

                      <div class="form-group">
                        <input type="submit" value="LOG MASUK" class="btn btn-primary btn-lg w-100" name="signin">
                      </div>
                      <p><a href="../index.php" class="text-primary"> Kembali Semula</a></p>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-Piv4xVNRyMGpqkS2by6br4gNJ7DXjqk09RmUpJ8jgGtD7zP9yug3goQfGII0yAns" crossorigin="anonymous"></script>
    <script src="./resorce/plugins/common/common.min.js"></script>
    <script src="./resorce/js/custom.min.js"></script>
    <script src="./resorce/js/settings.js"></script>
    <script src="./resorce/js/gleek.js"></script>
    <script src="./resorce/js/styleSwitcher.js"></script>
  </body>
</html>
