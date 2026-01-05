<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/suppliers/model.php';

// Lấy dữ liệu để hiển thị
$suppliers = fw_suppliers_get_all($pdo);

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
 <title>Quản lý nhà cung cấp - Fashion Warehouse</title>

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
      <i class="fas fa-bars"></i>
     </button>

     <!-- Topbar Title -->
     <h1 class="h5 mb-0 text-gray-800">Quản lý nhà cung cấp <?= get_role_badge() ?> <?php if (!can_manage('suppliers')): ?><span class="badge badge-warning ml-2">Chỉ xem</span><?php endif; ?></h1>

     <!-- Topbar Navbar -->
     <ul class="navbar-nav ml-auto">

      <div class="topbar-divider d-none d-sm-block"></div>

      <!-- Nav Item - User Information -->
      <li class="nav-item dropdown no-arrow">
       <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
        <i class="fas fa-user-circle fa-2x"></i>
       </a>
       <!-- Dropdown - User Information -->
       <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="userDropdown">
        <a class="dropdown-item" href="#">
         <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
         Hồ sơ
        </a>
        <a class="dropdown-item" href="#">
         <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
         Cài đặt
        </a>
        <div class="dropdown-divider"></div>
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
      <h1 class="h3 mb-0 text-gray-800">Danh sách nhà cung cấp</h1>
      <?php if (can_manage('suppliers')): ?>
       <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addSupplierModal">
        <i class="fas fa-plus fa-sm"></i> Thêm nhà cung cấp
       </button>
      <?php else: ?>
       <button class="btn btn-secondary btn-sm" disabled title="Bạn chỉ có quyền xem">
        <i class="fas fa-lock fa-sm"></i> Thêm nhà cung cấp
       </button>
      <?php endif; ?>
     </div>

     <!-- DataTable -->
     <div class="card shadow mb-4" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
      <div class="card-header py-3">
       <h6 class="m-0 font-weight-bold text-primary">Danh sách nhà cung cấp</h6>
      </div>
      <div class="card-body" style="flex: 1; overflow-y: auto;">
       <div class="table-responsive">
        <table class="table table-bordered" id="suppliersTable" width="100%" cellspacing="0">
         <thead>
          <tr>
           <th>ID</th>
           <th>Tên nhà cung cấp</th>
           <th>Số điện thoại</th>
           <th>Email</th>
           <th>Địa chỉ</th>
           <th>Ghi chú</th>
           <th>Thao tác</th>
          </tr>
         </thead>
         <tbody>
          <?php foreach ($suppliers as $supplier): ?>
           <tr>
            <td><?php echo htmlspecialchars($supplier['id']); ?></td>
            <td><?php echo htmlspecialchars($supplier['name']); ?></td>
            <td><?php echo htmlspecialchars($supplier['phone'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($supplier['email'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($supplier['address'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($supplier['note'] ?? ''); ?></td>
            <td>
             <?php if (can_manage('suppliers')): ?>
              <button class="btn btn-info btn-sm btn-edit"
               data-id="<?php echo $supplier['id']; ?>"
               data-name="<?php echo htmlspecialchars($supplier['name'], ENT_QUOTES); ?>"
               data-phone="<?php echo htmlspecialchars($supplier['phone'] ?? '', ENT_QUOTES); ?>"
               data-email="<?php echo htmlspecialchars($supplier['email'] ?? '', ENT_QUOTES); ?>"
               data-address="<?php echo htmlspecialchars($supplier['address'] ?? '', ENT_QUOTES); ?>"
               data-note="<?php echo htmlspecialchars($supplier['note'] ?? '', ENT_QUOTES); ?>">
               <i class="fas fa-edit"></i> Sửa
              </button>
              <button class="btn btn-danger btn-sm btn-delete"
               data-id="<?php echo $supplier['id']; ?>"
               data-name="<?php echo htmlspecialchars($supplier['name'], ENT_QUOTES); ?>">
               <i class="fas fa-trash"></i> Xóa
              </button>
             <?php else: ?>
              <span class="text-muted"><i class="fas fa-eye"></i> Chỉ xem</span>
             <?php endif; ?>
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

 <!-- Add Supplier Modal -->
 <div class="modal fade" id="addSupplierModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Thêm nhà cung cấp mới</h5>
     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/suppliers/supplier_add.php">
     <div class="modal-body">
      <div class="form-group">
       <label>Tên nhà cung cấp <span class="text-danger">*</span></label>
       <input type="text" class="form-control" name="name" required>
      </div>
      <div class="form-group">
       <label>Số điện thoại</label>
       <input type="text" class="form-control" name="phone">
      </div>
      <div class="form-group">
       <label>Email</label>
       <input type="email" class="form-control" name="email">
      </div>
      <div class="form-group">
       <label>Địa chỉ</label>
       <textarea class="form-control" name="address" rows="2"></textarea>
      </div>
      <div class="form-group">
       <label>Ghi chú</label>
       <textarea class="form-control" name="note" rows="2"></textarea>
      </div>
     </div>
     <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
      <button type="submit" class="btn btn-primary">Thêm</button>
     </div>
    </form>
   </div>
  </div>
 </div>

 <!-- Edit Supplier Modal -->
 <div class="modal fade" id="editSupplierModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Sửa thông tin nhà cung cấp</h5>
     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/suppliers/supplier_edit.php">
     <input type="hidden" name="id" id="edit_id">
     <div class="modal-body">
      <div class="form-group">
       <label>Tên nhà cung cấp <span class="text-danger">*</span></label>
       <input type="text" class="form-control" name="name" id="edit_name" required>
      </div>
      <div class="form-group">
       <label>Số điện thoại</label>
       <input type="text" class="form-control" name="phone" id="edit_phone">
      </div>
      <div class="form-group">
       <label>Email</label>
       <input type="email" class="form-control" name="email" id="edit_email">
      </div>
      <div class="form-group">
       <label>Địa chỉ</label>
       <textarea class="form-control" name="address" id="edit_address" rows="2"></textarea>
      </div>
      <div class="form-group">
       <label>Ghi chú</label>
       <textarea class="form-control" name="note" id="edit_note" rows="2"></textarea>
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

 <!-- Delete Confirmation Modal -->
 <div class="modal fade" id="deleteSupplierModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Xác nhận xóa</h5>
     <button class="close" type="button" data-dismiss="modal">
      <span aria-hidden="true">×</span>
     </button>
    </div>
    <div class="modal-body">
     Bạn có chắc chắn muốn xóa nhà cung cấp <strong id="deleteSupplierName"></strong>?
    </div>
    <div class="modal-footer">
     <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
     <a class="btn btn-danger" id="confirmDeleteSupplier" href="#">Xóa</a>
    </div>
   </div>
  </div>
 </div>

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

 <!-- DataTables JavaScript -->
 <script src="assets/theme_bootstrap/vendor/datatables/jquery.dataTables.min.js"></script>
 <script src="assets/theme_bootstrap/vendor/datatables/dataTables.bootstrap4.min.js"></script>

 <script>
  $(document).ready(function() {
   // Khởi tạo DataTable với tiếng Việt
   $('#suppliersTable').DataTable({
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
     [0, "desc"]
    ]
   });

   // Xử lý nút Edit
   $('.btn-edit').on('click', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const phone = $(this).data('phone');
    const email = $(this).data('email');
    const address = $(this).data('address');
    const note = $(this).data('note');

    $('#edit_id').val(id);
    $('#edit_name').val(name);
    $('#edit_phone').val(phone);
    $('#edit_email').val(email);
    $('#edit_address').val(address);
    $('#edit_note').val(note);

    $('#editSupplierModal').modal('show');
   });

   // Xử lý nút Delete - hiển thị modal xác nhận
   $('.btn-delete').on('click', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    $('#deleteSupplierName').text(name);
    $('#confirmDeleteSupplier').attr('href', 'modules/suppliers/supplier_delete.php?id=' + id);
    $('#deleteSupplierModal').modal('show');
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
   const bgColor = type === 'success' ? '#28a745' : '#dc3545';
   const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

   const toast = $(`
   <div class="toast-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 500px;">
    <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show shadow-lg" role="alert" style="margin-bottom: 0; border-radius: 8px;">
     <i class="fas ${icon} mr-2"></i>
     <strong>${message}</strong>
     <button type="button" class="close" data-dismiss="alert">
      <span>&times;</span>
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