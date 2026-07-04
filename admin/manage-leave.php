<?php 
    require_once "include/header.php";
    require_once "../connection.php";

    // Array to map English month names to Malay
    $months = [
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Mac',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Jun',
        'July' => 'Julai',
        'August' => 'Ogos',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Disember'
    ];

    // Modify the SQL query to join emp_leave with the employee table
    $sql = "SELECT emp_leave.*, employee.name AS emp_name 
            FROM emp_leave 
            JOIN employee ON emp_leave.email = employee.email
            WHERE emp_leave.status = 'pending'";
    $result = mysqli_query($conn, $sql);

    $i = 1;
    
    // Check if there are any pending leave requests
    $pending_count = mysqli_num_rows($result); // This will tell us how many pending leave requests are there.
?>

<style>
    table, th, td {
        border: 1px solid black;
        padding: 15px;
    }
    .table-responsive {
    overflow-x: auto; /* Allow horizontal scrolling */
    -webkit-overflow-scrolling: touch; /* Enable smooth scrolling on mobile */
}

    table {
        border-spacing: 10px;
        color :black;
    }
    .btn-success {
        background-color: #218838 !important; /* Darker green */
        color: white !important; /* Set text color to white */
    }

    .btn-success:hover {
        background-color: #1e7e34 !important; /* Even darker green on hover */
        color: white; /* Ensure the text color remains white on hover */
    }
    .btn-primary { 
        background-color: #013ADF; /* Darker primary */
    }
    .btn-danger { 
        background-color: #FF0000; /* Darker primary */
    }

/* Responsive font size for mobile */
@media (max-width: 767px) {
    table, th, td {
        font-size: 9px; /* Smaller font size for mobile */
        padding: 9px;   /* Adjust padding for mobile */
    }

    .btn-sm {
        font-size: 10px; /* Smaller button text for mobile */
        padding: 5px 8px; /* Adjust button padding */
    }

    h3 {
        font-size: 18px; /* Smaller title for mobile */
    }
}

/* Responsive font size for tablet */
@media (min-width: 768px) and (max-width: 1024px) {
    table, th, td {
        font-size: 14px; /* Standard font size for tablets */
        padding: 12px;   /* Adjust padding for tablet */
    }

    .btn-sm {
        font-size: 14px; /* Standard button text for tablet */
        padding: 6px 10px; /* Adjust button padding */
    }

    h3 {
        font-size: 20px; /* Slightly larger title for tablet */
    }
}

/* Responsive font size for desktop */
@media (min-width: 1025px) {
    table, th, td {
        font-size: 13px; /* Larger font size for desktop */
        padding: 13px;   /* Adjust padding for desktop */
    }

    .btn-sm {
        font-size: 13px; /* Larger button text for desktop */
        padding: 8px 12px; /* Adjust button padding */
    }

    h3 {
        font-size: 24px; /* Larger title for desktop */
    }
}
</style>

<div class="container bg-white shadow">
    <div class="py-4 mt-5"> 
        <h3 class="text-center pb-3">PENGURUSAN PERMOHONAN CUTI</h3>
        <div class="table-responsive">
        <table style="width:100%" class="table-hover text-center">
            <tr class="bg-dark">
                <th>Bilangan</th>
                <th>Nama Pekerja</th>
                <th>Tarikh Mula Cuti</th>
                <th>Tarikh Tamat Cuti</th> 
                <th>Bilangan Cuti</th>
                <th>Alasan Cuti</th>
                <th>Status Semasa Cuti</th>
            </tr>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($rows = mysqli_fetch_assoc($result)) {
                    $start_date = $rows["start_date"];
                    $last_date = $rows["last_date"];
                    $name = ucwords($rows["emp_name"]);
                    $reason = ucwords($rows["reason"]);
                    $status = $rows["status"];   
                    $id = $rows["id"]; 
                    ?>
                    <tr>
                        <td><?php echo "$i."; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php 
                            // Format the start date to Malay
                            $formatted_start_date = date("j", strtotime($start_date)) . ' ' . 
                                $months[date("F", strtotime($start_date))] . ' ' . 
                                date("Y", strtotime($start_date));
                            echo ucwords($formatted_start_date); 
                        ?></td>
                        <td><?php 
                            // Format the last date to Malay
                            $formatted_last_date = date("j", strtotime($last_date)) . ' ' . 
                                $months[date("F", strtotime($last_date))] . ' ' . 
                                date("Y", strtotime($last_date));
                            echo ucwords($formatted_last_date); 
                        ?></td>
                        <td><?php 
                            $date1 = date_create($start_date);
                            $date2 = date_create($last_date);
                            $diff = date_diff($date1, $date2); 
                            echo ($diff->format("%a") + 1) . ' hari'; 
                        ?></td>
                        <td><?php echo $reason; ?></td> 
                        <td>
                            <div class="d-flex justify-content-center">
                                <a href='view-leave.php?id=<?php echo $id; ?>' class='btn btn-sm btn-primary mr-2'>PAPAR</a>
                                <a href="#" class='btn btn-sm btn-success mr-2' data-href='accept-leave.php?id=<?php echo $id; ?>' onclick="showAlert(this, 'accept')">TERIMA</a>
                                <a href="#" class='btn btn-sm btn-danger mr-2' data-href='cancel-leave.php?id=<?php echo $id; ?>' onclick="showAlert(this, 'cancel')">BATAL</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                    $i++;
                }
            } else {
                echo "<script>
                $(document).ready(function() {
                    $('#showModal').modal('show');
                    $('#linkBtn').hide();
                    $('#addMsg').text('Tiada Permintaan Cuti Ditemui');
                    $('#closeBtn').text('Baik, Terima');
                });
                </script>";
            }
            ?>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showAlert(element, action) {
        const href = element.getAttribute('data-href');
        let message = action === 'accept' ? 'Adakah anda pasti untuk menerima permohonan cuti ini?' : 'Adakah anda pasti untuk membatalkan permohonan cuti ini?';

        Swal.fire({
            title: 'Pengesahan',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Teruskan',
            cancelButtonText: 'Tidak, Batalkan'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    }

    <?php if ($pending_count > 0): ?>
        $(document).ready(function() {
            Swal.fire({
                title: 'Terdapat Permohonan Cuti Baru',
                text: '<?php echo $pending_count; ?> permohonan cuti masih belum diproses.',
                icon: 'info',
                confirmButtonText: 'Ok'
            });
        });
    <?php endif; ?>
</script>

<?php 
    require_once "include/footer.php";
?>
