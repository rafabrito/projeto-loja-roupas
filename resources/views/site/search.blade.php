<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.">

        <title>Resultados para "{{ $termoPesquisa }}" | FS Modas</title>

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
            $searchUrl = url()->full();
            $locale = str_replace('_', '-', app()->getLocale());
            $termoLimpo = trim((string) ($termoPesquisa ?? ''));
            $searchTitle = $termoLimpo !== ''
                ? 'Resultados para "' . $termoLimpo . '" | FS Modas'
                : 'Busca de Produtos | FS Modas';
            $searchDescription = $termoLimpo !== ''
                ? 'Resultados da busca por ' . $termoLimpo . ' na FS Modas. Confira roupas femininas, masculinas e lançamentos com entrega para todo o Brasil.'
                : 'Busque roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.';
            $searchItems = [];

            foreach (array_values($produtos ?? []) as $index => $produto) {
                $precoNumerico = number_format(
                    (float) str_replace(['.', ','], ['', '.'], (string) ($produto['preco'] ?? '0')),
                    2,
                    '.',
                    ''
                );

                $productNode = [
                    '@type' => 'Product',
                    'name' => $produto['titulo'],
                    'image' => $produto['imagem'],
                    'url' => $produto['url'],
                    'offers' => [
                        '@type' => 'Offer',
                        'priceCurrency' => 'BRL',
                        'price' => $precoNumerico,
                        'availability' => 'https://schema.org/InStock',
                        'seller' => [
                            '@id' => $homeUrl . '#store',
                        ],
                    ],
                ];

                if (!empty($produto['nota']) && !empty($produto['avaliacoes'])) {
                    $productNode['aggregateRating'] = [
                        '@type' => 'AggregateRating',
                        'ratingValue' => (string) $produto['nota'],
                        'reviewCount' => (int) $produto['avaliacoes'],
                    ];
                }

                $searchItems[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => $productNode,
                ];
            }

            $searchJsonLd = [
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
                        '@type' => 'SearchResultsPage',
                        '@id' => $searchUrl . '#webpage',
                        'url' => $searchUrl,
                        'name' => $searchTitle,
                        'description' => $searchDescription,
                        'inLanguage' => $locale,
                        'isPartOf' => [
                            '@id' => $homeUrl . '#website',
                        ],
                        'about' => [
                            '@id' => $homeUrl . '#store',
                        ],
                        'breadcrumb' => [
                            '@id' => $searchUrl . '#breadcrumb',
                        ],
                        'mainEntity' => [
                            '@id' => $searchUrl . '#search-results',
                        ],
                    ],
                    [
                        '@type' => 'BreadcrumbList',
                        '@id' => $searchUrl . '#breadcrumb',
                        'itemListElement' => [
                            [
                                '@type' => 'ListItem',
                                'position' => 1,
                                'name' => 'Início',
                                'item' => $homeUrl,
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 2,
                                'name' => $termoLimpo !== '' ? 'Busca: "' . $termoLimpo . '"' : 'Busca',
                                'item' => $searchUrl,
                            ],
                        ],
                    ],
                    [
                        '@type' => 'ItemList',
                        '@id' => $searchUrl . '#search-results',
                        'name' => $termoLimpo !== '' ? 'Resultados para "' . $termoLimpo . '"' : 'Resultados da busca',
                        'numberOfItems' => count($searchItems),
                        'itemListElement' => $searchItems,
                    ],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($searchJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
    </head>

    <body>
        @include('site.layouts.header')

        <main class="search-page py-4">
            <div class="container-xl px-3 px-lg-4">
                {{-- Breadcrumb --}}
                <nav aria-label="Breadcrumb" class="mb-2">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-secondary">Início</a></li>
                        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Busca: "{{ $termoPesquisa }}"</li>
                    </ol>
                </nav>

                {{-- Cabeçalho da pesquisa --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
                    <div>
                        <h1 class="h4 fw-bold mb-1">Resultados para "{{ $termoPesquisa }}"</h1>
                        <p class="small text-body-secondary mb-0">128 produtos encontrados</p>
                    </div>

                    <div class="d-flex align-items-center gap-2 d-lg-none">
                        <button class="btn btn-outline-dark btn-sm d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#filtrosOffcanvas" aria-controls="filtrosOffcanvas">
                            <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                            <span>Filtrar</span>
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    {{-- Coluna de filtros (Desktop) --}}
                    <aside class="col-lg-3 d-none d-lg-block" aria-label="Filtros de pesquisa">
                        <div class="filter-card p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">Filtros</span>
                                <a href="{{ url('/search?q=' . urlencode($termoPesquisa)) }}" class="small text-decoration-none">Limpar tudo</a>
                            </div>

                            <form action="{{ url('/search') }}" method="GET">
                                <input type="hidden" name="q" value="{{ $termoPesquisa }}">

                                {{-- Categorias --}}
                                <div class="filter-section pt-0 mt-0 border-0">
                                    <h2 class="filter-title">Categorias</h2>
                                    <ul class="list-unstyled mb-0">
                                        <li><a href="#" class="filter-list-link active"><span>Calça Jeans</span><span class="text-body-secondary small">(48)</span></a></li>
                                        <li><a href="#" class="filter-list-link"><span>Calça Alfaiataria</span><span class="text-body-secondary small">(26)</span></a></li>
                                        <li><a href="#" class="filter-list-link"><span>Calça Cargo</span><span class="text-body-secondary small">(19)</span></a></li>
                                        <li><a href="#" class="filter-list-link"><span>Calça Moletom</span><span class="text-body-secondary small">(21)</span></a></li>
                                        <li><a href="#" class="filter-list-link"><span>Calça Chino &amp; Sarja</span><span class="text-body-secondary small">(14)</span></a></li>
                                    </ul>
                                </div>

                                {{-- Gênero --}}
                                <div class="filter-section">
                                    <h2 class="filter-title">Gênero</h2>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="feminino" id="generoFeminino" name="genero[]">
                                        <label class="form-check-label small" for="generoFeminino">Feminino <span class="text-body-secondary">(68)</span></label>
                                    </div>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="masculino" id="generoMasculino" name="genero[]">
                                        <label class="form-check-label small" for="generoMasculino">Masculino <span class="text-body-secondary">(44)</span></label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="unissex" id="generoUnissex" name="genero[]">
                                        <label class="form-check-label small" for="generoUnissex">Unissex <span class="text-body-secondary">(16)</span></label>
                                    </div>
                                </div>

                                {{-- Tamanho --}}
                                <div class="filter-section">
                                    <h2 class="filter-title">Tamanho</h2>
                                    <div class="size-chip-grid">
                                        @foreach(['PP', 'P', 'M', 'G', 'GG', '36', '38', '40', '42', '44'] as $tamanho)
                                            <button type="button" class="size-chip {{ $tamanho === 'M' ? 'active' : '' }}">{{ $tamanho }}</button>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Cor --}}
                                <div class="filter-section">
                                    <h2 class="filter-title">Cor</h2>
                                    <div class="d-flex flex-column gap-2">
                                        <label class="color-filter-item">
                                            <input class="form-check-input mt-0" type="checkbox" name="cor[]" value="preto">
                                            <span class="color-swatch" style="background-color: #1f1f1f;"></span>
                                            <span>Preto</span>
                                        </label>
                                        <label class="color-filter-item">
                                            <input class="form-check-input mt-0" type="checkbox" name="cor[]" value="azul-jeans">
                                            <span class="color-swatch" style="background-color: #3e648c;"></span>
                                            <span>Azul Jeans</span>
                                        </label>
                                        <label class="color-filter-item">
                                            <input class="form-check-input mt-0" type="checkbox" name="cor[]" value="bege">
                                            <span class="color-swatch" style="background-color: #d6cfc2;"></span>
                                            <span>Bege</span>
                                        </label>
                                        <label class="color-filter-item">
                                            <input class="form-check-input mt-0" type="checkbox" name="cor[]" value="verde-militar">
                                            <span class="color-swatch" style="background-color: #4b5320;"></span>
                                            <span>Verde Militar</span>
                                        </label>
                                        <label class="color-filter-item">
                                            <input class="form-check-input mt-0" type="checkbox" name="cor[]" value="cinza">
                                            <span class="color-swatch" style="background-color: #adb5bd;"></span>
                                            <span>Cinza</span>
                                        </label>
                                    </div>
                                </div>

                                {{-- Faixa de Preço --}}
                                <div class="filter-section">
                                    <h2 class="filter-title">Preço</h2>
                                    <ul class="list-unstyled small mb-2">
                                        <li class="mb-1"><a href="#" class="text-decoration-none text-secondary">Até R$ 100</a></li>
                                        <li class="mb-1"><a href="#" class="text-decoration-none text-secondary">R$ 100 a R$ 200</a></li>
                                        <li><a href="#" class="text-decoration-none text-secondary">Acima de R$ 200</a></li>
                                    </ul>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" name="preco_min" class="form-control form-control-sm" placeholder="Mínimo" min="0" aria-label="Preço mínimo">
                                        <span class="text-body-secondary">-</span>
                                        <input type="number" name="preco_max" class="form-control form-control-sm" placeholder="Máximo" min="0" aria-label="Preço máximo">
                                        <button type="submit" class="btn btn-dark btn-sm" aria-label="Aplicar faixa de preço">
                                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Condições e Frete --}}
                                <div class="filter-section">
                                    <h2 class="filter-title">Benefícios</h2>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="freteGratis" name="frete_gratis" checked>
                                        <label class="form-check-label small fw-medium text-success" for="freteGratis">Frete grátis</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="emPromocao" name="promocao">
                                        <label class="form-check-label small" for="emPromocao">Em promoção</label>
                                    </div>
                                </div>

                                {{-- Avaliação --}}
                                <div class="filter-section">
                                    <h2 class="filter-title">Avaliação</h2>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="avaliacao" id="nota4" value="4">
                                        <label class="form-check-label small" for="nota4">
                                            <i class="fa-solid fa-star text-warning" aria-hidden="true"></i> 4 estrelas ou mais
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="avaliacao" id="nota3" value="3">
                                        <label class="form-check-label small" for="nota3">
                                            <i class="fa-solid fa-star text-warning" aria-hidden="true"></i> 3 estrelas ou mais
                                        </label>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </aside>

                    {{-- Área principal de resultados --}}
                    <section class="col-12 col-lg-9" aria-label="Lista de produtos encontrados">
                        {{-- Barra de ordenação --}}
                        <div class="sort-bar p-2 p-md-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="small fw-semibold text-body-secondary me-1">Ordenar por:</span>
                                <a href="#" class="sort-pill active">Mais relevantes</a>
                                <a href="#" class="sort-pill">Mais vendidos</a>
                                <a href="#" class="sort-pill">Menor preço</a>
                                <a href="#" class="sort-pill">Maior preço</a>
                                <a href="#" class="sort-pill">Lançamentos</a>
                            </div>

                            <div class="d-none d-sm-flex align-items-center gap-2 small text-body-secondary">
                                <span>Exibindo 1–8 de 128</span>
                            </div>
                        </div>

                        {{-- Chips de filtros ativos --}}
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="active-filter-chip">
                                Calça Jeans
                                <a href="#" class="text-dark text-decoration-none" aria-label="Remover filtro Calça Jeans">&times;</a>
                            </span>
                            <span class="active-filter-chip">
                                Tamanho: M
                                <a href="#" class="text-dark text-decoration-none" aria-label="Remover filtro Tamanho M">&times;</a>
                            </span>
                            <span class="active-filter-chip">
                                Frete grátis
                                <a href="#" class="text-dark text-decoration-none" aria-label="Remover filtro Frete grátis">&times;</a>
                            </span>
                            <a href="{{ url('/search?q=' . urlencode($termoPesquisa)) }}" class="small text-decoration-none ms-1">Limpar filtros</a>
                        </div>

                        {{-- Grade de produtos --}}
                        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                            @foreach($produtos as $produto)
                                <div class="col">
                                    <article class="search-product-card">
                                        <div class="search-card-media">
                                            <a href="{{ $produto['url'] }}">
                                                <img src="{{ $produto['imagem'] }}" alt="{{ $produto['titulo'] }}" loading="lazy">
                                            </a>

                                            @if($produto['desconto'])
                                                <span class="search-badge-discount">{{ $produto['desconto'] }}</span>
                                            @elseif($produto['tag'])
                                                <span class="search-badge-tag">{{ $produto['tag'] }}</span>
                                            @endif

                                            <button type="button" class="search-fav-btn" aria-label="Favoritar {{ $produto['titulo'] }}">
                                                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                                            </button>

                                            <a href="{{ url('/carrinho') }}" class="btn btn-dark cart-btn" aria-label="Adicionar {{ $produto['titulo'] }} ao carrinho">
                                                <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
                                            </a>
                                        </div>

                                        <div class="p-2 p-sm-3 d-flex flex-column flex-grow-1">
                                            <div class="search-color-dots mb-2" aria-label="Cores disponíveis">
                                                @foreach($produto['cores'] as $cor)
                                                    <span class="search-color-dot" style="background-color: {{ $cor }};"></span>
                                                @endforeach
                                            </div>

                                            <h2 class="search-card-title fw-normal mb-1">
                                                <a href="{{ $produto['url'] }}" class="text-decoration-none text-dark">{{ $produto['titulo'] }}</a>
                                            </h2>

                                            <div class="search-rating mb-2">
                                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                <span class="fw-semibold text-dark">{{ $produto['nota'] }}</span>
                                                <span>({{ $produto['avaliacoes'] }})</span>
                                            </div>

                                            <div class="mt-auto">
                                                @if($produto['preco_antigo'])
                                                    <div class="search-price-old">R$ {{ $produto['preco_antigo'] }}</div>
                                                @endif
                                                <div class="search-price-current">R$ {{ $produto['preco'] }}</div>
                                                <div class="search-installments">{{ $produto['parcelas'] }}</div>

                                                @if($produto['frete_gratis'])
                                                    <div class="search-shipping-free mt-1">
                                                        <i class="fa-solid fa-truck-fast me-1" aria-hidden="true"></i>Frete grátis
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>

                        {{-- Paginação --}}
                        <nav aria-label="Paginação de resultados" class="mt-4 d-flex justify-content-center">
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item disabled">
                                    <span class="page-link">Anterior</span>
                                </li>
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link bg-dark border-dark">1</span>
                                </li>
                                <li class="page-item"><a class="page-link text-dark" href="#">2</a></li>
                                <li class="page-item"><a class="page-link text-dark" href="#">3</a></li>
                                <li class="page-item"><a class="page-link text-dark" href="#">4</a></li>
                                <li class="page-item">
                                    <a class="page-link text-dark" href="#">Próxima</a>
                                </li>
                            </ul>
                        </nav>
                    </section>
                </div>
            </div>
        </main>

        {{-- Offcanvas de filtros para dispositivos móveis --}}
        <div class="offcanvas offcanvas-start" tabindex="-1" id="filtrosOffcanvas" aria-labelledby="filtrosOffcanvasLabel">
            <div class="offcanvas-header border-bottom">
                <h2 class="offcanvas-title h5 fw-bold" id="filtrosOffcanvasLabel">Filtrar resultados</h2>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
            </div>
            <div class="offcanvas-body">
                <form action="{{ url('/search') }}" method="GET">
                    <input type="hidden" name="q" value="{{ $termoPesquisa }}">

                    <div class="mb-3">
                        <h3 class="filter-title">Categorias</h3>
                        <ul class="list-unstyled mb-0">
                            <li><a href="#" class="filter-list-link active"><span>Calça Jeans</span><span class="text-body-secondary small">(48)</span></a></li>
                            <li><a href="#" class="filter-list-link"><span>Calça Alfaiataria</span><span class="text-body-secondary small">(26)</span></a></li>
                            <li><a href="#" class="filter-list-link"><span>Calça Cargo</span><span class="text-body-secondary small">(19)</span></a></li>
                            <li><a href="#" class="filter-list-link"><span>Calça Moletom</span><span class="text-body-secondary small">(21)</span></a></li>
                        </ul>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title">Tamanho</h3>
                        <div class="size-chip-grid">
                            @foreach(['PP', 'P', 'M', 'G', 'GG', '36', '38', '40', '42', '44'] as $tamanho)
                                <button type="button" class="size-chip {{ $tamanho === 'M' ? 'active' : '' }}">{{ $tamanho }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title">Preço</h3>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="preco_min" class="form-control form-control-sm" placeholder="Mínimo" min="0">
                            <span>-</span>
                            <input type="number" name="preco_max" class="form-control form-control-sm" placeholder="Máximo" min="0">
                        </div>
                    </div>

                    <div class="filter-section">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="freteGratisMobile" name="frete_gratis" checked>
                            <label class="form-check-label small fw-medium text-success" for="freteGratisMobile">Frete grátis</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="emPromocaoMobile" name="promocao">
                            <label class="form-check-label small" for="emPromocaoMobile">Em promoção</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-dark">Aplicar filtros</button>
                    </div>
                </form>
            </div>
        </div>

        @include('site.layouts.footer')

        <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
    </body>
</html>