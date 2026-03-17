@extends('layouts.default')

@section('title')
    Anasayfa
@endsection

@section('content')
    <main class="overflow-hidden">

        <div class="banner-line">
            <div class="vertical-effect raindrop"></div>
            <div class="vertical-effect"></div>
            <div class="vertical-effect raindrop-reverse"></div>
            <div class="vertical-effect"></div>
            <div class="vertical-effect raindrop d-none d-lg-block"></div>
            <div class="vertical-effect d-none d-lg-block"></div>
            <div class="vertical-effect raindrop-reverse"></div>
            <div class="vertical-effect d-none d-lg-block"></div>
            <div class="vertical-effect"></div>
            <div class="vertical-effect"></div>
        </div>

        <!-- Home Section 1 -->
        <section class="home2_section1 position-relative overflow-hidden pt-150 wow img-custom-anim-top">
            <div class="containerposition-relative">
                <div class="row text-center justify-content-center">
                    <h1 class="text-primary fst-italic lh-1">URL Shorter</h1>
                    <p class="fs-3">
                        Hızlı ve takip edilebilir bağlantılar oluşturun, paylaşın ve yönetin.
                    </p>
                    <div class="box-700 position-absolute bottom-0 start-50 translate-middle-x z-1 mb-12rem">
                        <form id="shorten-form" action="{{ route('url.shorten') }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="url" name="url" id="shorten-input" class="form-control"
                                    placeholder="Kısaltılacak URL (https://...)" aria-label="Kısaltılacak URL"
                                    aria-describedby="shorten-btn" required>
                                <button class="btn btn-outline-secondary" type="submit" id="shorten-btn">
                                    <i class="ti ti-scissors"></i> Kısalt
                                </button>
                            </div>
                        </form>
                        <div id="shorten-result" class="d-none rounded-3 py-3 px-4" style="background-color: #f0f4e9;">
                            <small class="text-muted fw-medium d-block mb-1">Link başarıyla kısaltıldı</small>
                            <div class="d-flex align-items-center justify-content-between">
                                <a id="shorten-result-url" href="#" target="_blank" rel="noopener" class="fw-bold text-dark text-decoration-none"></a>
                                <button class="btn btn-sm btn-primary ms-3" id="shorten-copy-btn" type="button">
                                    <i class="ti ti-copy"></i> Kopyala
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="scroll-move-left">
                <div class="text-move">
                    <div class="d-flex gap-5 pt-250  wow img-custom-anim-top">
                        <p class="stroke_primary_xl ms-5 me-5">URL Shortener URL Shortener URL Shortener URL Shortener</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Home Section 2 -->
        <section class="home3_section2 section-padding bg-gradient position-relative">
            <div class="container wow img-custom-anim-top">
                <div class="row">
                    <div class="col text-center mt-3">
                        <span
                            class="text-uppercase text-primary border border-primary-1 bg-white rounded-3 fs-7 py-1 px-2 fw-medium">URL
                            Shorter</span>
                        <h2 class="ds-5 mt-3">Nasıl Çalışır?</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 mt-5 pb-5">
                        <div class="experti p-5 bg-white rounded-4 hover-up position-relative z-1 shadow">
                            <a href="#">
                                <img src="{{ asset('assets/imgs/link.svg') }}" alt="Link Icon" class="icon-light z-3" />
                                <img src="{{ asset('assets/imgs/link-white.svg') }}" alt="Link Icon" class="icon-dark d-none z-3" />
                                <h1 class="position-relative z-1">Hedef Linki Gir</h1>
                                <p class="text-secondary">Kısaltmak istediğin uzun ve karmaşık web adresini giriş alanına
                                    yapıştır.</p>
                                <span class="stroke_light_xl position-absolute top-0 end-0 lh-1 z-0">1</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-5 pb-5">
                        <div class="experti p-5 bg-white rounded-4 hover-up position-relative z-1 shadow">
                            <a href="#">
                                <img src="{{ asset('assets/imgs/cut.svg') }}" alt="Scissors Icon" class="icon-light z-3" />
                                <img src="{{ asset('assets/imgs/cut-white.svg') }}" alt="Scissors Icon" class="icon-dark d-none z-3" />
                                <h1 class="position-relative z-1">Linki Kısalt</h1>
                                <p class="text-secondary">"Kısalt" butonuna bas ve sana özel oluşturulmuş kısa linki
                                    kopyala.</p>
                                <span class="stroke_light_xl position-absolute top-0 end-0 lh-1 z-0">2</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-5 pb-5">
                        <div class="experti p-5 bg-white rounded-4 hover-up position-relative z-1 shadow">
                            <a href="#">
                                <img src="{{ asset('assets/imgs/analytcs.svg') }}" alt="Analytics Icon" class="icon-light" />
                                <img src="{{ asset('assets/imgs/analytcs-white.svg') }}" alt="Analytics Icon" class="icon-dark d-none" />
                                <h1 class="position-relative z-1">Sonuçları İzle</h1>
                                <p class="text-secondary">Kısaltılmış linkini dilediğin yerde kullan ve trafiğini raporla.
                                </p>
                                <span class="stroke_light_xl position-absolute top-0 end-0 lh-1 z-0">3</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-end-gradient"></div>
        </section>

        <!-- Home Section 3-->
        <section class="home2_section7">
            <div class="container pt-120 pb-120 border-top border-dark">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="zoom-img rounded-4 d-inline-flex wow img-custom-anim-left">
                            <img src="{{ asset('assets/imgs/cover.svg') }}" alt="Bera Dolunay" />
                        </div>
                    </div>
                    <div class="col-lg-6 px-lg-8 pt-lg-0 pt-10 wow img-custom-anim-top">
                        <h1 class="text-primary fw-bold ds-5 mt-4">Mesaj Gönderin.</h1>
                        <p class="mb-5">İstek, öneri, şikayet ve yorumlarınız için bana mesaj gönderebilirsiniz.</p>
                        <form action="#">
                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <i
                                            class="ti ti-user text-dark d-flex bg-secondary-1 py-3 rounded-start-4 ps-3 align-items-center"></i>
                                        <input type="text" name="name"
                                            class="form-control border-0 rounded-end-4 bg-secondary-1" placeholder="Adınız"
                                            aria-label="Recipient's username" />
                                    </div>
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <div class="input-group">
                                        <i
                                            class="ti ti-mail text-dark d-flex bg-secondary-1 py-3 rounded-start-4 ps-3 align-items-center"></i>
                                        <input type="text" name="email"
                                            class="form-control border-0 rounded-end-4 bg-secondary-1"
                                            placeholder="E-posta Adresiniz" aria-label="Username" />
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-group mt-3">
                                        <i
                                            class="ti ti-message-dots text-dark bg-secondary-1 rounded-start-4 pt-3 ps-3 d-flex align-items-start"></i>
                                        <textarea class="form-control border-0 rounded-end-4 bg-secondary-1 rounded-0 pb-10 pt-3" name="message"
                                            placeholder="Mesajınız" aria-label="With textarea"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 justify-content-end d-flex">
                                    <button type="submit" class="btn btn-primary mt-5">Gönder <i class="ti ti-arrow-narrow-right"></i></button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
