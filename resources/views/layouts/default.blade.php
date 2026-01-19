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

    <!-- User Auth Popops -->
    @auth
        <!-- Profile Popup Modal -->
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

                        <button class="btn btn-google w-100 border rounded-3 py-2 d-flex align-items-center justify-content-center gap-2 mb-3">
                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 48 48" class="fs-4">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            <span class="fw-medium text-dark">Google ile Giriş Yap</span>
                        </button>

                        <div class="d-flex align-items-center my-4">
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                            <span class="px-3 text-muted small fw-medium">veya</span>
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                        </div>

                        <form>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control rounded-3" id="loginEmail" placeholder="name@example.com">
                                <label for="loginEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <div class="form-floating mb-2">
                                <input type="password" class="form-control rounded-3" id="loginPassword" placeholder="Parola">
                                <label for="loginPassword" class="text-secondary">Parola</label>
                            </div>

                            <div class="text-end mb-4">
                                <a href="#" class="text-decoration-none text-primary small fw-medium" data-bs-target="#forgotModal" data-bs-toggle="modal">Şifremi unuttum?</a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Giriş Yap</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Hesabınız yok mu?</span>
                            <a href="#" class="text-decoration-none fw-bold text-primary ms-1" data-bs-target="#registerModal" data-bs-toggle="modal">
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

                        <button class="btn btn-google w-100 border rounded-3 py-2 d-flex align-items-center justify-content-center gap-2 mb-3">
                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 48 48" class="fs-4">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            <span class="fw-medium text-dark">Google ile Kayıt Ol</span>
                        </button>

                        <div class="d-flex align-items-center my-4">
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                            <span class="px-3 text-muted small fw-medium">veya</span>
                            <div class="flex-grow-1 border-top border-secondary opacity-25"></div>
                        </div>

                        <form>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control rounded-3" id="registerName">
                                <label for="registerName" class="text-secondary">Ad Soyad</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3" id="registerEmail">
                                <label for="registerEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control rounded-3" id="registerPassword">
                                <label for="registerPassword" class="text-secondary">Parola</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Üye Ol</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Zaten üye misiniz?</span>
                            <a href="#" class="text-decoration-none fw-bold text-primary ms-1" data-bs-target="#loginModal" data-bs-toggle="modal">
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

                        <form>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control rounded-3" id="forgotEmail" placeholder="name@example.com">
                                <label for="forgotEmail" class="text-secondary">E-posta Adresi</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold fs-6">Sıfırlama Bağlantısı Gönder</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Hesap bilgilerinizi biliyor musunuz?</span>
                            <a href="#" class="text-decoration-none fw-bold text-primary ms-1" data-bs-target="#loginModal" data-bs-toggle="modal">
                                Giriş Yap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth
    <!-- User Auth Popops End -->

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
</body>

</html>