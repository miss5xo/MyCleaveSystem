<?php 
    require_once "include/header.php";
    require_once "../connection.php";

    // Check if 'id' is set in the URL
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // SQL query to join emp_leave with employee table
        $sql = "SELECT emp_leave.*, employee.name AS emp_name 
                FROM emp_leave 
                JOIN employee ON emp_leave.email = employee.email
                WHERE emp_leave.id = '$id'";
        $result = mysqli_query($conn, $sql);

        // Check if the query returns a result
        if (mysqli_num_rows($result) == 1) {
            $leave = mysqli_fetch_assoc($result);
            $start_date = $leave["start_date"];
            $last_date = $leave["last_date"];
            $email = $leave["email"];
            $name = $leave["emp_name"]; // Fetch employee name from the joined table
            $reason = $leave["reason"];
            $status = $leave["status"];

            // Dynamically calculate the total days of leave
            $date1 = date_create($start_date);
            $date2 = date_create($last_date);
            $diff = date_diff($date1, $date2);
            $total_days = $diff->format("%a") + 1 . " hari"; // Add 1 to include the last day
        } else {
            echo "<script>
                    alert('Tiada maklumat cuti yang dijumpai untuk ID yang diberikan.');
                    window.location.href = 'manage-leave.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('ID cuti tidak disediakan.');
                window.location.href = 'manage-leave.php';
              </script>";
    }
?>

<style>
    p, h2, h3, td, th {
    font-weight: normal;        /* Set text to normal weight */
    color: #333333;             /* Darker text color */
}
   /* Specifically enlarge text within the container for the leave details */
   .container .py-4 h3 {
        font-size: 28px;  /* Adjust this value as needed */
    }

    .container .py-4 td, 
    .container .py-4 th {
        font-size: 14px;  /* Increase font size for table content */
    }

    .container .py-4 p {
        font-size: 14px;  /* Increase font size for paragraphs (if needed) */
    }
</style>

<div class="container bg-white shadow">
    <div class="py-4 mt-5"> 
        <h3 class="text-center pb-3"><b>BUTIRAN PERMOHONAN CUTI</b></h3>
        <table class="table" style="border: none; border-collapse: collapse;">
            <tbody>
                <tr>
                    <th style="border: none;"><b>Nama Pekerja :</b></th>
                    <td style="border: none;"><?php echo $name; ?></td>
                </tr>
                <tr>
                    <th style="border: none;"><b>Email Pekerja :</b></th>
                    <td style="border: none"><?php echo $email; ?></td>
                </tr>
                <tr>
                    <td style="border: none;"><b>Tarikh Mula Cuti :</b></td>
                    <td style="border: none;"><?php echo date("j F Y", strtotime($start_date)); ?></td> <!-- Remove 'S' for suffix -->
                </tr>
                <tr>
                    <td style="border: none;"><b>Tarikh Tamat Cuti :</b></td>
                    <td style="border: none;"><?php echo date("j F Y", strtotime($last_date)); ?></td> <!-- Remove 'S' for suffix -->
                </tr>

                <tr>
                    <th style="border: none;"><b>Bilangan Cuti :</b></th>
                    <td style="border: none;"><?php echo $total_days; ?></td> <!-- Display calculated total days -->
                </tr>
                <tr>
                    <th style="border: none;"><b>Alasan Cuti :</b></th>
                    <td style="border: none;"><?php echo $reason; ?></td>
                </tr>
                <tr>
                    <th style="border: none;"><b>Status Semasa Cuti :</b></th>
                    <td style="border: none;">
                        <span style="display: inline-block; padding: 5px 10px; color: white; background-color: blue; border-radius: 5px;">
                            <?php
                                $status_display = ""; 

                                switch (strtolower($status)) {
                                    case "pending":
                                        $status_display = "Belum Diproses";
                                        break;
                                    case "accepted":
                                        $status_display = "Terima";
                                        break;
                                    case "canceled":
                                        $status_display = "Batal";
                                        break;
                                    default:
                                        $status_display = ucfirst($status);
                                }
                            ?>
                            <?php echo $status_display; ?>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="text-center">
            <a href="manage-leave.php" class="btn btn-primary">KEMBALI</a>
        </div>
    </div>
</div>

<?php 
    require_once "include/footer.php";
?>
