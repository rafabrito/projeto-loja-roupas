<nav class="mobile-bottom-nav d-lg-none" aria-label="Navegação rápida mobile">
    <div class="mobile-bottom-nav__inner">
        <a href="{{ url('/') }}"
           class="mobile-bottom-nav__item {{ request()->is('/') || request()->is('home') ? 'is-active' : '' }}"
           @if(request()->is('/') || request()->is('home')) aria-current="page" @endif>
            <i class="fa-solid fa-house mobile-bottom-nav__icon" aria-hidden="true"></i>
            <span class="mobile-bottom-nav__label">Início</span>
        </a>

        <button type="button"
                class="mobile-bottom-nav__item {{ request()->is('categorias*') || request()->is('busca*') ? 'is-active' : '' }}"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileCategoriesOffcanvas"
                aria-controls="mobileCategoriesOffcanvas">
            <i class="fa-solid fa-table-cells-large mobile-bottom-nav__icon" aria-hidden="true"></i>
            <span class="mobile-bottom-nav__label">Categorias</span>
        </button>

        <a href="{{ url('/lancamentos') }}"
           class="mobile-bottom-nav__item {{ request()->is('lancamentos*') ? 'is-active' : '' }}"
           @if(request()->is('lancamentos*')) aria-current="page" @endif>
            <i class="fa-solid fa-bolt mobile-bottom-nav__icon" aria-hidden="true"></i>
            <span class="mobile-bottom-nav__label">Novidades</span>
        </a>

        <a href="{{ url('/carrinho') }}"
           class="mobile-bottom-nav__item {{ request()->is('carrinho*') ? 'is-active' : '' }}"
           @if(request()->is('carrinho*')) aria-current="page" @endif>
            <span class="mobile-bottom-nav__icon-wrap">
                <i class="fa-solid fa-cart-shopping mobile-bottom-nav__icon" aria-hidden="true"></i>
                @if(!empty($cartCount))
                    <span class="mobile-bottom-nav__badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                @endif
            </span>
            <span class="mobile-bottom-nav__label">Carrinho</span>
        </a>

        <a href="{{ url('/minha-conta') }}"
           class="mobile-bottom-nav__item {{ request()->is('minha-conta*') || request()->is('entrar*') ? 'is-active' : '' }}"
           @if(request()->is('minha-conta*') || request()->is('entrar*')) aria-current="page" @endif>
            <i class="fa-regular fa-user mobile-bottom-nav__icon" aria-hidden="true"></i>
            <span class="mobile-bottom-nav__label">Eu</span>
        </a>
    </div>
</nav>

<div class="offcanvas offcanvas-bottom mobile-categories-sheet d-lg-none"
     tabindex="-1"
     id="mobileCategoriesOffcanvas"
     aria-labelledby="mobileCategoriesOffcanvasLabel">
    <div class="offcanvas-header border-bottom py-3">
        <h2 class="offcanvas-title h6 fw-bold mb-0" id="mobileCategoriesOffcanvasLabel">Explorar Categorias</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
    </div>
    <div class="offcanvas-body pt-3 pb-4">
        <form action="{{ url('/busca') }}" method="GET" role="search" class="mb-3">
            <div class="input-group">
                <input type="search"
                       name="q"
                       class="form-control"
                       placeholder="Buscar roupas, marcas e categorias..."
                       aria-label="Buscar produtos">
                <button class="btn btn-dark" type="submit" aria-label="Pesquisar">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                </button>
            </div>
        </form>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <a href="{{ url('/lancamentos') }}" class="btn btn-outline-dark w-100 btn-sm py-2 fw-semibold">Lançamentos</a>
            </div>
            <div class="col-6">
                <a href="{{ url('/ofertas') }}" class="btn btn-outline-danger w-100 btn-sm py-2 fw-semibold">Ofertas</a>
            </div>
            <div class="col-6">
                <a href="{{ url('/moda-feminina') }}" class="btn btn-outline-secondary w-100 btn-sm py-2">Moda Feminina</a>
            </div>
            <div class="col-6">
                <a href="{{ url('/moda-masculina') }}" class="btn btn-outline-secondary w-100 btn-sm py-2">Moda Masculina</a>
            </div>
        </div>

        @isset($categorias)
            <div class="row g-2">
                @foreach($categorias->flatten() as $categoria)
                    <div class="col-4 col-sm-3">
                        <a href="{{ url('/busca?q=' . urlencode($categoria->nome_categoria)) }}"
                           class="d-flex flex-column align-items-center text-decoration-none text-dark p-2 rounded border bg-light h-100">
                            <img src="{{ asset('storage/' . $categoria->imagem_categoria) }}"
                                 alt="{{ $categoria->nome_categoria }}"
                                 width="44"
                                 height="44"
                                 class="rounded-circle object-fit-cover mb-1"
                                 loading="lazy">
                            <span class="small text-center text-truncate w-100">{{ $categoria->nome_categoria }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endisset
    </div>
</div>
