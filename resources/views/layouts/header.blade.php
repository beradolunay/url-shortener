<header class="sticky-header mt-3">
    <nav class="navbar navbar-expand-lg py-0 z-5 tcmenu__wrap">
        <div class="d-flex p-4 p-lg-0 custom-container mx-auto align-items-center w-100 position-relative" style="min-height: 80px;">

            <div class="tcmenu__navbar-wrap tcmenu__main-menu position-absolute top-50 start-50 translate-middle text-start text-lg-center w-100 w-lg-auto">
                <ul class="navbar-nav d-flex flex-row align-items-center gap-4 navigation mb-0">
                    
                    <li class="nav-item">
                        <a class="nav-link text-nowrap fw-medium ms-5" href="{{ route('home') }}" role="button">Anasayfa</a>
                    </li>

                    <li class="nav-item d-none d-lg-block mx-3">
                        <a class="navbar-brand m-0 d-flex main-logo" href="{{ route('home') }}">
                            <img src="{{ asset('assets/imgs/logo.svg') }}" alt="Logo" class="icon-light" height="30" />
                            <img src="{{ asset('assets/imgs/logo-white.svg') }}" alt="Logo" class="icon-dark d-none" height="30"/>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-nowrap fw-medium" href="{{ route('links') }}">Kısaltılan Linkler</a>
                    </li>
                </ul>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-3 ms-auto z-3">
                <div class="dark-light-switcher d-flex align-items-center" style="cursor: pointer;">
                    <i class="ti ti-sun ps-2 fs-5"></i>
                    <i class="ti ti-moon-stars ps-2 fs-5"></i>
                </div>
                @auth
                    <div class="dark-light-switcher d-flex align-items-center justify-content-center d-md-none d-lg-none" style="cursor: pointer;">
                        <i class="ti ti-user fs-4" data-bs-toggle="modal" data-bs-target="#profileModal"></i>
                    </div>
                    <button type="button" class="btn btn-outline-secondary d-none d-md-block text-nowrap me-5 mt-2" data-bs-toggle="modal" data-bs-target="#profileModal">
                        <i class="ti ti-user"></i> Profil
                    </button>
                @else
                    <div class="dark-light-switcher d-flex align-items-center justify-content-center d-md-none d-lg-none" style="cursor: pointer;">
                        <i class="ti ti-user fs-4" data-bs-toggle="modal" data-bs-target="#loginModal"></i>
                    </div>
                    <button type="button" class="btn btn-outline-secondary d-none d-md-block text-nowrap me-5 mt-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="ti ti-user"></i> Giriş Yap
                    </button>
                @endauth
            </div>
        </div>
    </nav>
</header>