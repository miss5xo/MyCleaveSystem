<?php 
require_once "include/header.php";
require_once "../connection.php";

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["email_emp"])) {
    $email = $_SESSION["email_emp"];

    // Query to select employee data
    $sql_command = "SELECT * FROM employee WHERE email = '$email'";
    $result = mysqli_query($conn, $sql_command);

    if (mysqli_num_rows($result) > 0) {
        while ($rows = mysqli_fetch_assoc($result)) {
            $name = ucwords($rows["name"]);
            $gender = ucwords($rows["gender"]);
            $dp = $rows["dp"];
        }

        // If gender is empty, assign "Not Defined"
        if (empty($gender)) {
            $gender = "Not Defined";
        } else {
            // Translate gender to Malay
            if (strtolower($gender) == "female") {
                $gender = "Perempuan";
            } elseif (strtolower($gender) == "male") {
                $gender = "Lelaki";
            }
        }
        ?>

        <div class="container">
            <div class="row mt-3">
                <div class="col-4"></div>
                <div class="col-12 col-lg-6 col-md-6">
                    <div class="card shadow" style="width: 22rem;">
                        <img src="upload/<?php echo !empty($dp) ? $dp : '1.jpg'; ?>" 
                             class="rounded img-fluid card-img-top" style="height: 300px" alt="Profile Picture">
                        <div class="card-body">
                            <h2 class="text-center mb-4" style="color: #333333;"><?php echo $name; ?></h2>
                            <p class="card-text" style="color: #333333;">Email : <?php echo $email; ?></p>
                            <p class="card-text" style="color: #333333;">Jantina : <?php echo $gender; ?></p>
                            <p class="text-center">
                                <!-- Ubah Maklumat button -->
                                <a href="edit-profile.php" class="mt-2 btn btn-outline-primary">Kemaskini Maklumat</a>
                                <a href="change-password.php" class="mt-2 btn btn-outline-primary">Kata Laluan</a>
                                <a href="profile-photo.php" class="mt-2 btn btn-outline-primary">Gambar Profil</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
    } else {
        echo "<p class='text-center'>Tiada maklumat pengguna ditemui.</p>";
    }
} else {
    echo "<p class='text-center'>Sila log masuk untuk melihat maklumat ini.</p>";
}

require_once "include/footer.php";
?>
