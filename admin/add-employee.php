<?php 
require_once "include/header.php";
?>

<?php  
$nameErr = $emailErr = $passErr = $phoneErr = $guardianNameErr = $guardianPhoneErr = $addressErr = $genderErr = "";
$name = $email = $gender = $phone = $guardianName = $guardianPhone = $address = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle form inputs
    $gender = isset($_REQUEST["gender"]) ? $_REQUEST["gender"] : "";
    $phone = isset($_REQUEST["phone"]) ? $_REQUEST["phone"] : "";
    $guardianName = isset($_REQUEST["guardian_name"]) ? $_REQUEST["guardian_name"] : "";
    $guardianPhone = isset($_REQUEST["guardian_phone"]) ? $_REQUEST["guardian_phone"] : "";
    $address = isset($_REQUEST["address"]) ? $_REQUEST["address"] : "";

    // Validation
    if (empty($_REQUEST["name"])) {
        $nameErr = "<p style='color:red'> * Nama Diperlukan</p>";
    } else {
        $name = $_REQUEST["name"];
    }

    if (empty($_REQUEST["email"])) {
        $emailErr = "<p style='color:red'> * Email Diperlukan</p>";
    } else {
        $email = $_REQUEST["email"];
    }

    if (empty($_REQUEST["pass"])) {
        $passErr = "<p style='color:red'> * Kata Laluan Diperlukan</p>";
    } else {
        $pass = $_REQUEST["pass"];
    }

    // New validations
    if (empty($phone)) {
        $phoneErr = "<p style='color:red'> * No Telefon Diperlukan</p>";
    }
    
    if (empty($guardianName)) {
        $guardianNameErr = "<p style='color:red'> * Nama Pewaris Diperlukan</p>";
    }

    if (empty($guardianPhone)) {
        $guardianPhoneErr = "<p style='color:red'> * No Telefon Pewaris Diperlukan</p>";
    }

    if (empty($address)) {
        $addressErr = "<p style='color:red'> * Alamat Diperlukan</p>";
    }

    // Check if gender is selected
    if (empty($gender)) {
        $genderErr = "<p style='color:red'> * Jantina Diperlukan</p>";
    }

    if (!empty($name) && !empty($email) && !empty($pass) && !empty($phone) && !empty($guardianName) && !empty($guardianPhone) && !empty($address) && !empty($gender)) {
        require_once "../connection.php";

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Check for existing email
        $sql_select_query = "SELECT email FROM employee WHERE email = '$email'";
        $r = mysqli_query($conn, $sql_select_query);

        if (mysqli_num_rows($r) > 0) {
            $emailErr = "<p style='color:red'> * Email Sudah Terdaftar</p>";
        } else {
            // Insert new employee record
            $sql = "INSERT INTO employee(name, email, password, gender, phone, guardian_name, guardian_phone, address) 
                    VALUES('$name', '$email', '$pass', '$gender', '$phone', '$guardianName', '$guardianPhone', '$address')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                // Clear input fields
                $name = $email = $gender = $phone = $guardianName = $guardianPhone = $address = $pass = "";

                echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berjaya!',
                        text: 'Pekerja Baharu Berjaya Ditambah!',
                        confirmButtonText: 'Lihat Data Pekerja'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'manage-employee.php';
                        }
                    });
                });
                </script>";
            } else {
                echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ralat!',
                        text: 'Terdapat Masalah Menambah Pekerja.',
                        confirmButtonText: 'Cuba Sekali Lagi'
                    });
                });
                </script>";
            }
        }
    }
}
?>
<style>
    /* Responsive font size for tablet */
@media (min-width: 768px) and (max-width: 1024px) {
    label {
        font-size: 16px; /* Adjust font size for tablet */
    }
    input, textarea, button {
        font-size: 14px; /* Adjust font size for input and buttons on tablet */
    }
    .form-check-label {
        font-size: 16px; /* Adjust gender label font size */
    }
}

/* Responsive font size for desktop */
@media (min-width: 1025px) {
    label {
        font-size: 14px; /* Adjust font size for desktop */
    }
    input, textarea, button {
        font-size: 14px; /* Adjust font size for input and buttons on desktop */
    }
    .form-check-label {
        font-size: 14px; /* Adjust gender label font size */
    }
}
</style>
<br><br>
<div class="login-form-bg h-100"> 
    <div class="container h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-8">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-4 shadow">                       
                            <h3 class="text-center">DAFTAR PEKERJA BAHARU</h3>
                            <br>
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Nama Penuh :</label>
                                        <input type="text" class="form-control" name="name" required oninput="this.value = this.value.toUpperCase()" value="<?php echo $name; ?>">
                                        <?php echo $nameErr; ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Nama Waris :</label>
                                        <input type="text" class="form-control" name="guardian_name" required oninput="this.value = this.value.toUpperCase()" value="<?php echo $guardianName; ?>">
                                        <?php echo $guardianNameErr; ?>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Email :</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>">     
                                        <?php echo $emailErr; ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label style="color: black">No Telefon Waris :</label>
                                        <input type="text" class="form-control" name="guardian_phone" required oninput="this.value = this.value.toUpperCase()" value="<?php echo $guardianPhone; ?>">
                                        <?php echo $guardianPhoneErr; ?>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label style="color: black">No Telefon :</label>
                                        <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>">
                                        <?php echo $phoneErr; ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Kata Laluan :</label>
                                        <input type="password" class="form-control" name="pass" value="<?php echo isset($pass) ? $pass : ''; ?>"> 
                                        <?php echo $passErr; ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label style="color: black">Alamat :</label>
                                    <textarea class="form-control" name="address" required oninput="this.value = this.value.toUpperCase()"><?php echo $address; ?></textarea>
                                    <?php echo $addressErr; ?>
                                </div>

                                <div class="form-group form-check form-check-inline">
                                    <label class="form-check-label" style="color: black">Jantina :</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if($gender == "Male" ){ echo "checked"; } ?>  value="Lelaki">
                                    <label class="form-check-label" style="color: black">Lelaki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if($gender == "Female" ){ echo "checked"; } ?>  value="Perempuan">
                                    <label class="form-check-label" style="color: black">Perempuan</label>
                                </div>

                                <!-- Display error for gender if not selected -->
                                <?php echo $genderErr; ?>

                                <br>

                                <div class="btn-toolbar justify-content-between" role="toolbar" aria-label="Toolbar with button groups">
                                        <div class="btn-group">
                                        <input type="submit" value="DAFTAR PEKERJA" class="btn btn-primary btn-block mt-3" name="save_changes" >        
                                        </div>
                                        <div class="input-group">
                                                <a href="manage-employee.php" class="btn btn-primary btn-block mt-3">KEMBALI</a>
                                        </div>
                                </div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
