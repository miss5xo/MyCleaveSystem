<?php 
require_once "include/header.php";
require_once "../connection.php";

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query to fetch Accepted Leave Records
$sql_terima = "SELECT * FROM leave_history WHERE leave_status = 'Accepted'";
$result_terima = mysqli_query($conn, $sql_terima);

if (!$result_terima) {
    die("Query failed: " . mysqli_error($conn));
}

// Query to fetch Canceled Leave Records
$sql_batal = "SELECT * FROM leave_history WHERE leave_status = 'Canceled'";
$result_batal = mysqli_query($conn, $sql_batal);

if (!$result_batal) {
    die("Query failed: " . mysqli_error($conn));
}

$i_terima = 1; // Counter for accepted (Terima) leaves
$i_batal = 1;  // Counter for canceled (Batal) leaves

// Array to translate leave status
$leave_status_translation = [
    'Accepted' => 'Terima',
    'Canceled' => 'Batal',
    'Pending' => 'Belum Diproses'
];

// Array to translate month names to Malay
$months_malay = [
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
?>

<style>
table, th, td {
  border: 1px solid black;
  padding: 15px;
}
table {
  border-spacing: 10px;
  color: black;
}

/* Add CSS for colored text and uppercase text */
.green-status-text {
    color: green;
    text-transform: uppercase; /* Ensure status is uppercase */
}

.red-status-text {
    color: red;
    text-transform: uppercase; /* Ensure status is uppercase */
}

.default-status-text {
    color: grey;
}

/* Default untuk desktop (layar lebih besar dari 1024px) */
table, th, td {
    font-size: 13px; /* Perbesar font */
    padding: 18px;   /* Tambah jarak antar elemen */
}

h3, h4 {
    font-size: 20px; /* Perbesar font untuk judul */
}

/* Gaya tambahan untuk memperbesar teks status */
.green-status-text, .red-status-text {
    font-size: 14px; /* Ukuran font status lebih besar */
}

/* Responsif untuk Tablet (antara 768px hingga 1024px) */
@media (max-width: 1025px) and (min-width: 768px) {
    table, th, td {
        font-size: 14px; /* Saiz fon lebih kecil untuk tablet */
        padding: 20px;   /* Padding sedikit lebih kecil */
    }

    h3, h4 {
        font-size: 21px; /* Tajuk sedikit lebih kecil untuk tablet */
    }
}

/* Responsif untuk Telefon (kurang daripada 768px) */
@media (max-width: 768px) {
    table, th, td {
        font-size: 8px; /* Saiz fon kecil untuk telefon */
        padding: 7px;   /* Padding lebih kecil */
    }

    h3 {
        font-size: 20px; /* Tajuk lebih kecil untuk telefon */
    }
    h4{
        font-size: 16px;
    }

    /* Gaya untuk elemen status yang lebih kecil */
    .green-status-text, .red-status-text {
        font-size: 10px; /* Saiz fon kecil untuk status */
    }
}
</style>

<div class="container bg-white shadow">
    <div class="py-4 mt-5">
        <div class='text-center pb-2'>
            <h3>REKOD CUTI PEKERJA</h3>
        </div>
        
        <!-- Table for Accepted Leaves (Terima) -->
        <h4>REKOD CUTI TERIMA</h4>
        <button onclick="printAccepted()" class="btn btn-primary mb-3">Cetak Rekod Terima</button>
        <div id="accepted-records">
            <table style="width:100%" class="table-hover text-center">
                <tr class="bg-dark text-white">
                    <th>Bilangan</th>
                    <th>Nama Pekerja</th>
                    <th>Alasan Cuti</th>
                    <th>Tarikh Mula Cuti</th>
                    <th>Tarikh Akhir Cuti</th>
                    <th>Status Cuti</th>
                </tr>
                <?php 
                if (mysqli_num_rows($result_terima) > 0) {
                    while ($row = mysqli_fetch_assoc($result_terima)) {
                        $employee_name = ucwords($row["employee_name"]); 
                        $leave_type = ucwords($row["leave_type"]); 

                        $leave_start = date("j", strtotime($row["leave_start"])) . " " . $months_malay[date("F", strtotime($row["leave_start"]))] . " " . date("Y", strtotime($row["leave_start"]));
                        $leave_end = date("j", strtotime($row["leave_end"])) . " " . $months_malay[date("F", strtotime($row["leave_end"]))] . " " . date("Y", strtotime($row["leave_end"]));

                        $leave_status = $leave_status_translation[$row["leave_status"]] ?? $row["leave_status"]; 
                        
                        if ($leave_status == 'Terima') {
                ?>
                <tr>
                    <td><?php echo $i_terima; ?></td>
                    <td><?php echo $employee_name; ?></td>
                    <td><?php echo $leave_type; ?></td>
                    <td><?php echo $leave_start; ?></td>
                    <td><?php echo $leave_end; ?></td>
                    <td><span class="green-status-text"><strong><?php echo $leave_status; ?></strong></span></td>
                </tr>
                <?php 
                            $i_terima++; 
                        }
                    }
                } else {
                    echo "<tr><td colspan='6'>Tiada Rekod Cuti Ditemui untuk Diterima</td></tr>";
                }
                ?>
            </table>
        </div><br>

        <!-- Table for Canceled Leaves (Batal) -->
        <h4>REKOD CUTI BATAL</h4>
        <button onclick="printCanceled()" class="btn btn-primary mb-3">Cetak Rekod Batal</button>
        <div id="canceled-records">
            <table style="width:100%" class="table-hover text-center">
                <tr class="bg-dark text-white">
                    <th>Bilangan</th>
                    <th>Nama Pekerja</th>
                    <th>Alasan Cuti</th>
                    <th>Tarikh Mula Cuti</th>
                    <th>Tarikh Akhir Cuti</th>
                    <th>Status Cuti</th>
                </tr>
                <?php 
                if (mysqli_num_rows($result_batal) > 0) {
                    while ($row = mysqli_fetch_assoc($result_batal)) {
                        $employee_name = ucwords($row["employee_name"]); 
                        $leave_type = ucwords($row["leave_type"]); 

                        $leave_start = date("j", strtotime($row["leave_start"])) . " " . $months_malay[date("F", strtotime($row["leave_start"]))] . " " . date("Y", strtotime($row["leave_start"]));
                        $leave_end = date("j", strtotime($row["leave_end"])) . " " . $months_malay[date("F", strtotime($row["leave_end"]))] . " " . date("Y", strtotime($row["leave_end"]));

                        $leave_status = $leave_status_translation[$row["leave_status"]] ?? $row["leave_status"]; 
                        
                        if ($leave_status == 'Batal') {
                ?>
                <tr>
                    <td><?php echo $i_batal; ?></td>
                    <td><?php echo $employee_name; ?></td>
                    <td><?php echo $leave_type; ?></td>
                    <td><?php echo $leave_start; ?></td>
                    <td><?php echo $leave_end; ?></td>
                    <td><span class="red-status-text"><strong><?php echo $leave_status; ?></strong></span></td>
                </tr>
                <?php 
                            $i_batal++; 
                        }
                    }
                } else {
                    echo "<tr><td colspan='6'>Tiada Rekod Cuti Ditemui untuk Dibatalkan</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>

<script>
function printAccepted() {
    var content = document.getElementById('accepted-records').outerHTML;
    var printWindow = window.open('', '_blank', 'height=600,width=800');
    printWindow.document.open();
    printWindow.document.write(`
        <html>
            <head>
                <title>Cetak Rekod Cuti Terima</title>
                <style>
                    table, th, td {
                        border: 1px solid black;
                        padding: 10px;
                        border-collapse: collapse;
                        text-align: center;
                    }
                    h3 {
                        text-align: center;
                        margin-bottom: 20px;
                    }
                </style>
            </head>
            <body>
                <h3>REKOD CUTI TERIMA</h3>
                ${content}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

function printCanceled() {
    var content = document.getElementById('canceled-records').outerHTML;
    var printWindow = window.open('', '_blank', 'height=600,width=800');
    printWindow.document.open();
    printWindow.document.write(`
        <html>
            <head>
                <title>Cetak Rekod Cuti Batal</title>
                <style>
                    table, th, td {
                        border: 1px solid black;
                        padding: 10px;
                        border-collapse: collapse;
                        text-align: center;
                    }
                    h3 {
                        text-align: center;
                        margin-bottom: 20px;
                    }
                </style>
            </head>
            <body>
                <h3>REKOD CUTI BATAL</h3>
                ${content}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
</script>

<?php 
require_once "include/footer.php";
?>
