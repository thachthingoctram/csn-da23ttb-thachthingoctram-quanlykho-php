<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/products/model.php';

// Lấy dữ liệu để hiển thị
$products = fw_products_get_all($pdo);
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
 <title>Quản lý sản phẩm - Fashion Warehouse</title>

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
     <h1 class="h5 mb-0 text-gray-800">Quản lý sản phẩm <?= get_role_badge() ?></h1>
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
      <h1 class="h3 mb-0 text-gray-800">Quản lý sản phẩm</h1>
      <div>
       <?php if (can_create('products')): ?>
        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addProductModal">
         <i class="fas fa-plus fa-sm"></i> Thêm sản phẩm
        </button>
        <button class="btn btn-success btn-sm ml-2" data-toggle="modal" data-target="#addMultipleProductModal">
         <i class="fas fa-plus-circle fa-sm"></i> Thêm nhiều sản phẩm
        </button>
       <?php else: ?>
        <button class="btn btn-secondary btn-sm" disabled title="Không có quyền thêm sản phẩm">
         <i class="fas fa-lock fa-sm"></i> Thêm sản phẩm
        </button>
        <button class="btn btn-secondary btn-sm ml-2" disabled title="Không có quyền thêm nhiều sản phẩm">
         <i class="fas fa-lock fa-sm"></i> Thêm nhiều sản phẩm
        </button>
       <?php endif; ?>
      </div>
     </div>

     <!-- DataTable -->
     <div class="card shadow mb-4" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
      <div class="card-header py-3">
       <h6 class="m-0 font-weight-bold text-primary">Danh sách sản phẩm</h6>
      </div>
      <div class="card-body" style="flex: 1; overflow-y: auto;">
       <div class="table-responsive">
        <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
         <thead>
          <tr>
           <th>ID</th>
           <th>Ảnh</th>
           <th>Mã SP</th>
           <th>Tên sản phẩm</th>
           <th>Danh mục</th>
           <th>Giá</th>
           <th>Size</th>
           <th>Màu</th>
           <th>Thao tác</th>
          </tr>
         </thead>
         <tbody>
          <?php foreach ($products as $p): ?>
           <tr>
            <td><?php echo htmlspecialchars($p['id']); ?></td>
            <td>
             <?php if (!empty($p['image'])): ?>
              <img src="<?php echo htmlspecialchars($p['image']); ?>" class="img-thumbnail" style="max-width: 60px; max-height: 60px;">
             <?php else: ?>
              <span class="text-muted">-</span>
             <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($p['code']); ?></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category_name'] ?? ''); ?></td>
            <td><?php echo number_format($p['price'], 0, ',', '.'); ?> đ</td>
            <td><?php echo htmlspecialchars($p['size'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($p['color'] ?? ''); ?></td>
            <td>
             <?php if (can_update('products')): ?>
              <button class="btn btn-info btn-sm btn-edit"
               data-id="<?php echo $p['id']; ?>"
               data-code="<?php echo htmlspecialchars($p['code'], ENT_QUOTES); ?>"
               data-name="<?php echo htmlspecialchars($p['name'], ENT_QUOTES); ?>"
               data-category="<?php echo $p['category_id']; ?>"
               data-price="<?php echo $p['price']; ?>"
               data-size="<?php echo htmlspecialchars($p['size'] ?? '', ENT_QUOTES); ?>"
               data-color="<?php echo htmlspecialchars($p['color'] ?? '', ENT_QUOTES); ?>"
               data-description="<?php echo htmlspecialchars($p['description'] ?? '', ENT_QUOTES); ?>"
               data-image="<?php echo htmlspecialchars($p['image'] ?? '', ENT_QUOTES); ?>">
               <i class="fas fa-edit"></i> Sửa
              </button>
             <?php else: ?>
              <button class="btn btn-secondary btn-sm" disabled title="Không có quyền sửa">
               <i class="fas fa-lock"></i> Sửa
              </button>
             <?php endif; ?>

             <?php if (can_delete('products')): ?>
              <button class="btn btn-danger btn-sm btn-delete"
               data-id="<?php echo $p['id']; ?>"
               data-name="<?php echo htmlspecialchars($p['name'], ENT_QUOTES); ?>">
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

 <!-- Add Product Modal -->
 <div class="modal fade" id="addProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Thêm sản phẩm mới</h5>
     <button type="button" class="close" data-dismiss="modal">
      <span>&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/products/product_add.php" enctype="multipart/form-data">
     <div class="modal-body">
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Mã sản phẩm <span class="text-danger">*</span></label>
         <input type="text" class="form-control" name="code" required>
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Tên sản phẩm <span class="text-danger">*</span></label>
         <input type="text" class="form-control" name="name" required>
        </div>
       </div>
      </div>
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Danh mục <span class="text-danger">*</span></label>
         <select class="form-control" name="category_id" required>
          <option value="">-- Chọn --</option>
          <?php foreach ($categories as $cat): ?>
           <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
          <?php endforeach; ?>
         </select>
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Giá <span class="text-danger">*</span></label>
         <input type="number" class="form-control" name="price" min="0" step="500" required>
        </div>
       </div>
      </div>
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Size</label>
         <input type="text" class="form-control" name="size" placeholder="S, M, L, XL..." style="text-transform: uppercase;">
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Màu</label>
         <input type="text" class="form-control" name="color" placeholder="ĐEN, TRẮNG..." style="text-transform: uppercase;">
        </div>
       </div>
      </div>
      <div class="form-group">
       <label>Ảnh sản phẩm</label>
       <input type="file" class="form-control-file" id="add_image_input" name="image" accept="image/jpeg,image/png,image/webp">
       <small class="form-text text-muted">JPG, PNG, WEBP - Tối đa 2MB</small>
       <div id="add_image_preview" class="mt-2"></div>
      </div>
      <div class="form-group">
       <label>Mô tả</label>
       <textarea class="form-control" name="description" rows="2"></textarea>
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

 <!-- Add Multiple Products Modal -->
 <div class="modal fade" id="addMultipleProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-xl" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Thêm nhiều sản phẩm cùng lúc</h5>
     <button type="button" class="close" data-dismiss="modal">
      <span>&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/products/product_add_multiple.php" id="addMultipleForm">
     <div class="modal-body">
      <div class="table-responsive">
       <table class="table table-bordered table-sm" id="multipleProductTable">
        <thead class="thead-light">
         <tr>
          <th width="12%">Mã SP <span class="text-danger">*</span></th>
          <th width="18%">Tên SP <span class="text-danger">*</span></th>
          <th width="15%">Danh mục <span class="text-danger">*</span></th>
          <th width="12%">Giá <span class="text-danger">*</span></th>
          <th width="8%">Size</th>
          <th width="8%">Màu</th>
          <th width="22%">Mô tả</th>
          <th width="5%">
           <button type="button" class="btn btn-sm btn-success" id="addRowBtn" title="Thêm dòng">
            <i class="fas fa-plus"></i>
           </button>
          </th>
         </tr>
        </thead>
        <tbody id="productRowsMultiple">
         <tr class="product-row">
          <td><input type="text" class="form-control form-control-sm" name="products[0][code]" required></td>
          <td><input type="text" class="form-control form-control-sm" name="products[0][name]" required></td>
          <td>
           <select class="form-control form-control-sm" name="products[0][category_id]" required>
            <option value="">-- Chọn --</option>
            <?php foreach ($categories as $cat): ?>
             <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php endforeach; ?>
           </select>
          </td>
          <td><input type="number" class="form-control form-control-sm" name="products[0][price]" min="0" step="500" required></td>
          <td><input type="text" class="form-control form-control-sm text-uppercase" name="products[0][size]" placeholder="S, M..."></td>
          <td><input type="text" class="form-control form-control-sm text-uppercase" name="products[0][color]" placeholder="ĐEN..."></td>
          <td><input type="text" class="form-control form-control-sm" name="products[0][description]" placeholder="Mô tả..."></td>
          <td>
           <button type="button" class="btn btn-sm btn-danger remove-row" disabled title="Xóa dòng">
            <i class="fas fa-trash"></i>
           </button>
          </td>
         </tr>
        </tbody>
       </table>
      </div>
      <small class="text-muted">
       <i class="fas fa-info-circle"></i> Nhấn <i class="fas fa-plus text-success"></i> để thêm dòng mới, <i class="fas fa-trash text-danger"></i> để xóa dòng. Chú ý: Không hỗ trợ upload ảnh khi thêm nhiều.
      </small>
     </div>
     <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
      <button type="submit" class="btn btn-success">
       <i class="fas fa-save"></i> Lưu tất cả
      </button>
     </div>
    </form>
   </div>
  </div>
 </div>

 <!-- Edit Product Modal -->
 <div class="modal fade" id="editProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Sửa sản phẩm</h5>
     <button type="button" class="close" data-dismiss="modal">
      <span>&times;</span>
     </button>
    </div>
    <form method="POST" action="modules/products/product_edit.php" enctype="multipart/form-data">
     <input type="hidden" name="id" id="edit_id">
     <input type="hidden" name="current_image" id="edit_current_image">
     <div class="modal-body">
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Mã sản phẩm <span class="text-danger">*</span></label>
         <input type="text" class="form-control" name="code" id="edit_code" required>
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Tên sản phẩm <span class="text-danger">*</span></label>
         <input type="text" class="form-control" name="name" id="edit_name" required>
        </div>
       </div>
      </div>
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Danh mục <span class="text-danger">*</span></label>
         <select class="form-control" name="category_id" id="edit_category_id" required>
          <option value="">-- Chọn --</option>
          <?php foreach ($categories as $cat): ?>
           <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
          <?php endforeach; ?>
         </select>
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Giá <span class="text-danger">*</span></label>
         <input type="number" class="form-control" name="price" id="edit_price" min="0" step="500" required>
        </div>
       </div>
      </div>
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Size</label>
         <input type="text" class="form-control" name="size" id="edit_size" style="text-transform: uppercase;">
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Màu</label>
         <input type="text" class="form-control" name="color" id="edit_color" style="text-transform: uppercase;">
        </div>
       </div>
      </div>
      <div class="row">
       <div class="col-md-6">
        <div class="form-group">
         <label>Ảnh hiện tại</label>
         <div id="edit_image_preview"></div>
        </div>
       </div>
       <div class="col-md-6">
        <div class="form-group">
         <label>Đổi ảnh mới</label>
         <input type="file" class="form-control-file" id="edit_image_input" name="image" accept="image/jpeg,image/png,image/webp">
         <small class="form-text text-muted">Để trống nếu giữ nguyên</small>
         <div id="edit_image_preview_new" class="mt-2"></div>
        </div>
       </div>
      </div>
      <div class="form-group">
       <label>Mô tả</label>
       <textarea class="form-control" name="description" id="edit_description" rows="2"></textarea>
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
 <div class="modal fade" id="deleteProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
     <h5 class="modal-title">Xác nhận xóa</h5>
     <button class="close" type="button" data-dismiss="modal">
      <span aria-hidden="true">×</span>
     </button>
    </div>
    <div class="modal-body">
     Bạn có chắc chắn muốn xóa sản phẩm <strong id="deleteProductName"></strong>?
    </div>
    <div class="modal-footer">
     <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
     <a class="btn btn-danger" id="confirmDeleteProduct" href="#">Xóa</a>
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
   // Khởi tạo DataTable
   $('#productsTable').DataTable({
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

   // === Xử lý thêm nhiều sản phẩm ===
   let rowIndex = 1;
   const categoryOptions = `<?php
                            echo '<option value=\"\">-- Chọn --</option>';
                            foreach ($categories as $cat) {
                             echo '<option value=\"' . $cat['id'] . '\">' . htmlspecialchars($cat['name']) . '</option>';
                            }
                            ?>`;

   // Thêm dòng mới
   $('#addRowBtn').on('click', function() {
    const newRow = `
     <tr class="product-row">
      <td><input type="text" class="form-control form-control-sm" name="products[${rowIndex}][code]" required></td>
      <td><input type="text" class="form-control form-control-sm" name="products[${rowIndex}][name]" required></td>
      <td>
       <select class="form-control form-control-sm" name="products[${rowIndex}][category_id]" required>
        ${categoryOptions}
       </select>
      </td>
      <td><input type="number" class="form-control form-control-sm" name="products[${rowIndex}][price]" min="0" step="500" required></td>
      <td><input type="text" class="form-control form-control-sm text-uppercase" name="products[${rowIndex}][size]" placeholder="S, M..."></td>
      <td><input type="text" class="form-control form-control-sm text-uppercase" name="products[${rowIndex}][color]" placeholder="ĐEN..."></td>
      <td><input type="text" class="form-control form-control-sm" name="products[${rowIndex}][description]" placeholder="Mô tả..."></td>
      <td>
       <button type="button" class="btn btn-sm btn-danger remove-row" title="Xóa dòng">
        <i class="fas fa-trash"></i>
       </button>
      </td>
     </tr>
    `;
    $('#productRowsMultiple').append(newRow);
    rowIndex++;
    updateRemoveButtons();
   });

   // Xóa dòng
   $(document).on('click', '.remove-row', function() {
    if ($('.product-row').length > 1) {
     $(this).closest('tr').remove();
     updateRemoveButtons();
    }
   });

   // Cập nhật trạng thái nút xóa
   function updateRemoveButtons() {
    if ($('.product-row').length === 1) {
     $('.remove-row').prop('disabled', true);
    } else {
     $('.remove-row').prop('disabled', false);
    }
   }

   // Reset form khi đóng modal thêm nhiều
   $('#addMultipleProductModal').on('hidden.bs.modal', function() {
    $('#productRowsMultiple').html(`
     <tr class="product-row">
      <td><input type="text" class="form-control form-control-sm" name="products[0][code]" required></td>
      <td><input type="text" class="form-control form-control-sm" name="products[0][name]" required></td>
      <td>
       <select class="form-control form-control-sm" name="products[0][category_id]" required>
        ${categoryOptions}
       </select>
      </td>
      <td><input type="number" class="form-control form-control-sm" name="products[0][price]" min="0" step="500" required></td>
      <td><input type="text" class="form-control form-control-sm text-uppercase" name="products[0][size]" placeholder="S, M..."></td>
      <td><input type="text" class="form-control form-control-sm text-uppercase" name="products[0][color]" placeholder="ĐEN..."></td>
      <td><input type="text" class="form-control form-control-sm" name="products[0][description]" placeholder="Mô tả..."></td>
      <td>
       <button type="button" class="btn btn-sm btn-danger remove-row" disabled title="Xóa dòng">
        <i class="fas fa-trash"></i>
       </button>
      </td>
     </tr>
    `);
    rowIndex = 1;
   });

   // Xử lý nút Edit - load dữ liệu vào modal
   $(document).on('click', '.btn-edit', function() {
    $('#edit_id').val($(this).data('id'));
    $('#edit_code').val($(this).data('code'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_category_id').val($(this).data('category'));
    $('#edit_price').val($(this).data('price'));
    $('#edit_size').val($(this).data('size'));
    $('#edit_color').val($(this).data('color'));
    $('#edit_description').val($(this).data('description'));

    // Hiển thị ảnh hiện tại
    const image = $(this).data('image');
    $('#edit_current_image').val(image);
    if (image) {
     $('#edit_image_preview').html('<img src="' + image + '" class="img-thumbnail" style="max-width: 200px;">');
    } else {
     $('#edit_image_preview').html('<p class="text-muted">Chưa có ảnh</p>');
    }

    $('#editProductModal').modal('show');
   });

   // Xử lý nút Delete - hiển thị modal xác nhận
   $(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    $('#deleteProductName').text(name);
    $('#confirmDeleteProduct').attr('href', 'modules/products/product_delete.php?id=' + id);
    $('#deleteProductModal').modal('show');
   });

   // Preview ảnh khi chọn file trong Add Product Modal
   $('#add_image_input').on('change', function(e) {
    const file = e.target.files[0];
    if (file) {
     const reader = new FileReader();
     reader.onload = function(e) {
      $('#add_image_preview').html('<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px;">');
     };
     reader.readAsDataURL(file);
    } else {
     $('#add_image_preview').html('');
    }
   });

   // Preview ảnh khi chọn file trong Edit Product Modal
   $('#edit_image_input').on('change', function(e) {
    const file = e.target.files[0];
    if (file) {
     const reader = new FileReader();
     reader.onload = function(e) {
      $('#edit_image_preview_new').html('<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px;">');
     };
     reader.readAsDataURL(file);
    } else {
     $('#edit_image_preview_new').html('');
    }
   });

   // Reset preview khi đóng modal Add
   $('#addProductModal').on('hidden.bs.modal', function() {
    $('#add_image_input').val('');
    $('#add_image_preview').html('');
   });

   // Reset preview khi đóng modal Edit
   $('#editProductModal').on('hidden.bs.modal', function() {
    $('#edit_image_input').val('');
    $('#edit_image_preview_new').html('');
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