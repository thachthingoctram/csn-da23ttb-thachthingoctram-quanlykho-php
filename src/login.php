<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/system_logger.php';

if (isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['user'] ?? '');
  $pass = $_POST['pass'] ?? '';

  if ($user === '' || $pass === '') {
    $error = 'Vui lòng nhập username và password.';
  } else {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $user]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($u) {
      // Hỗ trợ password đã hash (password_hash) hoặc plain (dự phòng)
      if ((isset($u['password']) && password_verify($pass, $u['password'])) || $pass === $u['password']) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['role'] = $u['role'];

        // Ghi log đăng nhập
        log_login($pdo, $u['username']);

        header('Location: index.php');
        exit;
      } else {
        $error = 'Thông tin đăng nhập không đúng.';
      }
    } else {
      $error = 'Thông tin đăng nhập không đúng.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Đăng nhập - Quản Lý Kho</title>
  <!-- Custom fonts for this template-->
  <link href="assets/theme_bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <!-- Custom styles for this template-->
  <link href="assets/theme_bootstrap/css/sb-admin-2.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }

    .card {
      border-radius: 15px;
      overflow: hidden;
    }

    .bg-login-image {
      background: url('https://images.unsplash.com/photo-1553413077-190dd305871c?w=1600') center center;
      background-size: cover;
      position: relative;
    }

    .login-title {
      color: #2e59d9;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .login-subtitle {
      color: #858796;
      font-size: 14px;
      margin-bottom: 30px;
    }

    .form-control-user {
      border-radius: 10px;
      padding: 1rem 1.25rem;
      font-size: 0.95rem;
      border: 2px solid #d1d3e2;
      transition: all 0.3s;
    }

    .form-control-user:focus {
      border-color: #4e73df;
      box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.15);
    }

    .btn-user {
      border-radius: 10px;
      padding: 0.85rem 1rem;
      font-size: 1rem;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-user:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(78, 115, 223, 0.4);
    }

    .alert {
      border-radius: 10px;
      border: none;
    }

    .login-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
    }

    .login-icon i {
      font-size: 35px;
      color: white;
    }
  </style>
</head>

<body class="bg-gradient-primary">

  <div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="text-center">
                    <div class="login-icon">
                      <i class="fas fa-warehouse"></i>
                    </div>
                    <h1 class="h3 login-title">Fashion Warehouse</h1>
                    <p class="login-subtitle">Đăng nhập để tiếp tục</p>
                  </div>
                  <?php if ($error): ?>
                    <div class="alert alert-danger">
                      <i class="fas fa-exclamation-circle mr-2"></i>
                      <?php echo htmlspecialchars($error); ?>
                    </div>
                  <?php endif; ?>
                  <form class="user" method="post" action="">
                    <div class="form-group">
                      <input type="text" class="form-control form-control-user"
                        name="user" id="user"
                        placeholder="&#xf007;  Tên đăng nhập"
                        style="font-family: 'Font Awesome 5 Free', Nunito"
                        value="<?php echo htmlspecialchars($user ?? ''); ?>"
                        required>
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control form-control-user"
                        name="pass" id="pass"
                        placeholder="&#xf023;  Mật khẩu"
                        style="font-family: 'Font Awesome 5 Free', Nunito"
                        required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-user btn-block">
                      <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                    </button>
                  </form>
                  <hr>
                  <div class="text-center">
                    <small class="text-muted">&copy; <?php echo date('Y'); ?> Fashion Warehouse</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="assets/theme_bootstrap/vendor/jquery/jquery.min.js"></script>
  <script src="assets/theme_bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="assets/theme_bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="assets/theme_bootstrap/js/sb-admin-2.min.js"></script>

</body>

</html>