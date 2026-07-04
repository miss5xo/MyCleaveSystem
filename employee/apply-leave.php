<?php
require_once "include/header.php";

$reasonErr = $startdateErr = $lastdateErr = "";
$reason = $startdate = $lastdate = "";
$showAlert = false;

// Step 1: Fetch existing leave dates from the database
$existing_leave_dates = [];
require_once "../connection.php";

$leave_query = "SELECT start_date, last_date FROM emp_leave WHERE email = '$_SESSION[email_emp]'";
$result = mysqli_query($conn, $leave_query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $start = new DateTime($row['start_date']);
        $end = new DateTime($row['last_date']);

        // Collect each date within the leave range
        for ($date = $start; $date <= $end; $date->modify('+1 day')) {
            $existing_leave_dates[] = $date->format('Y-m-d');
        }
    }
}

// Continue with your existing code
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_REQUEST["reason"])) {
        $reasonErr = "<p style='color:red'>* Alasan Diperlukan</p>";    
    } else {
        $reason = $_REQUEST["reason"];
    }

    if (empty($_REQUEST["startDate"])) {
        $startdateErr = "<p style='color:red'>* Tarikh Mula Cuti Diperlukan</p>";    
    } else {
        $startdate = $_REQUEST["startDate"];
    }

    if (empty($_REQUEST["lastDate"])) {
        $lastdateErr = "<p style='color:red'>* Tarikh Tamat Cuti Diperlukan</p>";    
    } else {
        $lastdate = $_REQUEST["lastDate"];
    }

    if (!empty($reason) && !empty($startdate) && !empty($lastdate)) {
        $sql = "INSERT INTO emp_leave(reason, start_date, last_date, email, status) VALUES ('$reason', '$startdate', '$lastdate', '$_SESSION[email_emp]', 'pending')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $showAlert = true;
        }
    }
}
?>

<style>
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
</style>

<div class="login-form-bg h-100">
    <div class="container h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-6 pt-5">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5 shadow">
                            <h3 class="text-center">PERMOHONAN CUTI</h3>
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                <div class="form-group mt-4">
                                    <label>Tarikh Mula Cuti :</label>
                                    <input type="date" class="form-control" value="<?php echo $startdate; ?>" name="startDate" id="startDate" min="<?php echo date('Y-m-d'); ?>">
                                    <?php echo $startdateErr; ?>
                                </div>
                                <div class="form-group">
                                    <label>Tarikh Tamat Cuti :</label>
                                    <input type="date" class="form-control" value="<?php echo $lastdate; ?>" name="lastDate" id="lastDate" min="<?php echo date('Y-m-d'); ?>">
                                    <?php echo $lastdateErr; ?>
                                </div>
                                <div class="form-group">
                                    <label>Alasan Cuti :</label>
                                    <input type="text" class="form-control" value="<?php echo $reason; ?>" name="reason" rows="3" required oninput="this.value = this.value.toUpperCase()">  
                                    <?php echo $reasonErr; ?>           
                                </div>
                                <div class="form-group">
                                    <input type="submit" value="HANTAR PERMOHONAN" class="btn btn-primary btn-lg w-100" name="signin">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Pass PHP array of existing leave dates to JavaScript
const existingLeaveDates = <?php echo json_encode($existing_leave_dates); ?>;

document.addEventListener('DOMContentLoaded', function () {
    var startDateInput = document.getElementById('startDate');
    var lastDateInput = document.getElementById('lastDate');

    startDateInput.addEventListener('change', function () {
        lastDateInput.min = startDateInput.value; // Set the minimum date for end date based on start date
    });

    // Disable already requested dates with toast notifications
    startDateInput.addEventListener('input', function() {
        if (existingLeaveDates.includes(startDateInput.value)) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'Tarikh ini sudah dimohon, sila pilih tarikh lain.',
                showConfirmButton: false,
                timer: 3000
            });
            startDateInput.value = '';
        }
    });

    lastDateInput.addEventListener('input', function() {
        if (existingLeaveDates.includes(lastDateInput.value)) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'Tarikh ini sudah dimohon, sila pilih tarikh lain.',
                showConfirmButton: false,
                timer: 3000
            });
            lastDateInput.value = '';
        }
    });
});
</script>

<?php if ($showAlert): ?>
<script>
    Swal.fire({
        title: 'Permohonan Berjaya!',
        text: "Anda Mahu Semak Status Cuti?",
        icon: 'success',
        confirmButtonText: 'Semak Status Cuti'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'leave-status.php';
        }
    });
</script>
<?php endif; ?>

<?php 
require_once "include/footer.php";
?>