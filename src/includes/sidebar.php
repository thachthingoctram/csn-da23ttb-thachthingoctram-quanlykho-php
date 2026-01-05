<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth_check.php';

// Lấy tên file hiện tại để đánh dấu active
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
    <div class="sidebar-brand-icon">
      <i class="fas fa-warehouse"></i>
    </div>
    <div class="sidebar-brand-text mx-2">Quản Lý Kho</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item <?= ($current_page == 'dashboard.php' || $current_page == 'index.php') ? 'active' : '' ?>">
    <a class="nav-link" href="dashboard.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Quản lý sản phẩm
  </div>

  <!-- Nav Item - Products -->
  <li class="nav-item <?= $current_page == 'products.php' ? 'active' : '' ?>">
    <a class="nav-link" href="products.php">
      <i class="fas fa-fw fa-box"></i>
      <span>Sản phẩm</span></a>
  </li>

  <!-- Nav Item - Categories -->
  <li class="nav-item <?= $current_page == 'categories.php' ? 'active' : '' ?>">
    <a class="nav-link" href="categories.php">
      <i class="fas fa-fw fa-tags"></i>
      <span>Danh mục</span></a>
  </li>

  <!-- Nav Item - Suppliers -->
  <li class="nav-item <?= $current_page == 'suppliers.php' ? 'active' : '' ?>">
    <a class="nav-link" href="suppliers.php">
      <i class="fas fa-fw fa-truck"></i>
      <span>Nhà cung cấp</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Kho hàng
  </div>

  <!-- Nav Item - Warehouses -->
  <li class="nav-item <?= $current_page == 'warehouses.php' ? 'active' : '' ?>">
    <a class="nav-link" href="warehouses.php">
      <i class="fas fa-fw fa-building"></i>
      <span>Danh sách kho</span></a>
  </li>

  <!-- Nav Item - Stock -->
  <li class="nav-item <?= $current_page == 'stock.php' ? 'active' : '' ?>">
    <a class="nav-link" href="stock.php">
      <i class="fas fa-fw fa-boxes"></i>
      <span>Tồn kho</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Phiếu nhập/xuất
  </div>

  <!-- Nav Item - Import -->
  <li class="nav-item <?= in_array($current_page, ['import.php', 'import_create.php', 'import_view.php']) ? 'active' : '' ?>">
    <a class="nav-link" href="import.php">
      <i class="fas fa-fw fa-file-import"></i>
      <span>Phiếu nhập kho</span></a>
  </li>

  <!-- Nav Item - Export -->
  <li class="nav-item <?= in_array($current_page, ['export.php', 'export_create.php', 'export_view.php']) ? 'active' : '' ?>">
    <a class="nav-link" href="export.php">
      <i class="fas fa-fw fa-file-export"></i>
      <span>Phiếu xuất kho</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Hệ thống
  </div>

  <!-- Nav Item - Users -->
  <?php if (can_access('users')): ?>
    <li class="nav-item <?= $current_page == 'users.php' ? 'active' : '' ?>">
      <a class="nav-link" href="users.php">
        <i class="fas fa-fw fa-users"></i>
        <span>Người dùng</span></a>
    </li>
  <?php endif; ?>

  <!-- Nav Item - Inventory Log -->
  <li class="nav-item <?= $current_page == 'inventory_log.php' ? 'active' : '' ?>">
    <a class="nav-link" href="inventory_log.php">
      <i class="fas fa-fw fa-history"></i>
      <span>Lịch sử</span></a>
  </li>

  <!-- Divider -->
  <!-- <hr class="sidebar-divider d-none d-md-block"> -->

  <!-- Sidebar Toggler (Sidebar) -->
  <!-- <div class="text-center d-none d-md-inline">
  <button class="rounded-circle border-0" id="sidebarToggle"></button>
 </div> -->

</ul>
<!-- End of Sidebar -->