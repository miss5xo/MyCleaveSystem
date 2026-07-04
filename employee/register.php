<?php  
    // Error messages for validation
    $nameErr = $emailErr = $passErr = $phoneErr = "";
    $name = $email = $gender = $pass = $phone = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Handle form fields
        if (empty($_POST["gender"])) {
            $gender = "";
        } else {
            $gender = $_POST["gender"];
        }

        if (empty($_POST["name"])) {
            $nameErr = "<p style='color:red'> * Nama Diperlukan</p>";
        } else {
            $name = $_POST["name"];
        }

        if (empty($_POST["email"])) {
            $emailErr = "<p style='color:red'> * Email Diperlukan</p>";
        } else {
            $email = $_POST["email"];
        }

        if (empty($_POST["password"])) {
            $passErr = "<p style='color:red'> * Kata Laluan Diperlukan</p>";
        } else {
            $pass = $_POST["password"];
        }
        
        if (empty($_POST["phone"])) {
            $phoneErr = "<p style='color:red'> * No Telefon Diperlukan</p>";
        } else {
            $phone = $_POST["phone"];
        }

        // Insert into the database if no errors
        if (!empty($name) && !empty($email) && !empty($pass) && !empty($phone)) {
            require_once "../connection.php";

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Check if email already exists
            $sql_select_query = "SELECT email FROM employee WHERE email = '$email'";
            $r = mysqli_query($conn, $sql_select_query);

            if (mysqli_num_rows($r) > 0) {
                $emailErr = "<p style='color:red'> * Email Sudah Terdaftar</p>";
            } else {
                // Prepare insert statement with correct column names
                $sql = "INSERT INTO employee(name, email, password, gender, phone) 
                        VALUES('$name', '$email', '$pass', '$gender', '$phone')";
                $result = mysqli_query($conn, $sql);

                if ($result) {
                    // Reset the form values
                    $name = $email = $gender = $pass = $phone = "";
                    // Redirect to login page
                    header("Location: ../employee/login.php");
                    exit();
                } else {
                    die("Error: " . mysqli_error($conn));
                }
            }
        }
    }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="resorce/css/style.css" rel="stylesheet">
    <title>myCleave System - Register</title>
    <style>
        body, html { height: 100%; margin: 0; }
        .bg { height: 100%; background-position: center; background-repeat: no-repeat; background-size: cover; }
    </style>
  </head>
  <body>

  <div class="bg border">
    <div class="login-form-bg h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-xl-6">
                    <div class="form-input-content">
                        <div class="card login-form mt-5">
                            <div class="card-body shadow">
                                <h2 class="text-center pb-4">DAFTAR MASUK</h2>
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                                    <div class="form-group mb-3">
                                        <label>Nama Penuh :</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $name; ?>" placeholder="Masukkan Nama Penuh" required oninput="this.value = this.value.toUpperCase()">
                                        <?php echo $nameErr; ?>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Email :</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>" placeholder="Masukkan Email" required>
                                        <?php echo $emailErr; ?>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label>Kata Laluan :</label>
                                        <input type="password" class="form-control" name="password" placeholder="Masukkan Password" required>
                                        <?php echo $passErr; ?>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label>No Telefon :</label>
                                        <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>" placeholder="Masukkan No Telefon" required>
                                        <?php echo $phoneErr; ?>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Jantina :</label>
                                        <input type="radio" name="gender" value="Lelaki" <?php if ($gender == "Lelaki") echo "checked"; ?>> Lelaki
                                        <input type="radio" name="gender" value="Perempuan" <?php if ($gender == "Perempuan") echo "checked"; ?>> Perempuan
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-block">DAFTAR MASUK</button>
                                    <a href="../employee/login.php" class="btn btn-primary btn-block">KEMBALI</a>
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
