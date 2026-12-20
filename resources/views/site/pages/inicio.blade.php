<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.">

        <title>FS Modas | Roupas Masculinas, Femininas e Moda Online</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('image/favicon-fs-modas.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="FS Modas | Roupas Masculinas, Femininas e Moda Online">
        <meta property="og:description" content="Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('image/banner1.png') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="FS Modas | Roupas Masculinas, Femininas e Moda Online">
        <meta name="twitter:description" content="Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.">
        <meta name="twitter:image" content="{{ asset('image/banner1.png') }}">

        <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        @php
            $homeUrl = url('/');
            $locale = str_replace('_', '-', app()->getLocale());
            $homeItems = [];

            foreach ($produtos as $index => $produto) {
                $imagemProduto = $produto->primeiraVariante?->imagem
                    ? asset('storage/' . $produto->primeiraVariante->imagem)
                    : asset('image/banner1.png');

                $productNode = [
                    '@type' => 'Product',
                    'name' => $produto->nome_produto,
                    'image' => $imagemProduto,
                    'url' => url('/produtos/' . \Illuminate\Support\Str::slug($produto->nome_produto)),
                    'offers' => [
                        '@type' => 'Offer',
                        'priceCurrency' => 'BRL',
                        'price' => number_format((float) $produto->preco_base, 2, '.', ''),
                        'availability' => 'https://schema.org/InStock',
                        'seller' => [
                            '@id' => $homeUrl . '#store',
                        ],
                    ],
                ];

                if (!empty($produto->descricao)) {
                    $productNode['description'] = $produto->descricao;
                }

                $homeItems[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => $productNode,
                ];
            }

            $homeJsonLd = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'ClothingStore',
                        '@id' => $homeUrl . '#store',
                        'name' => 'FS Modas',
                        'url' => $homeUrl,
                        'logo' => asset('image/logo-fs-modas.svg'),
                        'image' => asset('image/banner1.png'),
                        'description' => 'Loja online de roupas masculinas, femininas e acessórios com entrega para todo o Brasil.',
                        'currenciesAccepted' => 'BRL',
                        'paymentAccepted' => 'Pix, Cartão de Crédito, PayPal',
                    ],
                    [
                        '@type' => 'WebSite',
                        '@id' => $homeUrl . '#website',
                        'url' => $homeUrl,
                        'name' => 'FS Modas',
                        'inLanguage' => $locale,
                        'publisher' => [
                            '@id' => $homeUrl . '#store',
                        ],
                        'potentialAction' => [
                            '@type' => 'SearchAction',
                            'target' => url('/search') . '?q={search_term_string}',
                            'query-input' => 'required name=search_term_string',
                        ],
                    ],
                    [
                        '@type' => 'WebPage',
                        '@id' => $homeUrl . '#webpage',
                        'url' => $homeUrl,
                        'name' => 'FS Modas | Roupas Masculinas, Femininas e Moda Online',
                        'description' => 'Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.',
                        'inLanguage' => $locale,
                        'isPartOf' => [
                            '@id' => $homeUrl . '#website',
                        ],
                        'about' => [
                            '@id' => $homeUrl . '#store',
                        ],
                        'mainEntity' => [
                            '@id' => $homeUrl . '#featured-products',
                        ],
                    ],
                    [
                        '@type' => 'ItemList',
                        '@id' => $homeUrl . '#featured-products',
                        'name' => 'Produtos em Destaque',
                        'numberOfItems' => count($homeItems),
                        'itemListElement' => $homeItems,
                    ],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($homeJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
    </head>

    <body class="bg-light">
        @include('site.layouts.header')

        <main class="">
            <section aria-label="Destaques da loja">
                <div class="container-fluid">
                    <div id="carouselBanner" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Banner 1"></button>
                            <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="1" aria-label="Banner 2"></button>
                            <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="2" aria-label="Banner 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('image/banner1.png') }}" class="d-block w-100 carousel-image" width="3840" height="1436" fetchpriority="high" alt="Nova coleção de roupas FS Modas com peças masculinas e femininas em promoção">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('image/banner2.png') }}" class="d-block w-100 carousel-image" width="3840" height="1436" loading="lazy" alt="Lançamentos de jaquetas, camisetas e moda casual na FS Modas">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('image/banner3.png') }}" class="d-block w-100 carousel-image" width="3840" height="1436" loading="lazy" alt="Ofertas especiais com parcelamento e pagamento via Pix na FS Modas">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Próximo</span>
                        </button>
                    </div>
                </div>

                <h1 class="visually-hidden">FS Modas — Roupas Masculinas, Femininas e Lançamentos</h1>
            </section>

            <section class="container-xl mt-4 mb-4" aria-labelledby="titulo-categorias">
                <h2 id="titulo-categorias" class="h5 fw-bold mb-3">Navegue por Categorias</h2>
                <div id="carouselCategory" class="carousel slide px-4 px-md-5">
                    <div class="carousel-inner" id="option_carousel">
                        @foreach($categorias as $index => $grupo_categoria)
                            <div class="carousel-item @if($index == 0) active @endif">
                                <div class="categories">
                                    @foreach($grupo_categoria as $categoria)
                                    <div class="category-body">
                                        <a href="{{ url('/categorias/camisetas') }}" class="text-decoration-none text-dark text-center">
                                            <div class="category-image">
                                                <img src="{{ asset('storage/' . $categoria->imagem_categoria) }}" alt="Categoria Camisetas masculinas e femininas" width="70" height="70" loading="lazy">
                                            </div>
                                            <div class="category-label mt-1">
                                                <p><small>{{ $categoria->nome_categoria }}</small></p>
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselCategory" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselCategory" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>
                </div>
            </section>

            <section class="container-xl mt-4 mb-4" aria-labelledby="titulo-colecoes">
                <h2 id="titulo-colecoes" class="h5 fw-bold mb-3">Coleções em Destaque</h2>
                <div class="row g-3">
                    @foreach ($tiposColecao as $tipoColecao)
                        <div class="col-12 col-lg-6">
                            <div class="card h-100 p-3 shadow-sm border">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-semibold text-uppercase small text-body-secondary">{{ $tipoColecao->nome }}</span>
                                    <a href="{{ url('/colecoes') }}" class="small text-decoration-none">Ver mais <i class="fa-solid fa-chevron-right"></i></a>
                                </div>
                                <div class="row g-3">
                                    @foreach($tipoColecao->colecoes as $colecao)
                                        @foreach($colecao->produtos as $produto)
                                            <article class="col-6">
                                                @php
                                                    $imagem = $produto->imagemProduto->first();
                                                @endphp
                                                <a href="{{ url('/colecoes/outono-inverno') }}" class="text-decoration-none text-dark d-block">
                                                    <img src="{{ asset('storage/'. $imagem->url_imagem) }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="{{ $colecao->nome }}">
                                                    <h3 class="h6 fw-semibold mt-2 mb-1">{{ $produto->nome }}</h3>
                                                    <p class="fw-bold fs-5">R$ {{ number_format($produto->preco_base,2,",",".") }}</p>
                                                    <p class="small text-body-secondary mb-0">{{ $colecao->descricao }}</p>
                                                </a>
                                            </article>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!-- <div class="col-12 col-lg-6">
                       
                        <div class="card h-100 p-3 shadow-sm border">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-semibold text-uppercase small text-body-secondary">Tendências da Estação</span>
                                <a href="{{ url('/colecoes') }}" class="small text-decoration-none">Ver mais &rsaquo;</a>
                            </div>
                            <div class="row g-3">
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/outono-inverno') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('storage/produtos/produto4.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Look completo da Coleção Outono Inverno 2026 FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Coleção Outono/Inverno</h3>
                                        <p class="small text-body-secondary mb-0">Jaquetas e tricôs confortáveis.</p>
                                    </a>
                                </article>
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/basicos-essenciais') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('storage/produtos/produto5.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Camisetas e peças básicas em algodão FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Básicos Essenciais</h3>
                                        <p class="small text-body-secondary mb-0">Camisetas 100% algodão para o dia a dia.</p>
                                    </a>
                                </article>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="card h-100 p-3 shadow-sm border">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-semibold text-uppercase small text-body-secondary">Seleção Especial</span>
                                <a href="{{ url('/ofertas') }}" class="small text-decoration-none">Ver mais &rsaquo;</a>
                            </div>
                            <div class="row g-3">
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/streetwear') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('storage/produtos/produto6.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Peças urbanas da Coleção Streetwear FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Tendências Streetwear</h3>
                                        <p class="small text-body-secondary mb-0">Modelagens oversized e estilo urbano.</p>
                                    </a>
                                </article>
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/alfaiataria') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('storage/produtos/produto7.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Calças e blazers da linha Alfaiataria e Elegância FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Alfaiataria &amp; Elegância</h3>
                                        <p class="small text-body-secondary mb-0">Cortes sofisticados para trabalho e eventos.</p>
                                    </a>
                                </article>
                            </div>
                        </div>
                    </div> -->
                </div>
            </section>

            <section class="container-fluid px-3 px-lg-4 mt-4" aria-labelledby="titulo-produtos">
                <h2 id="titulo-produtos" class="h4 fw-bold text-center mb-3">Produtos em Destaque</h2>
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3 m-auto" id="clothes">
                    @foreach($produtos as $produto)
                        <div class="col d-flex align-items-center flex-column p-1">
                            <article class="card">
                                <a href="{{ route('produto.show', ['id' => $produto->id]) }}">
                                    <img src="{{ asset('storage/' . $produto['primeiraVariante']['imagemProduto'][0]->url_imagem) }}" class="card-img-top" width="216" height="250" loading="lazy" alt="Camiseta Oversized Algodão Premium cor preta">
                                </a>
                                <div class="card-body">
                                    <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                        <a href="{{ url('/produtos/camiseta-oversized-algodao-premium') }}" class="text-decoration-none text-dark">{{ $produto->nome }}</a>
                                    </h3>
                                    <p class="card-text fw-bold fs-5">R$ {{ number_format($produto->preco_base,2,",",".") }}</p>
                                    <a href="{{ url('/carrinho/adicionar/'.$produto->id) }}" class="btn btn-dark home-cart-btn" aria-label="Adicionar Camiseta Oversized ao carrinho"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3 m-auto d-flex justify-content-center">
                    <button class="btn btn-dark">Ver mais <i class="fa-solid fa-chevron-down"></i></button>
                </div> 
            </section>
        </main>

        @include('site.layouts.footer')

        <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
    </body>
</html>
