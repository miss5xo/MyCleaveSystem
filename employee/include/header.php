<?php 
    session_start();
    if( empty($_SESSION["email_emp"]) ){
        header("Location: ./login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title> Pekerja myCleave</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <link href="../resorce/css/style.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.slim.min.js"></script>

    <style> 
     
    <style>
        /* Default styling (Desktop) */
        body {
            font-size: 16px;
        }

        .menu-icon {
            font-size: 1.5rem;
        }

        h2 {
            font-size: 2rem;
        }

        .nav-text {
            font-size: 0.9rem;
        }

        /* Responsif untuk tablet */
        @media (max-width: 992px) and (min-width: 768px) {
            body {
                font-size: 14px;
            }

            .menu-icon {
                font-size: 1.3rem;
            }

            h2 {
                font-size: 1.8rem;
            }

            .nav-text {
                font-size: 0.95rem;
            }
        }

        /* Responsif untuk telefon bimbit */
        @media (max-width: 767px) {
            body {
                font-size: 12px;
            }

            .menu-icon {
                font-size: 1.1rem;
            }

            h2 {
                font-size: 1.6rem;
            }

            .nav-text {
                font-size: 0.9rem;
            }

            .nk-nav-scroll ul {
                padding: 10px;
            }
        }
    </style>
    </style>

</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <!-- <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div> -->
    <!--*******************
        Preloader end
    ********************-->

     





    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        <!-- ***********************************-->
        <div class="nav-header">

             <div class="brand-logo">
                <a >
                    <span class="brand-title">
                   
                    </span>
                </a>
            </div> 
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">    
            <div class="header-content clearfix">
                
                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon"><i class="icon-menu"></i></span>
                    </div>
                </div>
               <div class="text-center">
                <h2 class="pt-3"> Sistem Cuti Pekerja myCleave </h2>
                 </div>
                
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                   <br> <br>       
                    <li>
                        <a href="./dashboard.php"  >
                            <i class="bi bi-house-door-fill menu-icon"></i><span class="nav-text">HALAMAN UTAMA</span>
                        </a>
                    </li>

                    <li>
                        <a href="./leave-status.php" >
                            <i class="fa fa-tasks menu-icon"></i><span class="nav-text">STATUS CUTI</span>
                        </a>
                    </li>

                    <li>
                        <a href="./apply-leave.php" >
                            <i class="bi bi-pencil-square menu-icon"></i><span class="nav-text">PERMOHONAN CUTI</span>
                        </a>
                    </li>

                  <!--  <li>
                        <a href="./view-employee.php" >
                            <i class="fa fa-list-ul menu-icon"></i><span class="nav-text">Keseluruhan Pekerja</span>
                        </a>
                    </li>-->

                    <li>
                        <a href="./leave-history.php" >
                            <i class="fa fa-list-ul menu-icon"></i><span class="nav-text">REKOD CUTI</span>
                        </a>
                    </li>

                    <li>
                        <a href="./profile.php"  >

                            <i class="fa fa-user menu-icon"></i><span class="nav-text">PROFIL PEKERJA</span>
                        </a>
                    </li>              
                    
                    <li>
                        <a href="./logout.php" >
                            <i class="icon-logout menu-icon"></i><span class="nav-text">LOG KELUAR</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">



        <div class="modal fade" id="showModal" data-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div id="modalHead" class="modal-header">
                    <button id="modal_cross_btn" type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span  aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body">
                    <p id="addMsg" class="text-center font-weight-bold"></p>
                </div>
                <div class="modal-footer ">
                    <div class="mx-auto">
                        <a type="button" id="linkBtn" href="#" class="btn btn-primary" >Add Expense For the Day</a>
                        <a type="button" id="closeBtn" href="#" data-dismiss="modal" class="btn btn-primary">Close</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
            
            <!-- row -->

            <div class="container-fluid">

            