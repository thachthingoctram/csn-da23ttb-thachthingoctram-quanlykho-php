<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/export/model.php';
require_once __DIR__ . '/modules/warehouses/model.php';
require_once __DIR__ . '/modules/products/model.php';

// Check login
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}

// Kiểm tra quyền tạo phiếu xuất
if (!can_create('export')) {
  $_SESSION['error'] = 'Bạn không có quyền tạo phiếu xuất kho!';
  header('Location: export.php');
  exit();
}

// Get data for form
$warehouses = fw_warehouses_get_all($pdo);
$products = fw_products_get_all($pdo);

// Generate new code
$new_code = fw_export_generate_code($pdo);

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
  <title>Tạo phiếu xuất kho - Fashion Warehouse</title>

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

    .stock-info {
      font-size: 0.85rem;
      margin-top: 5px;
    }

    .stock-available {
      color: #1cc88a;
    }

    .stock-low {
      color: #f6c23e;
    }

    .stock-out {
      color: #e74a3b;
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
          <h1 class="h5 mb-0 text-gray-800">Tạo phiếu xuất kho</h1>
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
            <h1 class="h3 mb-0 text-gray-800">Tạo phiếu xuất kho</h1>
            <a href="export.php" class="btn btn-secondary btn-sm">
              <i class="fas fa-arrow-left fa-sm"></i> Quay lại
            </a>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger">
              <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>
          <?php endif; ?>

          <!-- Form -->
          <div class="card shadow mb-4">
            <div class="card-body">
              <form method="POST" action="modules/export/export_add.php" id="exportForm">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="code">Mã phiếu xuất <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="code" name="code" value="<?= htmlspecialchars($new_code, ENT_QUOTES) ?>" readonly required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="type">Loại xuất <span class="text-danger">*</span></label>
                      <select class="form-control" id="type" name="type" required>
                        <option value="">-- Chọn loại xuất --</option>
                        <option value="sale">Xuất bán hàng</option>
                        <option value="transfer">Chuyển kho</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="warehouse_from">Kho xuất <span class="text-danger">*</span></label>
                      <select class="form-control" id="warehouse_from" name="warehouse_from" required>
                        <option value="">-- Chọn kho xuất --</option>
                        <?php foreach ($warehouses as $warehouse): ?>
                          <option value="<?= $warehouse['id'] ?>"><?= htmlspecialchars($warehouse['name'], ENT_QUOTES) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group" id="warehouse_to_group" style="display:none;">
                      <label for="warehouse_to">Kho nhận <span class="text-danger">*</span></label>
                      <select class="form-control" id="warehouse_to" name="warehouse_to">
                        <option value="">-- Chọn kho nhận --</option>
                        <?php foreach ($warehouses as $warehouse): ?>
                          <option value="<?= $warehouse['id'] ?>"><?= htmlspecialchars($warehouse['name'], ENT_QUOTES) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>

                <hr>

                <h6 class="font-weight-bold text-primary">Chi tiết sản phẩm</h6>

                <div id="productsContainer"></div>

                <div id="emptyAlert" class="alert alert-warning">
                  <i class="fas fa-info-circle"></i> Chưa có sản phẩm nào. Nhấn "Thêm sản phẩm" để bắt đầu.
                </div>

                <button type="button" class="btn btn-success btn-sm" id="addProductBtn">
                  <i class="fas fa-plus"></i> Thêm sản phẩm
                </button>

                <hr class="mt-4">

                <div class="text-right">
                  <a href="export.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                  </a>
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu phiếu xuất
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
    var warehouses = <?= json_encode($warehouses) ?>;
    var productIndex = 0;

    $(document).ready(function() {
      // Add product row
      $('#addProductBtn').click(function() {
        addProductRow();
      });

      // Show/hide warehouse_to based on type
      $('#type').change(function() {
        if ($(this).val() === 'transfer') {
          $('#warehouse_to_group').show();
          $('#warehouse_to').prop('required', true);
        } else {
          $('#warehouse_to_group').hide();
          $('#warehouse_to').prop('required', false);
          $('#warehouse_to').val(''); // Clear value when not transfer
        }
      });

      // Update stock when warehouse changes
      $('#warehouse_from').change(function() {
        updateAllStock();
        updateWarehouseTo(); // Cập nhật danh sách kho nhận
      });

      // Form submit validation
      $('#exportForm').submit(function(e) {
        if ($('.product-row').length === 0) {
          e.preventDefault();
          alert('Vui lòng thêm ít nhất một sản phẩm!');
          return false;
        }

        // Check if transfer type has different warehouses
        if ($('#type').val() === 'transfer') {
          const warehouseFrom = $('#warehouse_from').val();
          const warehouseTo = $('#warehouse_to').val();

          if (!warehouseTo) {
            e.preventDefault();
            alert('Vui lòng chọn kho nhận khi chuyển kho!');
            return false;
          }

          if (warehouseFrom == warehouseTo) {
            e.preventDefault();
            alert('Kho xuất và kho nhận phải khác nhau!');
            return false;
          }
        }
      });

      // Xử lý khi chọn sản phẩm
      $(document).on('change', '.product-select', function() {
        updateAvailableProducts();
        updateProductStock($(this));
      });

      // Xử lý khi nhập số lượng
      $(document).on('input', '.quantity-input', function() {
        checkQuantity($(this));
      });
    });

    // Cập nhật danh sách kho nhận (loại bỏ kho xuất đã chọn)
    function updateWarehouseTo() {
      const warehouseFromId = $('#warehouse_from').val();
      const currentValue = $('#warehouse_to').val();

      // Rebuild warehouse_to options
      $('#warehouse_to').html('<option value="">-- Chọn kho nhận --</option>');

      warehouses.forEach(function(warehouse) {
        // Chỉ thêm kho nếu không phải là kho xuất đã chọn
        if (warehouse.id != warehouseFromId) {
          const selected = warehouse.id == currentValue ? ' selected' : '';
          $('#warehouse_to').append(
            '<option value="' + warehouse.id + '"' + selected + '>' +
            warehouse.name +
            '</option>'
          );
        }
      });
    }

    // Cập nhật danh sách sản phẩm có sẵn
    function updateAvailableProducts() {
      var selectedProducts = [];
      $('.product-select').each(function() {
        const val = $(this).val();
        if (val) selectedProducts.push(val);
      });

      $('.product-select').each(function() {
        const currentVal = $(this).val();
        const $select = $(this);

        $select.find('option').each(function() {
          const optVal = $(this).val();
          if (optVal && selectedProducts.includes(optVal) && optVal !== currentVal) {
            $(this).prop('disabled', true);
          } else {
            $(this).prop('disabled', false);
          }
        });
      });
    }

    // Kiểm tra tồn kho khi chọn sản phẩm
    function updateProductStock($select) {
      const productId = $select.val();
      const warehouseId = $('#warehouse_from').val();
      const index = $select.closest('.product-row').data('index');

      if (!productId || !warehouseId) {
        return;
      }

      $.ajax({
        url: 'modules/export/get_stock.php',
        type: 'POST',
        data: {
          product_id: productId,
          warehouse_id: warehouseId
        },
        dataType: 'json',
        success: function(response) {
          const stock = response.stock || 0;
          const importPrice = response.import_price || 0;
          const $productRow = $select.closest('.product-row');
          const $stockInfo = $productRow.find('.stock-info');
          const $quantityInput = $productRow.find('.quantity-input');
          const $priceInput = $productRow.find('.price-input');

          $quantityInput.attr('max', stock);

          if (stock > 0) {
            $stockInfo.html('<i class="fas fa-check-circle stock-available"></i> Tồn kho: <strong>' + stock + '</strong>');
          } else {
            $stockInfo.html('<i class="fas fa-times-circle stock-out"></i> <strong class="text-danger">Hết hàng</strong>');
          }

          // Hiển thị giá nhập và tự động điền vào input giá xuất
          if (importPrice > 0) {
            const formattedPrice = parseFloat(importPrice).toLocaleString('vi-VN', {
              minimumFractionDigits: 0,
              maximumFractionDigits: 0
            });
            $stockInfo.append(' | Giá nhập: <strong>' + formattedPrice + ' ₫</strong>');

            // Tự động điền giá nhập vào input giá xuất (user có thể sửa)
            if ($priceInput.val() === '' || $priceInput.val() === '0') {
              $priceInput.val(importPrice);
            }
          }
        },
      });
    }

    // Cập nhật tồn kho cho tất cả sản phẩm đã chọn
    function updateAllStock() {
      $('.product-select').each(function() {
        if ($(this).val()) {
          updateProductStock($(this));
        }
      });
    }

    // Kiểm tra số lượng nhập vào
    function checkQuantity($input) {
      const max = parseInt($input.attr('max')) || 0;
      const val = parseInt($input.val()) || 0;
      const $feedback = $input.closest('.product-row').find('.invalid-feedback');

      if (val > max) {
        $input.addClass('is-invalid');
        $feedback.text('Số lượng vượt quá tồn kho (' + max + ')').show();
      } else {
        $input.removeClass('is-invalid');
        $feedback.hide();
      }
    }

    function addProductRow() {
      var html = '<div class="product-row" data-index="' + productIndex + '">' +
        '<div class="row">' +
        '<div class="col-md-4">' +
        '<div class="form-group">' +
        '<label>Sản phẩm <span class="text-danger">*</span></label>' +
        '<select class="form-control product-select" name="details[' + productIndex + '][product_id]" required>' +
        '<option value="">-- Chọn sản phẩm --</option>';

      products.forEach(function(product) {
        html += '<option value="' + product.id + '">' + product.code + ' - ' + product.name +
          (product.size ? ' (' + product.size + ')' : '') +
          (product.color ? ' - ' + product.color : '') + '</option>';
      });

      html += '</select>' +
        '<div class="stock-info"></div>' +
        '</div>' +
        '</div>' +
        '<div class="col-md-2">' +
        '<div class="form-group">' +
        '<label>Số lượng <span class="text-danger">*</span></label>' +
        '<input type="number" class="form-control quantity-input" name="details[' + productIndex + '][quantity]" min="1" required>' +
        '<div class="invalid-feedback" style="display:none;"></div>' +
        '</div>' +
        '</div>' +
        '<div class="col-md-3">' +
        '<div class="form-group">' +
        '<label>Giá xuất <span class="text-danger">*</span></label>' +
        '<input type="number" class="form-control price-input" name="details[' + productIndex + '][price]" min="0" step="0.01" required>' +
        '</div>' +
        '</div>' +
        '<div class="col-md-3">' +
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

      updateAvailableProducts();
    }

    function removeProductRow(index) {
      $('.product-row[data-index="' + index + '"]').remove();
      if ($('.product-row').length === 0) {
        $('#emptyAlert').show();
      }
      updateAvailableProducts();
    }
  </script>
</body>

</html>