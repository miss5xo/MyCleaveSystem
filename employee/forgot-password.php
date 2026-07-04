<?php
// Error handling and input validation
$emailErr = $newPassErr = $confirmPassErr = $successMsg = "";
$email = $newPass = $confirmPass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate Email
    if (empty($_POST["email"])) {
        $emailErr = "<p style='color:red'> * Email Diperlukan</p>";
    } else {
        $email = $_POST["email"];
    }

    // Validate New Password
    if (empty($_POST["newPassword"])) {
        $newPassErr = "<p style='color:red'> * Kata Laluan Baru Diperlukan</p>";
    } else {
        $newPass = $_POST["newPassword"];
    }

    // Validate Confirm Password
    if (empty($_POST["confirmPassword"])) {
        $confirmPassErr = "<p style='color:red'> * Sahkan Kata Laluan Baru Diperlukan</p>";
    } else {
        $confirmPass = $_POST["confirmPassword"];
    }

    // If all fields are filled and passwords match
    if (!empty($email) && !empty($newPass) && !empty($confirmPass)) {
        if ($newPass !== $confirmPass) {
            $confirmPassErr = "<p style='color:red'>Kata laluan baru dan pengesahan tidak sepadan.</p>";
        } else {
            // Connect to the database
            require_once "../connection.php";

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Check if email exists in the database
            $sql_select_query = "SELECT * FROM employee WHERE email = '$email'";
            $result = mysqli_query($conn, $sql_select_query);

            if (mysqli_num_rows($result) > 0) {
                // Hash the new password before updating
                $hashedNewPass = password_hash($newPass, PASSWORD_DEFAULT);

                // Update the password in the database
                $sql_update_query = "UPDATE employee SET password = '$newPass' WHERE email = '$email'";

                if (mysqli_query($conn, $sql_update_query)) {
                    $successMsg = "<p style='color:green'>Kata laluan berjaya dikemas kini.</p>";
                    $email = $newPass = $confirmPass = ""; // Clear form fields
                } else {
                    $successMsg = "<p style='color:red'>Ralat semasa mengemas kini kata laluan.</p>";
                }
            } else {
                $emailErr = "<p style='color:red'>Email tidak dijumpai dalam sistem.</p>";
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
    <title>myCleave System - Forgot Password</title>
  </head>
  <body>

  <div class="bg">
    <div class="login-form-bg h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-xl-6">
                    <div class="form-input-content">
                        <div class="card login-form mt-5">
                            <div class="card-body shadow">
                                <h2 class="text-center pb-4">LUPA KATA LALUAN?</h2>

                                <?php
                                if ($successMsg) {
                                    echo $successMsg;
                                }
                                ?>
                                
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                                    <!-- Email -->
                                    <div class="form-group mb-3">
                                        <label>Email :</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>" placeholder="Masukkan Email" required>
                                        <?php echo $emailErr; ?>
                                    </div>

                                    <!-- New Password -->
                                    <div class="form-group mb-3">
                                        <label>Kata Laluan Baru :</label>
                                        <input type="password" class="form-control" name="newPassword" placeholder="Masukkan Kata Laluan Baru" required>
                                        <?php echo $newPassErr; ?>
                                    </div>

                                    <!-- Confirm New Password -->
                                    <div class="form-group mb-3">
                                        <label>Sahkan Kata Laluan Baru :</label>
                                        <input type="password" class="form-control" name="confirmPassword" placeholder="Sahkan Kata Laluan Baru" required>
                                        <?php echo $confirmPassErr; ?>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit" class="btn btn-primary btn-block">SUBMIT</button>
                                    <a href="../employee/login.php" class="btn btn-primary btn-block ">KEMBALI</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>

    <!-- Optional JavaScript -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>
