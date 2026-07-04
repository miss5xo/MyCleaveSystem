<?php 
require_once "include/header.php"; 
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.slim.min.js"></script>

<?php 
// Initialize variables for messages
$upload_message = "";

// Check if the form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $filename = $_FILES["fileToUpload"]['name'];
    $temp_loc = $_FILES["fileToUpload"]["tmp_name"];

    $temp_ex = explode(".", $filename);
    $extension = strtolower(end($temp_ex));
    $allowed_types = array("png", "jpg", "jpeg", "gif", "pdf"); // Allowed file types

    if(in_array($extension, $allowed_types)) {
        // Generate a unique file name and set the target location
        $new_file_name = uniqid("", true) . "." . $extension;
        $location = "uploads/" . $new_file_name;

        // Check if uploads directory exists, if not, create it
        if (!is_dir("uploads")) {
            mkdir("uploads", 0755, true);
        }

        // Move the uploaded file to the target location
        if(move_uploaded_file($temp_loc, $location)) {
            // Optionally, save the file name to the database here

            // Display success message using Bootstrap modal
            $upload_message = "The file " . htmlspecialchars($new_file_name) . " has been uploaded.";
            echo "<script>
            $(document).ready(function() {
                $('#showModal').modal('show');
                $('#addMsg').text('Fail berjaya dimuat naik!');
                $('#linkBtn').attr('href', 'view-leave.php');
                $('#linkBtn').text('Lihat Fail');
                $('#closeBtn').text('Muat Naik Semula');
            });
            </script>";
        } else {
            $upload_message = "Sorry, there was an error uploading your file.";
        }
    } else {
        // Display error message using Bootstrap modal
        echo "<script>
        $(document).ready(function() {
            $('#showModal').modal('show');
            $('#addMsg').text('Hanya JPG, PNG, GIF, dan PDF fail dibenarkan!');
            $('#linkBtn').hide();
            $('#closeBtn').text('OK, Teruskan');
        });
        </script>";
    }
}
?>

<div style="margin-top:100px"> 
<div class="login-form-bg h-100">
    <div class="container mt-5 h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-6">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5 shadow">                       
                            <h4 class="text-center">Muat Naik Fail</h4>
                            <form method="POST" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                <div class="form-group">
                                    <label>Pilih Fail: </label>
                                    <input type="file" name="fileToUpload" class="form-control" required>
                                </div>

                                <div class="btn-toolbar justify-content-between" role="toolbar" aria-label="Toolbar with button groups">
                                    <div class="btn-group">
                                        <input type="submit" value="Muat Naik Fail" class="btn btn-primary w-20" name="upload_file">        
                                    </div>
                                    <div class="input-group">
                                        <a href="view-leave.php" class="btn btn-primary w-20">Tutup</a>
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

<!-- Bootstrap Modal for messages -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Status Muat Naik</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="addMsg"></p>
            </div>
            <div class="modal-footer">
                <a href="" id="linkBtn" class="btn btn-primary">Lihat Fail</a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="closeBtn">Tutup</button>
            </div>
        </div>
    </div>
</div>


<?php
require_once "include/footer.php";
?>
