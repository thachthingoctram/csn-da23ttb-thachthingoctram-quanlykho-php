<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/stock/model.php';
require_once __DIR__ . '/modules/products/model.php';
require_once __DIR__ . '/modules/warehouses/model.php';

// Lấy dữ liệu để hiển thị
$stocks = fw_stock_get_all($pdo);
$products = fw_products_get_all($pdo);
$warehouses = fw_warehouses_get_all($pdo);

// Lấy thông báo từ session
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <title>Tồn kho - Fashion Warehouse</title>

 <!-- Custom fonts -->
 <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
 <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

 <!-- Custom styles -->
 <link href="assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">

 <!-- DataTables CSS -->
 <link href="assets/theme_bootstrap/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
 <div id="wrapper">

  <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

  <!-- Content Wrapper -->
  <div id="content-wrapper" class="d-flex flex-column" style="height: 100vh;">

   <!-- Main Content -->
   <div id="content" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">

    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

     <!-- Sidebar Toggle (Topbar) -->
     <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
      <i class="fa fa-bars"></i>
     </button>

     <!-- Topbar Title -->
     <h1 class="h5 mb-0 text-gray-800">Tồn kho</h1>

     <!-- Topbar Navbar -->
     <ul class="navbar-nav ml-auto">

      <div class="topbar-divider d-none d-sm-block"></div>

      <!-- Nav Item - User Information -->
      <li class="nav-item dropdown no-arrow">
       <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <i class="fas fa-user-circle fa-2x"></i>
       </a>
       <!-- Dropdown - User Information -->
       <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
         <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
         Đăng xuất
        </a>
       </div>
      </li>

     </ul>

    </nav>
    <!-- End of Topbar -->

    <!-- Begin Page Content -->
    <div class="container-fluid" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">

     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">Danh sách tồn kho</h1>
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#adjustStockModal">
       <i class="fas fa-edit fa-sm"></i> Điều chỉnh tồn kho
      </button>
     </div>

     <!-- DataTable -->
     <div class="card shadow mb-4" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
      <div class="card-header py-3">
       <h6 class="m-0 font-weight-bold text-primary">Tồn kho theo sản phẩm và kho</h6>
      </div>
      <div class="card-body" style="flex: 1; overflow-y: auto;">
       <div class="table-responsive">
        <table class="table table-bordered" id="stockTable" width="100%" cellspacing="0">
         <thead>
          <tr>
           <th>Kho</th>
           <th>Mã SP</th>
           <th>Tên sản phẩm</th>
           <th>Danh mục</th>
           <th>Size</th>
           <th>Màu</th>
           <th>Số lượng</th>
           <th>Thao tác</th>
          </tr>
         </thead>
         <tbody>
          <?php foreach ($stocks as $stock): ?>
           <tr class="<?php echo $stock['quantity'] <= 10 ? 'table-warning' : ''; ?>">
            <td><?php echo htmlspecialchars($stock['warehouse_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($stock['product_code'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($stock['product_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($stock['category_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($stock['size'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($stock['color'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
             <span class="badge badge-<?php echo $stock['quantity'] <= 10 ? 'warning' : 'success'; ?> badge-lg">
              <?php echo number_format($stock['quantity']); ?>
             </span>
            </td>
            <td>
             <button class="btn btn-info btn-sm btn-adjust"
              data-id="<?php echo htmlspecialchars($stock['id'], ENT_QUOTES, 'UTF-8'); ?>"
              data-product="<?php echo htmlspecialchars($stock['product_name'], ENT_QUOTES, 'UTF-8'); ?>"
              data-warehouse="<?php echo htmlspecialchars($stock['warehouse_name'], ENT_QUOTES, 'UTF-8'); ?>"
              data-quantity="<?php echo htmlspecialchars($stock['quantity'], ENT_QUOTES, 'UTF-8'); ?>">
              <i class="fas fa-edit"></i> Điều chỉnh
             </button>
            </td>
           </tr>
          <?php endforeach; ?>
         </tbody>
        </table>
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

 <!-- Adjust Stock Modal -->
 <div class="modal fade" id="adjustStockModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Điều chỉnh tồn kho</h5>
     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/stock/stock_adjust.php">
     <input type="hidden" name="stock_id" id="adjust_stock_id">
     <div class="modal-body">
      <div class="form-group">
       <label>Sản phẩm</label>
       <input type="text" class="form-control" id="adjust_product" readonly>
      </div>
      <div class="form-group">
       <label>Kho</label>
       <input type="text" class="form-control" id="adjust_warehouse" readonly>
      </div>
      <div class="form-group">
       <label for="adjust_quantity">Số lượng mới <span class="text-danger">*</span></label>
       <input type="number" class="form-control" id="adjust_quantity" name="quantity" min="0" required>
       <small class="form-text text-muted">Nhập số lượng tồn kho mới</small>
      </div>
     </div>
     <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
      <button type="submit" class="btn btn-primary">Cập nhật</button>
     </div>
    </form>
   </div>
  </div>
 </div>

 <!-- Logout Modal -->
 <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Bạn muốn đăng xuất?</h5>
     <button class="close" type="button" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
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

 <!-- DataTables JavaScript -->
 <script src="assets/theme_bootstrap/vendor/datatables/jquery.dataTables.min.js"></script>
 <script src="assets/theme_bootstrap/vendor/datatables/dataTables.bootstrap4.min.js"></script>

 <script>
  $(document).ready(function() {
   // Khởi tạo DataTable với tiếng Việt
   $('#stockTable').DataTable({
    "language": {
     "emptyTable": "Không có dữ liệu trong bảng",
     "info": "Hiển thị _START_ đến _END_ của _TOTAL_ mục",
     "infoEmpty": "Hiển thị 0 đến 0 của 0 mục",
     "infoFiltered": "(lọc từ _MAX_ mục)",
     "lengthMenu": "Hiển thị _MENU_ mục",
     "loadingRecords": "Đang tải...",
     "processing": "Đang xử lý...",
     "search": "Tìm kiếm:",
     "zeroRecords": "Không tìm thấy kết quả",
     "paginate": {
      "first": "Đầu",
      "last": "Cuối",
      "next": "Tiếp",
      "previous": "Trước"
     },
     "aria": {
      "sortAscending": ": Sắp xếp tăng dần",
      "sortDescending": ": Sắp xếp giảm dần"
     }
    },
    "pageLength": 25,
    "order": [
     [0, "asc"],
     [2, "asc"]
    ]
   });

   // Xử lý nút Điều chỉnh
   $('.btn-adjust').on('click', function() {
    const id = $(this).data('id');
    const product = $(this).data('product');
    const warehouse = $(this).data('warehouse');
    const quantity = $(this).data('quantity');

    $('#adjust_stock_id').val(id);
    $('#adjust_product').val(product);
    $('#adjust_warehouse').val(warehouse);
    $('#adjust_quantity').val(quantity);

    $('#adjustStockModal').modal('show');
   });

   // Hiển thị thông báo nổi (toast notification)
   <?php if ($success): ?>
    showToast('success', '<?php echo addslashes($success); ?>');
   <?php endif; ?>

   <?php if ($error): ?>
    showToast('error', '<?php echo addslashes($error); ?>');
   <?php endif; ?>
  });

  // Hàm hiển thị thông báo nổi
  function showToast(type, message) {
   const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

   const toast = $(`
   <div class="toast-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 500px;">
    <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show shadow-lg" role="alert" style="margin-bottom: 0; border-radius: 8px;">
     <i class="fas ${icon} mr-2"></i>
     <strong>${message}</strong>
     <button type="button" class="close" data-dismiss="alert">
      <span aria-hidden="true">&times;</span>
     </button>
    </div>
   </div>
  `);

   $('body').append(toast);

   // Tự động ẩn sau 5 giây
   setTimeout(function() {
    toast.fadeOut('slow', function() {
     $(this).remove();
    });
   }, 5000);
  }
 </script>

</body>

</html>