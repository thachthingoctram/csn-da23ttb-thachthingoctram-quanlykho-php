<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/categories/model.php';

// Lấy dữ liệu để hiển thị
$categories = fw_categories_get_all($pdo);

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
 <title>Quản lý danh mục - Fashion Warehouse</title>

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
     <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
      <i class="fas fa-bars"></i>
     </button>
     <h1 class="h5 mb-0 text-gray-800">Quản lý danh mục <?= get_role_badge() ?></h1>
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
    <div class="container-fluid" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">

     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">Quản lý danh mục</h1>
      <?php if (can_create('categories')): ?>
       <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addCategoryModal">
        <i class="fas fa-plus fa-sm"></i> Thêm danh mục
       </button>
      <?php else: ?>
       <button class="btn btn-secondary btn-sm" disabled title="Bạn không có quyền thêm danh mục">
        <i class="fas fa-lock fa-sm"></i> Thêm danh mục
       </button>
      <?php endif; ?>
     </div>

     <!-- DataTable -->
     <div class="card shadow mb-4" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
      <div class="card-header py-3">
       <h6 class="m-0 font-weight-bold text-primary">Danh sách danh mục</h6>
      </div>
      <div class="card-body" style="flex: 1; overflow-y: auto;">
       <div class="table-responsive">
        <table class="table table-bordered" id="categoriesTable" width="100%" cellspacing="0">
         <thead>
          <tr>
           <th>ID</th>
           <th>Tên danh mục</th>
           <th>Thao tác</th>
          </tr>
         </thead>
         <tbody>
          <?php foreach ($categories as $cat): ?>
           <tr>
            <td><?php echo htmlspecialchars($cat['id']); ?></td>
            <td><?php echo htmlspecialchars($cat['name']); ?></td>
            <td>
             <?php if (can_update('categories')): ?>
              <button class="btn btn-info btn-sm btn-edit"
               data-id="<?php echo $cat['id']; ?>"
               data-name="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES); ?>">
               <i class="fas fa-edit"></i> Sửa
              </button>
             <?php else: ?>
              <button class="btn btn-secondary btn-sm" disabled title="Không có quyền sửa">
               <i class="fas fa-lock"></i> Sửa
              </button>
             <?php endif; ?>

             <?php if (can_delete('categories')): ?>
              <button class="btn btn-danger btn-sm btn-delete"
               data-id="<?php echo $cat['id']; ?>"
               data-name="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES); ?>">
               <i class="fas fa-trash"></i> Xóa
              </button>
             <?php else: ?>
              <button class="btn btn-secondary btn-sm" disabled title="Không có quyền xóa">
               <i class="fas fa-lock"></i> Xóa
              </button>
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

 <!-- Add Category Modal -->
 <div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Thêm danh mục mới</h5>
     <button type="button" class="close" data-dismiss="modal">
      <span>&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/categories/category_add_multiple.php">
     <div class="modal-body">
      <div class="table-responsive">
       <table class="table table-bordered" id="categoriesAddTable">
        <thead>
         <tr>
          <th style="width: 80px;">STT</th>
          <th>Tên danh mục <span class="text-danger">*</span></th>
          <th style="width: 100px;">Thao tác</th>
         </tr>
        </thead>
        <tbody id="categoriesTableBody">
         <tr class="category-row">
          <td class="text-center">1</td>
          <td>
           <input type="text" class="form-control" name="categories[0][name]" required placeholder="Ví dụ: Áo thun">
          </td>
          <td class="text-center">
           <button type="button" class="btn btn-danger btn-sm remove-row">
            <i class="fas fa-trash"></i>
           </button>
          </td>
         </tr>
        </tbody>
       </table>
      </div>
      <button type="button" class="btn btn-info btn-sm" id="addRowBtn">
       <i class="fas fa-plus"></i> Thêm dòng
      </button>
     </div>
     <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
      <button type="submit" class="btn btn-primary">Thêm</button>
     </div>
    </form>
   </div>
  </div>
 </div>

 <!-- Edit Category Modal -->
 <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Sửa danh mục</h5>
     <button type="button" class="close" data-dismiss="modal">
      <span>&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/categories/category_edit.php">
     <input type="hidden" name="id" id="edit_id">
     <div class="modal-body">
      <div class="form-group">
       <label>Tên danh mục <span class="text-danger">*</span></label>
       <input type="text" class="form-control" name="name" id="edit_name" required>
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
 <div class="modal fade" id="deleteCategoryModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Xác nhận xóa</h5>
     <button class="close" type="button" data-dismiss="modal">
      <span aria-hidden="true">×</span>
     </button>
    </div>
    <div class="modal-body">
     Bạn có chắc chắn muốn xóa danh mục <strong id="deleteCategoryName"></strong>?
    </div>
    <div class="modal-footer">
     <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
     <a class="btn btn-danger" id="confirmDeleteCategory" href="#">Xóa</a>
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

 <!-- DataTables -->
 <link href="assets/theme_bootstrap/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
 <script src="assets/theme_bootstrap/vendor/datatables/jquery.dataTables.min.js"></script>
 <script src="assets/theme_bootstrap/vendor/datatables/dataTables.bootstrap4.min.js"></script>

 <script>
  $(document).ready(function() {
   // Khởi tạo DataTable
   $('#categoriesTable').DataTable({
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
    "search": {
     "caseInsensitive": true,
     "regex": false,
     "smart": true
    },
    "pageLength": 25,
    "order": [
     [0, "asc"]
    ]
   });

   // Xử lý nút Edit
   $('.btn-edit').on('click', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');

    $('#edit_id').val(id);
    $('#edit_name').val(name);

    $('#editCategoryModal').modal('show');
   });

   // Xử lý nút Delete - hiển thị modal xác nhận
   $('.btn-delete').on('click', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    $('#deleteCategoryName').text(name);
    $('#confirmDeleteCategory').attr('href', 'modules/categories/category_delete.php?id=' + id);
    $('#deleteCategoryModal').modal('show');
   });

   // Hiển thị thông báo nổi (toast notification)
   <?php if ($success): ?>
    showToast('success', '<?php echo addslashes($success); ?>');
   <?php endif; ?>

   <?php if ($error): ?>
    showToast('error', '<?php echo addslashes($error); ?>');
   <?php endif; ?>

   // === Xử lý thêm nhiều danh mục ===
   let rowIndex = 1;

   // Nút thêm dòng
   $('#addRowBtn').on('click', function() {
    const newRow = `
     <tr class="category-row">
      <td class="text-center">${rowIndex + 1}</td>
      <td>
       <input type="text" class="form-control" name="categories[${rowIndex}][name]" required placeholder="Ví dụ: Áo thun">
      </td>
      <td class="text-center">
       <button type="button" class="btn btn-danger btn-sm remove-row">
        <i class="fas fa-trash"></i>
       </button>
      </td>
     </tr>
    `;

    $('#categoriesTableBody').append(newRow);
    rowIndex++;
    updateRemoveButtons();
   });

   // Nút xóa dòng
   $(document).on('click', '.remove-row', function() {
    if ($('.category-row').length > 1) {
     $(this).closest('tr').remove();
     // Cập nhật STT
     $('.category-row').each(function(index) {
      $(this).find('td:first').text(index + 1);
     });
    }
    updateRemoveButtons();
   });

   // Cập nhật trạng thái nút xóa
   function updateRemoveButtons() {
    if ($('.category-row').length === 1) {
     $('.remove-row').prop('disabled', true);
    } else {
     $('.remove-row').prop('disabled', false);
    }
   }

   // Reset form khi đóng modal
   $('#addCategoryModal').on('hidden.bs.modal', function() {
    $('#categoriesTableBody').html(`
     <tr class="category-row">
      <td class="text-center">1</td>
      <td>
       <input type="text" class="form-control" name="categories[0][name]" required placeholder="Ví dụ: Áo thun">
      </td>
      <td class="text-center">
       <button type="button" class="btn btn-danger btn-sm remove-row">
        <i class="fas fa-trash"></i>
       </button>
      </td>
     </tr>
    `);
    rowIndex = 1;
    updateRemoveButtons();
   });

   updateRemoveButtons();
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