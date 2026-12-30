@extends('site.layouts.default')

@section('title', 'Resultados para $termoPesquisa | FS Modas')
@section('description', 'Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.')

@section('content')
<!-- <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="FS Modas | Roupas Masculinas, Femininas e Moda Online">
    <meta property="og:description" content="Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('image/banner1.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="FS Modas | Roupas Masculinas, Femininas e Moda Online">
    <meta name="twitter:description" content="Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.">
    <meta name="twitter:image" content="{{ asset('image/banner1.png') }}"> -->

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

        $searchSchema = [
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
                        'target' => url('/busca') . '?q={search_term_string}',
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

    @push('schema')
        <x-json-ld :schema="$searchSchema" />
    @endpush
    <div class="py-4">
        <div class="container-xl px-3 px-lg-4">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-2">
                <ol class="breadcrumb link-breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-secondary">Início</a></li>
                    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Busca: "{{ $termoPesquisa }}"</li>
                </ol>
            </nav>

            {{-- Cabeçalho da pesquisa --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">
                        @if($termoLimpo !== '')
                            Resultados para "{{ $termoPesquisa }}"
                        @else
                            Todos os produtos
                        @endif
                    </h1>
                    <p class="small text-body-secondary mb-0">{{ $totalProdutos ?? count($produtos) }} {{ ($totalProdutos ?? count($produtos)) === 1 ? 'produto encontrado' : 'produtos encontrados' }}</p>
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
                            <a href="{{ url('/busca?q=' . urlencode($termoPesquisa)) }}" class="small text-decoration-none">Limpar tudo</a>
                        </div>

                        <form action="{{ url('/busca') }}" method="GET">
                            <input type="hidden" name="q" value="{{ $termoPesquisa }}">

                            {{-- Categorias --}}
                            <div class="filter-section pt-0 mt-0 border-0">
                                <h2 class="filter-title">Categorias</h2>
                                @if(isset($categorias) && $categorias->isNotEmpty())
                                    <ul class="list-unstyled mb-0">
                                        @foreach($categorias as $categoria)
                                            @php
                                                $catAtiva = (string) request('categoria') === (string) $categoria->id || request('categoria') === $categoria->nome;
                                                $catUrl = request()->fullUrlWithQuery(['categoria' => $catAtiva ? null : $categoria->id, 'page' => null]);
                                            @endphp
                                            <li>
                                                <a href="{{ $catUrl }}" class="filter-list-link {{ $catAtiva ? 'active' : '' }}">
                                                    <span>{{ $categoria->nome }}</span>
                                                    <span class="text-body-secondary small">({{ $categoria->produtos_count }})</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="small text-body-secondary mb-0">Nenhuma categoria encontrada.</p>
                                @endif
                            </div>

                            {{-- Gênero --}}
                            <div class="filter-section">
                                <h2 class="filter-title">Gênero</h2>
                                @php $generosSelecionados = (array) request('genero', []); @endphp
                                @foreach($generos ?? [] as $genero)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="{{ $genero['slug'] }}" id="genero_{{ $genero['slug'] }}" name="genero[]" {{ in_array($genero['slug'], $generosSelecionados, true) ? 'checked' : '' }} onchange="this.form.submit()">
                                        <label class="form-check-label small" for="genero_{{ $genero['slug'] }}">
                                            {{ $genero['nome'] }} <span class="text-body-secondary">({{ $genero['quantidade'] }})</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Tamanho --}}
                            <div class="filter-section">
                                <h2 class="filter-title">Tamanho</h2>
                                @php $tamanhosSelecionados = (array) request('tamanho', []); @endphp
                                @if(isset($tamanhos) && $tamanhos->isNotEmpty())
                                    <div class="size-chip-grid">
                                        @foreach($tamanhos as $tamanho)
                                            @php $tamAtivo = in_array($tamanho, $tamanhosSelecionados, true); @endphp
                                            <label class="size-chip {{ $tamAtivo ? 'active' : '' }}" style="cursor: pointer;">
                                                <input type="checkbox" name="tamanho[]" value="{{ $tamanho }}" class="d-none" {{ $tamAtivo ? 'checked' : '' }} onchange="this.form.submit()">
                                                {{ $tamanho }}
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="small text-body-secondary mb-0">Nenhum tamanho disponível.</p>
                                @endif
                            </div>

                            {{-- Cor --}}
                            <div class="filter-section">
                                <h2 class="filter-title">Cor</h2>
                                @php $coresSelecionadas = (array) request('cor', []); @endphp
                                @if(isset($cores) && $cores->isNotEmpty())
                                    <div class="d-flex flex-column gap-2">
                                        @foreach($cores as $cor)
                                            <label class="color-filter-item">
                                                <input class="form-check-input mt-0" type="checkbox" name="cor[]" value="{{ $cor->nome }}" {{ in_array($cor->nome, $coresSelecionadas, true) ? 'checked' : '' }} onchange="this.form.submit()">
                                                <span class="color-swatch" style="background-color: {{ $cor->codigo_hex ?? '#cccccc' }};"></span>
                                                <span>{{ $cor->nome }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="small text-body-secondary mb-0">Nenhuma cor disponível.</p>
                                @endif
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
                    @php $ordenarAtual = request('ordenar', 'relevancia'); @endphp
                    <div class="sort-bar p-2 p-md-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="small fw-semibold text-body-secondary me-1">Ordenar por:</span>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'relevancia', 'page' => null]) }}" class="sort-pill {{ $ordenarAtual === 'relevancia' ? 'active' : '' }}">Mais relevantes</a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'menor_preco', 'page' => null]) }}" class="sort-pill {{ $ordenarAtual === 'menor_preco' ? 'active' : '' }}">Menor preço</a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'maior_preco', 'page' => null]) }}" class="sort-pill {{ $ordenarAtual === 'maior_preco' ? 'active' : '' }}">Maior preço</a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'lancamentos', 'page' => null]) }}" class="sort-pill {{ $ordenarAtual === 'lancamentos' ? 'active' : '' }}">Lançamentos</a>
                        </div>

                        <div class="d-none d-sm-flex align-items-center gap-2 small text-body-secondary">
                            @if(isset($produtosPaginados))
                                <span>Exibindo {{ $produtosPaginados->firstItem() ?? 0 }}–{{ $produtosPaginados->lastItem() ?? 0 }} de {{ $totalProdutos ?? 0 }}</span>
                            @endif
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
                        <a href="{{ url('/busca?q=' . urlencode($termoPesquisa)) }}" class="small text-decoration-none ms-1">Limpar filtros</a>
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

                                        <button class="btn btn-dark search-cart-btn" data-product-id="{{ $produto['id'] }}" aria-label="Adicionar {{ $produto['id'] }} ao carrinho">
                                            <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
                                        </button>

                                        <div class="search-color-dots mb-2" aria-label="Cores disponíveis">
                                            @foreach($produto['cores'] as $cor)
                                                <span class="search-color-dot" style="background-color: {{ $cor }};"></span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="p-2 p-sm-3 d-flex flex-column flex-grow-1">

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
                    @if(isset($produtosPaginados) && $produtosPaginados->hasPages())
                        <!-- <nav aria-label="Paginação de resultados" class="mt-4 d-flex justify-content-center"> -->
                            {{ $produtosPaginados->links('vendor.pagination.bootstrap-4') }}
                        <!-- </nav> -->
                    @endif
                </section>
            </div>
        </div>
    </div>

    {{-- Offcanvas de filtros para dispositivos móveis --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="filtrosOffcanvas" aria-labelledby="filtrosOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h2 class="offcanvas-title h5 fw-bold" id="filtrosOffcanvasLabel">Filtrar resultados</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
        </div>
        <div class="offcanvas-body">
            <form action="{{ url('/busca') }}" method="GET">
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

    {{-- Modal de Compra Rápida do Produto --}}
    <div class="modal fade" id="homeProductModal" tabindex="-1" aria-labelledby="modalProdutoNome" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-bottom-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body pt-2 pb-4 px-3 px-md-4">
                    <div class="row g-4">
                        {{-- Coluna Esquerda: Galeria de Imagens --}}
                        <div class="col-12 col-lg-6">
                            <div class="home-modal-gallery">
                                <div class="home-modal-thumbs-col">
                                    <div class="product-thumbs" id="modalListaMiniaturas" role="list" aria-label="Miniaturas do produto"></div>
                                </div>
                                <div class="home-modal-main-col">
                                    <div class="home-modal-main-img-box">
                                        <img src="{{ asset('image/banner1.png') }}" alt="Imagem do produto" id="modalImagemPrincipal">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Coluna Direita: Informações, Variantes, Favorito e Carrinho --}}
                        <div class="col-12 col-lg-6 d-flex flex-column">
                            <div class="small text-body-secondary mb-1">
                                SKU: <strong id="modalProdutoSku" class="text-dark">-</strong>
                                &nbsp;|&nbsp;
                                <span id="modalProdutoVendidos">0 vendidos</span>
                            </div>

                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <h2 class="h4 fw-bold mb-0" id="modalProdutoNome">Produto</h2>
                                <button type="button" class="product-circle-btn home-modal-fav-btn" id="modalBtnFavorito" aria-label="Marcar como favorito" aria-pressed="false" title="Marcar como favorito">
                                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="fw-semibold small" id="modalProdutoRate">4.9</span>
                                <div class="product-rating-stars" aria-label="Avaliação do produto">
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star-half-stroke" aria-hidden="true"></i>
                                </div>
                                <span class="small text-body-secondary" id="modalProdutoTotalAvaliacoes">(0 avaliações)</span>
                            </div>

                            <div class="border-top border-bottom py-2 mb-3">
                                <span class="fs-3 fw-bold text-dark" id="modalProdutoPreco">R$ 0,00</span>
                            </div>

                            {{-- Seletor de Cor --}}
                            <div class="mb-3" id="modalBlocoCores">
                                <div class="small fw-semibold mb-2">
                                    Cor: <span id="modalCorSelecionadaLabel" class="fw-normal text-body-secondary">Escolha</span>
                                </div>
                                <div class="d-flex flex-wrap gap-2" id="modalListaCores" role="radiogroup" aria-label="Selecione a cor"></div>
                            </div>

                            {{-- Seletor de Tamanho --}}
                            <div class="mb-3">
                                <div class="small fw-semibold mb-2">
                                    Tamanho: <span id="modalTamanhoSelecionadoLabel" class="fw-normal text-body-secondary">Escolha</span>
                                </div>
                                <div class="d-flex flex-wrap gap-2" id="modalListaTamanhos" role="radiogroup" aria-label="Selecione o tamanho"></div>
                            </div>

                            {{-- Botão Adicionar ao Carrinho --}}
                            <div class="d-grid gap-2 mt-auto">
                                <button type="button" class="btn btn-dark btn-lg fs-6 fw-semibold" id="modalBtnAdicionarCarrinho" disabled>
                                    <i class="fa-solid fa-cart-plus me-1" aria-hidden="true"></i>
                                    Adicionar ao carrinho
                                </button>
                                <div id="modalCarrinhoFeedback" class="small text-success fw-semibold d-none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const produtosModalData = @json($produtosModalData ?? []);
                const modalEl = document.getElementById('homeProductModal');
                if (!modalEl) return;

                const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                const mainImgEl = document.getElementById('modalImagemPrincipal');
                const thumbsEl = document.getElementById('modalListaMiniaturas');
                const skuEl = document.getElementById('modalProdutoSku');
                const vendidosEl = document.getElementById('modalProdutoVendidos');
                const nomeEl = document.getElementById('modalProdutoNome');
                const favBtn = document.getElementById('modalBtnFavorito');
                const rateEl = document.getElementById('modalProdutoRate');
                const totalAvaliacoesEl = document.getElementById('modalProdutoTotalAvaliacoes');
                const precoEl = document.getElementById('modalProdutoPreco');
                const blocoCoresEl = document.getElementById('modalBlocoCores');
                const corLabelEl = document.getElementById('modalCorSelecionadaLabel');
                const listaCoresEl = document.getElementById('modalListaCores');
                const tamanhoLabelEl = document.getElementById('modalTamanhoSelecionadoLabel');
                const listaTamanhosEl = document.getElementById('modalListaTamanhos');
                const addToCartBtn = document.getElementById('modalBtnAdicionarCarrinho');
                const cartFeedbackEl = document.getElementById('modalCarrinhoFeedback');

                const favoritos = new Set();
                let produtoAtual = null;
                let colorSelecionadaId = null;
                let tamanhoSelecionadoId = null;
                let varianteSelecionada = null;

                function formatarVendidos(qtd) {
                    const numero = Number(qtd) || 0;
                    return `+${numero.toLocaleString('pt-BR')} vendidos`;
                }

                function updateFavoriteButtonState(productId) {
                    if (!favBtn) return;
                    const isFav = favoritos.has(String(productId));
                    favBtn.classList.toggle('active', isFav);
                    favBtn.setAttribute('aria-pressed', isFav ? 'true' : 'false');
                    const icon = favBtn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-solid', isFav);
                        icon.classList.toggle('fa-regular', !isFav);
                    }
                }

                function updateAddToCartState() {
                    if (!addToCartBtn || !produtoAtual) return;
                    const variantes = produtoAtual.variantes || [];
                    if (variantes.length === 0) {
                        addToCartBtn.disabled = true;
                        return;
                    }

                    const isSingleVariant = variantes.length === 1;
                    const corPronta = isSingleVariant || corSelecionadaId !== null;
                    const tamanhoPronto = tamanhoSelecionadoId !== null;

                    addToCartBtn.disabled = !(corPronta && tamanhoPronto);
                }

                function renderGallery(imagens, nomeProduto) {
                    const imgs = Array.isArray(imagens) && imagens.length > 0
                        ? imagens
                        : [@json(asset('image/banner1.png'))];

                    mainImgEl.src = imgs[0];
                    mainImgEl.alt = nomeProduto || 'Produto';

                    thumbsEl.innerHTML = imgs.map((url, index) => `
                        <button
                            type="button"
                            class="product-thumb-btn ${index === 0 ? 'active' : ''}"
                            data-image="${url}"
                            aria-label="Visualizar imagem ${index + 1}">
                            <img src="${url}" alt="Miniatura ${index + 1}" loading="lazy">
                        </button>
                    `).join('');

                    thumbsEl.querySelectorAll('.product-thumb-btn').forEach((btn) => {
                        btn.addEventListener('click', function () {
                            thumbsEl.querySelectorAll('.product-thumb-btn').forEach((b) => b.classList.remove('active'));
                            this.classList.add('active');
                            mainImgEl.src = this.dataset.image;
                        });
                    });
                }

                function updateVariantDetails(variante) {
                    if (!variante) return;
                    varianteSelecionada = variante;
                    skuEl.textContent = variante.sku || '-';
                    vendidosEl.textContent = formatarVendidos(variante.vendidos);
                    precoEl.textContent = 'R$ ' + (variante.preco_formatado || produtoAtual.preco_base_formatado || '0,00');
                }

                function renderSizes(variantesDaCor) {
                    if (!Array.isArray(variantesDaCor) || variantesDaCor.length === 0) {
                        listaTamanhosEl.innerHTML = '<span class="small text-body-secondary">Nenhum tamanho disponível.</span>';
                        return;
                    }

                    listaTamanhosEl.innerHTML = variantesDaCor.map((variante) => {
                        if (!variante.tamanho) return '';
                        const disponivel = Boolean(variante.tamanho.disponivel);
                        return `
                            <button
                                type="button"
                                class="size-option-btn"
                                data-size-id="${variante.tamanho.id}"
                                data-size-name="${variante.tamanho.nome}"
                                data-variante-id="${variante.id}"
                                ${disponivel ? '' : 'disabled'}>
                                ${variante.tamanho.nome}
                            </button>
                        `;
                    }).join('');

                    listaTamanhosEl.querySelectorAll('.size-option-btn').forEach((btn) => {
                        btn.addEventListener('click', function () {
                            if (this.disabled) return;
                            listaTamanhosEl.querySelectorAll('.size-option-btn').forEach((b) => b.classList.remove('active'));
                            this.classList.add('active');

                            tamanhoSelecionadoId = Number(this.dataset.sizeId);
                            tamanhoLabelEl.textContent = this.dataset.sizeName;

                            const varianteId = Number(this.dataset.varianteId);
                            const found = (produtoAtual.variantes || []).find((v) => Number(v.id) === varianteId);
                            if (found) {
                                updateVariantDetails(found);
                            }

                            updateAddToCartState();
                        });
                    });
                }

                function selectColor(colorId, colorName) {
                    corSelecionadaId = colorId;
                    tamanhoSelecionadoId = null;
                    tamanhoLabelEl.textContent = 'Escolha';
                    corLabelEl.textContent = colorName || 'Única';

                    const variantes = produtoAtual.variantes || [];
                    const variantesDaCor = variantes.filter((v) => v.cor && Number(v.cor.id) === Number(colorId));
                    const referencia = variantesDaCor[0] || variantes[0];

                    const imagensDaCor = Array.from(new Set(
                        variantesDaCor.flatMap((v) => v.imagens || [])
                    ));

                    renderGallery(imagensDaCor.length ? imagensDaCor : (referencia?.imagens || []), produtoAtual.nome);
                    updateVariantDetails(referencia);
                    renderSizes(variantesDaCor.length ? variantesDaCor : variantes);
                    updateAddToCartState();
                }

                function renderColors(variantes) {
                    const coresMap = new Map();
                    variantes.forEach((v) => {
                        if (v.cor && !coresMap.has(v.cor.id)) {
                            coresMap.set(v.cor.id, v.cor);
                        }
                    });
                    const cores = Array.from(coresMap.values());

                    if (variantes.length <= 1 || cores.length === 0) {
                        if (cores.length === 1) {
                            corLabelEl.textContent = cores[0].nome;
                            listaCoresEl.innerHTML = `
                                <button type="button" class="color-option-btn active" disabled>
                                    <span class="color-swatch-dot" style="background-color: ${cores[0].codigo_hex || '#ccc'};"></span>
                                    <span>${cores[0].nome}</span>
                                </button>
                            `;
                            blocoCoresEl.classList.remove('d-none');
                        } else {
                            blocoCoresEl.classList.add('d-none');
                        }
                        return;
                    }

                    blocoCoresEl.classList.remove('d-none');
                    corLabelEl.textContent = 'Escolha';
                    listaCoresEl.innerHTML = cores.map((cor) => `
                        <button
                            type="button"
                            class="color-option-btn"
                            data-color-id="${cor.id}"
                            data-color-name="${cor.nome}"
                            aria-pressed="false">
                            <span class="color-swatch-dot" style="background-color: ${cor.codigo_hex || '#ccc'};"></span>
                            <span>${cor.nome}</span>
                        </button>
                    `).join('');

                    listaCoresEl.querySelectorAll('.color-option-btn').forEach((btn) => {
                        btn.addEventListener('click', function () {
                            listaCoresEl.querySelectorAll('.color-option-btn').forEach((b) => {
                                b.classList.remove('active');
                                b.setAttribute('aria-pressed', 'false');
                            });
                            this.classList.add('active');
                            this.setAttribute('aria-pressed', 'true');
                            selectColor(Number(this.dataset.colorId), this.dataset.colorName);
                        });
                    });
                }

                function openProductModal(produtoId) {
                    const produto = produtosModalData[produtoId];
                    if (!produto) return;

                    produtoAtual = produto;
                    corSelecionadaId = null;
                    tamanhoSelecionadoId = null;
                    varianteSelecionada = null;

                    cartFeedbackEl.classList.add('d-none');
                    cartFeedbackEl.textContent = '';

                    nomeEl.textContent = produto.nome;
                    rateEl.textContent = produto.rate || '4.9';
                    totalAvaliacoesEl.textContent = `(${produto.total_avaliacoes || 0} avaliações)`;
                    tamanhoLabelEl.textContent = 'Escolha';
                    updateFavoriteButtonState(produto.id);

                    const variantes = produto.variantes || [];
                    const primeiraVariante = variantes[0] || null;

                    if (primeiraVariante) {
                        renderGallery(primeiraVariante.imagens, produto.nome);
                        updateVariantDetails(primeiraVariante);

                        const variantesPrimeiraCor = primeiraVariante.cor
                            ? variantes.filter((variante) => variante.cor && Number(variante.cor.id) === Number(primeiraVariante.cor.id))
                            : variantes;
                        console.log(variantesPrimeiraCor);

                        renderColors(variantes);
                        renderSizes(variantesPrimeiraCor);

                        if (variantes.length === 1 && primeiraVariante.cor) {
                            corSelecionadaId = Number(primeiraVariante.cor.id);
                        }
                    } else {
                        renderGallery([], produto.nome);
                        skuEl.textContent = '-';
                        vendidosEl.textContent = '0 vendidos';
                        precoEl.textContent = 'R$ ' + (produto.preco_base_formatado || '0,00');
                        blocoCoresEl.classList.add('d-none');
                        listaTamanhosEl.innerHTML = '<span class="small text-body-secondary">Nenhuma variante disponível.</span>';
                    }

                    updateAddToCartState();
                    modalInstance.show();
                }

                document.querySelectorAll('.search-cart-btn').forEach((btn) => {
                    btn.addEventListener('click', function () {
                        const produtoId = this.dataset.productId;
                        if (produtoId) {
                            openProductModal(produtoId);
                        }
                    });
                });

                if (favBtn) {
                    favBtn.addEventListener('click', function () {
                        if (!produtoAtual) return;
                        const id = String(produtoAtual.id);
                        if (favoritos.has(id)) {
                            favoritos.delete(id);
                        } else {
                            favoritos.add(id);
                        }
                        updateFavoriteButtonState(id);
                    });
                }

                if (addToCartBtn) {
                    addToCartBtn.addEventListener('click', function () {
                        if (this.disabled || !produtoAtual) return;
                        const corTexto = corLabelEl.textContent !== 'Escolha' ? `Cor: ${corLabelEl.textContent} | ` : '';
                        cartFeedbackEl.textContent = `Produto adicionado ao carrinho (${corTexto}Tamanho: ${tamanhoLabelEl.textContent}).`;
                        cartFeedbackEl.classList.remove('d-none');
                    });
                }
            });
        </script>
    @endpush
@endsection
