<?php 
require_once "include/header.php";

// Database connection
require_once "../connection.php";

// Fetch user's name from the session (assuming it's stored during login)
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';

// Fetch leave data (same as your original code)
$reasonErr = $startdateErr = $lastdateErr = "";
$reason = $startdate = $lastdate = "";
$showAlert = false;
$i = 1;

// Applied leaves status
$total_diterima = $total_belum_selesai = $total_dibatalkan = $total_dimohon = 0;
$leave = "SELECT * FROM emp_leave WHERE email = '$_SESSION[email_emp]' ";
$result = mysqli_query($conn , $leave);

if( mysqli_num_rows($result) > 0 ){
    $total_dimohon = mysqli_num_rows($result);

    while( $leave_info = mysqli_fetch_assoc($result) ){
        $status = $leave_info["status"];

        if( $status == "pending" ){
            $total_belum_selesai += 1;
        } elseif( $status == "Accepted" ){
            $total_diterima += 1;
        } elseif( $status == "Canceled"){
            $total_dibatalkan += 1;
        }
    }
}

// Leave status
$currentDay = date( 'Y-m-d', strtotime("today") );

// Status for the last leave (if any)
$status_cuti_terakhir = "Tiada Cuti Dimohon";
$status_cuti_akan_datang = "";

// Last leave status
$check_leave = "SELECT * FROM emp_leave WHERE email = '$_SESSION[email_emp]' ";
$s = mysqli_query($conn , $check_leave);
if( mysqli_num_rows($s) > 0 ){
    while( $info = mysqli_fetch_assoc($s) ){
        $status_cuti_terakhir = $info["status"];
    }
}

// Next leave date (Accepted and after today)
$check_ = "SELECT * FROM emp_leave WHERE email = '$_SESSION[email_emp]' AND start_date > '$currentDay' AND status = 'Accepted' ORDER BY start_date ASC LIMIT 1";
$e = mysqli_query($conn , $check_); 
if( mysqli_num_rows($e) > 0 ){
    $info = mysqli_fetch_assoc($e);
    $status_cuti_akan_datang = date('jS F', strtotime($info["start_date"]));
}

// Translate status to Malay
function translateStatus($status) {
    switch($status) {
        case "Accepted":
            return "Terima";
        case "pending":
            return "Belum Diproses";
        case "Canceled":
            return "Batal";
        default:
            return $status;
    }
}

// Total employees
$select_emp = "SELECT * FROM employee";
$total_emp = mysqli_query($conn , $select_emp);
?>

<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/locales/ms.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.10.1/main.min.js'></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<div class="row mt-5 justify-content-center">
    <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        <div class="card shadow" style="width: 18rem;">
            <ul class="list-group list-group-flush">
                <li class="list-group-item text-center" style="color: black;"><h4><b>STATUS CUTI</b></h4></li>
                <li class="list-group-item" style="color: black;">Cuti Akan Datang : <?php echo $status_cuti_akan_datang ? $status_cuti_akan_datang : 'Tiada Cuti '; ?></li>
                <li class="list-group-item" style="color: black;">Status Cuti Terakhir : <?php echo translateStatus($status_cuti_terakhir); ?></li>
            </ul>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        <div class="card shadow" style="width: 18rem;">
            <ul class="list-group list-group-flush">
                <li class="list-group-item text-center" style="color: black;"><h4><b>CUTI YANG DIMOHON</b></h4></li>
                <li class="list-group-item" style="color: black;">Bilangan Cuti Terima : <?php echo $total_diterima; ?></li>
                <li class="list-group-item" style="color: black;">Bilangan Cuti Batal : <?php echo $total_dibatalkan; ?></li>
                <li class="list-group-item" style="color: black;">Bilangan Cuti Belum Diproses : <?php echo $total_belum_selesai; ?></li>
                <li class="list-group-item" style="color: black;">Bilangan Cuti Dimohon : <?php echo $total_dimohon; ?></li>
            </ul>
        </div>
    </div>
</div>

<div class="container">
    <div class="row mt-5 justify-content-center">
        <h5 class="text-center" style="color: black;">* Peringatan permohonan hendaklah dibuat <b style="color: red;">SEMINGGU</b> awal sebelum tarikh yang ingin dimohon</h5>
        <div class="col-8">
            <div id='calendar' style="background-color: white; padding: 20px; border-radius: 8px;"></div>
        </div>
    </div>
</div>

<style>
    .container {
    display: flex;
    justify-content: flex-start; /* Align the calendar to the left */
}
#calendar {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    width: 100%; /* Adjust width based on content */
    max-width: 1200px; /* Ensure calendar doesn't overflow */
    font-size: 16px; /* Set a default font size for calendar content */
    box-sizing: border-box; /* Ensure padding doesn't affect the width/height calculations */
}

.fc-toolbar {
    font-size: 16px;  /* Default font size for desktop */
}

.fc-day, .fc-daygrid-day {
    font-size: 14px;  /* Default font size for desktop */
}

@media (max-width: 1024px) { /* For tablets */
    #calendar {
        height: 500px;
    }
    .fc-toolbar {
        font-size: 14px;  /* Font size for tablets */
    }
    .fc-day, .fc-daygrid-day {
        font-size: 12px;  /* Font size for tablets */
    }
    h4, h5, label {
        font-size: 16px;  /* Adjust heading and label font sizes for tablets */
    }
    .card {
        width: 16rem;
    }
}

@media (max-width: 768px) { /* For smartphones */
    /* Center the entire row */
    .row.mt-5.justify-content-center {
        display: flex;
        flex-wrap: wrap;
        justify-content: center; /* Center the content horizontally */
    }

    /* Center each card */
    .card {
        margin: 10px auto;  /* Center the card horizontally */
        width: 90%;  /* Adjust width for mobile screens */
    }
    

    #calendar {
        height: 450px;  /* Adjust calendar height for mobile */
        width: 300px;  /* Set calendar width */
        margin-left: -50px; /* Remove automatic centering */
        font-size: 16px; /* Optional: Adjust font size for mobile */
    }
  
    .fc-toolbar {
        font-size: 18px;  /* Adjust font size for toolbar on mobile */
    }
    .fc-day, .fc-daygrid-day {
        font-size: 15px;  /* Font size for calendar days on mobile */
    }
    h4, h5, label {
        font-size: 18px;  /* Adjust heading and label font sizes for mobile */
    }
    .card {
        width: 14rem;
    }

    .calendar-container {
        margin-left: -100px;
        width: 300px;
        border: 1px solid #ccc;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
}

@media (max-width: 576px) { /* For small mobile devices */
    .fc-toolbar {
        font-size: 10px;  /* Font size for small mobile */
    }
    .fc-day, .fc-daygrid-day {
        font-size: 8px;  /* Font size for small mobile */
    }
    h4, h5, label {
        font-size: 12px;  /* Adjust heading and label font sizes for small mobile */
    }
    .card {
        width: 12rem;
    }
}

</style>

<!-- Modal for Leave Application Form -->
<div class="modal fade" id="leaveModal" tabindex="-1" role="dialog" aria-labelledby="leaveModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="leaveForm" method="POST" action="submit-leave.php">
        <div class="modal-header">
          <h4 class="modal-title" id="leaveModalLabel">MEMOHON CUTI</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label style="color: black;">Tarikh Mula Cuti:</label>
                <input type="date" class="form-control" value="<?php echo $startdate; ?>" name="startDate" min="<?php echo date('Y-m-d'); ?>">
                <?php echo $startdateErr; ?>
            </div>
            <div class="form-group">
                <label style="color: black;">Tarikh Tamat Cuti:</label>
                <input type="date" class="form-control" value="<?php echo $lastdate; ?>" name="lastDate" min="<?php echo date('Y-m-d'); ?>">
                <?php echo $lastdateErr; ?>
            </div>
            <div class="form-group">
                <label for="leaveReason" style="color: black;">Alasan Cuti</label>
                <textarea class="form-control" name="reason" id="reason" rows="3" required oninput="this.value = this.value.toUpperCase()"></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">MOHON CUTI</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>

       $(document).ready(function() {
        // Tunjukkan notifikasi Toast
        var today = new Date().toISOString().split('T')[0]; // Tarikh hari ini
        var minDate = new Date(); // Tarikh minimum (hari ini + 7 hari)
        minDate.setDate(minDate.getDate() + 7);

        toastr.info("Anda hanya boleh memohon cuti untuk tarikh selepas seminggu dari hari ini: <b>" + 
            minDate.toISOString().split('T')[0] + "</b>.", "Makluman!", {
            timeOut: 8000, // Durasi notifikasi
            progressBar: true,
            closeButton: true
            
        });
        $(document).ready(function() {
        toastr.success("Selamat datang, <?php echo htmlspecialchars($user_name); ?>! Anda telah berjaya log masuk ke dalam sistem. Pastikan anda <span style='color: red;'>LOG KELUAR</span> sebelum keluar dari sistem.");
    });
    });
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'ms',
            selectable: true,
            contentHeight: 'auto',
            dateClick: function(info) {
                $('#leaveModal').modal('show');
                document.getElementById('leaveDate').value = info.dateStr;
            }
        });

        calendar.render();
    });
</script>

<?php 
require_once "include/footer.php";
?>
