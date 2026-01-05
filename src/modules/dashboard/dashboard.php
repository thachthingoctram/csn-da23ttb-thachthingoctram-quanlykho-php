<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/model.php';

$stats = fw_get_dashboard_stats($pdo);
$totalProducts = $stats['totalProducts'];
$todayImports  = $stats['todayImports'];
$todayExports  = $stats['todayExports'];
$lowStockCount = $stats['lowStockCount'];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <title>Dashboard - Fashion Warehouse</title>

 <!-- Custom fonts -->
 <link href="../../assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
 <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

 <!-- Custom styles -->
 <link href="../../assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
 <div id="wrapper">

  <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>

  <!-- Content Wrapper -->
  <div id="content-wrapper" class="d-flex flex-column">

   <!-- Main Content -->
   <div id="content">

    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
     <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
      <i class="fa fa-bars"></i>
     </button>
     <h1 class="h5 mb-0 text-gray-800">Dashboard</h1>
     <ul class="navbar-nav ml-auto">
      <div class="topbar-divider d-none d-sm-block"></div>
      <li class="nav-item dropdown no-arrow">
       <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
        <i class="fas fa-user-circle fa-2x"></i>
       </a>
       <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
        <a class="dropdown-item" href="#">
         <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Hồ sơ
        </a>
        <a class="dropdown-item" href="#">
         <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i> Cài đặt
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
         <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Đăng xuất
        </a>
       </div>
      </li>
     </ul>
    </nav>

    <!-- Begin Page Content -->
    <div class="container-fluid">

     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
     </div>

     <!-- Content Row - Statistics Cards -->
     <div class="row">

      <!-- Total Products Card -->
      <div class="col-xl-3 col-md-6 mb-4">
       <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
         <div class="row no-gutters align-items-center">
          <div class="col mr-2">
           <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
            Tổng sản phẩm</div>
           <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($totalProducts); ?></div>
          </div>
          <div class="col-auto">
           <i class="fas fa-box fa-2x text-gray-300"></i>
          </div>
         </div>
        </div>
       </div>
      </div>

      <!-- Today's Imports Card -->
      <div class="col-xl-3 col-md-6 mb-4">
       <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
         <div class="row no-gutters align-items-center">
          <div class="col mr-2">
           <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
            Phiếu nhập hôm nay</div>
           <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($todayImports); ?></div>
          </div>
          <div class="col-auto">
           <i class="fas fa-file-import fa-2x text-gray-300"></i>
          </div>
         </div>
        </div>
       </div>
      </div>

      <!-- Today's Exports Card -->
      <div class="col-xl-3 col-md-6 mb-4">
       <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
         <div class="row no-gutters align-items-center">
          <div class="col mr-2">
           <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
            Phiếu xuất hôm nay</div>
           <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($todayExports); ?></div>
          </div>
          <div class="col-auto">
           <i class="fas fa-file-export fa-2x text-gray-300"></i>
          </div>
         </div>
        </div>
       </div>
      </div>

      <!-- Low Stock Card -->
      <div class="col-xl-3 col-md-6 mb-4">
       <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
         <div class="row no-gutters align-items-center">
          <div class="col mr-2">
           <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
            Sản phẩm sắp hết</div>
           <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($lowStockCount); ?></div>
          </div>
          <div class="col-auto">
           <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
          </div>
         </div>
        </div>
       </div>
      </div>

     </div>

     <!-- Content Row - Welcome Card -->
     <div class="row">
      <div class="col-12">
       <div class="card shadow mb-4">
        <div class="card-header py-3">
         <h6 class="m-0 font-weight-bold text-primary">Chào mừng đến hệ thống quản lý kho</h6>
        </div>
        <div class="card-body">
         <p>Sử dụng menu bên trái để quản lý sản phẩm, kho hàng, nhập xuất và các chức năng khác.</p>
         <p class="mb-0">Hệ thống đang hoạt động bình thường. Chúc bạn làm việc hiệu quả!</p>
        </div>
       </div>
      </div>
     </div>

    </div>
    <!-- End Page Content -->

   </div>
   <!-- End Main Content -->

   <!-- Footer -->
   <footer class="sticky-footer bg-white">
    <div class="container my-auto">
     <div class="copyright text-center my-auto">
      <span>Copyright &copy; Fashion Warehouse 2024</span>
     </div>
    </div>
   </footer>

  </div>
  <!-- End Content Wrapper -->

 </div>
 <!-- End Page Wrapper -->

 <!-- Logout Modal -->
 <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Bạn muốn đăng xuất?</h5>
     <button class="close" type="button" data-dismiss="modal">
      <span>&times;</span>
     </button>
    </div>
    <div class="modal-body">Chọn "Đăng xuất" bên dưới nếu bạn muốn kết thúc phiên làm việc.</div>
    <div class="modal-footer">
     <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
     <a class="btn btn-primary" href="../../logout.php">Đăng xuất</a>
    </div>
   </div>
  </div>
 </div>

 <!-- Scroll to Top -->
 <a class="scroll-to-top rounded" href="#page-top">
  <i class="fas fa-angle-up"></i>
 </a>

 <!-- Bootstrap core JavaScript-->
 <script src="../../assets/theme_bootstrap/vendor/jquery/jquery.min.js"></script>
 <script src="../../assets/theme_bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

 <!-- Core plugin JavaScript-->
 <script src="../../assets/theme_bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

 <!-- Custom scripts for all pages-->
 <script src="../../assets/theme_bootstrap/js/sb-admin-2.min.js"></script>

</body>

</html>