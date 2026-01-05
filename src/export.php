<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/modules/export/model.php';

// Lấy dữ liệu để hiển thị
$receipts = fw_export_get_all($pdo);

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
    <title>Phiếu xuất kho - Fashion Warehouse</title>

    <!-- Custom fonts -->
    <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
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
                    <h1 class="h5 mb-0 text-gray-800">Phiếu xuất kho</h1>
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

                <!-- Begin Page Content -->
                <div class="container-fluid" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Danh sách phiếu xuất kho</h1>
                        <a href="export_create.php" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tạo phiếu xuất
                        </a>
                    </div>

                    <!-- DataTable -->
                    <div class="card shadow mb-4" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
                        <div class="card-body" style="flex: 1; overflow-y: auto;">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="receiptsTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Mã phiếu</th>
                                            <th>Loại</th>
                                            <th>Kho xuất</th>
                                            <th>Kho nhận</th>
                                            <th>Người tạo</th>
                                            <th>Ngày tạo</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($receipts as $receipt): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($receipt['code'], ENT_QUOTES) ?></td>
                                                <td>
                                                    <?php if ($receipt['type'] === 'sale'): ?>
                                                        <span class="badge badge-success">Xuất bán</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-info">Chuyển kho</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($receipt['warehouse_from_name'], ENT_QUOTES) ?></td>
                                                <td><?= $receipt['warehouse_to_name'] ? htmlspecialchars($receipt['warehouse_to_name'], ENT_QUOTES) : '<span class="text-muted">-</span>' ?></td>
                                                <td><?= htmlspecialchars($receipt['created_by_name'], ENT_QUOTES) ?></td>
                                                <td><?= date('d/m/Y H:i', strtotime($receipt['created_at'])) ?></td>
                                                <td>
                                                    <a href="export_view.php?id=<?= $receipt['id'] ?>" class="btn btn-info btn-sm" title="Xem chi tiết">
                                                        <i class="fas fa-eye"></i> Xem
                                                    </a>
                                                    <?php if (can_delete('export')): ?>
                                                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $receipt['id'] ?>" data-code="<?= htmlspecialchars($receipt['code'], ENT_QUOTES) ?>" title="Xóa">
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
                    <div class="text-center my-auto" style="font-size: 0.75rem;">
                        <span>Copyright &copy; Fashion Warehouse 2025</span>
                    </div>
                </div>
            </footer>

        </div>
        <!-- End Content Wrapper -->

    </div>
    <!-- End Page Wrapper -->

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteReceiptModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác nhận xóa</h5>
                    <button class="close" type="button" data-dismiss="modal"><span>×</span></button>
                </div>
                <form method="POST" action="modules/export/export_delete.php">
                    <div class="modal-body">
                        <p>Bạn có chắc chắn muốn xóa phiếu xuất <strong id="deleteReceiptCode"></strong>?</p>
                        <p class="text-warning"><small><i class="fas fa-exclamation-triangle"></i> Số lượng tồn kho sẽ được cập nhật lại.</small></p>
                        <input type="hidden" name="id" id="deleteReceiptId">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
                        <button class="btn btn-danger" type="submit">Xóa</button>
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
            $('#receiptsTable').DataTable({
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
                "order": [
                    [5, "desc"]
                ] // Sắp xếp theo ngày tạo
            });

            // Xử lý nút Delete
            $('.btn-delete').on('click', function() {
                const id = $(this).data('id');
                const code = $(this).data('code');
                $('#deleteReceiptId').val(id);
                $('#deleteReceiptCode').text(code);
                $('#deleteReceiptModal').modal('show');
            });

            // Hiển thị thông báo nổi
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
            const alertClass = type === 'success' ? 'success' : 'danger';

            const toast = $(`
                <div class="alert alert-${alertClass} alert-dismissible fade show" 
                     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    <i class="fas ${icon}"></i> ${message}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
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