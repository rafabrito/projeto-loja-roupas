@extends('site.layouts.default')

@section('title', 'FS Modas | Roupas Masculinas, Femininas e Moda Online')
@section('description', 'Confira roupas femininas, masculinas e lançamentos na FS Modas. Parcelamento, Pix e entrega para todo o Brasil.')

@section('content')
    @php
        $homeUrl = url('/');
        $locale = str_replace('_', '-', app()->getLocale());
        $homeItems = [];

        foreach ($produtos as $index => $produto) {
            $imagemProduto = $produto->primeiraVariante?->imagemProduto?->first()?->url_imagem
                ? asset('storage/' . $produto->primeiraVariante->imagemProduto->first()->url_imagem)
                : asset('image/banner1.png');

            $productNode = [
                '@type' => 'Product',
                'name' => $produto->nome ?? $produto->nome_produto ?? 'Produto FS Modas',
                'image' => $imagemProduto,
                'url' => route('produto.show', ['id' => $produto->id]),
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

        $homeSchema = [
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

    @push('schema')
        <x-json-ld :schema="$homeSchema" />
    @endpush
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
                                    <a href="{{ url('/busca?q=' . urlencode($categoria->nome_categoria)) }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('storage/' . $categoria->imagem_categoria) }}" alt="Categoria {{ $categoria->nome_categoria }}" width="70" height="70" loading="lazy">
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
                            <a href="{{ url('/colecoes') }}" class="small text-decoration-none">Ver mais <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
                        </div>
                        <div class="row g-3">
                            @foreach($tipoColecao->colecoes as $colecao)
                                @foreach($colecao->produtos as $produto)
                                    <article class="col-6">
                                        @php
                                            $imagem = $produto->imagemProduto->first();
                                        @endphp
                                        <a href="{{ route('produto.show', ['id' => $produto->id]) }}" class="text-decoration-none text-dark d-block">
                                            <img src="{{ $imagem ? asset('storage/' . $imagem->url_imagem) : asset('image/banner1.png') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="{{ $produto->nome }}">
                                            <h3 class="h6 fw-semibold mt-2 mb-1 text-truncate">{{ $produto->nome }}</h3>
                                            <p class="fw-bold fs-5 mb-1">R$ {{ number_format($produto->preco_base, 2, ',', '.') }}</p>
                                            <p class="small text-body-secondary mb-0">{{ $colecao->descricao }}</p>
                                        </a>
                                    </article>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="container-fluid px-3 px-lg-4 mt-4" aria-labelledby="titulo-produtos">
        <h2 id="titulo-produtos" class="h4 fw-bold text-center mb-3">Produtos em Destaque</h2>
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3 m-auto" id="clothes">
            @foreach($produtos as $produto)
                @php
                    $thumbUrl = $produto->primeiraVariante?->imagemProduto?->first()?->url_imagem
                        ? asset('storage/' . $produto->primeiraVariante->imagemProduto->first()->url_imagem)
                        : asset('image/banner1.png');
                @endphp
                <div class="col d-flex align-items-center flex-column p-1">
                    <article class="card">
                        <div class="home-card-media">
                            <a href="{{ route('produto.show', ['id' => $produto->id]) }}">
                                <img src="{{ $thumbUrl }}" class="card-img-top" width="216" height="250" loading="lazy" alt="{{ $produto->nome }}">
                            </a>
                            <a href="{{ url('/carrinho/adicionar/' . $produto->id) }}" class="btn btn-dark home-cart-btn" aria-label="Adicionar {{ $produto->nome }} ao carrinho">
                                <i class="fa fa-cart-plus" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                <a href="{{ route('produto.show', ['id' => $produto->id]) }}" class="text-decoration-none text-dark">{{ $produto->nome }}</a>
                            </h3>
                            <p class="card-text fw-bold fs-5">R$ {{ number_format($produto->preco_base, 2, ',', '.') }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center my-4">
            <a href="{{ url('/busca') }}" class="btn btn-dark px-4">
                Ver mais <i class="fa-solid fa-chevron-down ms-1" aria-hidden="true"></i>
            </a>
        </div>
    </section>
@endsection