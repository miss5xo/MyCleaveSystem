<?php 
require_once "include/header.php";
require_once "../connection.php";



$currentDay = date('Y-m-d', strtotime("today"));
$tomorrow = date('Y-m-d', strtotime("+1 day"));

$today_leave = 0;
$tomorrow_leave = 0;
$i = 1;

// Total admin
$select_admins = "SELECT * FROM admin";
$total_admins = mysqli_query($conn, $select_admins);

// Total employee
$select_emp = "SELECT * FROM employee";
$total_emp = mysqli_query($conn, $select_emp);

// Employee on leave
$emp_leave = "SELECT * FROM emp_leave WHERE status = 'Pending'";
$total_leaves = mysqli_query($conn, $emp_leave);

if (mysqli_num_rows($total_leaves) > 0) {
    $leave_pending = true;
} else {
    $leave_pending = false;
}

// Hitung jumlah cuti hari ini dan besok
if ($leave_pending) {
    while ($leave = mysqli_fetch_assoc($total_leaves)) {
        $leave_date = $leave["start_date"];
        if ($currentDay == $leave_date) {
            $today_leave += 1;
        } elseif ($tomorrow == $leave_date) {
            $tomorrow_leave += 1;
        }
    }
}

// Check if search is submitted
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Check session for modal status
$show_modal = false;
if (!isset($_SESSION['leave_modal_shown']) && $leave_pending) {
    $show_modal = true;
    $_SESSION['leave_modal_shown'] = true; // Mark as shown
}
?>

<!-- Add custom CSS for styling -->
<style>
    .search-container {
        position: relative;
        width: 100%;
        max-width: 200px; 
        margin-left: auto; 
        margin-right: 0;
    }

    .search-input {
        width: 100%;
        padding: 6px 20px 6px 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        outline: none;
        font-size: 14px;
    }

    .search-icon {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        color: #888;
    }
    /* Default font size for mobile devices */
body {
    .row.justify-content-center {
        flex-direction: column; /* Stack the cards on mobile */
    }

    .col-4 {
        width: 100%; /* Make the columns take full width */
        margin-bottom: 20px; /* Add space between the stacked cards */
    }

    .search-input {
        width: 100%; /* Ensure the search input takes up full width on smaller screens */
    }
}

.table-container {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin-top: 20px;
}

.table {
    min-width: 800px; /* Adjust the minimum width of the table */
}
}

/* Font size for tablets (devices with width 768px or larger) */
@media (min-width: 768px) {
    body {
        font-size: 16px; /* Adjust font size for tablets */
    }

    .search-input {
        font-size: 16px; /* Larger font for the search input on tablets */
    }

    .list-group-item {
        font-size: 16px; /* Larger font for list items on tablets */
    }

    .card h4 {
        font-size: 18px; /* Larger heading on cards for tablets */
    }
}

/* Font size for desktops (devices with width 1024px or larger) */
@media (min-width: 1024px) {
    body {
        font-size: 16px; /* Adjust font size for desktops */
    }

    .search-input {
        font-size: 16px; /* Larger font for the search input on desktops */
    }

    .list-group-item {
        font-size: 16px; /* Larger font for list items on desktops */
    }

    .card h4 {
        font-size: 16px; /* Larger heading on cards for desktops */
    }

    .table th, .table td {
        font-size: 14px; /* Adjust font size for table headers and cells on desktops */
    }
}

 .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-top: 20px;
    }

    .table {
        min-width: 800px; /* Adjust the minimum width of the table */
    }
</style>

<!-- Modal for leave request alert -->
<?php if ($show_modal): ?>
    <div class="modal fade" id="leaveRequestModal" tabindex="-1" aria-labelledby="leaveRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="leaveRequestModalLabel">PERMOHONAN CUTI</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="color: black">Terdapat permohonan cuti yang belum disahkan.</p>
                </div>
                <div class="modal-footer">                
                    <a href="manage-leave.php" class="btn btn-primary">Lihat Permohonan Cuti</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    // Show the modal on page load if it's set to show
    <?php if ($show_modal): ?>
        var myModal = new bootstrap.Modal(document.getElementById('leaveRequestModal'), {
            keyboard: false
        });
        myModal.show();
    <?php endif; ?>
</script>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-4">
            <div class="card shadow" style="width: 18rem;">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item text-center" style="color: black; font-weight: bold;"><h4>PEKERJA</h4></li>
                    <li class="list-group-item" style="color: black;">Bilangan Pekerja : <?php echo mysqli_num_rows($total_emp); ?></li>
                    <li class="list-group-item text-center" style="color: black;"><a href="manage-employee.php"><b>Lihat Keseluruhan Pekerja</b></a></li>
                </ul>
            </div>
        </div>
        <div class="col-4">
            <div class="card shadow" style="width: 20rem;">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item text-center" style="color: black; font-weight: bold;"><h4>PEKERJA BERCUTI (SETIAP HARI)</h4></li>
                    <li class="list-group-item" style="color: black;">Hari Ini : <?php echo $today_leave; ?></li>
                    <li class="list-group-item" style="color: black;">Hari Esok : <?php echo $tomorrow_leave; ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5 bg-white shadow"> 
    <div class="col-12 mt-3">
        <div class="text-center my-3"><h3 style="color: black;">MAKLUMAT PEKERJA</h3></div>

        <!-- Search Form -->
        <form method="get" action="" class="d-flex justify-content-center">
            <div class="search-container">
                <input 
                    type="text" 
                    name="search" 
                    id="search" 
                    class="search-input" 
                    placeholder="Cari Nama Pekerja" 
                    value="<?php echo htmlspecialchars($search); ?>"
                    autocomplete="off"
                    oninput="if (this.value === '') this.form.submit()"
                >
                <span class="search-icon">&#128269;</span>
            </div>
        </form>
        <div class="table-container">
        <table class="table table-hover mt-4" style="color: black;">
            <thead>
                <tr class="bg-dark">
                    <th scope="col">Bilangan</th>
                    <th scope="col">Nama Pekerja</th>
                    <th scope="col">Jantina</th>
                    <th scope="col">No Telefon</th>
                    <th scope="col">Email Pekerja</th>
                    <th scope="col">Nama Waris</th>
                    <th scope="col">No Telefon Waris</th>
                    <th scope="col">Alamat</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            // Tentukan jumlah rekod per halaman
$records_per_page = 5; // Contoh: 10 rekod per halaman
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Halaman semasa
$offset = ($current_page - 1) * $records_per_page; // Kirakan offset

// Kirakan jumlah rekod
$count_query = "SELECT COUNT(*) AS total_records FROM employee";
if (!empty($search)) {
    $count_query .= " WHERE name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total_records'];

// Jumlah halaman
$total_pages = ceil($total_records / $records_per_page);
$query = "SELECT * FROM employee";
if (!empty($search)) {
    $query .= " WHERE name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}
$query .= " ORDER BY name ASC LIMIT $records_per_page OFFSET $offset";
$emp_result = mysqli_query($conn, $query);

if (!$emp_result) {
    die("Query failed: " . mysqli_error($conn));
}
            

            while ($emp_info = mysqli_fetch_assoc($emp_result)) {
                $emp_name = $emp_info["name"];
                $emp_gender = $emp_info["gender"];
                $emp_phone = $emp_info["phone"];
                $emp_email = $emp_info["email"];
                $emp_guardian_name = $emp_info["guardian_name"];
                $emp_guardian_phone = $emp_info["guardian_phone"];
                $emp_address = $emp_info["address"];
            ?>
                <tr>
                    <th><?php echo "$i."; ?></th>
                    <td><?php echo $emp_name; ?></td>
                    <td><?php echo $emp_gender; ?></td>
                    <td><?php echo $emp_phone; ?></td>
                    <td><?php echo $emp_email; ?></td>
                    <td><?php echo $emp_guardian_name; ?></td>
                    <td><?php echo $emp_guardian_phone; ?></td>
                    <td><?php echo $emp_address; ?></td>
                </tr>
            <?php  
                $i++; 
            } 
            ?>
            </tbody>
        </table>    
    </div>
    <!-- Pagination Navigation -->
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center mt-3">
    <li class="page-item ml-auto"> <!-- Tambahkan ml-auto di sini -->
        <?php if ($current_page > 1): ?> 
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $current_page - 1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
            </li>
        <?php endif; ?>

        <?php for ($page = 1; $page <= $total_pages; $page++): ?>
            <li class="page-item <?php echo ($page == $current_page) ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $page; ?>&search=<?php echo urlencode($search); ?>"><?php echo $page; ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $current_page + 1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
</div>

<br>

<?php 
require_once "include/footer.php";
?>