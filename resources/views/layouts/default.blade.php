<!doctype html>
<html lang="tr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>URL Shorter - @yield('title')</title>
    <script src="{{ asset('assets/js/vendors/color-modes.js') }}"></script>
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" sizes="32x32" href="{{ asset('assets/imgs/favicon.svg') }}" />
    <!-- Libs CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/vendors/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/vendors/magnific-popup.css') }}" />
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    
    <meta name="description" content="Uzun linklerinizi saniyeler içinde kısaltın, paylaşın ve gelişmiş analiz araçlarıyla tıklamaları takip edin. Ücretsiz, hızlı ve güvenli URL kısaltma servisi.">
    <meta name="keywords" content="url kısaltma, link kısaltma, link shortener, url shortener, kısa link, ücretsiz link kısalt, link analizi, click tracking, url management, branded links,">
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="URL Kıslatma & Takip Uygulaması, Açık Kaynak Kod">
    <meta property="og:description" content="Uzun web adreslerini tek tıkla kısaltın ve tıklanma istatistiklerini anlık takip edin.">
    <meta property="og:image" content="{{ asset('assets/images/seo-banner.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Link Kısalt ve Yönet">
    <meta name="twitter:description" content="En gelişmiş URL kısaltma aracıyla linklerinizi optimize edin.">
    <meta name="twitter:image" content="{{ asset('assets/images/seo-banner.jpg') }}">
    <meta name="theme-color" content="#81A4FF">

</head>

<body class="magic-cursor position-relative">

    <!-- Custom Cursor -->
    <div class="follower"></div>
    <div class="cursor">
        <span class="dot"></span>
    </div>

    <!--Preloader-->
    <div id="preloader">
        <div id="loader" class="loader">
            <div class="loader-container">
                <div class="rays justify-content-center align-items-center d-flex"></div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="position-fixed top-0 start-50 translate-middle-x z-5 mt-3" style="min-width: 350px;">
            <div class="alert alert-success alert-dismissible fade show shadow rounded-3" role="alert">
                <i class="ti ti-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="position-fixed top-0 start-50 translate-middle-x z-5 mt-3" style="min-width: 350px;">
            <div class="alert alert-danger alert-dismissible fade show shadow rounded-3" role="alert">
                <i class="ti ti-x me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @if($errors->any())
        <div class="position-fixed top-0 start-50 translate-middle-x z-5 mt-3" style="min-width: 350px;">
            <div class="alert alert-danger alert-dismissible fade show shadow rounded-3" role="alert">
                <i class="ti ti-x me-2"></i> {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- User Auth Popups -->
    @auth
        <!-- Profile Popup Modal -->
        <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow-lg border-0">
                    <div class="modal-header border-bottom-0 p-4 pb-0">
                        <h3 class="modal-title fw-bold w-100 text-center">Profilim</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 pt-0">
                        <div class="text-center text-muted mb-4 small">Hesap bilgilerinizi güncelleyin</div>

                        <form id="profile-form" action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-floating mb-3">
                                <input type="text" name="name" class="form-control rounded-3" id="profileName" value="{{ Auth::user()->name }}" required>
                                <label for="profileName" class="text-secondary">Ad Soyad</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3" id="profileEmail" value="{{ Auth::user()->email }}" required>
                                <label for="profileEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" name="password" class="form-control rounded-3" id="profilePassword" placeholder="Yeni şifre" minlength="6">
                                <label for="profilePassword" class="text-secondary">Yeni Şifre (opsiyonel)</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" name="password_confirmation" class="form-control rounded-3" id="profilePasswordConfirm" placeholder="Şifre tekrar" minlength="6">
                                <label for="profilePasswordConfirm" class="text-secondary">Yeni Şifre Tekrar</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Güncelle</button>
                        </form>

                        <div class="border-top mt-4 pt-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 rounded-3 py-2 fw-bold fs-6">
                                    <i class="ti ti-logout me-1"></i> Çıkış Yap
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!--Login Popup Modal -->
        <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow-lg border-0">
                    <div class="modal-header border-bottom-0 p-4 pb-0">
                        <h3 class="modal-title fw-bold w-100 text-center" id="loginModalLabel">Hoş Geldiniz</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 pt-0">
                        <div class="text-center text-muted mb-4 small">Devam etmek için giriş yapın</div>

                        <a href="{{ route('google.redirect') }}" class="btn btn-google w-100 border rounded-3 py-2 d-flex align-items-center justify-content-center gap-2 mb-3 text-decoration-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 48 48" class="fs-4">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            <span class="fw-medium text-dark">Google ile Giriş Yap</span>
                        </a>

                        <div class="d-flex align-items-center my-4">
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                            <span class="px-3 text-muted small fw-medium">veya</span>
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                        </div>

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3" id="loginEmail" placeholder="name@example.com" required>
                                <label for="loginEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <div class="form-floating mb-2">
                                <input type="password" name="password" class="form-control rounded-3" id="loginPassword" placeholder="Parola" required>
                                <label for="loginPassword" class="text-secondary">Parola</label>
                            </div>

                            <div class="text-end mb-4">
                                <a href="#" class="text-decoration-none text-primary small fw-medium" data-bs-target="#forgotModal" data-bs-toggle="modal" data-bs-dismiss="modal">Şifremi unuttum?</a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Giriş Yap</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Hesabınız yok mu?</span>
                            <a href="#" class="text-decoration-none fw-bold text-primary ms-1" data-bs-target="#registerModal" data-bs-toggle="modal" data-bs-dismiss="modal">
                                Kayıt Ol
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Register Popup Modal -->
        <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow-lg border-0">
                    <div class="modal-header border-bottom-0 p-4 pb-0">
                        <h3 class="modal-title fw-bold w-100 text-center">Hesap Oluştur</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 pt-0">
                        <div class="text-center text-muted mb-4 small">Hızlıca aramıza katılın</div>

                        <a href="{{ route('google.redirect') }}" class="btn btn-google w-100 border rounded-3 py-2 d-flex align-items-center justify-content-center gap-2 mb-3 text-decoration-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 48 48" class="fs-4">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            <span class="fw-medium text-dark">Google ile Kayıt Ol</span>
                        </a>

                        <div class="d-flex align-items-center my-4">
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                            <span class="px-3 text-muted small fw-medium">veya</span>
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                        </div>

                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" name="name" class="form-control rounded-3" id="registerName" required>
                                <label for="registerName" class="text-secondary">Ad Soyad</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3" id="registerEmail" required>
                                <label for="registerEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" name="password" class="form-control rounded-3" id="registerPassword" required minlength="6">
                                <label for="registerPassword" class="text-secondary">Parola</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Üye Ol</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Zaten üye misiniz?</span>
                            <a href="#" class="text-decoration-none fw-bold text-primary ms-1" data-bs-target="#loginModal" data-bs-toggle="modal" data-bs-dismiss="modal">
                                Giriş Yap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forgot Password Popup Modal -->
        <div class="modal fade" id="forgotModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow-lg border-0">
                    <div class="modal-header border-bottom-0 p-4 pb-0">
                        <h3 class="modal-title fw-bold w-100 text-center">Şifrenizi Sıfırlayın</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 pt-0">
                        <div class="text-center text-muted mb-4 small">Mail adresinize bir şifre sıfırlama bağlantısı almak için kayıtlı e-posta adresinizi giriniz.</div>

                        <form action="{{ route('forgot') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3" id="forgotEmail" placeholder="name@example.com" required>
                                <label for="forgotEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Sıfırlama Bağlantısı Gönder</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Hesap bilgilerinizi biliyor musunuz?</span>
                            <a href="#" class="text-decoration-none fw-bold text-primary ms-1" data-bs-target="#loginModal" data-bs-toggle="modal" data-bs-dismiss="modal">
                                Giriş Yap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth
    <!-- User Auth Popups End -->

    @include('layouts.header')
    @yield('content')
    @include('layouts.footer')


    <!-- Scroll top -->
    <div class="btn-scroll-top">
        <svg class="progress-square svg-content" width="100%" height="100%" viewBox="0 0 40 40">
            <path d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
        </svg>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/vendors/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/aos.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/jquery.appear.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/smart-stick-nav.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/ScrollToPlugin.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/custom-cursor.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-custom.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/headhesive.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/jquery.carouselTicker.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/isotope.pkgd.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss alerts after 4 seconds
            document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
                setTimeout(function() {
                    var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 4000);
            });

            // URL Shortener AJAX
            var shortenForm = document.getElementById('shorten-form');
            if (shortenForm) {
                shortenForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var input = document.getElementById('shorten-input');
                    var btn = document.getElementById('shorten-btn');
                    var resultBox = document.getElementById('shorten-result');
                    var resultUrl = document.getElementById('shorten-result-url');
                    var originalHtml = btn.innerHTML;

                    btn.disabled = true;
                    btn.innerHTML = '<i class="ti ti-loader-2 ti-spin"></i> Kısaltılıyor...';

                    fetch(shortenForm.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': shortenForm.querySelector('[name="_token"]').value
                        },
                        body: JSON.stringify({ url: input.value })
                    })
                    .then(function(response) {
                        if (!response.ok) {
                            return response.json().then(function(data) { throw data; });
                        }
                        return response.json();
                    })
                    .then(function(data) {
                        resultUrl.textContent = data.short_url;
                        resultUrl.href = data.short_url;
                        resultBox.classList.remove('d-none');
                        input.value = '';
                    })
                    .catch(function(err) {
                        var msg = (err.errors && err.errors.url) ? err.errors.url[0] : (err.message || 'Bir hata oluştu.');
                        resultBox.classList.add('d-none');
                        alert(msg);
                    })
                    .finally(function() {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    });
                });
            }

            // Copy to clipboard - shorten result
            var shortenCopyBtn = document.getElementById('shorten-copy-btn');
            if (shortenCopyBtn) {
                shortenCopyBtn.addEventListener('click', function() {
                    var url = document.getElementById('shorten-result-url').textContent;
                    navigator.clipboard.writeText(url);
                    this.innerHTML = '<i class="ti ti-check"></i> Kopyalandı';
                    var self = this;
                    setTimeout(function() { self.innerHTML = '<i class="ti ti-copy"></i> Kopyala'; }, 2000);
                });
            }

            // Copy to clipboard - links page
            document.querySelectorAll('.copy-trigger').forEach(function(el) {
                el.addEventListener('click', function() {
                    navigator.clipboard.writeText(this.dataset.url);
                    var icon = this.querySelector('.copy-icon');
                    icon.classList.remove('ti-copy');
                    icon.classList.add('ti-check');
                    setTimeout(function() { icon.classList.remove('ti-check'); icon.classList.add('ti-copy'); }, 2000);
                });
            });

            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(el) { return new bootstrap.Tooltip(el); });
        });
    </script>
</body>

</html>