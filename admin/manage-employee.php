<?php 
require_once "include/header.php";
require_once "../connection.php";

// Pagination Configuration
$records_per_page = 5;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Get Total Records
$count_query = "SELECT COUNT(*) AS total_records FROM employee";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total_records'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch Data with LIMIT and OFFSET
$sql = "SELECT * FROM employee ORDER BY name ASC LIMIT $records_per_page OFFSET $offset";
$result = mysqli_query($conn, $sql);

$i = $offset + 1; // Start numbering from the current offset
?>


<style>
table, th, td {
  border: 1px solid black;
  padding: 13px;
}
table {
  border-spacing: 10px;
  color :black;
}
.container {
  max-width: 1500px; /* Set a larger maximum width */
  width: 100%;       /* Set the container to take full width up to max-width */
  padding: 5px;     /* Increase padding for more space inside */
  margin: 0 auto;    /* Center the container */
  background-color: white;
  overflow-x: auto;  /* Enable horizontal scrolling */
  -webkit-overflow-scrolling: touch; /* Smooth scrolling for touch devices */
}
/* Responsive font size for mobile */
@media (max-width: 767px) {
    table, th, td {
        font-size: 10px; /* Smaller font size for mobile */
        padding: 6px;   /* Adjust padding for mobile */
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

    h3 {
        font-size: 20px; /* Slightly larger title for tablet */
    }
}

/* Responsive font size for desktop */
@media (min-width: 1025px) {
    table, th, td {
        font-size: 13px; /* Larger font size for desktop */
        padding: 15px;   /* Adjust padding for desktop */
    }

    h3 {
        font-size: 24px; /* Larger title for desktop */
    }
}
</style>

<div class="container bg-white shadow">
    <div class="py-4 mt-2"> 
        <div class='text-center pb-2'>
            <h3>PENGURUSAN PEKERJA</h3>
        </div>
      
        <table style="width:100%" class="table-hover text-center">
            <tr class="bg-dark">
                <th>Bilangan</th>
                <th>Nama Pekerja</th>
                <th>Email Pekerja</th> 
                <th>Jantina</th>
                <th>No Telefon</th> <!-- New Column -->
                <th>Nama Waris</th> <!-- New Column -->
                <th>No Telefon Waris</th> <!-- New Column -->
                <th>Alamat</th> <!-- New Column -->
                <th>Tindakan</th>
            </tr>
            <?php 
            if(mysqli_num_rows($result) > 0) {
                while($rows = mysqli_fetch_assoc($result)) {
                    $name = $rows["name"];
                    $email = $rows["email"];
                    $gender = $rows["gender"] ?: "Not Defined"; // Default value if gender is empty
                    $phone = $rows["phone"]; // Assuming you have this field in your database
                    $guardian_name = $rows["guardian_name"]; // Assuming you have this field in your database
                    $guardian_phone = $rows["guardian_phone"]; // Assuming you have this field in your database
                    $address = $rows["address"]; // Assuming you have this field in your database
            ?>
            <tr>
                <td><?php echo "{$i}."; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $email; ?></td>
                <td><?php echo $gender; ?></td>
                <td><?php echo $phone; ?></td> <!-- Display No Telefon -->
                <td><?php echo $guardian_name; ?></td> <!-- Display Nama Waris -->
                <td><?php echo $guardian_phone; ?></td> <!-- Display No Telefon Waris -->
                <td><?php echo $address; ?></td> <!-- Display Alamat -->
                <td>
                <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            TINDAKAN
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="edit-employee.php?id=<?php echo $rows['id']; ?>">UBAH</a>
                            <a class="dropdown-item" data-href="delete-employee.php?id=<?php echo $rows['id']; ?>" onclick="showAlert(this, 'cancel')" style="color:black">PADAM</a>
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
                    $('#linkBtn').attr('href', 'add-employee.php');
                    $('#linkBtn').text('Tambah Pekerja');
                    $('#addMsg').text('Tiada Pekerja Dijumpai!');
                    $('#closeBtn').text('Berikan Peringatan Kemudian!');
                });
                </script>";
            }
            ?>
        </table>
          <!-- Pagination Navigation -->
          <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-3">
            <li class="page-item ml-auto"> <!-- Tambahkan ml-auto di sini -->
                <?php if ($current_page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $current_page - 1; ?>">Previous</a>
                    </li>
                <?php endif; ?>

                <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                    <li class="page-item <?php echo ($page == $current_page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page; ?>"><?php echo $page; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($current_page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $current_page + 1; ?>">Next</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showAlert(element, action) {
        const href = element.getAttribute('data-href');
        let message = action === 'accept' ? 'Adakah anda pasti untuk menerima data pekerja ini?' : 'Adakah anda pasti untuk membuang data pekerja ini?';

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

    function printTable() {
        var printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print</title>');
        printWindow.document.write('</head><body >');
        printWindow.document.write(document.querySelector('.container').innerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
</script>

<?php 
    require_once "include/footer.php";
?>
