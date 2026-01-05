<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/export/model.php';

// Check login
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit();
}

// Get receipt ID
$id = $_GET['id'] ?? 0;
$receipt = fw_export_get_by_id($pdo, $id);

if (!$receipt) {
 $_SESSION['error'] = 'Không tìm thấy phiếu xuất!';
 header('Location: export.php');
 exit();
}

// Get receipt details
$details = fw_export_get_details($pdo, $id);

// Calculate totals
$total_quantity = 0;
$total_amount = 0;
foreach ($details as $detail) {
 $total_quantity += $detail['quantity'];
 $total_amount += $detail['quantity'] * $detail['price'];
}

$type_text = $receipt['type'] === 'sale' ? 'Xuất bán hàng' : 'Chuyển kho';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <title>Chi tiết phiếu xuất - Fashion Warehouse</title>

 <!-- Custom fonts -->
 <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

 <!-- Custom styles -->
 <link href="assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">

 <style>
  @media print {

   /* Ẩn các thành phần không cần in */
   .no-print {
    display: none !important;
   }

   /* Ẩn sidebar khi in */
   #accordionSidebar {
    display: none !important;
   }

   /* Reset layout cho print */
   body {
    margin: 0;
    padding: 20px;
    font-size: 12pt;
    background: white;
   }

   #wrapper {
    width: 100%;
    margin: 0;
    padding: 0;
   }

   #content-wrapper,
   #content,
   .container-fluid {
    margin: 0;
    padding: 0;
    width: 100%;
   }

   .print-content {
    box-shadow: none !important;
    border: none !important;
    margin: 0 !important;
    padding: 0 !important;
   }

   .card {
    box-shadow: none !important;
    border: none !important;
   }

   .card-body {
    padding: 0 !important;
   }

   /* Font size cho A4 */
   .table {
    font-size: 11pt;
   }

   .receipt-title {
    font-size: 20pt !important;
    margin-bottom: 5px !important;
   }

   /* Đảm bảo không bị ngắt trang giữa các phần */
   .receipt-header,
   .info-group,
   table {
    page-break-inside: avoid;
   }

   /* 2 div thông tin nằm ngang khi in */
   .receipt-info {
    display: flex !important;
    justify-content: space-between !important;
   }

   .receipt-info>div {
    flex: 1 !important;
    padding: 0 10px !important;
   }

   /* Đảm bảo 3 phần ký tên nằm ngang */
   .signatures-row {
    display: flex !important;
    justify-content: space-between !important;
    page-break-inside: avoid;
   }

   .signature-box {
    flex: 1 !important;
    text-align: center !important;
    padding: 0 10px !important;
   }
  }

  .receipt-header {
   border-bottom: 2px solid #4e73df;
   padding-bottom: 15px;
   margin-bottom: 20px;
  }

  .receipt-title {
   font-size: 24px;
   font-weight: bold;
   color: #4e73df;
   text-align: center;
  }

  .info-group {
   margin-bottom: 10px;
  }

  .info-label {
   font-weight: bold;
   color: #5a5c69;
  }

  .total-row {
   font-weight: bold;
   background-color: #f8f9fc;
  }
 </style>
</head>

<body id="page-top">
 <div id="wrapper">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>

  <div id="content-wrapper" class="d-flex flex-column">
   <div id="content">
    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow no-print">
     <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
      <i class="fas fa-bars"></i>
     </button>
     <h1 class="h5 mb-0 text-gray-800">Chi tiết phiếu xuất</h1>
     <ul class="navbar-nav ml-auto">
      <div class="topbar-divider d-none d-sm-block"></div>
      <li class="nav-item dropdown no-arrow">
       <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES); ?></span>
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

    <div class="container-fluid">
     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
      <h1 class="h3 mb-0 text-gray-800">Chi tiết phiếu xuất</h1>
      <div>
       <button onclick="window.print()" class="btn btn-success btn-sm">
        <i class="fas fa-print"></i> In phiếu
       </button>
       <a href="export.php" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Quay lại
       </a>
      </div>
     </div>

     <!-- Receipt Content -->
     <div class="card shadow mb-4 print-content">
      <div class="card-body">
       <!-- Header -->
       <div class="receipt-header">
        <div class="receipt-title">PHIẾU XUẤT KHO</div>
        <div class="text-center text-muted">Mã phiếu: <?= htmlspecialchars($receipt['code'], ENT_QUOTES) ?></div>
       </div>

       <!-- Receipt Info -->
       <div class="row mb-4 receipt-info">
        <div class="col-md-6">
         <div class="info-group">
          <span class="info-label">Loại xuất:</span>
          <?php if ($receipt['type'] === 'sale'): ?>
           <span class="badge badge-success">Xuất bán hàng</span>
          <?php else: ?>
           <span class="badge badge-info">Chuyển kho</span>
          <?php endif; ?>
         </div>
         <div class="info-group">
          <span class="info-label">Kho xuất:</span>
          <?= htmlspecialchars($receipt['warehouse_from_name'], ENT_QUOTES) ?>
         </div>
         <?php if ($receipt['type'] === 'transfer' && $receipt['warehouse_to']): ?>
          <div class="info-group">
           <span class="info-label">Kho nhận:</span>
           <?= htmlspecialchars($receipt['warehouse_to_name'] ?? 'N/A', ENT_QUOTES) ?>
          </div>
         <?php endif; ?>
        </div>
        <div class="col-md-6">
         <div class="info-group">
          <span class="info-label">Người tạo:</span>
          <?= htmlspecialchars($receipt['created_by_name'], ENT_QUOTES) ?>
         </div>
         <div class="info-group">
          <span class="info-label">Ngày tạo:</span>
          <?= date('d/m/Y H:i', strtotime($receipt['created_at'])) ?>
         </div>
        </div>
       </div>

       <!-- Products Table -->
       <h6 class="font-weight-bold text-primary mb-3">Chi tiết sản phẩm</h6>
       <div class="table-responsive">
        <table class="table table-bordered">
         <thead>
          <tr>
           <th width="50">STT</th>
           <th width="120">Mã SP</th>
           <th>Tên sản phẩm</th>
           <th width="120">Danh mục</th>
           <th width="80">Size</th>
           <th width="100">Màu sắc</th>
           <th width="80" class="text-right">SL</th>
           <th width="120" class="text-right">Đơn giá</th>
           <th width="140" class="text-right">Thành tiền</th>
          </tr>
         </thead>
         <tbody>
          <?php if (empty($details)): ?>
           <tr>
            <td colspan="9" class="text-center">Không có sản phẩm nào</td>
           </tr>
          <?php else: ?>
           <?php $stt = 1;
           foreach ($details as $detail): ?>
            <tr>
             <td class="text-center"><?= $stt++ ?></td>
             <td><?= htmlspecialchars($detail['product_code'], ENT_QUOTES) ?></td>
             <td><?= htmlspecialchars($detail['product_name'], ENT_QUOTES) ?></td>
             <td><?= htmlspecialchars($detail['category_name'] ?? 'N/A', ENT_QUOTES) ?></td>
             <td class="text-center"><?= htmlspecialchars($detail['size'] ?? '', ENT_QUOTES) ?></td>
             <td><?= htmlspecialchars($detail['color'] ?? '', ENT_QUOTES) ?></td>
             <td class="text-right"><?= number_format($detail['quantity']) ?></td>
             <td class="text-right"><?= number_format($detail['price'], 0, ',', '.') ?>đ</td>
             <td class="text-right"><?= number_format($detail['quantity'] * $detail['price'], 0, ',', '.') ?>đ</td>
            </tr>
           <?php endforeach; ?>
           <!-- Total Row -->
           <tr class="total-row">
            <td colspan="6" class="text-right">Tổng cộng:</td>
            <td class="text-right"><?= number_format($total_quantity) ?></td>
            <td></td>
            <td class="text-right"><?= number_format($total_amount, 0, ',', '.') ?>đ</td>
           </tr>
          <?php endif; ?>
         </tbody>
        </table>
       </div>

       <!-- Signatures -->
       <div class="row mt-5 signatures-row">
        <div class="col-4 text-center signature-box">
         <p class="font-weight-bold">Người lập phiếu</p>
         <p class="text-muted small">(Ký, ghi rõ họ tên)</p>
         <br><br>
         <p><?= htmlspecialchars($receipt['created_by_name'], ENT_QUOTES) ?></p>
        </div>
        <div class="col-4 text-center signature-box">
         <p class="font-weight-bold">Thủ kho</p>
         <p class="text-muted small">(Ký, ghi rõ họ tên)</p>
         <br><br>
         <p>...................................</p>
        </div>
        <div class="col-4 text-center signature-box">
         <p class="font-weight-bold">Giám đốc</p>
         <p class="text-muted small">(Ký, ghi rõ họ tên)</p>
         <br><br>
         <p>...................................</p>
        </div>
       </div>
      </div>
     </div>

    </div>
   </div>

   <?php include __DIR__ . '/includes/footer.php'; ?>
  </div>
 </div>

 <!-- Logout Modal -->
 <div class="modal fade no-print" id="logoutModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Xác nhận đăng xuất</h5>
     <button class="close" type="button" data-dismiss="modal"><span>×</span></button>
    </div>
    <div class="modal-body">Chọn "Đăng xuất" bên dưới nếu bạn muốn kết thúc phiên làm việc.</div>
    <div class="modal-footer">
     <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
     <a class="btn btn-primary" href="logout.php">Đăng xuất</a>
    </div>
   </div>
  </div>
 </div>

 <!-- Scroll to Top Button-->
 <a class="scroll-to-top rounded no-print" href="#page-top">
  <i class="fas fa-angle-up"></i>
 </a>

 <!-- Bootstrap core JavaScript-->
 <script src="assets/theme_bootstrap/vendor/jquery/jquery.min.js"></script>
 <script src="assets/theme_bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

 <!-- Core plugin JavaScript-->
 <script src="assets/theme_bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

 <!-- Custom scripts for all pages-->
 <script src="assets/theme_bootstrap/js/sb-admin-2.min.js"></script>
</body>

</html>