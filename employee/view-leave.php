<?php
require_once "../connection.php"; // Include database connection
require_once "include/header.php"; // Include header

// Check if id parameter is present in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p>Invalid leave request.</p>";
    exit;
}

// Retrieve leave request details based on the provided id
$id = intval($_GET['id']);

// Modify the SQL query to join emp_leave with the employee table
$sql = "SELECT emp_leave.*, employee.name AS emp_name 
        FROM emp_leave 
        JOIN employee ON emp_leave.email = employee.email 
        WHERE emp_leave.id = $id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p>No leave request found with the given ID.</p>";
    exit;
}

$leave = mysqli_fetch_assoc($result);

// Close the database connection
mysqli_close($conn);

// Set locale to Malay for date formatting
setlocale(LC_TIME, 'ms_MY.UTF-8', 'ms_MY', 'Malay_Malaysia');
?>

<style>
.container {
    max-width: 800px;
    margin: auto;
}

.leave-details {
    margin: 20px 0;
}

.leave-details label {
    font-weight: bold;          /* Makes text bold */
    color: #333333;             /* Darker text color */
}

p, h2, h3, td, th {
    font-weight: normal;        /* Set text to normal weight */
    color: #333333;             /* Darker text color */
}
</style>

<div class="container bg-white shadow py-4">
    <h3 class="text-center">BUTIRAN PERMOHONAN CUTI</h3>
    <div class="leave-details">
        <p><label>Nama Pekerja :</label> <?php echo htmlspecialchars(ucwords($leave['emp_name'])); ?></p>
        <p><label>Email Pekerja :</label> <?php echo htmlspecialchars($leave['email']); ?></p>
        <p><label>Tarikh Mula :</label> <?php echo strftime("%e %B %Y", strtotime($leave['start_date'])); ?></p>
        <p><label>Tarikh Tamat :</label> <?php echo strftime("%e %B %Y", strtotime($leave['last_date'])); ?></p>
        <p><label>Bilangan Hari :</label> <?php
            $start_date = date_create($leave['start_date']);
            $end_date = date_create($leave['last_date']);
            $diff = date_diff($start_date, $end_date);
            echo ($diff->format("%a") + 1) . " hari"; 
        ?></p>
        <p><label>Sebab :</label> <?php echo htmlspecialchars(ucwords($leave['reason'])); ?></p>
        <p><label>Status :</label>
            <?php
            $status = strtolower($leave['status']); // Convert to lowercase for easier comparison
            switch ($status) {
                case 'pending':
                     echo "<span style='font-weight: bold; color: blue;'>BELUM DIPROSES</span>";
                    break;
                case 'accepted':
                    echo "<span style='display: inline-block; padding: 5px 10px; background-color: green; color: white; border-radius: 5px;'>Terima</span>";
                    break;
                case 'canceled':
                    echo "<span style='display: inline-block; padding: 5px 10px; background-color: red; color: white; border-radius: 5px;'>Batal</span>";
                    break;
                default:
                    echo "<span style='display: inline-block; padding: 5px 10px; background-color: grey; color: white; border-radius: 5px;'>".ucfirst($leave['status'])."</span>";
            }
            ?>
        </p>

    </div>
    <div class="text-center">
        <a href="leave-status.php" class="btn btn-primary">KEMBALI</a>
        <button onclick="printLeaveDetails()" class="btn btn-primary">CETAK</button>
    </div>
</div>

<script>
function printLeaveDetails() {
    // Get the leave details content
    var content = `
        <div style="max-width: 600px; margin: auto; font-family: Arial, sans-serif;">
            <div style="text-align: center;">
                <img src="../employee/myCleavelogo.jpeg"  alt="Your Logo" style="width: 180px; height: 180px;"/>
                 <hr style="border: 1px solid black; margin-top: 10px; margin-bottom: 20px;">
                <h2>PERMOHONAN CUTI</h2>
            </div>

            <h3>Maklumat Pekerja</h3>
            <p><strong>Nama :</strong> <?php echo htmlspecialchars(ucwords($leave['emp_name'])); ?></p>
            <p><strong>Email :</strong> <?php echo htmlspecialchars($leave['email']); ?></p>
            
            <br>

            <h3>Butiran Permohonan Cuti</h3>
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                <tr><th style="border: 1px solid black; padding: 8px;">Tarikh Mula</th><td style="border: 1px solid black; padding: 8px;"><?php echo strftime("%e %B %Y", strtotime($leave['start_date'])); ?></td></tr>
                <tr><th style="border: 1px solid black; padding: 8px;">Tarikh Tamat</th><td style="border: 1px solid black; padding: 8px;"><?php echo strftime("%e %B %Y", strtotime($leave['last_date'])); ?></td></tr>
                <tr><th style="border: 1px solid black; padding: 8px;">Jumlah Hari</th><td style="border: 1px solid black; padding: 8px;"><?php echo ($diff->format("%a") + 1) . " hari"; ?></td></tr>
                <tr><th style="border: 1px solid black; padding: 8px;">Sebab</th><td style="border: 1px solid black; padding: 8px;"><?php echo htmlspecialchars(ucwords($leave['reason'])); ?></td></tr>
                <tr><th style="border: 1px solid black; padding: 8px;">Status</th><td style="border: 1px solid black; padding: 8px;">
                    <?php
                        switch (strtolower($leave['status'])) {
                            case 'pending': echo "Belum Diproses"; break;
                            case 'accepted': echo "Terima"; break;
                            case 'canceled': echo "Batal"; break;
                            default: echo ucfirst($leave['status']);
                        }
                    ?>
                </td></tr>
            </table>

            <br>
            
            <div style="margin-top: 40px; display: flex; justify-content: space-between;">
             <div style="text-align: center;">
                    <?php echo htmlspecialchars(ucwords($leave['emp_name'])); ?><br>
                    Pekerja
                </div>
                <div style="text-align: center;">
                    __________________________<br>
                    Penyelia
                </div>
               
            </div>
        </div>
    `;
    
    // Open a new window
    var printWindow = window.open('', '', 'height=600,width=800');
    
    // Write the HTML structure with the content
    printWindow.document.write('<html><head><title>Butiran Permohonan Cuti</title>');
    printWindow.document.write('<style>body { font-family: Arial, sans-serif; padding: 20px; }</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(content);
    printWindow.document.write('</body></html>');
    
    // Close the document and trigger print
    printWindow.document.close();
    printWindow.print();
}
</script>

<?php
require_once "include/footer.php"; // Include footer
?>
