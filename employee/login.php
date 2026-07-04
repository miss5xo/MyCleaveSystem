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
        background-image: url("");
        height: 100%; 
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
      }

      label {
        color: #333333; /* Darker color for the label text */
      }

      input[type="text"], input[type="date"] {
        font-weight: normal; /* Keeps input text normal */
        color: #333333; /* Darker color for the input text */
      }

      .form-control {
        font-weight: normal; /* Default font weight for inputs */
        color: #333333; /* Darker text color for input fields */
      }

      .form-group {
        margin-bottom: 1rem; /* Adds spacing between form elements */
      }

       /* Default styles for desktop */
      body {
        font-size: 12px;
      }

      h4 {
        font-size: 1.3rem;
      }

      .btn-lg {
        font-size: 1rem;
        padding: 0.70rem 1.18rem;
      }

      p, label, a {
        font-size: 0.9rem;
      }

         img {
  width: 70%; /* Ensures the image is responsive */
  height: auto;
  display: block; /* Ensures the image behaves like a block element */
  margin-left: auto; /* Automatically adjusts the left margin */
  margin-right: auto; /* Automatically adjusts the right margin */
}

      /* Tablet styles (768px - 1024px) */
      @media (min-width: 768px) and (max-width: 1024px) {
        body {
          font-size: 14px;
        }

        h4 {
          font-size: 1.3rem;
        }

        .btn-lg {
          font-size: 0.9rem;
          padding: 0.65rem 1rem;
        }

        p, label, a {
          font-size: 0.9rem;
        }
      }

      /* Phone styles (less than 768px) */
      @media (max-width: 767px) {
        body {
          font-size: 12px;
        }

        h4 {
          font-size: 1.1rem;
        }

        .btn-lg {
          font-size: 0.8rem;
          padding: 0.5rem 0.75rem;
        }

        p, label, a {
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
    <?php 
    // PHP code for login handling
    $email_err = $pass_err = $login_Err = "";
    $email = $pass = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      if (empty($_REQUEST["email"])) {
        $email_err = "<p style='color:red'> * Email Tidak Boleh Kosong</p>";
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
        $sql_query = "SELECT * FROM employee WHERE email='$email' && password = '$pass'";
        $result = mysqli_query($conn, $sql_query);

        if (mysqli_num_rows($result) > 0) {
          while ($rows = mysqli_fetch_assoc($result)) {
            session_start();
            session_unset();
            $_SESSION['user_name'] = $rows['name'];
            $_SESSION["email_emp"] = $rows["email"];
            header("Location: dashboard.php?login-sucess");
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
 
    <div class="bg">
      <div class="login-form-bg h-100">
        <div class="container h-100">
          <div class="row justify-content-center h-100">
            <div class="col-xl-6">
              <div class="form-input-content">
                <div class="card login-form mb-0">
                  <div class="card-body pt-5 shadow">
                    <img src="../image/logomyCleave.png" alt="Logo myCleave">
                    <h4 class="text-center">HELLO!! PEKERJA</h4>
                    <div class="text-center my-2"> <?php echo $login_Err; ?> </div>
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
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
                      <p><a href="forgot-password.php" class="text-primary">Lupa Kata Laluan?</a></p>
                      <div class="form-group">
                        <input type="submit" value="LOG MASUK" class="btn btn-primary btn-lg w-100" name="signin">
                      </div>
                      <p class="login-form__footer">Tiada Akaun? <a href="../employee/register.php" class="text-primary">Daftar Masuk Pekerja</a> atau <a href="../index.php" class="text-primary"> Kembali Semula</a></p>
                    </form>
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
  </body>
</html>
