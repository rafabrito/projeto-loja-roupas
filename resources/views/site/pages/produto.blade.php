@extends('site.layouts.default')

@section('title', "$produto->nome | FS Modas")
@section('description', 'Confira detalhes, medidas, avaliações e parcelamento sem juros na FS Modas. Entrega para todo o Brasil.')

@section('content')
    @php
        $homeUrl = url('/');
        $produtoUrl = url()->current();
        $locale = str_replace('_', '-', app()->getLocale());

        /*$nomeProduto = $produto->nome ?? 'Camisa Feminina Estampa Corações 100% Algodão Confort';
        $marcaProduto = $produto->marca->nome ?? 'FS Modas Essentials';
        $descricaoProduto = $produto->descricao ?? 'Peça confeccionada em 100% algodão macio e respirável, com caimento leve e acabamento reforçado. Ideal para composições casuais ou de trabalho com máximo conforto durante todo o dia.';*/
        $precoBase = isset($produto->preco_base) ? (float) $produto->preco_base : 129.90;
        /*$precoAntigo = $precoBase * 1.25;
        $descontoPercentual = 20;
        $precoPix = $precoBase * 0.95;
        $valorParcela = $precoBase / 6;*/

        /*$imagensGaleria = [];
        if (isset($produto) && $produto->imagemProduto && $produto->imagemProduto->isNotEmpty()) {
            foreach ($produto->imagemProduto as $img) {
                $imagensGaleria[] = asset('storage/' . ($img->url ?? $img->url_imagem));
            }
        }
        if (empty($imagensGaleria)) {
            $imagensGaleria = [
                asset('storage/produtos/produto1.jpg'),
                asset('storage/produtos/produto2.jpg'),
                asset('storage/produtos/produto3.jpg'),
                asset('storage/produtos/produto4.jpg'),
                asset('storage/produtos/produto5.jpg'),
            ];
        }*/

        /*$coresDisponiveis = [
            ['nome' => 'Branco Off-White', 'hex' => '#f8f9fa'],
            ['nome' => 'Azul Serenity', 'hex' => '#6f92b8'],
            ['nome' => 'Preto Clássico', 'hex' => '#1f1f1f'],
            ['nome' => 'Bege Areia', 'hex' => '#d6cfc2'],
        ];*/

        /*$tamanhosDisponiveis = [
            ['label' => 'PP', 'disponivel' => true],
            ['label' => 'P', 'disponivel' => true],
            ['label' => 'M', 'disponivel' => true],
            ['label' => 'G', 'disponivel' => true],
            ['label' => 'GG', 'disponivel' => false],
        ];*/

        $produtosRelacionados = [
            [
                'titulo' => 'Camisa Social Linho Misto Manga Longa',
                'preco' => '159,90',
                'preco_antigo' => '199,90',
                'desconto' => '-20%',
                'imagem' => asset('storage/produtos/camiseta_alfaiataria.jpeg'),
                'url' => url('/produtos/camisa-social-linho-misto'),
            ],
            [
                'titulo' => 'Blusa Tricô Modal Gola Redonda Casual',
                'preco' => '119,90',
                'preco_antigo' => '149,90',
                'desconto' => '-20%',
                'imagem' => asset('storage/produtos/blusa_trico_creme.jpeg'),
                'url' => url('/produtos/blusa-trico-modal'),
            ],
            [
                'titulo' => 'Calça Alfaiataria Reta Cintura Alta',
                'preco' => '189,90',
                'preco_antigo' => '239,90',
                'desconto' => '-21%',
                'imagem' => asset('storage/produtos/calca_alfaiataria_preta.jpeg'),
                'url' => url('/produtos/calca-alfaiataria-reta'),
            ],
            [
                'titulo' => 'Camiseta Básica 100% Algodão Premium',
                'preco' => '79,90',
                'preco_antigo' => null,
                'desconto' => null,
                'imagem' => asset('storage/produtos/camiseta_basica.jpeg'),
                'url' => url('/produtos/camiseta-basica-algodao'),
            ],
            [
                'titulo' => 'Jaqueta Cropped Sarja Lavagem Clara',
                'preco' => '219,90',
                'preco_antigo' => '269,90',
                'desconto' => '-19%',
                'imagem' => asset('storage/produtos/calca_jeans_masculino_modelo.jpeg'),
                'url' => url('/produtos/jaqueta-cropped-sarja'),
            ],
        ];

        $productSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $produtoUrl . '#breadcrumb',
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
                            'name' => 'Roupas Femininas',
                            'item' => url('/busca?q=feminino'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $produto->nome,
                            'item' => $produtoUrl,
                        ],
                    ],
                ],
                [
                    '@type' => 'Product',
                    'name' => $produto->nome,
                    'image' => $imagensProduto,
                    'description' => $produto->descricao,
                    'brand' => [
                        '@type' => 'Brand',
                        'name' => $produto->marca->nome,
                    ],
                    'aggregateRating' => [
                        '@type' => 'AggregateRating',
                        'ratingValue' => '4.9',
                        'reviewCount' => 318,
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'url' => $produtoUrl,
                        'priceCurrency' => 'BRL',
                        'price' => number_format($precoBase, 2, '.', ''),
                        'availability' => 'https://schema.org/InStock',
                        'seller' => [
                            '@type' => 'ClothingStore',
                            'name' => 'FS Modas',
                        ],
                    ],
                ],
            ],
        ];
    @endphp

    <!-- <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $produto->nome }} | FS Modas">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($produto->descricao, 150) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $imagensProduto[0] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $produto->nome }} | FS Modas">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($produto->descricao, 150) }}">
    <meta name="twitter:image" content="{{ $imagensProduto[0] }}"> -->

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/detalhe_produto.css') }}">
    @endpush

    @push('schema')
        <x-json-ld :schema="$productSchema" />
    @endpush

    <div class="py-3 py-md-4">
        <div class="container-xl">
            {{-- Breadcrumb de navegação --}}
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb link-breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Início</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/busca?q=feminino') }}">Moda Feminina</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/busca?q=camisas') }}">Camisas &amp; Blusas</a></li>
                    <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $produto->nome }}</li>
                </ol>
            </nav>
    
            {{-- Card principal do produto (Galeria + Informações + Box de Compra) --}}
            <section class="bg-white border rounded-3 p-3 p-lg-4 shadow-sm mb-4" aria-label="Detalhes do produto">
                <div class="row g-4">
                    {{-- Coluna 1: Galeria de Imagens (estilo Shein + Mercado Livre) --}}
                    <div class="col-12 col-lg-5">
                        <div class="product-gallery-wrapper">
                            <div class="row g-2 flex-column-reverse flex-md-row">
                                <div class="col-12 col-md-2">
                                    <div class="product-thumbs" id="listaMiniaturasProduto" role="list" aria-label="Miniaturas do produto">
                                        @foreach($imagensProduto as $index => $url_imagem)
                                            <button
                                                type="button"
                                                class="product-thumb-btn {{ $index === 0 ? 'active' : '' }}"
                                                data-image="{{ $url_imagem }}"
                                                aria-label="Visualizar imagem {{ $index + 1 }} de {{ $produto->nome }}">
                                                <img src="{{ $url_imagem }}" alt="Miniatura {{ $index + 1 }} - {{ $produto->nome }}" loading="lazy">
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
    
                                <div class="col-12 col-md-10">
                                    <div class="product-main-image-box">
                                        <span class="badge bg-dark product-gallery-badge">Mais vendido</span>
    
                                        <div class="product-gallery-actions">
                                            <button type="button" class="product-circle-btn" id="btnFavoritarProduto" aria-label="Adicionar aos favoritos" title="Favoritar">
                                                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="product-circle-btn" id="btnCompartilharProduto" aria-label="Compartilhar produto" title="Compartilhar">
                                                <i class="fa-solid fa-share-nodes" aria-hidden="true"></i>
                                            </button>
                                        </div>
    
                                        <img
                                            src="{{ $imagensProduto[0] }}"
                                            alt="{{ $produto->nome }}"
                                            id="imagemPrincipalProduto"
                                            class="product-main-image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    {{-- Coluna 2: Informações centrais, preço e variações --}}
                    <div class="col-12 col-md-7 col-lg-4">
                        <div class="product-condition-meta mb-1">
                            Novo &nbsp;|&nbsp; +1.200 vendidos &nbsp;|&nbsp; Marca: <strong class="text-dark">{{ $produto->marca->nome }}</strong>
                            @if(isset($variantes) && $variantes->isNotEmpty())
                                &nbsp;|&nbsp; SKU: <strong id="skuVarianteLabel" class="text-dark">{{ $variantes->first()->sku }}</strong>
                            @endif
                        </div>
    
                        <h1 class="product-title mb-2">{{ $produto->nome }}</h1>
    
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="fw-semibold small">4.9</span>
                            <div class="product-rating-stars" aria-label="Avaliação 4.9 de 5 estrelas">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <i class="fa-solid fa-star-half-stroke" aria-hidden="true"></i>
                            </div>
                            <a href="#secao-avaliacoes" class="small text-decoration-none text-body-secondary">(318 avaliações)</a>
                        </div>
    
                        {{-- Bloco de preço --}}
                        <div class="border-top border-bottom py-3 mb-3">
                            @php
                                $precoAntigo = $produto->preco_base * 1.25;
                                $descontoPercentual = 20;
                                $precoPix = $produto->preco_base * 0.95;
                                $valorParcela = $produto->preco_base / 6;
                            @endphp
                            <div class="product-price-old" id="precoAntigoProduto">R$ {{ number_format($precoAntigo, 2, ',', '.') }}</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="product-price-current" id="precoAtualProduto">R$ {{ number_format($produto->preco_base, 2, ',', '.') }}</span>
                                <span class="product-discount-badge">{{ $descontoPercentual }}% OFF</span>
                            </div>
                            <div class="small text-body-secondary mt-1">
                                em até <strong class="text-dark" id="precoParcelaProduto">6x de R$ {{ number_format($valorParcela, 2, ',', '.') }} sem juros</strong>
                            </div>
                            <div class="product-pix-price mt-1" id="precoPixProduto">
                                <i class="fa-brands fa-pix me-1" aria-hidden="true"></i>
                                R$ {{ number_format($precoPix, 2, ',', '.') }} no Pix (5% de desconto)
                            </div>
                        </div>
    
                        {{-- Seletor de Cor --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold">Cor: <span id="corSelecionadaLabel" class="fw-normal text-body-secondary">{{ $coresDisponiveis[0]->nome }}</span></span>
                            </div>
                            <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-label="Selecione a cor">
                                @foreach($coresDisponiveis as $index => $cor)
                                    <button
                                        type="button"
                                        class="color-option-btn {{ $index === 0 ? 'active' : '' }}"
                                        data-color-id="{{ $cor->id }}"
                                        data-color-name="{{ $cor->nome }}"
                                        aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                        <span class="color-swatch-dot" style="background-color: {{ $cor->codigo_hex }};"></span>
                                        <span>{{ $cor->nome }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
    
                        {{-- Seletor de Tamanho + Guia de Medidas (estilo Shein) --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold">Tamanho: <span id="tamanhoSelecionadoLabel" class="fw-normal text-body-secondary">Escolha</span></span>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-dark fw-medium" data-bs-toggle="modal" data-bs-target="#guiaMedidasModal">
                                    <i class="fa-solid fa-ruler-horizontal me-1" aria-hidden="true"></i>Guia de medidas
                                </button>
                            </div>
                            <div class="d-flex flex-wrap gap-2" id="listaTamanhosProduto" role="radiogroup" aria-label="Selecione o tamanho">
                                @foreach($tamanhosDisponiveis as $tamanho)
                                    <button
                                        type="button"
                                        class="size-option-btn"
                                        data-size="{{ $tamanho->nome }}"
                                        {{ $tamanho->disponivel?->value ? 'active' : 'disabled' }}>
                                        {{ $tamanho->nome }}
                                    </button>
                                @endforeach
                            </div>
                            <div class="small text-body-secondary mt-2">
                                <i class="fa-solid fa-shirt me-1" aria-hidden="true"></i>
                                Caimento: <strong>91% dos clientes dizem que é fiel ao tamanho</strong>
                            </div>
                        </div>
    
                        {{-- Destaques rápidos --}}
                        <div class="bg-light rounded-2 p-3">
                            <h2 class="h6 fw-bold mb-2">O que você precisa saber sobre este produto</h2>
                            <ul class="small text-body-secondary mb-0 ps-3">
                                <li class="mb-1">Tecido 100% algodão macio de alta respirabilidade</li>
                                <li class="mb-1">Costura reforçada e modelagem confortável</li>
                                <li class="mb-1">Não encolhe após a lavagem seguindo as instruções</li>
                                <li>Ideal para looks casuais, trabalho e meia-estação</li>
                            </ul>
                        </div>
                    </div>
    
                    {{-- Coluna 3: Box de Compra (estilo Mercado Livre) --}}
                    <div class="col-12 col-md-5 col-lg-3">
                        <div class="buy-box-card p-3">
                            <div class="mb-3">
                                <div class="shipping-highlight small mb-1">
                                    <i class="fa-solid fa-truck-fast me-1" aria-hidden="true"></i>
                                    Chegará grátis entre 2 e 4 dias úteis
                                </div>
                                <p class="small text-body-secondary mb-2">Comprando nas próximas 3 horas</p>
    
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" id="inputCepFrete" placeholder="Digite seu CEP (ex: 01310-100)" maxlength="9" aria-label="CEP para cálculo de frete">
                                    <button class="btn btn-outline-dark" type="button" id="btnCalcularCep">Calcular</button>
                                </div>
                                <div id="resultadoFreteCep" class="small mt-1 text-success d-none"></div>
                            </div>
    
                            <div class="border-top pt-3 mb-3">
                                <span class="badge bg-success-subtle text-success fw-semibold mb-2">Estoque disponível</span>
                                <div class="d-flex align-items-center justify-content-between">
                                    <label for="inputQuantidade" class="small fw-semibold mb-0">Quantidade:</label>
                                    <div class="qty-selector">
                                        <button type="button" id="btnQtdMenos" aria-label="Diminuir quantidade">-</button>
                                        <input type="number" id="inputQuantidade" value="1" min="1" max="15" readonly aria-label="Quantidade selecionada">
                                        <button type="button" id="btnQtdMais" aria-label="Aumentar quantidade">+</button>
                                    </div>
                                </div>
                                <div class="small text-body-secondary text-end mt-1">(15 unidades disponíveis)</div>
                            </div>
    
                            <div class="d-grid gap-2 mb-3">
                                <a href="{{ url('/checkout') }}" class="btn btn-dark btn-lg fs-6 fw-semibold">
                                    Comprar agora
                                </a>
                                <a href="{{ url('/carrinho/adicionar/' . ($produto->id ?? 1)) }}" class="btn btn-outline-dark fw-semibold">
                                    <i class="fa-solid fa-cart-plus me-1" aria-hidden="true"></i>
                                    Adicionar ao carrinho
                                </a>
                            </div>
    
                            <ul class="list-unstyled small text-body-secondary mb-0 border-top pt-3">
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <i class="fa-solid fa-rotate-left mt-1 text-dark" aria-hidden="true"></i>
                                    <span><strong class="text-dark">Devolução grátis.</strong> Você tem 30 dias a partir da data de recebimento.</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <i class="fa-solid fa-shield-halved mt-1 text-dark" aria-hidden="true"></i>
                                    <span><strong class="text-dark">Compra Garantida.</strong> Receba o produto que está esperando ou devolvemos o dinheiro.</span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <i class="fa-solid fa-store mt-1 text-dark" aria-hidden="true"></i>
                                    <span>Vendido e entregue por <strong class="text-dark">FS Modas Oficial</strong></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
    
            {{-- Seção de Descrição, Especificações e Feedback de Caimento --}}
            <section class="bg-white border rounded-3 p-3 p-lg-4 shadow-sm mb-4" aria-labelledby="titulo-especificacoes">
                <div class="row g-4">
                    <div class="col-12 col-lg-7">
                        <h2 id="titulo-especificacoes" class="h5 fw-bold mb-3">Descrição e Características</h2>
                        <p class="text-body-secondary small lh-lg mb-3">{{ $produto->descricao }}</p>
    
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm spec-table small mb-0">
                                <tbody>
                                    <tr>
                                        <th scope="row">Marca</th>
                                        <td>{{ $produto->marca->nome }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Composição</th>
                                        <td>100% Algodão penteado</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Modelagem</th>
                                        <td>Regular confortável</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Gola / Decote</th>
                                        <td>Colarinho clássico com abotoamento frontal</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Cuidados na lavagem</th>
                                        <td>Lavar à mão ou na máquina em ciclo suave até 30°C; não usar alvejante</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
    
                    <div class="col-12 col-lg-5">
                        <div class="bg-light border rounded-3 p-3 h-100">
                            <h3 class="h6 fw-bold mb-3">Como os clientes avaliam o caimento</h3>
    
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Pequeno</span>
                                    <span class="fw-semibold">4%</span>
                                </div>
                                <div class="fit-meter-bar">
                                    <div class="fit-meter-fill" style="width: 4%;"></div>
                                </div>
                            </div>
    
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold text-dark">Fiel ao tamanho</span>
                                    <span class="fw-bold text-dark">91%</span>
                                </div>
                                <div class="fit-meter-bar">
                                    <div class="fit-meter-fill" style="width: 91%;"></div>
                                </div>
                            </div>
    
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Grande</span>
                                    <span class="fw-semibold">5%</span>
                                </div>
                                <div class="fit-meter-bar">
                                    <div class="fit-meter-fill" style="width: 5%;"></div>
                                </div>
                            </div>
    
                            <p class="small text-body-secondary mb-0">
                                Baseado em 318 opiniões verificadas de clientes que compraram esta peça.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
    
            {{-- Seção de Avaliações e Perguntas (Tabs Bootstrap) --}}
            <section id="secao-avaliacoes" class="bg-white border rounded-3 p-3 p-lg-4 shadow-sm mb-4" aria-label="Avaliações e perguntas">
                <ul class="nav nav-tabs mb-3" id="produtoTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-dark fw-semibold" id="avaliacoes-tab" data-bs-toggle="tab" data-bs-target="#avaliacoes-pane" type="button" role="tab" aria-controls="avaliacoes-pane" aria-selected="true">
                            Avaliações de clientes (318)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark fw-semibold" id="perguntas-tab" data-bs-toggle="tab" data-bs-target="#perguntas-pane" type="button" role="tab" aria-controls="perguntas-pane" aria-selected="false">
                            Perguntas e respostas
                        </button>
                    </li>
                </ul>
    
                <div class="tab-content" id="produtoTabsContent">
                    <div class="tab-pane fade show active" id="avaliacoes-pane" role="tabpanel" aria-labelledby="avaliacoes-tab">
                        <div class="row g-4">
                            <div class="col-12 col-md-4 col-lg-3 border-end-md">
                                <div class="display-5 fw-bold text-dark">4.9</div>
                                <div class="product-rating-stars mb-1">
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                </div>
                                <p class="small text-body-secondary mb-0">Média entre 318 avaliações</p>
                            </div>
    
                            <div class="col-12 col-md-8 col-lg-9">
                                <article class="review-card">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="product-rating-stars">
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        </div>
                                        <span class="small text-body-secondary">10/12/2026</span>
                                    </div>
                                    <p class="small fw-semibold mb-1">Mariana S. &bull; <span class="fw-normal text-body-secondary">Tamanho comprado: M | Cor: Branco Off-White</span></p>
                                    <p class="small text-body-secondary mb-0">Tecido muito macio e fresquinho, realmente 100% algodão. O caimento ficou perfeito e chegou antes do prazo!</p>
                                </article>
    
                                <article class="review-card">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="product-rating-stars">
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        </div>
                                        <span class="small text-body-secondary">06/12/2026</span>
                                    </div>
                                    <p class="small fw-semibold mb-1">Camila R. &bull; <span class="fw-normal text-body-secondary">Tamanho comprado: P | Cor: Azul Serenity</span></p>
                                    <p class="small text-body-secondary mb-0">Ótimo acabamento nas costuras e não fica transparente. Recomendo seguir o guia de medidas.</p>
                                </article>
                            </div>
                        </div>
                    </div>
    
                    <div class="tab-pane fade" id="perguntas-pane" role="tabpanel" aria-labelledby="perguntas-tab">
                        <form class="row g-2 mb-4" onsubmit="event.preventDefault();">
                            <div class="col-12 col-sm-9">
                                <input type="text" class="form-control" placeholder="Escreva sua dúvida sobre tecido, medidas ou entrega..." aria-label="Escreva sua pergunta">
                            </div>
                            <div class="col-12 col-sm-3 d-grid">
                                <button type="submit" class="btn btn-dark">Perguntar</button>
                            </div>
                        </form>
    
                        <div class="small">
                            <div class="mb-3 pb-3 border-bottom">
                                <p class="fw-semibold mb-1">O tecido encolhe após a primeira lavagem?</p>
                                <p class="text-body-secondary mb-0"><i class="fa-solid fa-reply me-1" aria-hidden="true"></i>Olá! A peça passa por pré-lavagem industrial para minimizar qualquer encolhimento. Seguindo as instruções da etiqueta, mantém o tamanho original.</p>
                            </div>
                            <div>
                                <p class="fw-semibold mb-1">Se não servir, posso trocar o tamanho?</p>
                                <p class="text-body-secondary mb-0"><i class="fa-solid fa-reply me-1" aria-hidden="true"></i>Sim! A primeira troca ou devolução é totalmente gratuita em até 30 dias após o recebimento.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
    
            {{-- Produtos relacionados --}}
            <section aria-labelledby="titulo-relacionados">
                <h2 id="titulo-relacionados" class="h5 fw-bold mb-3">Quem viu este produto também gostou</h2>
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
                    @foreach($produtosRelacionados as $relacionado)
                        <div class="col">
                            <article class="search-product-card">
                                <div class="search-card-media">
                                    <a href="{{ $relacionado['url'] }}" class="d-block w-100 h-100">
                                        <img src="{{ $relacionado['imagem'] }}" alt="{{ $relacionado['titulo'] }}" loading="lazy">
                                    </a>
                                    @if(!empty($relacionado['desconto']))
                                        <span class="search-badge-discount">{{ $relacionado['desconto'] }}</span>
                                    @endif
                                </div>
                                <div class="p-2 p-sm-3 d-flex flex-column flex-grow-1">
                                    <h3 class="search-card-title fw-normal mb-2">
                                        <a href="{{ $relacionado['url'] }}" class="text-decoration-none text-dark">{{ $relacionado['titulo'] }}</a>
                                    </h3>
                                    <div class="mt-auto">
                                        @if(!empty($relacionado['preco_antigo']))
                                            <div class="search-price-old">R$ {{ $relacionado['preco_antigo'] }}</div>
                                        @endif
                                        <div class="search-price-current">R$ {{ $relacionado['preco'] }}</div>
                                        <div class="search-shipping-free mt-1">
                                            <i class="fa-solid fa-truck-fast me-1" aria-hidden="true"></i>Frete grátis
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    {{-- Modal Guia de Medidas (estilo Shein) --}}
    <div class="modal fade" id="guiaMedidasModal" tabindex="-1" aria-labelledby="guiaMedidasModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="guiaMedidasModalLabel">Guia de Medidas (cm)</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-body-secondary mb-3">As medidas abaixo correspondem à peça esticada sobre uma superfície plana. Pode haver variação de 1 a 2 cm.</p>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-sm text-center small mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tamanho</th>
                                    <th>Busto (cm)</th>
                                    <th>Cintura (cm)</th>
                                    <th>Comprimento (cm)</th>
                                    <th>Ombro (cm)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>PP</td><td>88 - 92</td><td>70 - 74</td><td>61</td><td>37</td></tr>
                                <tr><td>P</td><td>93 - 97</td><td>75 - 79</td><td>63</td><td>38</td></tr>
                                <tr><td>M</td><td>98 - 103</td><td>80 - 85</td><td>65</td><td>40</td></tr>
                                <tr><td>G</td><td>104 - 110</td><td>86 - 92</td><td>67</td><td>42</td></tr>
                                <tr><td>GG</td><td>111 - 118</td><td>93 - 100</td><td>69</td><td>44</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mainImg = document.getElementById('imagemPrincipalProduto');
                const thumbsContainer = document.getElementById('listaMiniaturasProduto');
                const colorButtons = document.querySelectorAll('.color-option-btn');
                const colorLabel = document.getElementById('corSelecionadaLabel');
                const sizesContainer = document.getElementById('listaTamanhosProduto');
                const sizeLabel = document.getElementById('tamanhoSelecionadoLabel');
                const skuLabel = document.getElementById('skuVarianteLabel');
                const oldPriceEl = document.getElementById('precoAntigoProduto');
                const currentPriceEl = document.getElementById('precoAtualProduto');
                const installmentPriceEl = document.getElementById('precoParcelaProduto');
                const pixPriceEl = document.getElementById('precoPixProduto');
                const variantesUrl = @json(route('produto.variantes', $produto->id));
                const qtyInput = document.getElementById('inputQuantidade');
                const btnMinus = document.getElementById('btnQtdMenos');
                const btnPlus = document.getElementById('btnQtdMais');
                const btnFav = document.getElementById('btnFavoritarProduto');
                const btnCep = document.getElementById('btnCalcularCep');
                const inputCep = document.getElementById('inputCepFrete');
                const cepResult = document.getElementById('resultadoFreteCep');

                function bindThumbEvents() {
                    const thumbButtons = document.querySelectorAll('.product-thumb-btn');
                    thumbButtons.forEach((btn) => {
                        btn.addEventListener('click', function () {
                            thumbButtons.forEach((item) => item.classList.remove('active'));
                            this.classList.add('active');
                            if (mainImg && this.dataset.image) {
                                mainImg.src = this.dataset.image;
                            }
                        });
                    });
                }

                function atualizarDadosVariante(variante) {
                    if (!variante) return;

                    if (skuLabel) {
                        skuLabel.textContent = variante.sku || '-';
                    }
                    if (oldPriceEl && variante.preco_antigo_formatado) {
                        oldPriceEl.textContent = 'R$ ' + variante.preco_antigo_formatado;
                    }
                    if (currentPriceEl && variante.preco_formatado) {
                        currentPriceEl.textContent = 'R$ ' + variante.preco_formatado;
                    }
                    if (installmentPriceEl && variante.parcela_formatada) {
                        installmentPriceEl.textContent = '6x de R$ ' + variante.parcela_formatada + ' sem juros';
                    }
                    if (pixPriceEl && variante.preco_pix_formatado) {
                        pixPriceEl.innerHTML = '<i class="fa-brands fa-pix me-1" aria-hidden="true"></i>R$ ' + variante.preco_pix_formatado + ' no Pix (5% de desconto)';
                    }
                }

                function bindSizeEvents(variantesMap = {}) {
                    const sizeButtons = document.querySelectorAll('.size-option-btn');
                    sizeButtons.forEach((btn) => {
                        btn.addEventListener('click', function () {
                            if (this.disabled) return;
                            sizeButtons.forEach((item) => item.classList.remove('active'));
                            this.classList.add('active');
                            if (sizeLabel) {
                                sizeLabel.textContent = this.dataset.size;
                            }
                            const varianteId = this.dataset.varianteId;
                            if (varianteId && variantesMap[varianteId]) {
                                atualizarDadosVariante(variantesMap[varianteId]);
                            }
                        });
                    });
                }

                function renderizarGaleria(imagens, nomeCor) {
                    if (!thumbsContainer || !Array.isArray(imagens) || imagens.length === 0) return;

                    if (mainImg) {
                        mainImg.src = imagens[0];
                        mainImg.alt = @json($produto->nome) + (nomeCor ? ' - ' + nomeCor : '');
                    }

                    thumbsContainer.innerHTML = imagens.map((url, index) => `
                        <button
                            type="button"
                            class="product-thumb-btn ${index === 0 ? 'active' : ''}"
                            data-image="${url}"
                            aria-label="Visualizar imagem ${index + 1}">
                            <img src="${url}" alt="Miniatura ${index + 1}" loading="lazy">
                        </button>
                    `).join('');

                    bindThumbEvents();
                }

                function renderizarTamanhos(variantes) {
                    if (!sizesContainer || !Array.isArray(variantes)) return;

                    const variantesMap = {};
                    let primeiroTamanhoAtivo = null;

                    sizesContainer.innerHTML = variantes.map((variante) => {
                        if (!variante.tamanho) return '';
                        variantesMap[variante.id] = variante;
                        const disponivel = Boolean(variante.tamanho.disponivel);
                        const isFirstActive = disponivel && !primeiroTamanhoAtivo;
                        if (isFirstActive) {
                            primeiroTamanhoAtivo = variante;
                        }

                        return `
                            <button
                                type="button"
                                class="size-option-btn ${isFirstActive ? 'active' : ''}"
                                data-size="${variante.tamanho.nome}"
                                data-variante-id="${variante.id}"
                                ${disponivel ? '' : 'disabled'}>
                                ${variante.tamanho.nome}
                            </button>
                        `;
                    }).join('');

                    if (sizeLabel) {
                        sizeLabel.textContent = primeiroTamanhoAtivo?.tamanho?.nome || 'Escolha';
                    }

                    atualizarDadosVariante(primeiroTamanhoAtivo || variantes[0]);
                    bindSizeEvents(variantesMap);
                }

                async function carregarVariantesPorCor(corId, nomeCor) {
                    try {
                        const response = await fetch(`${variantesUrl}?cor_id=${encodeURIComponent(corId)}`, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        if (!response.ok) {
                            throw new Error('Erro ao carregar variantes do produto.');
                        }

                        const data = await response.json();
                        renderizarGaleria(data.imagens, nomeCor);
                        renderizarTamanhos(data.variantes);
                    } catch (error) {
                        console.error('Falha na requisição AJAX da variante:', error);
                    }
                }

                bindThumbEvents();
                bindSizeEvents();

                colorButtons.forEach((btn) => {
                    btn.addEventListener('click', function () {
                        colorButtons.forEach((item) => {
                            item.classList.remove('active');
                            item.setAttribute('aria-pressed', 'false');
                        });
                        this.classList.add('active');
                        this.setAttribute('aria-pressed', 'true');
                        if (colorLabel) {
                            colorLabel.textContent = this.dataset.colorName;
                        }
                        if (this.dataset.colorId) {
                            carregarVariantesPorCor(this.dataset.colorId, this.dataset.colorName);
                        }
                    });
                });

                if (btnMinus && btnPlus && qtyInput) {
                    btnMinus.addEventListener('click', function () {
                        const val = parseInt(qtyInput.value, 10) || 1;
                        if (val > 1) qtyInput.value = val - 1;
                    });
                    btnPlus.addEventListener('click', function () {
                        const val = parseInt(qtyInput.value, 10) || 1;
                        const max = parseInt(qtyInput.max, 10) || 15;
                        if (val < max) qtyInput.value = val + 1;
                    });
                }

                if (btnFav) {
                    btnFav.addEventListener('click', function () {
                        this.classList.toggle('active');
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.classList.toggle('fa-regular');
                            icon.classList.toggle('fa-solid');
                        }
                    });
                }

                if (btnCep && inputCep && cepResult) {
                    btnCep.addEventListener('click', function () {
                        const cep = inputCep.value.replace(/\D/g, '');
                        cepResult.classList.remove('d-none', 'text-danger', 'text-success');
                        if (cep.length !== 8) {
                            cepResult.textContent = 'Informe um CEP válido com 8 dígitos.';
                            cepResult.classList.add('text-danger');
                            return;
                        }
                        cepResult.textContent = 'Frete grátis para o CEP ' + cep.slice(0, 5) + '-' + cep.slice(5) + ' (entrega em 3 dias úteis).';
                        cepResult.classList.add('text-success');
                    });
                }
            });
        </script>
    @endpush
@endsection