<?php 
    require_once "include/header.php";
?>

<?php  
    $nameErr = $emailErr = $passErr =  "";
    $name = $email = $dob = $gender = $pass = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Check if gender is set
        if (empty($_REQUEST["gender"])) {
            $gender = "";
        } else {
            $gender = $_REQUEST["gender"];
        }

        // Validate name
        if (empty($_REQUEST["name"])) {
            $nameErr = "<p style='color:red'> * Nama Diperlukan</p>";
        } else {
            $name = $_REQUEST["name"];
        }

        // Validate email
        if (empty($_REQUEST["email"])) {
            $emailErr = "<p style='color:red'> * Email Diperlukan</p>";
        } else {
            $email = $_REQUEST["email"];
        }

        // Validate password
        if (empty($_REQUEST["pass"])) {
            $passErr = "<p style='color:red'> * Kata Laluan Diperlukan</p>";
        } else {
            $pass = $_REQUEST["pass"];
        }

        // If all fields are filled, process the form
        if (!empty($name) && !empty($email) && !empty($pass)) {
            require_once "../connection.php";

            $sql_select_query = "SELECT email FROM admin WHERE email = '$email'";
            $r = mysqli_query($conn, $sql_select_query);

            if (mysqli_num_rows($r) > 0) {
                $emailErr = "<p style='color:red'> * Email Sudah Terdaftar</p>";
            } else {
                $sql = "INSERT INTO admin(name, email, password, gender) VALUES('$name', '$email', '$pass', '$gender')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $name = $email = $gender = $pass = "";
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js'></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berjaya!',
                                text: 'Penyelia Berjaya Ditambah!',
                                confirmButtonText: 'Lihat Penyelia'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'manage-admin.php';
                                }
                            });
                        });
                    </script>";
                } else {
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js'></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Ralat!',
                                text: 'Terdapat masalah menambah penyelia.',
                                confirmButtonText: 'Cuba Lagi'
                            });
                        });
                    </script>";
                }
            }
        }
    }
?>

<div class="login-form-bg h-100"> 
    <div class="container mt-5 h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-6">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5 shadow">                       
                            <h4 class="text-center">TAMBAH PENYELIA BARU</h4>
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                <div class="form-group">
                                    <label style="color: black">Nama Penuh :</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($name); ?>" name="name">
                                    <?php echo $nameErr; ?>
                                </div>
                                <div class="form-group">
                                    <label style="color: black">Email :</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" name="email">     
                                    <?php echo $emailErr; ?>
                                </div>
                                <div class="form-group">
                                    <label style="color: black">Kata Laluan :</label>
                                    <input type="password" class="form-control" value="<?php echo htmlspecialchars($pass); ?>" name="pass"> 
                                    <?php echo $passErr; ?>           
                                </div>
                                <div class="form-group form-check form-check-inline">
                                    <label class="form-check-label" style="color: black">Jantina :</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if ($gender == "Male") echo "checked"; ?> value="Male">
                                    <label class="form-check-label" style="color: black">Lelaki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if ($gender == "Female") echo "checked"; ?> value="Female">
                                    <label class="form-check-label" style="color: black">Perempuan</label>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">TAMBAH</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
    require_once "include/footer.php";
?>

<!-- Include SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
