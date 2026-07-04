<?php 
    require_once "include/header.php";
?>

<?php 
  $email = $_SESSION["email_emp"];
  //  database connection
  require_once "../connection.php";
  setlocale(LC_TIME, 'ms_MY.UTF-8', 'ms_MY', 'Malay_Malaysia');


  $sql = "SELECT * FROM emp_leave WHERE email = '$email'AND status = 'pending'";
  $result = mysqli_query($conn , $sql);

  $i = 1;
?>

<style>
/* Gaya umum untuk jadual */
table, th, td {
  border: 1px solid black;
  padding: 15px;
  color: black;
}
table {
  border-spacing: 10px;
  width: 100%;
  table-layout: fixed;
}

/* Gaya untuk header jadual */
table th {
    background-color: black;
    color: white;
    font-size: 16px; /* Saiz fon header untuk desktop */
}

/* Gaya untuk kandungan sel */
td {
    font-size: 14px; /* Saiz fon untuk desktop */
}

/* Gaya untuk desktop */
@media (min-width: 1024px) {
    table, th, td {
        padding: 13px;
    }
    table th {
        font-size: 13px;
    }
    td {
        font-size: 13px;
    }
}

/* Gaya untuk tablet */
@media (max-width: 1024px) and (min-width: 768px) {
    table, th, td {
        padding: 15px;
    }
    table th {
        font-size: 14px; /* Kurangkan saiz fon header untuk tablet */
    }
    td {
        font-size: 12px; /* Kurangkan saiz fon untuk tablet */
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
        padding: 6px;  /* Padding lebih kecil untuk telefon */
    }
    table th {
        font-size: 7px; /* Saiz fon header untuk telefon */
    }
    td {
        font-size: 6px; /* Saiz fon untuk telefon */
    }
    .container {
        padding: 10px;
        margin-top: 6px;
    }
}


.toast {
    visibility: hidden;
    min-width: 250px;
    margin-left: -125px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 5px;
    padding: 16px;
    position: fixed;
    z-index: 1;
    left: 50%;
    bottom: 30px;
    font-size: 17px;
}

.toast.show {
    visibility: visible;
    -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
    animation: fadein 0.5s, fadeout 0.5s 2.5s;
}

@-webkit-keyframes fadein {
    from {bottom: 0; opacity: 0;} 
    to {bottom: 30px; opacity: 1;}
}

@keyframes fadein {
    from {bottom: 0; opacity: 0;}
    to {bottom: 30px; opacity: 1;}
}

@-webkit-keyframes fadeout {
    from {bottom: 30px; opacity: 1;} 
    to {bottom: 0; opacity: 0;}
}

@keyframes fadeout {
    from {bottom: 30px; opacity: 1;}
    to {bottom: 0; opacity: 0;}
}
</style>

<div class="container bg-white shadow">
    <div class="py-4 mt-5"> 
        <h3 class="text-center pb-3">STATUS CUTI</h3>
        <table style="width:100%" class="table-hover text-center mt-3">
            <tr class="bg-dark">
                <th>Bilangan</th>
                <th>Tarikh Mula Cuti</th>
                <th>Tarikh Tamat Cuti</th> 
                <th>Bilangan Hari Cuti</th>
                <th>Alasan Cuti</th>
                <th>Status Semasa Cuti</th>
                <th>Tindakan</th>
            </tr>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($rows = mysqli_fetch_assoc($result)) {
                    $start_date = $rows["start_date"];
                    $last_date = $rows["last_date"];
                    $email = $rows["email"];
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
                    <td><?php echo ucwords($reason); ?></td> 
                    
                    <td>
  
              <?php 
                        if ($status == "pending") {
                            echo "<span style='color: blue;font-weight: bold;'>BELUM DIPROSES</span>";
                        } elseif ($status == "Accepted") {
                            echo "Terima";
                        } elseif ($status == "Canceled") {
                            echo "Batal";
                        } else {
                            echo ucfirst($status);
                        }
                    ?></td> 
                    <td>
                        <?php 
                           $view_icon = "<a href='view-leave.php?id={$id}' class='btn-sm btn-primary'> <span><i class='fa fa-eye'></i></span>  </a>";
                           $delete_icon = "<a href='#' onclick='showCancelAlert(this)' data-href='delete-leave.php?id={$id}' class='btn-sm btn-danger'> <span><i class='fa fa-trash'></i></span> </a>";
                            echo $view_icon . "  " .$delete_icon;
                        /* $upload_icon = "<a href='upload-file.php?id={$id}' class='btn-sm btn-primary'> <span><i class='fa fa-upload'></i></span>  </a>";*/
                        ?> 
                    </td>
                </tr>
            <?php
                    $i++;
                }
            } else {
                // Display a button to show the toast notification
                echo '<tr><td colspan="7">TIADA REKOD CUTI DITEMUI</td></tr>';
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        showToast('Tiada Cuti Yang Dimohon Oleh Anda!!', 'apply-leave.php');
                    });
                </script>";
            }
            ?>
        </table>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="toast"></div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showCancelAlert(element) {
        const href = element.getAttribute('data-href');
        const message = 'Adakah anda pasti untuk membatalkan permohonan cuti ini?';

        Swal.fire({
            title: 'Pengesahan',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak, Kembali'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;  // Proceed to the cancel/delete action
            }
        });
    }
</script>


<?php 
    require_once "include/footer.php";
?>
" . $upload_icon . "