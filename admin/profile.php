<?php 

require_once "include/header.php";
?>
 <?php  
    // Database connection
    require_once "../connection.php";

    $sql_command = "SELECT * FROM admin WHERE email = '$_SESSION[email]' ";
    $result = mysqli_query($conn, $sql_command);

    if (mysqli_num_rows($result) > 0) {
       while ($rows = mysqli_fetch_assoc($result)) {
           $name = ucwords($rows["name"]);
           $gender = ucwords($rows["gender"]);
           $dp = $rows["dp"];
       }

       if (empty($gender)) {
           $gender = "Tidak Ditetapkan"; // Translated "Not Defined" to Malay
       } else {
           // Translate gender to Malay
           if (strtolower($gender) === 'male') {
               $gender = "Lelaki"; // Male
           } elseif (strtolower($gender) === 'female') {
               $gender = "Perempuan"; // Female
           }
       }
    }
 ?>

<div class="container">
    <div class="row">
        <div class="col-4">
        </div>
        <div class="col-12 col-lg-6 col-md-6">
            <div class="card shadow" style="width: 22rem;">
                <img src="upload/<?php if (!empty($dp)) { echo $dp; } else { echo "1.jpg"; } ?>" class="rounded img-fluid card-img-top" style="height: 300px" alt="...">
                <div class="card-body">
                    <h2 class="text-center mb-4"><?php echo $name; ?></h2>
                    <p class="card-text" style="color: black">Email : <?php echo $_SESSION["email"]; ?></p>
                    <!--<p class="card-text" style="color: black">Jantina : <?php echo $gender; ?></p> -->
                    <p class="text-center">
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
require_once "include/footer.php";
?>
