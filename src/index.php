<?php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: login.php');
 exit;
}

// Redirect to dashboard
header('Location: dashboard.php');
exit;
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

 <!-- Main Content -->
 <div id="content">

  <!-- Topbar -->
  <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

   <!-- Sidebar Toggle (Topbar) - Luôn hiển thị -->
   <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
    <i class="fas fa-bars"></i>
   </button>

   <!-- Topbar Title -->
   <h1 class="h5 mb-0 text-gray-800" id="pageTitle">Dashboard</h1>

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
  <div class="container-fluid" id="mainContent">

   <!-- Default Dashboard Content - will be replaced by JavaScript -->
   <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Đang tải...</h1>
   </div>

   <div class="row">
    <div class="col-12">
     <div class="card shadow mb-4">
      <div class="card-body">
       <p class="text-center"><i class="fas fa-spinner fa-spin"></i> Đang tải dữ liệu dashboard...</p>
      </div>
     </div>
    </div>
   </div>

  </div>
  <!-- /.container-fluid -->

 </div>
 <!-- End of Main Content -->

 <?php require_once __DIR__ . '/includes/footer.php'; ?>