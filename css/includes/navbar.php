<?php
/**
 * Reusable Navigation Bar Component
 * Shows different navigation options based on user authentication status
 */

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine if functions are available
if (!function_exists('isLoggedIn')) {
    require_once __DIR__ . '/functions.php';
}
if (!isset($pdo)) {
    require_once __DIR__ . '/db.php';
}

// Get current user info
$isLoggedIn = isLoggedIn();
$currentUser = $isLoggedIn ? getCurrentUser($pdo) : null;
$isAdmin = $isLoggedIn && isAdmin();

// Determine current page for active state
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
/* Enhanced Navbar Styling */
.navbar-inverse {
    background: linear-gradient(135deg, #2d4d53 0%, #235560 100%);
    border: none;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.15);
    min-height: 70px;
    transition: all 0.3s ease;
}

.navbar-brand img {
    height: 50px;
    transition: transform 0.3s ease;
}

.navbar-brand:hover img {
    transform: scale(1.05);
}

.navbar-nav > li > a {
    color: #fff !important;
    font-size: 15px;
    font-weight: 500;
    padding: 25px 18px !important;
    transition: all 0.3s ease;
    font-family: 'Cairo', sans-serif;
}

.navbar-nav > li > a:hover,
.navbar-nav > li > a:focus {
    background-color: rgba(255, 255, 255, 0.1) !important;
    color: #f4c150 !important;
}

.navbar-nav > li.active > a {
    background-color: rgba(255, 255, 255, 0.15) !important;
    color: #f4c150 !important;
}

/* User Dropdown Styling */
.navbar-user-menu {
    position: relative;
}

.user-menu-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 18px !important;
    cursor: pointer;
}

.user-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f4c150 0%, #e0a830 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2d4d53;
    font-weight: bold;
    font-size: 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.user-name {
    color: #fff;
    font-weight: 600;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dropdown-menu {
    background: white;
    border: none;
    border-radius: 8px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
    margin-top: 10px;
    min-width: 220px;
    padding: 10px 0;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-menu > li > a {
    padding: 12px 20px !important;
    color: #2d4d53 !important;
    font-weight: 500;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}

.dropdown-menu > li > a:hover {
    background-color: #f8f9fa !important;
    color: #235560 !important;
    padding-left: 25px !important;
}

.dropdown-menu > li > a i {
    font-size: 16px;
    width: 20px;
    text-align: center;
}

.dropdown-divider {
    height: 1px;
    background-color: #e9ecef;
    margin: 8px 0;
}

/* Auth Buttons */
.navbar-auth-buttons {
    display: flex;
    gap: 10px;
    align-items: center;
    padding: 15px 0;
}

.btn-navbar {
    padding: 8px 20px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: none;
    font-family: 'Cairo', sans-serif;
}

.btn-navbar-login {
    background-color: transparent;
    color: #fff;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-navbar-login:hover {
    background-color: rgba(255, 255, 255, 0.1);
    border-color: #fff;
    color: #fff;
}

.btn-navbar-signup {
    background: linear-gradient(135deg, #f4c150 0%, #e0a830 100%);
    color: #2d4d53;
}

.btn-navbar-signup:hover {
    background: linear-gradient(135deg, #e0a830 0%, #c89020 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(244, 193, 80, 0.4);
    color: #2d4d53;
}

/* Mobile Responsive */
@media (max-width: 767px) {
    .navbar-nav {
        margin: 10px -15px;
    }
    
    .navbar-nav > li > a {
        padding: 15px 20px !important;
    }
    
    .navbar-auth-buttons {
        flex-direction: column;
        width: 100%;
        padding: 10px 15px;
    }
    
    .btn-navbar {
        width: 100%;
        text-align: center;
    }
    
    .user-menu-toggle {
        padding: 15px 20px !important;
    }
    
    .dropdown-menu {
        position: static !important;
        float: none;
        width: 100%;
        margin: 0;
        border-radius: 0;
        box-shadow: none;
        background: rgba(0, 0, 0, 0.05);
    }
}

/* Admin Badge */
.admin-badge {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 10px;
    margin-right: 5px;
    font-weight: bold;
}
</style>

<nav class="navbar navbar navbar-inverse navbar-fixed-top">
    <div class="container">
        <!-- Brand and toggle -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">
                <img src="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../images/logo copy.png' : 'images/logo copy.png'; ?>" alt="Eshtery Business">
            </a>
        </div>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-center">
                <li <?php echo ($currentPage === 'index.php') ? 'class="active"' : ''; ?>>
                    <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../index.php' : 'index.php'; ?>">
                        الرئيسية
                    </a>
                </li>
                <li>
                    <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../index.php#head' : 'index.php#head'; ?>">
                        سجل معنا
                    </a>
                </li>
                <li>
                    <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../index.php#faq' : 'index.php#faq'; ?>">
                        ليه إشترى بيزنس
                    </a>
                </li>
                <li <?php echo ($currentPage === 'courses.php' || $currentPage === 'course-details.php' || $currentPage === 'course.php') ? 'class="active"' : ''; ?>>
                    <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../courses.php' : 'courses.php'; ?>">
                        أكاديمية
                    </a>
                </li>
                <li>
                    <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../index.php#contact' : 'index.php#contact'; ?>">
                        اتصل بنا
                    </a>
                </li>
            </ul>

            <!-- Auth Section -->
            <ul class="nav navbar-nav navbar-left">
                <?php if ($isLoggedIn && $currentUser): ?>
                    <!-- Logged In User Menu -->
                    <li class="dropdown navbar-user-menu">
                        <a href="#" class="dropdown-toggle user-menu-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($currentUser['full_name'], 0, 1)); ?>
                            </div>
                            <span class="user-name">
                                <?php if ($isAdmin): ?>
                                    <span class="admin-badge">ADMIN</span>
                                <?php endif; ?>
                                <?php echo htmlspecialchars(explode(' ', $currentUser['full_name'])[0]); ?>
                            </span>
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../profile.php' : 'profile.php'; ?>">
                                    <i class="fa fa-user"></i> الملف الشخصي
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../my-courses.php' : 'my-courses.php'; ?>">
                                    <i class="fa fa-graduation-cap"></i> دوراتي
                                </a>
                            </li>
                            <?php if ($isAdmin): ?>
                                <li class="dropdown-divider"></li>
                                <li>
                                    <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? 'dashboard.php' : 'admin/dashboard.php'; ?>">
                                        <i class="fa fa-dashboard"></i> لوحة التحكم
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li class="dropdown-divider"></li>
                            <li>
                                <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../auth/logout.php' : 'auth/logout.php'; ?>" style="color: #e74c3c !important;">
                                    <i class="fa fa-sign-out"></i> تسجيل الخروج
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Guest User Buttons -->
                    <li>
                        <div class="navbar-auth-buttons">
                            <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../auth/login.php' : 'auth/login.php'; ?>" class="btn btn-navbar btn-navbar-login">
                                <i class="fa fa-sign-in"></i> تسجيل الدخول
                            </a>
                            <a href="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? '../auth/register.php' : 'auth/register.php'; ?>" class="btn btn-navbar btn-navbar-signup">
                                <i class="fa fa-user-plus"></i> إنشاء حساب
                            </a>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>


