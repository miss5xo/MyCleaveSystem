<?php
    require_once "include/header.php";
?>

<?php  
    // Fetch employee ID from URL
    $id = $_GET["id"];
    require_once "../connection.php";

    // Fetch current employee data
    $sql = "SELECT * FROM employee WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($rows = mysqli_fetch_assoc($result)) {
            $name = $rows["name"];
            $email = $rows["email"];
            $gender = $rows["gender"];
            $phone = $rows["phone"];
            $guardian_name = $rows["guardian_name"];
            $guardian_phone = $rows["guardian_phone"];
            $address = $rows["address"];
        }
    }

    $nameErr = $emailErr = $genderErr = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validation for each field
        $gender = !empty($_REQUEST["gender"]) ? $_REQUEST["gender"] : $genderErr = "<p style='color:red'>* Jantina wajib dipilih</p>";
        $name = !empty($_REQUEST["name"]) ? $_REQUEST["name"] : $nameErr = "<p style='color:red'>* Nama adalah wajib</p>";
        $email = !empty($_REQUEST["email"]) ? $_REQUEST["email"] : $emailErr = "<p style='color:red'>* Email adalah wajib</p>";
        $guardian_name = $_REQUEST["guardian_name"] ?? "";
        $phone = $_REQUEST["phone"] ?? "";
        $guardian_phone = $_REQUEST["guardian_phone"] ?? "";
        $address = $_REQUEST["address"] ?? "";

        if (!empty($name) && !empty($email) && !empty($gender)) {
            // Check for duplicate email
            $sql_select_query = "SELECT email FROM employee WHERE email = '$email' AND id != $id";
            $r = mysqli_query($conn, $sql_select_query);

            if (mysqli_num_rows($r) > 0) {
                // Email already exists
                $emailErr = "<p style='color:red'>* Email sudah didaftarkan</p>";
            } else {
                // Update employee record without password
                $sql = "UPDATE employee SET 
                    name = '$name', 
                    email = '$email', 
                    gender = '$gender', 
                    guardian_name = '$guardian_name', 
                    phone = '$phone', 
                    guardian_phone = '$guardian_phone', 
                    address = '$address' 
                    WHERE id = $id";

                $result = mysqli_query($conn, $sql);
                if ($result) {
                    echo "<script>
                        $(document).ready(function(){
                            $('#showModal').modal('show');
                            $('#modalHead').hide();
                            $('#linkBtn').attr('href', 'manage-employee.php');
                            $('#linkBtn').text('TERIMA');
                            $('#addMsg').text('MAKLUMAT BERJAYA DIUBAH');
                            // Remove the close button and its text
                            $('#closeBtn').hide(); 
                        });
                     </script>";
                }
            }
        }
    }
?>

<div style=""> 
<div class="login-form-bg h-100">
    <div class="container mt-3 h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-8">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5 shadow">
                            <h3 class="text-center">MENGUBAH MAKLUMAT PEKERJA</h3>
                            <br>
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '?id=' . $id; ?>" onsubmit="return validateForm()">
                                
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Nama Penuh :</label>
                                        <input type="text" class="form-control" value="<?php echo $name; ?>" name="name" required oninput="this.value = this.value.toUpperCase()">
                                        <?php echo $nameErr; ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Nama Waris :</label>
                                        <input type="text" class="form-control" value="<?php echo $guardian_name; ?>" name="guardian_name" required oninput="this.value = this.value.toUpperCase()">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Email :</label>
                                        <input type="email" class="form-control" value="<?php echo $email; ?>" name="email">     
                                        <?php echo $emailErr; ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label style="color: black">No Telefon Waris :</label>
                                        <input type="text" class="form-control" value="<?php echo $guardian_phone; ?>" name="guardian_phone">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label style="color: black">No Telefon :</label>
                                        <input type="text" class="form-control" value="<?php echo $phone; ?>" name="phone">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label style="color: black">Alamat :</label>
                                        <textarea class="form-control" name="address" required oninput="this.value = this.value.toUpperCase()"><?php echo $address; ?></textarea>
                                    </div>
                                </div>

                                <div class="form-group form-check form-check-inline">
                                    <label class="form-check-label" style="color: black">Jantina :</label>
                                    <?php echo $genderErr; ?>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if ($gender == "Male") { echo "checked"; } ?> value="Lelaki" required>
                                    <label class="form-check-label" style="color: black">Lelaki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if ($gender == "Female") { echo "checked"; } ?> value="Perempuan" required>
                                    <label class="form-check-label" style="color: black">Perempuan</label>
                                </div>
                                
                                <div class="btn-toolbar justify-content-between" role="toolbar" aria-label="Toolbar with button groups">
                                        <div class="btn-group">
                                        <input type="submit" value="MENGUBAH MAKLUMAT" class="btn btn-primary btn-block mt-3" name="save_changes" >        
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
</div>

<script>
    // JavaScript to ensure gender is selected
    function validateForm() {
        var gender = document.querySelector('input[name="gender"]:checked');
        if (!gender) {
            alert("Sila pilih jantina.");
            return false;
        }
        return true;
    }
</script>

<?php 
    require_once "include/footer.php";
?>
