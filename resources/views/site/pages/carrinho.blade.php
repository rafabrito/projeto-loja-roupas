@extends('site.layouts.default')

@section('title', 'Carrinho de Compras | FS Modas')
@section('description', 'Revise os produtos no seu carrinho de compras na FS Modas, calcule o frete e finalize seu pedido com segurança.')

@section('content')
    @php
        $rawItens = $itensCarrinho ?? $carrinho ?? session('carrinho', []);
        $itens = collect($rawItens)->map(function ($item, $key) {
            $isArray = is_array($item);
            $get = fn (string $field, $default = null) => $isArray
                ? ($item[$field] ?? $default)
                : ($item->{$field} ?? $default);

            $produtoObj = $get('produto');
            $id = $get('id', is_string($key) || is_int($key) ? $key : uniqid('item_'));
            $produtoId = $get('produto_id', $produtoObj->id ?? $id);
            $nome = $get('nome', $get('nome_produto', $produtoObj->nome ?? $produtoObj->nome_produto ?? 'Produto FS Modas'));
            $cor = $get('cor', $get('color'));
            $tamanho = $get('tamanho', $get('size'));
            $quantidade = max(1, (int) $get('quantidade', $get('qtd', 1)));
            $estoque = max(1, (int) $get('estoque', $get('estoque_disponivel', 50)));
            $preco = (float) $get('preco', $get('preco_unitario', $produtoObj->preco_base ?? 0));
            $precoOriginal = (float) $get('preco_original', $get('preco_antigo', $preco));
            if ($precoOriginal < $preco) {
                $precoOriginal = $preco;
            }
            $frete = (float) $get('frete', 0);
            $vendedor = $get('vendedor', $get('marca', 'FS Modas'));

            $imagemRaw = $get('imagem', $get('url_imagem'));
            if (!$imagemRaw && $produtoObj && isset($produtoObj->primeiraVariante)) {
                $imagemRaw = $produtoObj->primeiraVariante?->imagemProduto?->first()?->url_imagem;
            }
            if ($imagemRaw) {
                $imagemUrl = str_starts_with($imagemRaw, 'http') || str_starts_with($imagemRaw, '/')
                    ? $imagemRaw
                    : asset('storage/' . ltrim($imagemRaw, '/'));
            } else {
                $imagemUrl = asset('image/banner1.png');
            }

            $descontoPercentual = $precoOriginal > $preco && $precoOriginal > 0
                ? (int) round((($precoOriginal - $preco) / $precoOriginal) * 100)
                : 0;

            return (object) [
                'id' => $id,
                'produto_id' => $produtoId,
                'nome' => $nome,
                'cor' => $cor,
                'tamanho' => $tamanho,
                'quantidade' => min($quantidade, $estoque),
                'estoque' => $estoque,
                'preco' => $preco,
                'preco_original' => $precoOriginal,
                'desconto_percentual' => $descontoPercentual,
                'frete' => $frete,
                'vendedor' => $vendedor,
                'imagem_url' => $imagemUrl,
            ];
        })->values();

        $recomendados = collect($produtosRecomendados ?? $produtos ?? []);

        $formatBrlParts = function (float $valor): array {
            $formatted = number_format(max(0, $valor), 2, ',', '.');
            $parts = explode(',', $formatted);
            return [
                'inteiro' => $parts[0] ?? '0',
                'centavos' => $parts[1] ?? '00',
            ];
        };

        $totalQtdInicial = $itens->sum('quantidade');
        $subtotalBrutoInicial = $itens->sum(fn ($i) => $i->preco_original * $i->quantidade);
        $subtotalLiquidoInicial = $itens->sum(fn ($i) => $i->preco * $i->quantidade);
        $descontoTotalInicial = max(0, $subtotalBrutoInicial - $subtotalLiquidoInicial);
        $freteTotalInicial = $itens->sum('frete');
        $totalFinalInicial = $subtotalLiquidoInicial + $freteTotalInicial;
    @endphp

    <div class="py-3 py-md-4">
        <div class="container-xl px-3 px-lg-4">
                {{-- Breadcrumb de navegação --}}
                <nav aria-label="Breadcrumb" class="mb-3">
                    <ol class="breadcrumb link-breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Início</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/carrinho') }}">Carrinho</a></li>
                    </ol>
                </nav>
            
                @if ($itens->isEmpty())
                    {{-- Estado: Carrinho vazio (referência tela_carrinho0) --}}
                    <div class="row g-4 align-items-start">
                        <div class="col-12 col-lg-8">
                            <section class="cart-card p-4 p-md-5" aria-labelledby="empty-cart-title">
                                <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3 gap-md-4">
                                        <div class="cart-empty-icon" aria-hidden="true">
                                            <i class="fa-solid fa-cart-shopping"></i>
                                        </div>
                                        <div>
                                            <h1 id="empty-cart-title" class="h5 fw-semibold text-dark mb-1">Seu carrinho está vazio</h1>
                                            <p class="text-body-secondary small mb-0">
                                                Adicione produtos ao carrinho para aproveitar nossas ofertas e condições de entrega.
                                            </p>
                                        </div>
                                    </div>
                                    <a href="{{ url('/') }}" class="text-decoration-none fw-medium text-primary text-nowrap">
                                        Conferir produtos
                                    </a>
                                </div>
                            </section>
                        </div>
                    
                        <div class="col-12 col-lg-4">
                            <aside class="cart-card cart-summary-card--empty cart-summary-sticky" aria-label="Resumo da compra">
                                <div class="px-4 py-3 border-bottom">
                                    <h2 class="h6 fw-semibold mb-0 text-body-tertiary">Resumo da compra</h2>
                                </div>
                                <div class="p-4">
                                    <p class="small mb-0 text-body-tertiary">
                                        Aqui você encontrará os valores da sua compra assim que adicionar produtos.
                                    </p>
                                </div>
                            </aside>
                        </div>
                    </div>
                @else
                    {{-- Estado: Carrinho com produtos (referências tela_carrinho1 e tela_carrinho2) --}}
                    <div class="row g-4 align-items-start">
                        {{-- Coluna Esquerda: Produtos adicionados ao carrinho --}}
                        <div class="col-12 col-lg-8">
                            {{-- Barra superior de seleção --}}
                            <div class="cart-card px-3 px-md-4 py-3 mb-3 d-flex align-items-center justify-content-between gap-2">
                                <div class="form-check d-flex align-items-center gap-2 mb-0">
                                    <input class="form-check-input mt-0" type="checkbox" id="selectAllCartItems" checked>
                                    <label class="form-check-label fw-medium text-dark" for="selectAllCartItems">
                                        Todos os produtos
                                    </label>
                                </div>
                                <button type="button"
                                        id="shareCartBtn"
                                        class="btn btn-link btn-sm text-decoration-none fw-medium p-0">
                                    <i class="fa-solid fa-share-nodes me-1" aria-hidden="true"></i>
                                    <span>Compartilhar carrinho</span>
                                </button>
                            </div>
    
                            {{-- Lista de produtos --}}
                            <div id="cartItemsList">
                                @foreach ($itens as $item)
                                    @php
                                        $precoAtual = $formatBrlParts($item->preco * $item->quantidade);
                                        $precoAntigo = $formatBrlParts($item->preco_original * $item->quantidade);
                                    @endphp
                                    <article class="cart-card mb-3 cart-item-card"
                                            data-item-id="{{ $item->id }}"
                                            data-unit-price="{{ number_format($item->preco, 2, '.', '') }}"
                                            data-unit-original="{{ number_format($item->preco_original, 2, '.', '') }}"
                                            data-shipping="{{ number_format($item->frete, 2, '.', '') }}"
                                            data-stock="{{ $item->estoque }}">
                                        {{-- Cabeçalho do vendedor/loja --}}
                                        <div class="px-3 px-md-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <input class="form-check-input mt-0 cart-group-checkbox"
                                                    type="checkbox"
                                                    aria-label="Selecionar produtos de {{ $item->vendedor }}"
                                                    checked>
                                                <a href="{{ url('/busca?q=' . urlencode($item->vendedor)) }}"
                                                class="text-decoration-none text-dark fw-semibold small d-inline-flex align-items-center gap-1">
                                                    <span>Produtos de {{ $item->vendedor }}</span>
                                                    <i class="fa-solid fa-chevron-right small text-body-secondary" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
    
                                        {{-- Corpo do item --}}
                                        <div class="p-3 p-md-4">
                                            <div class="d-flex align-items-start gap-3">
                                                <div class="pt-4">
                                                    <input class="form-check-input cart-item-checkbox"
                                                        type="checkbox"
                                                        aria-label="Selecionar {{ $item->nome }}"
                                                        checked>
                                                </div>
    
                                                <a href="{{ url('/produtos/' . $item->produto_id) }}" class="cart-item-thumb-wrap text-decoration-none">
                                                    <img src="{{ $item->imagem_url }}"
                                                        alt="{{ $item->nome }}"
                                                        class="cart-item-thumb"
                                                        width="84"
                                                        height="84"
                                                        loading="lazy">
                                                    @if ($item->estoque <= 15)
                                                        <span class="cart-stock-badge">RESTAM {{ $item->estoque }}</span>
                                                    @endif
                                                </a>
    
                                                <div class="flex-grow-1 min-w-0">
                                                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                                        <div class="min-w-0">
                                                            <div class="d-flex align-items-start gap-2">
                                                                <a href="{{ url('/produtos/' . $item->produto_id) }}"
                                                                class="text-decoration-none text-dark fw-medium text-truncate d-block">
                                                                    {{ $item->nome }}
                                                                </a>
                                                                <form action="{{ url('/carrinho/remover/' . $item->id) }}" method="POST" class="d-inline flex-shrink-0">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                            class="cart-remove-btn"
                                                                            title="Remover produto"
                                                                            aria-label="Remover {{ $item->nome }} do carrinho">
                                                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
    
                                                            @if ($item->cor || $item->tamanho)
                                                                <p class="small text-primary mb-2 mt-1">
                                                                    @if ($item->cor)
                                                                        <span>Cor: {{ $item->cor }}</span>
                                                                    @endif
                                                                    @if ($item->cor && $item->tamanho)
                                                                        <span>, </span>
                                                                    @endif
                                                                    @if ($item->tamanho)
                                                                        <span>Tamanho: {{ $item->tamanho }}</span>
                                                                    @endif
                                                                </p>
                                                            @endif
    
                                                            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                                                <div class="cart-qty-control" role="group" aria-label="Quantidade de {{ $item->nome }}">
                                                                    <button type="button"
                                                                            class="cart-qty-btn"
                                                                            data-qty-action="decrease"
                                                                            aria-label="Diminuir quantidade"
                                                                            @if ($item->quantidade <= 1) disabled @endif>
                                                                        <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                                                    </button>
                                                                    <span class="cart-qty-value" data-qty-display>{{ $item->quantidade }}</span>
                                                                    <button type="button"
                                                                            class="cart-qty-btn"
                                                                            data-qty-action="increase"
                                                                            aria-label="Aumentar quantidade"
                                                                            @if ($item->quantidade >= $item->estoque) disabled @endif>
                                                                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                                                    </button>
                                                                </div>
                                                                <span class="small text-body-secondary">
                                                                    +{{ $item->estoque }} disponíveis
                                                                </span>
                                                            </div>
                                                        </div>
    
                                                        {{-- Preço do item --}}
                                                        <div class="text-start text-md-end flex-shrink-0">
                                                            @if ($item->desconto_percentual > 0)
                                                                <div class="d-flex align-items-center justify-content-md-end gap-1 mb-1">
                                                                    <span class="cart-price-old" data-item-old-price>
                                                                        R$ {{ $precoAntigo['inteiro'] }},{{ $precoAntigo['centavos'] }}
                                                                    </span>
                                                                    <span class="cart-discount-badge">{{ $item->desconto_percentual }}% OFF</span>
                                                                </div>
                                                            @endif
                                                            <div class="cart-price-main" data-item-price>
                                                                R$ {{ $precoAtual['inteiro'] }}<span class="cart-price-cents">{{ $precoAtual['centavos'] }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
    
                                        {{-- Rodapé de frete --}}
                                        <div class="px-3 px-md-4 py-3 border-top bg-white rounded-bottom">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <span class="small fw-medium text-dark">Frete</span>
                                                <span class="small fw-medium {{ $item->frete <= 0 ? 'text-success' : 'text-dark' }}">
                                                    @if ($item->frete <= 0)
                                                        Grátis
                                                    @else
                                                        R$ {{ number_format($item->frete, 2, ',', '.') }}
                                                    @endif
                                                </span>
                                            </div>
                                            <p class="small text-body-secondary mb-0">
                                                Aproveite o frete e adicione mais peças da loja.
                                                <a href="{{ url('/busca') }}" class="text-decoration-none fw-medium">
                                                    Ver produtos <i class="fa-solid fa-chevron-right small" aria-hidden="true"></i>
                                                </a>
                                            </p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
    
                        {{-- Coluna Direita: Card "Resumo da compra" que acompanha a rolagem --}}
                        <div class="col-12 col-lg-4">
                            <aside class="cart-card cart-summary-sticky" aria-label="Resumo da compra">
                                <div class="px-4 py-3 border-bottom">
                                    <h1 class="h6 fw-semibold text-dark mb-0">Resumo da compra</h1>
                                </div>
    
                                <div class="p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2 small">
                                        <span class="text-body-secondary">
                                            Produtos (<span id="summarySelectedCount">{{ $totalQtdInicial }}</span>)
                                        </span>
                                        <span class="text-dark fw-medium" id="summaryProductsTotal">
                                            R$ {{ number_format($subtotalBrutoInicial, 2, ',', '.') }}
                                        </span>
                                    </div>
    
                                    <div class="d-flex justify-content-between align-items-center mb-2 small {{ $descontoTotalInicial > 0 ? '' : 'd-none' }}"
                                        id="summaryDiscountRow">
                                        <span class="text-body-secondary">Desconto de produtos</span>
                                        <span class="text-success fw-medium" id="summaryDiscountTotal">
                                            - R$ {{ number_format($descontoTotalInicial, 2, ',', '.') }}
                                        </span>
                                    </div>
    
                                    <div class="d-flex justify-content-between align-items-center mb-3 small">
                                        <span class="text-body-secondary">Envios</span>
                                        <span class="fw-medium {{ $freteTotalInicial <= 0 ? 'text-success' : 'text-dark' }}" id="summaryShippingTotal">
                                            {{ $freteTotalInicial <= 0 ? 'Grátis' : 'R$ ' . number_format($freteTotalInicial, 2, ',', '.') }}
                                        </span>
                                    </div>
    
                                    <div class="mb-3">
                                        <button type="button"
                                                class="btn btn-link btn-sm text-decoration-none p-0 fw-medium d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#couponCollapse"
                                                aria-expanded="false"
                                                aria-controls="couponCollapse">
                                            <i class="fa-solid fa-ticket" aria-hidden="true"></i>
                                            <span>Inserir código do cupom</span>
                                        </button>
    
                                        <div class="collapse mt-2" id="couponCollapse">
                                            <form action="{{ url('/carrinho/cupom') }}" method="POST" class="input-group input-group-sm">
                                                @csrf
                                                <input type="text"
                                                    name="cupom"
                                                    class="form-control"
                                                    placeholder="Digite seu cupom"
                                                    aria-label="Código do cupom">
                                                <button class="btn btn-outline-primary" type="submit">Aplicar</button>
                                            </form>
                                        </div>
                                    </div>
    
                                    <hr class="my-3">
    
                                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                                        <span class="fs-5 fw-semibold text-dark">Total</span>
                                        <span class="fs-5 fw-bold text-dark" id="summaryFinalTotal">
                                            R$ {{ number_format($totalFinalInicial, 2, ',', '.') }}
                                        </span>
                                    </div>
    
                                    <p class="small text-success text-end mb-3 {{ $descontoTotalInicial > 0 ? '' : 'd-none' }}"
                                    id="summarySavingsText">
                                        Economize R$ <span id="summarySavingsAmount">{{ number_format($descontoTotalInicial, 2, ',', '.') }}</span>
                                    </p>
    
                                    <form action="{{ url('/checkout') }}" method="GET" class="mt-3">
                                        <button type="submit"
                                                id="summaryCheckoutBtn"
                                                class="btn btn-primary w-100 py-2 fw-semibold">
                                            Continuar (<span id="summaryCtaCount">{{ $totalQtdInicial }}</span>)
                                        </button>
                                    </form>
                                </div>
                            </aside>
                        </div>
                    </div>
                @endif
    
                {{-- Seção inferior: Descubra mais para seu carrinho (referência tela_carrinho3) --}}
                @if ($recomendados->isNotEmpty())
                    <section class="mt-5" aria-labelledby="titulo-descubra-carrinho">
                        <h2 id="titulo-descubra-carrinho" class="h4 fw-normal text-dark mb-3">
                            Descubra mais para seu carrinho
                        </h2>
    
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
                            @foreach ($recomendados as $produto)
                                @php
                                    $thumbUrl = $produto->primeiraVariante?->imagemProduto?->first()?->url_imagem
                                        ? asset('storage/' . $produto->primeiraVariante->imagemProduto->first()->url_imagem)
                                        : asset('image/banner1.png');
                                    $nomeProduto = $produto->nome ?? $produto->nome_produto ?? 'Produto FS Modas';
                                @endphp
                                <div class="col">
                                    <article class="card h-100 bg-white cart-reco-card shadow-sm">
                                        <a href="{{ route('produto.show', ['id' => $produto->id]) }}" class="d-block">
                                            <img src="{{ $thumbUrl }}"
                                                alt="{{ $nomeProduto }}"
                                                class="cart-reco-img"
                                                width="240"
                                                height="190"
                                                loading="lazy">
                                        </a>
                                        <div class="card-body d-flex flex-column p-3">
                                            <span class="badge text-bg-warning text-dark align-self-start mb-2">
                                                OFERTA
                                            </span>
                                            <h3 class="card-title fs-6 fw-normal mb-2 text-truncate">
                                                <a href="{{ route('produto.show', ['id' => $produto->id]) }}"
                                                class="text-decoration-none text-dark">
                                                    {{ $nomeProduto }}
                                                </a>
                                            </h3>
                                            <p class="fw-bold fs-5 mb-2 mt-auto">
                                                R$ {{ number_format((float) $produto->preco_base, 2, ',', '.') }}
                                            </p>
                                            <a href="{{ url('/carrinho/adicionar/' . $produto->id) }}"
                                            class="btn btn-outline-dark btn-sm w-100">
                                                <i class="fa-solid fa-cart-plus me-1" aria-hidden="true"></i>
                                                Adicionar
                                            </a>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
    
            <!-- @guest
                <div class="row g-4">
                    <div class="col-12">
                        <section class="p-4 p-md-5" aria-labelledby="empty-cart-title">
                            <div class="d-flex flex-column text-center gap-3">
                                <div class="d-flex flex-column align-items-center gap-3 gap-md-4">
                                    <div class="cart-empty-guest-icon" aria-hidden="true">
                                        <i class="fa-solid fa-cart-shopping"></i>
                                    </div>
                                    <div>
                                        <h1 id="empty-cart-title" class="h5 fw-semibold text-dark mb-1">Seu carrinho está vazio</h1>
                                        <p class="text-body-secondary small mb-0">
                                            Realize o login para ver o carrinho e comece a aproveitar e comprar. 
                                        </p>
                                    </div>
                                </div>
                                <div class="d-grid col-md-3 col-sm-6 gap-3 mx-auto">
                                    <a href="{{ url('/') }}" class="btn btn-dark btn-md text-decoration-none fw-medium text-nowrap">
                                        Login / Cadastrar
                                    </a>
                                    <a href="{{ url('/') }}" class="text-decoration-none fw-medium text-primary text-nowrap">
                                        Conferir produtos
                                    </a>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            @endguest -->
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const siteHeader = document.getElementById('siteHeader');
                if (siteHeader) {
                    const syncHeaderState = function () {
                        document.body.classList.toggle('cart-header-hidden', siteHeader.classList.contains('is-nav-hidden'));
                    };
                    syncHeaderState();
                    const observer = new MutationObserver(syncHeaderState);
                    observer.observe(siteHeader, { attributes: true, attributeFilter: ['class'] });
                }

                const shareCartBtn = document.getElementById('shareCartBtn');
                if (shareCartBtn) {
                    shareCartBtn.addEventListener('click', function () {
                        if (navigator.clipboard && window.location.href) {
                            navigator.clipboard.writeText(window.location.href).then(function () {
                                const label = shareCartBtn.querySelector('span');
                                if (label) {
                                    const original = label.textContent;
                                    label.textContent = 'Link copiado!';
                                    setTimeout(function () {
                                        label.textContent = original;
                                    }, 2000);
                                }
                            }).catch(function () {});
                        }
                    });
                }

                const selectAllCheckbox = document.getElementById('selectAllCartItems');
                const itemCards = Array.from(document.querySelectorAll('.cart-item-card'));
                if (!itemCards.length) {
                    return;
                }

                const formatBrl = function (value) {
                    return value.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                };

                const renderPriceHtml = function (value) {
                    const formatted = formatBrl(value);
                    const parts = formatted.split(',');
                    return 'R$ ' + parts[0] + '<span class="cart-price-cents">' + (parts[1] || '00') + '</span>';
                };

                const recalculateSummary = function () {
                    let selectedCount = 0;
                    let grossTotal = 0;
                    let netTotal = 0;
                    let shippingTotal = 0;

                    itemCards.forEach(function (card) {
                        const checkbox = card.querySelector('.cart-item-checkbox');
                        const qtyEl = card.querySelector('[data-qty-display]');
                        const qty = qtyEl ? parseInt(qtyEl.textContent, 10) || 1 : 1;

                        const unitPrice = parseFloat(card.dataset.unitPrice || '0');
                        const unitOriginal = parseFloat(card.dataset.unitOriginal || '0');
                        const shipping = parseFloat(card.dataset.shipping || '0');

                        if (checkbox && checkbox.checked) {
                            selectedCount += qty;
                            grossTotal += unitOriginal * qty;
                            netTotal += unitPrice * qty;
                            shippingTotal += shipping;
                        }
                    });

                    const discountTotal = Math.max(0, grossTotal - netTotal);
                    const finalTotal = netTotal + shippingTotal;

                    const countEl = document.getElementById('summarySelectedCount');
                    const ctaCountEl = document.getElementById('summaryCtaCount');
                    const productsEl = document.getElementById('summaryProductsTotal');
                    const discountRow = document.getElementById('summaryDiscountRow');
                    const discountEl = document.getElementById('summaryDiscountTotal');
                    const shippingEl = document.getElementById('summaryShippingTotal');
                    const finalEl = document.getElementById('summaryFinalTotal');
                    const savingsText = document.getElementById('summarySavingsText');
                    const savingsAmount = document.getElementById('summarySavingsAmount');
                    const checkoutBtn = document.getElementById('summaryCheckoutBtn');

                    if (countEl) countEl.textContent = selectedCount;
                    if (ctaCountEl) ctaCountEl.textContent = selectedCount;
                    if (productsEl) productsEl.textContent = 'R$ ' + formatBrl(grossTotal);

                    if (discountRow && discountEl) {
                        discountRow.classList.toggle('d-none', discountTotal <= 0);
                        discountEl.textContent = '- R$ ' + formatBrl(discountTotal);
                    }

                    if (shippingEl) {
                        if (selectedCount === 0) {
                            shippingEl.textContent = 'R$ 0,00';
                            shippingEl.classList.remove('text-success');
                        } else if (shippingTotal <= 0) {
                            shippingEl.textContent = 'Grátis';
                            shippingEl.classList.add('text-success');
                        } else {
                            shippingEl.textContent = 'R$ ' + formatBrl(shippingTotal);
                            shippingEl.classList.remove('text-success');
                        }
                    }

                    if (finalEl) finalEl.textContent = 'R$ ' + formatBrl(finalTotal);

                    if (savingsText && savingsAmount) {
                        savingsText.classList.toggle('d-none', discountTotal <= 0);
                        savingsAmount.textContent = formatBrl(discountTotal);
                    }

                    if (checkoutBtn) {
                        checkoutBtn.disabled = selectedCount === 0;
                    }

                    if (selectAllCheckbox) {
                        const allChecked = itemCards.every(function (card) {
                            const cb = card.querySelector('.cart-item-checkbox');
                            return cb && cb.checked;
                        });
                        selectAllCheckbox.checked = allChecked;
                    }
                };

                if (selectAllCheckbox) {
                    selectAllCheckbox.addEventListener('change', function () {
                        itemCards.forEach(function (card) {
                            const itemCb = card.querySelector('.cart-item-checkbox');
                            const groupCb = card.querySelector('.cart-group-checkbox');
                            if (itemCb) itemCb.checked = selectAllCheckbox.checked;
                            if (groupCb) groupCb.checked = selectAllCheckbox.checked;
                        });
                        recalculateSummary();
                    });
                }

                itemCards.forEach(function (card) {
                    const itemCb = card.querySelector('.cart-item-checkbox');
                    const groupCb = card.querySelector('.cart-group-checkbox');
                    const qtyDisplay = card.querySelector('[data-qty-display]');
                    const decBtn = card.querySelector('[data-qty-action="decrease"]');
                    const incBtn = card.querySelector('[data-qty-action="increase"]');
                    const priceEl = card.querySelector('[data-item-price]');
                    const oldPriceEl = card.querySelector('[data-item-old-price]');
                    const maxStock = parseInt(card.dataset.stock || '50', 10) || 50;

                    if (groupCb && itemCb) {
                        groupCb.addEventListener('change', function () {
                            itemCb.checked = groupCb.checked;
                            recalculateSummary();
                        });
                        itemCb.addEventListener('change', function () {
                            groupCb.checked = itemCb.checked;
                            recalculateSummary();
                        });
                    }

                    const updateItemQuantity = function (newQty) {
                        const clamped = Math.max(1, Math.min(maxStock, newQty));
                        if (qtyDisplay) qtyDisplay.textContent = clamped;
                        if (decBtn) decBtn.disabled = clamped <= 1;
                        if (incBtn) incBtn.disabled = clamped >= maxStock;

                        const unitPrice = parseFloat(card.dataset.unitPrice || '0');
                        const unitOriginal = parseFloat(card.dataset.unitOriginal || '0');

                        if (priceEl) priceEl.innerHTML = renderPriceHtml(unitPrice * clamped);
                        if (oldPriceEl) oldPriceEl.textContent = 'R$ ' + formatBrl(unitOriginal * clamped);

                        recalculateSummary();
                    };

                    if (decBtn && qtyDisplay) {
                        decBtn.addEventListener('click', function () {
                            updateItemQuantity((parseInt(qtyDisplay.textContent, 10) || 1) - 1);
                        });
                    }

                    if (incBtn && qtyDisplay) {
                        incBtn.addEventListener('click', function () {
                            updateItemQuantity((parseInt(qtyDisplay.textContent, 10) || 1) + 1);
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection

