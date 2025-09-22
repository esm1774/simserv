<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - خدمات الطلاب</title>
    
    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Arabic -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ url('/css/style.css') }}" />
    
    @yield('styles')
</head>
<body>
    <!-- الشريط العلوي -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-graduation-cap"></i>
                خدمات الطلاب
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>الرئيسية
                        </a>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Request::is('services*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-concierge-bell me-1"></i>الخدمات
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-print me-2"></i>خدمات الطباعة</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-book me-2"></i>المساعدة الدراسية</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-globe me-2"></i>خدمات الإنترنت</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-palette me-2"></i>خدمات التصميم</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-code me-2"></i>خدمات البرمجة</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="#">
                            <i class="fas fa-info-circle me-1"></i>من نحن
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="#">
                            <i class="fas fa-envelope me-1"></i>اتصل بنا
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex">
                    @auth
                        <div class="dropdown">
                            <a class="btn btn-primary-custom dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i>طلباتي</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="#" class="btn btn-primary-custom me-2"> {{-- {{ route('login') }} --}}
                            <i class="fas fa-sign-in-alt me-1"></i>تسجيل الدخول
                        </a>
                        <a href="#" class="btn btn-secondary-custom">
                            <i class="fas fa-user-plus me-1"></i>إنشاء حساب
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <main class="main-content fade-in">
        @yield('content')
    </main>

    <!-- التذييل -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5><i class="fas fa-graduation-cap me-2"></i>خدمات الطلاب</h5>
                    <p>منصة متكاملة تقدم حلولاً شاملة لاحتياجات الطلاب الأكاديمية والمهنية. نحن هنا لمساعدتك في رحلتك التعليمية.</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>روابط سريعة</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}"><i class="fas fa-chevron-left"></i>الرئيسية</a></li>
                        <li><a href="{{ route('services.index') }}"><i class="fas fa-chevron-left"></i>الخدمات</a></li>
                        <li><a href="{{ route('about') }}"><i class="fas fa-chevron-left"></i>من نحن</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i>اتصل بنا</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>خدماتنا</h5>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-left"></i>الطباعة والنسخ</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i>المساعدة في البحث</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i>التصميم الجرافيكي</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i>برمجة وتطوير</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>معلومات الاتصال</h5>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt me-2"></i>جامعة المدينة، الرياض</a></li>
                        <li><a href="tel:+966500000000"><i class="fas fa-phone me-2"></i>+966 50 000 0000</a></li>
                        <li><a href="mailto:info@student-services.com"><i class="fas fa-envelope me-2"></i>info@student-services.com</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2024 خدمات الطلاب. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تأثير التمرير للشريط العلوي
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.padding = '0.5rem 0';
                navbar.style.background = 'var(--primary-color)';
            } else {
                navbar.style.padding = '0.8rem 0';
                navbar.style.background = 'linear-gradient(135deg, var(--primary-color) 0%, #1e3d6f 100%)';
            }
        });
        
        // إضافة فئة active للروابط النشطة
        document.addEventListener('DOMContentLoaded', function() {
            const currentLocation = location.href;
            const menuItems = document.querySelectorAll('.nav-link');
            const menuLength = menuItems.length;
            
            for (let i = 0; i < menuLength; i++) {
                if (menuItems[i].href === currentLocation) {
                    menuItems[i].className = 'nav-link active';
                }
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>