            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Fashion Warehouse 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

            </div>
            <!-- End of Content Wrapper -->

            </div>
            <!-- End of Page Wrapper -->

            <!-- Scroll to Top Button-->
            <a class="scroll-to-top rounded" href="#page-top">
                <i class="fas fa-angle-up"></i>
            </a>

            <!-- Logout Modal-->
            <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Bạn muốn đăng xuất?</h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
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

            <!-- Bootstrap core JavaScript-->
            <script src="assets/theme_bootstrap/vendor/jquery/jquery.min.js"></script>
            <script src="assets/theme_bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

            <!-- Core plugin JavaScript-->
            <script src="assets/theme_bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

            <!-- Custom scripts for all pages-->
            <script src="assets/theme_bootstrap/js/sb-admin-2.min.js"></script>

            <!-- Page content loader script -->
            <script>
                (function() {
                    const links = document.querySelectorAll('.sidebar .nav-link[data-path]');
                    const content = document.getElementById('mainContent');
                    const pageTitle = document.getElementById('pageTitle');

                    function setActive(el) {
                        document.querySelectorAll('.sidebar .nav-item').forEach(li => li.classList.remove('active'));
                        const li = el.closest('.nav-item');
                        if (li) li.classList.add('active');
                    }

                    async function loadPath(path, el) {
                        setActive(el);
                        const label = el.querySelector('span').textContent.trim();
                        if (pageTitle) pageTitle.textContent = label;

                        // Handle dashboard by loading from modules/dashboard/dashboard.php
                        if (path === 'dashboard') {
                            path = 'modules/dashboard/dashboard.php';
                        }

                        try {
                            const res = await fetch(path, {
                                cache: 'no-store'
                            });
                            if (!res.ok) {
                                content.innerHTML = '<div class="alert alert-danger">Không thể tải nội dung (HTTP ' + res.status + ')</div>';
                                return;
                            }
                            content.innerHTML = await res.text();
                        } catch (e) {
                            content.innerHTML = '<div class="alert alert-danger">Lỗi khi tải nội dung: ' + e.message + '</div>';
                        }
                    }

                    links.forEach(a => {
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            loadPath(this.getAttribute('data-path'), this);
                        });
                    });

                    // Load default dashboard hoặc load từ hash nếu có (dùng khi redirect về)
                    const hash = window.location.hash.substring(1); // bỏ dấu #
                    if (hash) {
                        // Tìm link tương ứng với hash (vd: #categories -> tìm data-path chứa "categories")
                        const targetLink = document.querySelector('.sidebar .nav-link[data-path*="' + hash + '"]');
                        if (targetLink) {
                            loadPath(targetLink.getAttribute('data-path'), targetLink);
                            // Xóa hash sau khi load xong để tránh load lại, nhưng đợi một chút để module xử lý session
                            setTimeout(function() {
                                history.replaceState(null, null, ' ');
                            }, 500);
                        }
                    } else {
                        // Load default dashboard
                        const defaultLink = document.querySelector('.sidebar .nav-item.active .nav-link');
                        if (defaultLink) loadPath(defaultLink.getAttribute('data-path'), defaultLink);
                    }
                })();
            </script>

            <!-- Sidebar toggler behaviour -->
            <script>
                (function() {
                    const sidebar = document.getElementById('accordionSidebar');
                    const toggle = document.getElementById('sidebarToggle');
                    if (!sidebar || !toggle) return;

                    // restore state
                    try {
                        const state = localStorage.getItem('fw_sidebar_collapsed');
                        if (state === '1') sidebar.classList.add('toggled');
                    } catch (e) {
                        /* ignore */
                    }

                    toggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        sidebar.classList.toggle('toggled');
                        try {
                            localStorage.setItem('fw_sidebar_collapsed', sidebar.classList.contains('toggled') ? '1' : '0');
                        } catch (e) {}
                    });
                })();
            </script>

            </body>

            </html>