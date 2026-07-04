<?php
require_once "include/header.php";
require_once "../connection.php";

// Ambil data user dari database berdasarkan session
$session_email = $_SESSION["email_emp"];
$sql = "SELECT * FROM employee WHERE email= '$session_email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $rows = mysqli_fetch_assoc($result);
    $name = $rows["name"] ?? "";
    $email = $rows["email"] ?? "";
    $gender = $rows["gender"] ?? "";
    $phone = $rows["phone"] ?? ""; 
    $guardian_name = $rows["guardian_name"] ?? "";
    $guardian_phone = $rows["guardian_phone"] ?? "";
    $address = $rows["address"] ?? "";
}

// Variabel untuk ralat
$nameErr = $emailErr = $genderErr = "";
$notificationMsg = "";

// Tangani permintaan POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $guardian_name = $_POST["guardian_name"] ?? "";
    $guardian_phone = $_POST["guardian_phone"] ?? "";
    $address = $_POST["address"] ?? "";

    // Validasi input
    if (empty($name)) {
        $nameErr = "<p style='color:red'>* Nama Diperlukan</p>";
    }
    if (empty($email)) {
        $emailErr = "<p style='color:red'>* Email Diperlukan</p>";
    }
    if (empty($gender)) {
        $genderErr = "<p style='color:red'>* Jantina Diperlukan</p>";
    }

    // Periksa perubahan maklumat
    $isChanged = false;
    if ($name != $rows['name'] || $email != $rows['email'] || $gender != $rows['gender'] || $phone != $rows['phone'] || $guardian_name != $rows['guardian_name'] || $guardian_phone != $rows['guardian_phone'] || $address != $rows['address']) {
        $isChanged = true;
    }

    // Update jika ada perubahan dan tiada kesalahan
    if ($isChanged && !empty($name) && !empty($email) && !empty($gender)) {
        $sql = "UPDATE employee SET 
                    name = '$name', 
                    email = '$email', 
                    gender = '$gender', 
                    phone = '$phone',
                    guardian_name = '$guardian_name',
                    guardian_phone = '$guardian_phone',
                    address = '$address' 
                WHERE email = '$session_email'";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            $_SESSION['email_emp'] = $email;
            echo "<script>
                $(document).ready(function(){
                    $('#showModal').modal('show');
                    $('#linkBtn').attr('href', 'profile.php');
                    $('#linkBtn').text('Lihat Profil');
                    $('#addMsg').text('Perubahan Profil Berjaya!!');
                    $('#closeBtn').hide();
                });
            </script>";
        }
    } else {
        // Jika tiada perubahan, beri amaran kecil
        $notificationMsg = "<div class='alert alert-warning' role='alert' style='color:red'>
            Tiada perubahan dilakukan. Sila kemaskini maklumat anda jika perlu.
        </div>";
    }
}
?>

<style>
    .notification-icon {
        color: red;
        font-size: 20px;
        margin-right: 10px;
    }
    .notification-msg {
        display: inline-block;
        margin-top: -5px;
    }
</style>

<div class="login-form-bg h-100">
    <div class="container mt-3 h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-8">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5 shadow">
                            <h3 class="text-center">
                                KEMASKINI MAKLUMAT ANDA 
                                <?php 
                                // Tunjuk notifikasi kecil dengan simbol jika ada tiada perubahan
                                if ($notificationMsg) {
                                    echo "<i class='fa fa-exclamation-circle notification-icon'></i>";
                                }
                                ?>
                            </h3>
                            <!-- Papar notifikasi jika tiada perubahan -->
                            <?php echo $notificationMsg; ?>
                            <form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>">

                                <div class="form-row mt-5">
                                        <!-- Nama -->
                                    <div class="form-group col-md-6">
                                        <label style="color: black;">Nama Penuh :</label>
                                        <input type="text" class="form-control" value="<?php echo $name; ?>" name="name" required oninput="this.value = this.value.toUpperCase()">
                                        <?php echo $nameErr; ?>
                                    </div>
                                        <!-- Nama Waris -->
                                    <div class="form-group col-md-6">
                                        <label style="color: black;">Nama Waris :</label>
                                        <input type="text" class="form-control" value="<?php echo $guardian_name; ?>" name="guardian_name" required oninput="this.value = this.value.toUpperCase()">
                                    </div>
                                </div>

                                <div class="form-row">
                                        <!-- Email -->
                                    <div class="form-group col-md-6">
                                        <label style="color: black;">Email :</label>
                                        <input type="email" class="form-control" value="<?php echo $email; ?>" name="email">
                                        <?php echo $emailErr; ?>
                                    </div>
                                        <!-- No Telefon Waris -->
                                    <div class="form-group col-md-6">
                                        <label style="color: black;">No Telefon Waris :</label>
                                        <input type="text" class="form-control" value="<?php echo $guardian_phone; ?>" name="guardian_phone">
                                    </div>
                                </div>

                                <div class="form-row">
                                        <!-- No Telefon -->
                                    <div class="form-group col-md-6">
                                        <label style="color: black;">No Telefon :</label>
                                        <input type="text" class="form-control" value="<?php echo $phone; ?>" name="phone">
                                    </div>
                                        <!-- Alamat -->
                                    <div class="form-group col-md-6">
                                        <label style="color: black;">Alamat :</label>
                                        <textarea class="form-control" name="address" required oninput="this.value = this.value.toUpperCase()"><?php echo $address; ?></textarea>
                                    </div>
                                </div>

                                <!-- Jantina -->
                                <div class="form-group form-check form-check-inline">
                                    <label class="form-check-label" style="color: black;">Jantina :</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if ($gender == "Lelaki") echo "checked"; ?> value="Lelaki">
                                    <label class="form-check-label" style="color: black;">Lelaki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if ($gender == "Perempuan") echo "checked"; ?> value="Perempuan">
                                    <label class="form-check-label" style="color: black;">Perempuan</label>
                                </div>
                                <?php echo $genderErr; ?>

                                <!-- Tombol -->
                                <div class="btn-toolbar justify-content-between" role="toolbar" aria-label="Toolbar with button groups">
                                    <div class="btn-group">
                                        <input type="submit" value="SIMPAN PERUBAHAN" class="btn btn-primary w-20" name="save_changes">
                                    </div>
                                    <div class="input-group">
                                        <a href="profile.php" class="btn btn-primary w-20">KEMBALI</a>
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
