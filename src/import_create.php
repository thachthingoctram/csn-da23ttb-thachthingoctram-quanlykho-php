<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/import/model.php';
require_once __DIR__ . '/modules/suppliers/model.php';
require_once __DIR__ . '/modules/warehouses/model.php';
require_once __DIR__ . '/modules/products/model.php';

// Check login
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}

// Kiểm tra quyền tạo phiếu nhập
if (!can_create('import')) {
  $_SESSION['error'] = 'Bạn không có quyền tạo phiếu nhập kho!';
  header('Location: import.php');
  exit();
}

// Get data for form
$suppliers = fw_suppliers_get_all($pdo);
$warehouses = fw_warehouses_get_all($pdo);
$products = fw_products_get_all($pdo);

// Generate new code
$new_code = fw_import_generate_code($pdo);

// Get messages
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Tạo phiếu nhập kho - Fashion Warehouse</title>

  <!-- Custom fonts -->
  <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles -->
  <link href="assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">

  <style>
    .product-row {
      background-color: #f8f9fc;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 5px;
      border: 1px solid #e3e6f0;
    }

    .remove-btn {
      cursor: pointer;
    }

    .product-price-info {
      font-size: 0.85rem;
      margin-top: 5px;
      color: #1cc88a;
    }
  </style>
</head>

<body id="page-top">
  <div id="wrapper">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
            <i class="fas fa-bars"></i>
          </button>
          <h1 class="h5 mb-0 text-gray-800">Tạo phiếu nhập kho</h1>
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
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tạo phiếu nhập kho</h1>
            <a href="import.php" class="btn btn-secondary btn-sm">
              <i class="fas fa-arrow-left fa-sm"></i> Quay lại
            </a>
          </div>

          <!-- Form -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Thông tin phiếu nhập</h6>
            </div>
            <div class="card-body">
              <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
              <?php endif; ?>

              <form method="POST" action="modules/import/import_add.php" id="importForm">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Mã phiếu nhập <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="code"
                        value="<?= htmlspecialchars($new_code, ENT_QUOTES) ?>"
                        readonly required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nhà phân phối <span class="text-danger">*</span></label>
                      <select class="form-control" name="supplier_id" required>
                        <option value="">-- Chọn nhà phân phối --</option>
                        <?php foreach ($suppliers as $supplier): ?>
                          <option value="<?= $supplier['id'] ?>">
                            <?= htmlspecialchars($supplier['name'], ENT_QUOTES) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Kho nhập <span class="text-danger">*</span></label>
                      <select class="form-control" name="warehouse_id" required>
                        <option value="">-- Chọn kho --</option>
                        <?php foreach ($warehouses as $warehouse): ?>
                          <option value="<?= $warehouse['id'] ?>">
                            <?= htmlspecialchars($warehouse['name'], ENT_QUOTES) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="font-weight-bold text-primary">Chi tiết sản phẩm nhập</h6>
                  <button type="button" class="btn btn-success btn-sm" id="addProductBtn">
                    <i class="fas fa-plus"></i> Thêm sản phẩm
                  </button>
                </div>

                <div id="productsContainer"></div>

                <div class="alert alert-info" id="emptyAlert">
                  <i class="fas fa-info-circle"></i> Nhấn "Thêm sản phẩm" để thêm sản phẩm vào phiếu nhập
                </div>

                <hr>

                <div class="form-group text-right">
                  <a href="import.php" class="btn btn-secondary">Hủy</a>
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu phiếu nhập
                  </button>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>

      <?php include __DIR__ . '/includes/footer.php'; ?>
    </div>
  </div>

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Xác nhận đăng xuất</h5>
          <button class="close" type="button" data-dismiss="modal">
            <span>×</span>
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

  <!-- Scroll to Top Button-->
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

  <script>
    var products = <?= json_encode($products) ?>;
    var productIndex = 0;

    $(document).ready(function() {
      // Add product row
      $('#addProductBtn').click(function() {
        addProductRow();
      });

      // Form submit validation
      $('#importForm').submit(function(e) {
        if ($('.product-row').length === 0) {
          e.preventDefault();
          alert('Vui lòng thêm ít nhất một sản phẩm!');
          return false;
        }
      });

      // Xử lý khi chọn sản phẩm - cập nhật danh sách còn lại và hiển thị giá
      $(document).on('change', '.product-select', function() {
        updateAvailableProducts();
        updateProductPrice($(this));
      });
    });

    // Cập nhật giá sản phẩm khi chọn
    function updateProductPrice($select) {
      const productId = $select.val();

      if (!productId) {
        $select.closest('.product-row').find('.product-price-info').html('');
        return;
      }

      const product = products.find(p => p.id == productId);
      const $productRow = $select.closest('.product-row');
      const $priceInput = $productRow.find('.price-input');

      if (product && product.price) {
        const price = parseFloat(product.price);
        const formattedPrice = price.toLocaleString('vi-VN', {
          minimumFractionDigits: 0,
          maximumFractionDigits: 0
        });

        // Hiển thị giá bán dưới dropdown sản phẩm
        $select.closest('.form-group').find('.product-price-info').html(
          '<i class="fas fa-tag"></i> Giá bán: <strong>' + formattedPrice + ' ₫</strong>'
        );

        // Tự động điền giá vào input giá nhập (user có thể sửa)
        if ($priceInput.val() === '' || $priceInput.val() === '0') {
          $priceInput.val(price);
        }
      } else {
        $select.closest('.form-group').find('.product-price-info').html('');
      }
    }

    // Cập nhật danh sách sản phẩm có sẵn
    function updateAvailableProducts() {
      // Lấy danh sách ID sản phẩm đã chọn
      var selectedProducts = [];
      $('.product-select').each(function() {
        var val = $(this).val();
        if (val) {
          selectedProducts.push(val);
        }
      });

      // Cập nhật từng dropdown
      $('.product-select').each(function() {
        var currentSelect = $(this);
        var currentValue = currentSelect.val();

        // Vô hiệu hóa các option đã chọn ở dropdown khác
        currentSelect.find('option').each(function() {
          var optionValue = $(this).val();
          if (optionValue && optionValue !== currentValue && selectedProducts.includes(optionValue)) {
            $(this).prop('disabled', true).addClass('text-muted');
          } else {
            $(this).prop('disabled', false).removeClass('text-muted');
          }
        });
      });
    }

    function addProductRow() {
      var html = '<div class="product-row" data-index="' + productIndex + '">' +
        '<div class="row">' +
        '<div class="col-md-5">' +
        '<div class="form-group">' +
        '<label>Sản phẩm <span class="text-danger">*</span></label>' +
        '<select class="form-control product-select" name="details[' + productIndex + '][product_id]" required>' +
        '<option value="">-- Chọn sản phẩm --</option>';

      products.forEach(function(product) {
        html += '<option value="' + product.id + '" ' +
          'data-code="' + product.code + '" ' +
          'data-name="' + product.name + '" ' +
          'data-price="' + (product.price || 0) + '" ' +
          'data-size="' + (product.size || '') + '" ' +
          'data-color="' + (product.color || '') + '">' +
          product.code + ' - ' + product.name +
          (product.size ? ' (' + product.size + ')' : '') +
          (product.color ? ' - ' + product.color : '') +
          '</option>';
      });

      html += '</select>' +
        '<div class="product-price-info"></div>' +
        '</div>' +
        '</div>' +
        '<div class="col-md-2">' +
        '<div class="form-group">' +
        '<label>Số lượng <span class="text-danger">*</span></label>' +
        '<input type="number" class="form-control" name="details[' + productIndex + '][quantity]" ' +
        'min="1" required>' +
        '</div>' +
        '</div>' +
        '<div class="col-md-3">' +
        '<div class="form-group">' +
        '<label>Giá nhập <span class="text-danger">*</span></label>' +
        '<input type="number" class="form-control price-input" name="details[' + productIndex + '][price]" ' +
        'min="0" step="0.01" required>' +
        '</div>' +
        '</div>' +
        '<div class="col-md-2">' +
        '<div class="form-group">' +
        '<label>&nbsp;</label>' +
        '<button type="button" class="btn btn-danger btn-block remove-btn" onclick="removeProductRow(' + productIndex + ')">' +
        '<i class="fas fa-trash"></i> Xóa' +
        '</button>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>';

      $('#productsContainer').append(html);
      $('#emptyAlert').hide();
      productIndex++;

      // Cập nhật danh sách sản phẩm có sẵn sau khi thêm dòng mới
      updateAvailableProducts();
    }

    function removeProductRow(index) {
      $('.product-row[data-index="' + index + '"]').remove();
      if ($('.product-row').length === 0) {
        $('#emptyAlert').show();
      }

      // Cập nhật lại danh sách sản phẩm có sẵn sau khi xóa
      updateAvailableProducts();
    }
  </script>
</body>

</html>