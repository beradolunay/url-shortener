@extends('layouts.default')

@section('title')
    Kısaltılan Linkler
@endsection

@section('content')
    <main>
        <section class="overflow-hidden py-5">
            <div class="container mt-120px">
                <div class="row position-relative">
                    <div class="col-lg-12 ms-auto z-2">
                        <div class="p-md-8 p-6 shadow rounded-4 bg-white bg-custom-1">
                            <div class="text-primary fw-normal fs-7 text-uppercase text-decoration-underline">URL Shorter</div>
                            <h1 class="fw-bold ds-5 mt-4">Kısaltılmış Linkleriniz.</h1>
                            <p class="mb-4">Kısaltılmış linklerinizi buradan takip edebilir ve güncelleyebilirsiniz.</p>

                            <div class="w-100 mt-4 position-relative">
                                @guest
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center rounded-4" style="z-index: 10; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); background: rgba(255,255,255,0.5);">
                                    <div class="text-center p-5">
                                        <i class="ti ti-lock fs-1 text-primary d-block mb-3"></i>
                                        <h4 class="fw-bold mb-2">Linklerinizi takip etmek için giriş yapın</h4>
                                        <p class="text-muted mb-4">Kısalttığınız linkleri görüntülemek ve yönetmek için hesabınıza giriş yapın.</p>
                                        <button class="btn btn-primary rounded-3 px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                                            <i class="ti ti-user me-1"></i> Giriş Yap
                                        </button>
                                    </div>
                                </div>
                                @endguest
                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0 align-middle">

                                            <thead>
                                                <tr>
                                                    <th class="ps-5 py-4 border-0 text-uppercase text-center text-secondary fw-bold fs-8" style="background-color: #f0f4e9; width: 30%;">Kısa Link</th>
                                                    <th class="py-4 border-0 text-uppercase text-secondary text-center fw-bold fs-8" style="background-color: #f0f4e9; width: 40%;">Orjinal URL</th>
                                                    <th class="py-4 border-0 text-uppercase text-secondary text-center fw-bold fs-8" style="background-color: #f0f4e9; width: 20%;">Tıklanma Sayısı</th>
                                                    <th class="pe-5 py-4 border-0 text-uppercase text-secondary text-center fw-bold fs-8" style="background-color: #f0f4e9; width: 10%;">Eylemler</th>
                                                </tr>
                                            </thead>

                                            <tbody class="bg-white">
                                                @forelse($urls as $url)
                                                <tr>
                                                    <td class="ps-5 py-4 border-bottom-0">
                                                        <span class="fw-medium text-dark text-nowrap copy-trigger d-inline-flex align-items-center"
                                                            data-url="{{ url('/' . $url->short_code) }}"
                                                            style="cursor: pointer; transition: all 0.2s ease;">
                                                            {{ url('/' . $url->short_code) }}
                                                            <i class="ti ti-copy ms-2 text-primary copy-icon fs-5"></i>
                                                        </span>
                                                    </td>
                                                    <td class="py-4 border-bottom-0 text-center">
                                                        <div class="d-inline-flex align-items-center justify-content-center">
                                                            <span class="fw-medium text-dark me-2">
                                                                {{ Str::limit($url->original_url, 40) }}
                                                            </span>
                                                            <span class="d-flex align-items-center text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-placement="top"
                                                                data-bs-custom-class="custom-tooltip"
                                                                title="{{ $url->original_url }}">
                                                                <i class="ti ti-info-circle fs-5 text-primary" style="cursor: help;"></i>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="py-4 border-bottom-0 text-center align-items-center">
                                                        <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"><i class="ti ti-click fs-5"></i> {{ number_format($url->clicks, 0, ',', '.') }}</span>
                                                    </td>
                                                    <td class="pe-5 py-4 border-bottom-0 fw-medium text-dark text-center">
                                                        <div class="d-flex justify-content-center">
                                                            <form action="{{ route('url.destroy', $url) }}" method="POST" onsubmit="return confirm('Bu linki silmek istediğinize emin misiniz?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger d-flex align-items-center justify-content-center rounded-5 p-2">
                                                                    <i class="ti ti-trash fs-5"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-5 text-muted">
                                                        <i class="ti ti-link-off fs-1 d-block mb-2"></i>
                                                        Henüz kısaltılmış linkiniz bulunmuyor.
                                                    </td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            @if($urls->hasPages())
                            <div class="row pt-5 text-center">
                                <div class="d-flex justify-content-center">
                                    <nav>
                                        <ul class="pagination gap-2">
                                            @if($urls->onFirstPage())
                                                <li class="page-item disabled">
                                                    <span class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold text-dark"><i class="ti ti-chevron-left"></i></span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold text-dark" href="{{ $urls->previousPageUrl() }}"><i class="ti ti-chevron-left"></i></a>
                                                </li>
                                            @endif

                                            @foreach($urls->getUrlRange(1, $urls->lastPage()) as $page => $pageUrl)
                                                <li class="page-item">
                                                    <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold {{ $page == $urls->currentPage() ? 'active' : '' }}" href="{{ $pageUrl }}">{{ $page }}</a>
                                                </li>
                                            @endforeach

                                            @if($urls->hasMorePages())
                                                <li class="page-item">
                                                    <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold text-dark" href="{{ $urls->nextPageUrl() }}"><i class="ti ti-chevron-right"></i></a>
                                                </li>
                                            @else
                                                <li class="page-item disabled">
                                                    <span class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold text-dark"><i class="ti ti-chevron-right"></i></span>
                                                </li>
                                            @endif
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Home 1 Section 4-->
        <section class="home1_section4 section-padding bg-secondary-1 mt-80px">
            <div class="text-center">
                <div class="text-primary fw-normal fs-7 text-uppercase">Bera Dolunay</div>
                <h1>Başka Bir Proje</h1>
            </div>
            <div class="container">
                <div class="row mt-5 align-items-center bg-white p-5 rounded-4 shadow">
                    <div class="col-lg-6 wow img-custom-anim-left pb-5 pb-lg-0">
                        <div class="zoom-img d-inline-flex rounded-4">
                            <div class="parallax-item">
                                <img src="{{ asset('assets/imgs/cuzdanim-cover.svg') }}" alt="Cover" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5 wow img-custom-anim-top">
                        <img src="{{ asset('assets/imgs/logo.svg') }}" alt="Logo" class="icon-light" height="30" />
                        <img src="{{ asset('assets/imgs/logo-white.svg') }}" alt="Logo" class="icon-dark d-none" height="30"/>
                        <h1 class="ds-6">Kişisel Finans Asistanın</h1>
                        <p class="pe-5 mb-5">
                            Cüzdan.im ile tüm harcamalarınızı, gelirlerinizi, aboneliklerinizi ve taksitlerinizi tek bir platformda takip edin. Finansal farkındalık kazanın, analizlerinizi
                            görün ve paranızın kontrolünü elinize alın — üstelik her şey sade, hızlı ve kolay bir şekilde!
                        </p>
                        <a href="https://cuzdan.im" target="_blank" class="btn btn-outline-secondary fs-7">Projeye Git <i class="ti ti-arrow-right pt-5"></i></a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
