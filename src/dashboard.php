<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/modules/dashboard/model.php';

$stats = fw_get_dashboard_stats($pdo);
$totalProducts = $stats['totalProducts'];
$todayImports  = $stats['todayImports'];
$todayExports  = $stats['todayExports'];
$lowStockCount = $stats['lowStockCount'];

// Lấy dữ liệu cho biểu đồ
$chartImportExport = fw_get_chart_import_export_7days($pdo);
$chartProductsByCategory = fw_get_chart_products_by_category($pdo);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <title>Dashboard - Fashion Warehouse</title>

 <!-- Custom fonts -->
 <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
 <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

 <!-- Custom styles -->
 <link href="assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
 <div id="wrapper">

  <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

  <!-- Content Wrapper -->
  <div id="content-wrapper" class="d-flex flex-column">

   <!-- Main Content -->
   <div id="content">

    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
     <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
      <i class="fas fa-bars"></i>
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

     <!-- Content Row - Charts -->
     <div class="row">

      <!-- Biểu đồ Nhập/Xuất 7 ngày -->
      <div class="col-xl-8 col-lg-7">
       <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
         <h6 class="m-0 font-weight-bold text-primary">Thống kê nhập/xuất 7 ngày gần đây</h6>
        </div>
        <div class="card-body">
         <div class="chart-area">
          <canvas id="chartImportExport"></canvas>
         </div>
        </div>
       </div>
      </div>

      <!-- Biểu đồ sản phẩm theo danh mục -->
      <div class="col-xl-4 col-lg-5">
       <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
         <h6 class="m-0 font-weight-bold text-primary">Sản phẩm theo danh mục</h6>
        </div>
        <div class="card-body">
         <div class="chart-pie pt-4 pb-2">
          <canvas id="chartProductsByCategory"></canvas>
         </div>
         <div class="mt-4 text-center small">
          <span class="mr-2">
           <i class="fas fa-circle text-primary"></i> Top danh mục
          </span>
         </div>
        </div>
       </div>
      </div>

     </div>

    </div>
    <!-- End Page Content -->

   </div>
   <!-- End Main Content -->

   <!-- Footer -->
   <footer class="sticky-footer bg-white" style="padding: 0.5rem 0;">
    <div class="container my-auto">
     <div class="copyright text-center my-auto" style="font-size: 0.75rem;">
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
     <a class="btn btn-primary" href="logout.php">Đăng xuất</a>
    </div>
   </div>
  </div>
 </div>

 <!-- Scroll to Top -->
 <a class="scroll-to-top rounded" href="#page-top">
  <i class="fas fa-angle-up"></i>
 </a>

 <!-- Bootstrap core JavaScript-->
 <script src="assets/theme_bootstrap/vendor/jquery/jquery.min.js"></script>
 <script src="assets/theme_bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

 <!-- Core plugin JavaScript-->
 <script src="assets/theme_bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

 <!-- Custom scripts for all pages-->
 <script src="assets/theme_bootstrap/js/sb-admin-2.min.js"></script>

 <!-- Chart.js -->
 <script src="assets/theme_bootstrap/vendor/chart.js/Chart.min.js"></script>

 <!-- Chart scripts -->
 <script>
  // Biểu đồ Nhập/Xuất 7 ngày
  var ctxImportExport = document.getElementById('chartImportExport').getContext('2d');
  var chartImportExport = new Chart(ctxImportExport, {
   type: 'line',
   data: {
    labels: <?= json_encode($chartImportExport['labels']) ?>,
    datasets: [{
     label: 'Phiếu nhập',
     data: <?= json_encode($chartImportExport['imports']) ?>,
     backgroundColor: 'rgba(28, 200, 138, 0.1)',
     borderColor: 'rgba(28, 200, 138, 1)',
     borderWidth: 2,
     pointRadius: 3,
     pointBackgroundColor: 'rgba(28, 200, 138, 1)',
     pointBorderColor: 'rgba(28, 200, 138, 1)',
     pointHoverRadius: 5,
     pointHoverBackgroundColor: 'rgba(28, 200, 138, 1)',
     pointHoverBorderColor: 'rgba(28, 200, 138, 1)',
     pointHitRadius: 10,
     pointBorderWidth: 2,
    }, {
     label: 'Phiếu xuất',
     data: <?= json_encode($chartImportExport['exports']) ?>,
     backgroundColor: 'rgba(54, 185, 204, 0.1)',
     borderColor: 'rgba(54, 185, 204, 1)',
     borderWidth: 2,
     pointRadius: 3,
     pointBackgroundColor: 'rgba(54, 185, 204, 1)',
     pointBorderColor: 'rgba(54, 185, 204, 1)',
     pointHoverRadius: 5,
     pointHoverBackgroundColor: 'rgba(54, 185, 204, 1)',
     pointHoverBorderColor: 'rgba(54, 185, 204, 1)',
     pointHitRadius: 10,
     pointBorderWidth: 2,
    }]
   },
   options: {
    maintainAspectRatio: false,
    layout: {
     padding: {
      left: 10,
      right: 25,
      top: 25,
      bottom: 0
     }
    },
    scales: {
     xAxes: [{
      gridLines: {
       display: false,
       drawBorder: false
      },
      ticks: {
       maxTicksLimit: 7
      }
     }],
     yAxes: [{
      ticks: {
       maxTicksLimit: 5,
       padding: 10,
       beginAtZero: true,
       callback: function(value, index, values) {
        return value;
       }
      },
      gridLines: {
       color: "rgb(234, 236, 244)",
       zeroLineColor: "rgb(234, 236, 244)",
       drawBorder: false,
       borderDash: [2],
       zeroLineBorderDash: [2]
      }
     }]
    },
    legend: {
     display: true,
     position: 'top'
    },
    tooltips: {
     backgroundColor: "rgb(255,255,255)",
     bodyFontColor: "#858796",
     titleMarginBottom: 10,
     titleFontColor: '#6e707e',
     titleFontSize: 14,
     borderColor: '#dddfeb',
     borderWidth: 1,
     xPadding: 15,
     yPadding: 15,
     displayColors: true,
     intersect: false,
     mode: 'index',
     caretPadding: 10
    }
   }
  });

  // Biểu đồ tròn sản phẩm theo danh mục
  var ctxCategory = document.getElementById('chartProductsByCategory').getContext('2d');
  var chartCategory = new Chart(ctxCategory, {
   type: 'doughnut',
   data: {
    labels: <?= json_encode($chartProductsByCategory['labels']) ?>,
    datasets: [{
     data: <?= json_encode($chartProductsByCategory['values']) ?>,
     backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
     hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617', '#60616f'],
     hoverBorderColor: "rgba(234, 236, 244, 1)",
    }]
   },
   options: {
    maintainAspectRatio: false,
    tooltips: {
     backgroundColor: "rgb(255,255,255)",
     bodyFontColor: "#858796",
     borderColor: '#dddfeb',
     borderWidth: 1,
     xPadding: 15,
     yPadding: 15,
     displayColors: true,
     caretPadding: 10,
    },
    legend: {
     display: true,
     position: 'bottom'
    },
    cutoutPercentage: 60,
   }
  });
 </script>

</body>

</html>