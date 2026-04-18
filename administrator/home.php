<?php require_once "../includes/db.php";

session_start();

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];
$level = $_SESSION['level'];

$q_pemeliharaan = mysqli_query(
    $db,
    "SELECT COUNT(*) AS total 
     FROM pemeliharaan 
     WHERE status_penyelesaian IN ('Proses','Tunda','Gagal')"
);

$data = mysqli_fetch_assoc($q_pemeliharaan);
$notif_pemeliharaan = $data['total'] ?? 0;


?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="favicon.ico">
  <title>Aplikasi Manajemen Perangkat Information and Communication Technology (ICT) PT Pertamina EP Tanjung Field</title>
  <!-- Simple bar CSS -->
  <link rel="stylesheet" href="../css/simplebar.css">
  <!-- Fonts CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <!-- Icons CSS -->
  <link rel="stylesheet" href="../css/feather.css">
  <!-- Date Range Picker CSS -->
  <link rel="stylesheet" href="../css/daterangepicker.css">
  <!-- App CSS -->
  <link rel="stylesheet" href="../css/app-light.css" id="lightTheme">
  <link rel="stylesheet" href="../css/app-dark.css" id="darkTheme" disabled>
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="../css/dataTables.bootstrap4.css">
  <!-- Icons CSS -->
  <link rel="stylesheet" href="../css/select2.css">
  <link rel="stylesheet" href="../css/dropzone.css">
  <link rel="stylesheet" href="../css/uppy.min.css">
  <link rel="stylesheet" href="../css/jquery.steps.css">
  <link rel="stylesheet" href="../css/jquery.timepicker.css">
  <link rel="stylesheet" href="../css/quill.snow.css">
  <!-- Date Range Picker CSS -->
  <link rel="stylesheet" href="../css/daterangepicker.css">


</head>

<body class="vertical  light  ">
  <div class="wrapper">
    <nav class="topnav navbar navbar-light">
      <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
        
      </button>
      <ul class="nav">
        <li class="nav-item">
          <!--
          <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
            <i class="fe fe-sun fe-16"></i>
          </a>
        -->
        </li>
        <li class="nav-item dropdown">
          <!--
          <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="avatar avatar-sm mt-2">
              <img src=".././assets/avatars/face-3.jpg" alt="..." class="avatar-img rounded-circle">
            </span>
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
            <a class="dropdown-item" href="#">Profile</a>
            <a class="dropdown-item" href="#">Settings</a>
            <a class="dropdown-item" href="#">Activities</a>
          </div>
          -->
        </li>
      </ul>
    </nav>
    <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
  <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
    <i class="fe fe-x"></i>
  </a>

  <nav class="vertnav navbar navbar-light">

    <!-- Logo -->
    <div class="w-100 mb-4 d-flex flex-column align-items-center text-center">
      <img src="../assets/ptm.png" width="200" height="75" class="mb-2">
      <h2 class="h6 page-title mb-0">
        <code><b>PT PERTAMINA EP TANJUNG FIELD</b></code>
      </h2>
    </div>

    <!-- Dashboard -->
    <ul class="navbar-nav flex-fill w-100 mb-2">
      <li class="nav-item w-100">
        <a class="nav-link" href="home.php">
          <i class="fe fe-home fe-16"></i>
          <span class="ml-3 item-text">Dashboard</span>
        </a>
      </li>
    </ul>

    <!-- MASTER DATA -->
    <ul class="navbar-nav flex-fill w-100 mb-2">
      <li class="nav-item dropdown">
        <a href="#masterDataMenu" data-toggle="collapse" class="dropdown-toggle nav-link">
          <i class="fe fe-box fe-16"></i>
          <span class="ml-3 item-text">Master Data</span>
        </a>

        <ul class="collapse list-unstyled pl-4 w-100" id="masterDataMenu">
          <li><a class="nav-link pl-3" href="?page=data_karyawan">Karyawan</a></li>
          <li><a class="nav-link pl-3" href="?page=data_teknisi">Teknisi</a></li>
          <li><a class="nav-link pl-3" href="?page=data_perangkat">Perangkat</a></li>
          <li><a class="nav-link pl-3" href="?page=data_lokasi">Lokasi</a></li>
        </ul>
      </li>
    </ul>

    <!-- TRANSAKSI -->
    <ul class="navbar-nav flex-fill w-100 mb-2">
      <li class="nav-item dropdown">
        <a href="#transaksiMenu" data-toggle="collapse" class="dropdown-toggle nav-link">
          <i class="fe fe-layers fe-16"></i>
          <span class="ml-3 item-text">Manajemen</span>
        </a>

        <ul class="collapse list-unstyled pl-4 w-100" id="transaksiMenu">
          <li><a class="nav-link pl-3" href="?page=data_permintaan">Permintaan</a></li>
          <li><a class="nav-link pl-3" href="?page=data_pembelian">Pembelian</a></li>
          <li><a class="nav-link pl-3" href="?page=data_penerimaan">Penerimaan</a></li>
          <li><a class="nav-link pl-3" href="?page=data_penempatan">Penempatan</a></li>
        </ul>
      </li>
    </ul>

        <!-- Pemeliharaan -->
    <ul class="navbar-nav flex-fill w-200 mb-2">
      <li class="nav-item dropdown">
        <a href="#pemeliharaanMenu" data-toggle="collapse" class="dropdown-toggle nav-link">
          <i class="fe fe-layers fe-16"></i>
          <span class="ml-3 item-text">Pemeliharaan</span>
        </a>

        <ul class="collapse list-unstyled pl-4 w-200" id="pemeliharaanMenu">
          <li><a class="nav-link pl-3" href="?page=data_penjadwalan">Penjadwalan</a></li>
          <li><a class="nav-link pl-3" href="?page=data_pemeliharaan">Perawatan &nbsp;<span class="badge bg-danger"><?php echo $notif_pemeliharaan; ?></span></a></li>
          <li><a class="nav-link pl-3" href="?page=data_feedback">Feedback</a></li>
          <li><a class="nav-link pl-3" href="?page=data_monitoring">Monitoring</a></li>
          <li><a class="nav-link pl-3" href="?page=data_riwayat">Riwayat</a></li>
        </ul>
      </li>
    </ul>

    <!-- AUTENTIKASI -->
    <ul class="navbar-nav flex-fill w-100 mb-2">
      <li class="nav-item dropdown">
        <a href="#authMenu" data-toggle="collapse" class="dropdown-toggle nav-link">
          <i class="fe fe-user-check fe-16"></i>
          <span class="ml-3 item-text">Autentikasi</span>
        </a>

        <ul class="collapse list-unstyled pl-4 w-100" id="authMenu">
          <li><a class="nav-link pl-3" href="?page=data_users">Users</a></li>
        </ul>
      </li>
    </ul>

    <!-- LAPORAN -->
    <ul class="navbar-nav flex-fill w-100 mb-2">
      <li class="nav-item w-100">
        <a class="nav-link" href="?page=dashboard_laporan">
          <i class="fe fe-file fe-16"></i>
          <span class="ml-3 item-text">Laporan</span>
        </a>
      </li>
    </ul>

    <!-- LOGOUT -->
    <ul class="navbar-nav flex-fill w-100 mb-2">
      <li class="nav-item w-100">
        <a class="nav-link" href="../functions_logout.php">
          <i class="fe fe-log-out fe-16"></i>
          <span class="ml-3 item-text">Logout</span>
        </a>
      </li>
    </ul>

  </nav>
</aside>


    <?php
    if (isset($_GET['page'])) {
      include("route.php");
    } else {
      include("dashboard.php");
    }
    ?>


  </div> <!-- .wrapper -->
  <script src="../js/jquery.min.js"></script>
  <script src="../js/popper.min.js"></script>
  <script src="../js/moment.min.js"></script>
  <script src="../js/bootstrap.min.js"></script>
  <script src="../js/simplebar.min.js"></script>
  <script src='../js/daterangepicker.js'></script>
  <script src='../js/jquery.stickOnScroll.js'></script>
  <script src="../js/tinycolor-min.js"></script>
  <script src="../js/config.js"></script>
  <script src="../js/d3.min.js"></script>
  <script src="../js/topojson.min.js"></script>
  <script src="../js/datamaps.all.min.js"></script>
  <script src="../js/datamaps-zoomto.js"></script>
  <script src="../js/datamaps.custom.js"></script>
  <script src="../js/Chart.min.js"></script>
  <script src='../js/jquery.mask.min.js'></script>
  <script src='../js/select2.min.js'></script>
  <script src='../js/jquery.steps.min.js'></script>
  <script src='../js/jquery.validate.min.js'></script>
  <script src='../js/jquery.timepicker.js'></script>
  <script src='../js/dropzone.min.js'></script>
  <script src='../js/uppy.min.js'></script>
  <script src='../js/quill.min.js'></script>

  <script>
    /* defind global options */
    Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
    Chart.defaults.global.defaultFontColor = colors.mutedColor;
  </script>
  <script src="../js/gauge.min.js"></script>
  <script src="../js/jquery.sparkline.min.js"></script>
  <script src="../js/apexcharts.min.js"></script>
  <script src="../js/apexcharts.custom.js"></script>
  <script src="../js/apps.js"></script>
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'UA-56159088-1');
  </script>
  <script src='../js/jquery.dataTables.min.js'></script>
  <script src='../js/dataTables.bootstrap4.min.js'></script>
  <script>
    $('#dataTable-1').DataTable({
      autoWidth: true,
      "lengthMenu": [
        [16, 32, 64, -1],
        [16, 32, 64, "All"]
      ]
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    document.getElementById('sendMessageForm').addEventListener('submit', function(e) {
      e.preventDefault();

      var userId = document.getElementById('user_id').value;
      var message = document.getElementById('message').value;

      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'path/to/your/php/script.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function() {
        if (xhr.status === 200) {
          alert('Message sent: ' + xhr.responseText);
        } else {
          alert('Request failed. Returned status of ' + xhr.status);
        }
      };
      xhr.send('user_id=' + userId + '&message=' + message);
    });
  </script>


</body>

</html>