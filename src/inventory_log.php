<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/system/system_logs_model.php';

// Lấy tham số lọc
$filter_user = $_GET['user'] ?? '';
$filter_module = $_GET['module'] ?? '';
$filter_action = $_GET['action'] ?? '';
$filter_date_from = $_GET['date_from'] ?? '';
$filter_date_to = $_GET['date_to'] ?? '';

// Lấy dữ liệu log
$logs = fw_system_logs_get_all($pdo, $filter_user, $filter_module, $filter_action, $filter_date_from, $filter_date_to);

// Lấy danh sách để filter
$users = fw_system_logs_get_users($pdo);
$modules = fw_system_logs_get_modules($pdo);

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
  <title>Lịch sử hoạt động hệ thống - Fashion Warehouse</title>

  <!-- Custom fonts -->
  <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles -->
  <link href="assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link href="assets/theme_bootstrap/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <style>
    .change-import {
      color: #1cc88a;
      font-weight: bold;
    }

    .change-export {
      color: #e74a3b;
      font-weight: bold;
    }

    .change-adjust {
      color: #f6c23e;
      font-weight: bold;
    }

    .filter-section {
      background: #f8f9fc;
      padding: 1rem;
      border-radius: 0.35rem;
      margin-bottom: 1.5rem;
    }
  </style>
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
          <h1 class="h5 mb-0 text-gray-800">Lịch sử hoạt động hệ thống</h1>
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
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">

          <!-- Page Heading -->
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
              <!-- <i class="fas fa-history text-primary"></i>  -->
              Lịch sử hoạt động hệ thống
            </h1>
          </div>

          <!-- Filter Section -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter"></i> Bộ lọc
              </h6>
            </div>
            <div class="card-body">
              <form method="GET" action="" id="filterForm">
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Người dùng</label>
                      <select name="user" class="form-control">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($users as $u): ?>
                          <option value="<?= $u['id'] ?>" <?= $filter_user == $u['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['username']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Module</label>
                      <select name="module" class="form-control">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($modules as $m): ?>
                          <option value="<?= htmlspecialchars($m) ?>" <?= $filter_module == $m ? 'selected' : '' ?>>
                            <?= htmlspecialchars(ucfirst($m)) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Loại hành động</label>
                      <select name="action" class="form-control">
                        <option value="">-- Tất cả --</option>
                        <option value="create" <?= $filter_action == 'create' ? 'selected' : '' ?>>Tạo mới</option>
                        <option value="update" <?= $filter_action == 'update' ? 'selected' : '' ?>>Cập nhật</option>
                        <option value="delete" <?= $filter_action == 'delete' ? 'selected' : '' ?>>Xóa</option>
                        <option value="import" <?= $filter_action == 'import' ? 'selected' : '' ?>>Nhập kho</option>
                        <option value="export" <?= $filter_action == 'export' ? 'selected' : '' ?>>Xuất kho</option>
                        <option value="adjust" <?= $filter_action == 'adjust' ? 'selected' : '' ?>>Điều chỉnh</option>
                        <option value="login" <?= $filter_action == 'login' ? 'selected' : '' ?>>Đăng nhập</option>
                        <option value="logout" <?= $filter_action == 'logout' ? 'selected' : '' ?>>Đăng xuất</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Từ ngày</label>
                      <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filter_date_from) ?>">
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Đến ngày</label>
                      <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filter_date_to) ?>">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-search"></i> Lọc
                    </button>
                    <a href="inventory_log.php" class="btn btn-secondary">
                      <i class="fas fa-redo"></i> Đặt lại
                    </a>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- DataTable -->
          <div class="card shadow mb-4" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">
                Danh sách lịch sử (<?= count($logs) ?> bản ghi)
              </h6>
            </div>
            <div class="card-body" style="flex: 1; overflow-y: auto;">
              <div class="table-responsive">
                <table class="table table-bordered table-hover" id="logsTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th width="5%">STT</th>
                      <th width="12%">Thời gian</th>
                      <th width="10%">Người dùng</th>
                      <th width="10%">Module</th>
                      <th width="10%">Hành động</th>
                      <th width="35%">Mô tả</th>
                      <th width="10%">IP</th>
                      <th width="8%">Chi tiết</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($logs)): ?>
                      <tr>
                        <td colspan="8" class="text-center">
                          <i class="fas fa-info-circle"></i> Không có dữ liệu
                        </td>
                      </tr>
                    <?php else: ?>
                      <?php $i = 1;
                      foreach ($logs as $log): ?>
                        <tr>
                          <td><?= $i++ ?></td>
                          <td>
                            <?= date('d/m/Y', strtotime($log['created_at'])) ?><br>
                            <small class="text-muted"><?= date('H:i:s', strtotime($log['created_at'])) ?></small>
                          </td>
                          <td>
                            <i class="fas fa-user-circle"></i>
                            <?= htmlspecialchars($log['username'] ?? 'N/A') ?>
                          </td>
                          <td>
                            <span class="badge badge-secondary">
                              <?= htmlspecialchars(ucfirst($log['module'])) ?>
                            </span>
                          </td>
                          <td>
                            <?php
                            $badge_class = '';
                            $icon = '';
                            switch ($log['action_type']) {
                              case 'create':
                                $badge_class = 'badge-success';
                                $icon = 'fa-plus';
                                $label = 'Tạo mới';
                                break;
                              case 'update':
                                $badge_class = 'badge-info';
                                $icon = 'fa-edit';
                                $label = 'Cập nhật';
                                break;
                              case 'delete':
                                $badge_class = 'badge-danger';
                                $icon = 'fa-trash';
                                $label = 'Xóa';
                                break;
                              case 'import':
                                $badge_class = 'badge-primary';
                                $icon = 'fa-arrow-down';
                                $label = 'Nhập kho';
                                break;
                              case 'export':
                                $badge_class = 'badge-warning';
                                $icon = 'fa-arrow-up';
                                $label = 'Xuất kho';
                                break;
                              case 'adjust':
                                $badge_class = 'badge-info';
                                $icon = 'fa-sliders-h';
                                $label = 'Điều chỉnh';
                                break;
                              case 'login':
                                $badge_class = 'badge-success';
                                $icon = 'fa-sign-in-alt';
                                $label = 'Đăng nhập';
                                break;
                              case 'logout':
                                $badge_class = 'badge-secondary';
                                $icon = 'fa-sign-out-alt';
                                $label = 'Đăng xuất';
                                break;
                              default:
                                $badge_class = 'badge-light';
                                $icon = 'fa-question';
                                $label = $log['action_type'];
                            }
                            ?>
                            <span class="badge <?= $badge_class ?>">
                              <i class="fas <?= $icon ?>"></i> <?= $label ?>
                            </span>
                          </td>
                          <td><?= htmlspecialchars($log['description']) ?></td>
                          <td>
                            <small class="text-muted">
                              <?= htmlspecialchars($log['ip_address'] ?? 'N/A') ?>
                            </small>
                          </td>
                          <td class="text-center">
                            <?php if ($log['old_values'] || $log['new_values']): ?>
                              <button class="btn btn-sm btn-info"
                                onclick="showLogDetails(<?= htmlspecialchars(json_encode($log)) ?>)"
                                title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                              </button>
                            <?php else: ?>
                              <span class="text-muted">--</span>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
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

  <!-- Log Details Modal -->
  <div class="modal fade" id="logDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Chi tiết thay đổi</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="logDetailsContent"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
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
      $('#logsTable').DataTable({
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
          [1, "desc"]
        ], // Sắp xếp theo thời gian mới nhất
        "columnDefs": [{
          "orderable": false,
          "targets": [7]
        }]
      });

      // Hiển thị thông báo nổi
      <?php if ($success): ?>
        showToast('success', '<?php echo addslashes($success); ?>');
      <?php endif; ?>

      <?php if ($error): ?>
        showToast('error', '<?php echo addslashes($error); ?>');
      <?php endif; ?>
    });

    // Hàm hiển thị chi tiết log
    function showLogDetails(log) {
      let html = '<div class="row">';

      // Thông tin cơ bản
      html += '<div class="col-12 mb-3">';
      html += '<h6><i class="fas fa-info-circle"></i> Thông tin</h6>';
      html += '<table class="table table-sm table-bordered">';
      html += '<tr><th width="30%">Thời gian</th><td>' + log.created_at + '</td></tr>';
      html += '<tr><th>Người thực hiện</th><td>' + (log.username || 'N/A') + '</td></tr>';
      html += '<tr><th>Module</th><td>' + log.module + '</td></tr>';
      html += '<tr><th>Hành động</th><td>' + log.action_type + '</td></tr>';
      html += '<tr><th>Mô tả</th><td>' + log.description + '</td></tr>';
      if (log.ip_address) {
        html += '<tr><th>IP Address</th><td>' + log.ip_address + '</td></tr>';
      }
      html += '</table>';
      html += '</div>';

      // Giá trị cũ
      if (log.old_values) {
        html += '<div class="col-md-6 mb-3">';
        html += '<h6><i class="fas fa-arrow-left text-danger"></i> Giá trị cũ</h6>';
        html += '<pre class="bg-light p-2" style="max-height: 300px; overflow-y: auto;">';
        html += JSON.stringify(JSON.parse(log.old_values), null, 2);
        html += '</pre>';
        html += '</div>';
      }

      // Giá trị mới
      if (log.new_values) {
        html += '<div class="col-md-' + (log.old_values ? '6' : '12') + ' mb-3">';
        html += '<h6><i class="fas fa-arrow-right text-success"></i> Giá trị mới</h6>';
        html += '<pre class="bg-light p-2" style="max-height: 300px; overflow-y: auto;">';
        html += JSON.stringify(JSON.parse(log.new_values), null, 2);
        html += '</pre>';
        html += '</div>';
      }

      html += '</div>';

      $('#logDetailsContent').html(html);
      $('#logDetailsModal').modal('show');
    }

    // Hàm hiển thị thông báo nổi
    function showToast(type, message) {
      const bgColor = type === 'success' ? '#28a745' : '#dc3545';
      const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

      const toast = $(`
   <div class="toast-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 500px;">
    <div class="card border-left-${type === 'success' ? 'success' : 'danger'}" style="box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);">
     <div class="card-body">
      <div class="d-flex align-items-center">
       <i class="fas ${icon} fa-2x" style="color: ${bgColor};"></i>
       <div class="ml-3 flex-grow-1">${message}</div>
       <button type="button" class="close ml-2" onclick="$(this).closest('.toast-notification').fadeOut()">
        <span>&times;</span>
       </button>
      </div>
     </div>
    </div>
   </div>
  `);

      $('body').append(toast);

      setTimeout(function() {
        toast.fadeOut(function() {
          $(this).remove();
        });
      }, 5000);
    }
  </script>

</body>

</html>