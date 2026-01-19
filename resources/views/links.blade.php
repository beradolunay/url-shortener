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

                            <div class="w-100 mt-4">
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
                                                
                                                <tr>
                                                    <td class="ps-5 py-4 border-bottom-0">
                                                        <span class="fw-medium text-dark text-nowrap copy-trigger d-inline-flex align-items-center" 
                                                            data-url="url.beradolunay.com/L8HM-2TGU" 
                                                            style="cursor: pointer; transition: all 0.2s ease;">
                                                            url.beradolunay.com/L8HM-2TGU  
                                                            <i class="ti ti-copy ms-2 text-primary   copy-icon fs-5"></i>
                                                        </span>
                                                    </td>
                                                    <td class="py-4 border-bottom-0 text-center">
                                                        <div class="d-inline-flex align-items-center justify-content-center">
                                                            
                                                            <span class="fw-medium text-dark me-2">
                                                                youtube.com/u112nsgsx...
                                                            </span>

                                                            <span class="d-flex align-items-center text-secondary" 
                                                                data-bs-toggle="tooltip" 
                                                                data-bs-placement="top" 
                                                                data-bs-custom-class="custom-tooltip"
                                                                title="https://youtube.com/u112nsgsx?ux-s!mversl-very-long-url-example">
                                                                
                                                                <i class="ti ti-info-circle fs-5 text-primary" style="cursor: help;"></i>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="py-4 border-bottom-0 text-center align-items-center">
                                                        <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2"><i class="ti ti-click fs-5"></i> 1.235</span>
                                                    </td>
                                                    <td class="pe-5 py-4 border-bottom-0 fw-medium text-dark text-center">
                                                        <div class="d-flex justify-content-center">
                                                            <a href="#" class="btn btn-danger d-flex align-items-center justify-content-center rounded-5 p-2">
                                                                <i class="ti ti-trash fs-5"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="row pt-5 text-center">
                                <div class="d-flex justify-content-center">
                                    <nav>
                                        <ul class="pagination gap-2">
                                            <li class="page-item">
                                                <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold text-dark" href="#" aria-label="Previous"><i class="ti ti-chevron-left"></i></a>
                                            </li>
                                            <li class="page-item">
                                                <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold active" href="#">1</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold" href="#">2</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold" href="#">3</a>
                                            </li>
                                            <li class="page-item">
                                                <a class="icon-xl page-link pagination_item border rounded-circle icon-shape fw-bold text-dark" href="#" aria-label="Next"><i class="ti ti-chevron-right"></i></a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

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
