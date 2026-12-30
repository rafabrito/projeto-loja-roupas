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

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/detalhe_produto.css') }}">
        <style>
            .home-modal-gallery {
                display: flex;
                flex-direction: column-reverse;
                gap: 0.75rem;
            }
            @media (min-width: 768px) {
                .home-modal-gallery {
                    flex-direction: row;
                    align-items: stretch;
                }
                .home-modal-thumbs-col {
                    position: relative;
                    flex: 0 0 72px;
                    width: 72px;
                }
                .home-modal-thumbs-col .product-thumbs {
                    position: absolute;
                    inset: 0;
                    max-height: 100%;
                    overflow-y: auto;
                    overflow-x: hidden;
                    padding-right: 2px;
                }
                .home-modal-main-col {
                    flex: 1 1 0%;
                    min-width: 0;
                }
            }
            .home-modal-main-img-box {
                position: relative;
                background-color: #f8f9fa;
                border: 1px solid #e9ecef;
                border-radius: 0.5rem;
                overflow: hidden;
                aspect-ratio: 4 / 5;
                max-height: 460px;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .home-modal-main-img-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                display: block;
            }
            .home-modal-fav-btn {
                flex-shrink: 0;
            }
            .home-modal-fav-btn.active {
                background-color: #dc3545;
                border-color: #dc3545;
                color: #ffffff;
            }
        </style>
    @endpush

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
                                            <p><small>{{ $categoria->nome }}</small></p>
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
                            <button type="button" class="btn btn-dark home-cart-btn" data-product-id="{{ $produto->id }}" aria-label="Adicionar {{ $produto->nome }} ao carrinho">
                                <i class="fa fa-cart-plus" aria-hidden="true"></i>
                            </button>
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
            <a href="{{ url('/busca') }}" class="btn btn-dark w-25 px-5">
                Ver mais <i class="fa-solid fa-chevron-down ms-1" aria-hidden="true"></i>
            </a>
        </div>
    </section>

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

                document.querySelectorAll('.home-cart-btn').forEach((btn) => {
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