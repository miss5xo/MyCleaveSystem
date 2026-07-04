<?php 
    require_once "include/header.php";
    require_once "../connection.php";

    // Set locale to Malay (Bahasa Melayu)
    setlocale(LC_TIME, 'ms_MY.UTF-8', 'ms_MY', 'Malay_Malaysia');

    // Check if the session is not started, then start it
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Check if the employee is logged in
    if (!isset($_SESSION['email_emp'])) {
        // Redirect to login page if not logged in
        header("Location: login.php");
        exit();
    }

    // Get employee's email from session
    $email = $_SESSION['email_emp'];
?>

<?php 
// Database connection is already established above

// Fetch leave requests for the logged-in employee, excluding pending status, ordered by start date (newest first)
$sql = "SELECT * FROM emp_leave WHERE email = '$email' AND status != 'pending' ORDER BY start_date DESC";
$result = mysqli_query($conn, $sql);

$i = 1;
?>

<style>
/* Style umum untuk jadual */
table, th, td {
  border: 1px solid black;
  padding: 15px;
  color: black; /* Semua teks dalam jadual akan berwarna hitam */
}
table {
  border-spacing: 10px;
  width: 100%;
  table-layout: fixed; /* Membantu memastikan table berskala dengan baik */
}

/* Gaya header (th) jadi light grey */
table th {
    background-color: black;
    color: white; /* Teks dalam header kekal putih */
}

/* Gaya untuk desktop */
@media (min-width: 1024px) {
  table, th, td {
    padding: 16px;
  }
  table th {
    font-size: 14px;
  }
  td {
    font-size: 13px;
  }
}

/* Gaya untuk tablet */
@media (max-width: 1024px) and (min-width: 768px) {
  table, th, td {
    padding: 10px;
  }
  table th {
    font-size: 14px;
  }
  td {
    font-size: 12px;
  }
}

/* Gaya untuk telefon */
@media (max-width: 768px) {
      /* Kurangkan ruang margin dan padding pada container */
.container.bg-white.shadow {
    padding-top: 0px; /* Kurangkan padding atas */
    margin-top: 50px;  /* Kurangkan margin atas */
}

/* Kurangkan ruang padding pada tajuk */
h3.text-center {
    margin-top: 0;  /* Mengurangkan ruang margin atas tajuk */
    padding-top: 0; /* Mengurangkan padding atas tajuk */
}
  table, th, td {
    padding: 6px;
  }
  table th {
    font-size: 7px;
  }
  td {
    font-size: 7px;
  }
  table {
    border-spacing: 5px; /* Menambah jarak antara sel pada skrin kecil */
  }
  .container {
    padding: 10px;
  }
}

</style>

<div class="container bg-white shadow">
    <div class="py-4 mt-5"> 
        <h3 class="text-center pb-3">REKOD CUTI</h3>
        <table style="width:100%" class="table-hover text-center">
            <tr class="bg-dark">
                <th>Bilangan</th>
                <th>Tarikh Mula Cuti</th>
                <th>Tarikh Tamat Cuti</th> 
                <th>Bilangan Hari Cuti</th>
                <th>Alasan Cuti</th>
                <th>Status Semasa Cuti</th>
            </tr>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($rows = mysqli_fetch_assoc($result)) {
                    $start_date = $rows["start_date"];
                    $last_date = $rows["last_date"];
                    $reason = $rows["reason"];
                    $status = $rows["status"];   
                    $id = $rows["id"]; 
                    ?>
                    <tr>
                        <td><?php echo "$i."; ?></td>
                        <td><?php echo strftime("%e %B %Y", strtotime($start_date)); ?></td>
                        <td><?php echo strftime("%e %B %Y", strtotime($last_date)); ?></td>
                        <td><?php 
                            $date1 = date_create($start_date);
                            $date2 = date_create($last_date);
                            $diff = date_diff($date1, $date2); 
                            echo $diff->format("%a") + 1 . " hari"; // Tambah 1 hari untuk kiraan yang betul
                        ?></td>
                        <td style="color: black;"><?php echo ucwords($reason); ?></td>
                        <td>
                            <?php 
                                if ($status == "Accepted") {
                                    echo '<strong style="color: green; text-transform: uppercase;">Terima</strong>';
                                } elseif ($status == "Canceled") {
                                    echo '<strong style="color: red; text-transform: uppercase;">Batal</strong>';
                                } else {
                                    echo '<span style="color: gray;">' . strtoupper($status) . '</span>';
                                }
                            ?>
                        </td>                 
                    </tr>
                    <?php 
                    $i++;
                }
            } else {
                echo "<tr><td colspan='6'>TIADA SEJARAH CUTI DITEMUI</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php 
    require_once "include/footer.php";
?>
