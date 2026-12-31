<nav class="navbar navbar-expand-lg bg-dark d-flex flex-column" data-bs-theme="dark" aria-label="Navegação principal">
    <div class="container-fluid px-3 px-lg-4 d-flex align-items-center justify-content-between flex-nowrap gap-2">
        <a class="navbar-brand ms-1 ms-lg-5 me-2 me-lg-3 d-flex align-items-center py-1 flex-shrink-0" href="{{ url('/') }}" aria-label="FS Modas — Página inicial">
            <img src="{{ asset('image/logo-fs-modas.svg') }}" alt="FS Modas" width="184" height="42">
        </a>

        <div class="d-flex align-items-center justify-content-end ms-auto flex-grow-1 header-actions" id="headerActions">
            <form class="search-form search-form--toggle my-0" id="headerSearchForm" action="{{ url('/busca') }}" method="GET" role="search">
                <div class="search-box">
                    <input id="headerSearchInput"
                            class="form-control me-1 bg-white text-dark border-0 search-toggle-input"
                            name="q"
                            type="search"
                            placeholder="Buscar roupas, marcas e categorias..."
                            aria-label="Buscar produtos"
                            autocomplete="off" />
                    <button class="btn search-toggle-btn"
                            id="headerSearchToggle"
                            type="button"
                            aria-expanded="false"
                            aria-controls="headerSearchInput"
                            aria-label="Mostrar pesquisa">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </button>
                    <button class="btn search-close-btn"
                            id="headerSearchClose"
                            type="button"
                            aria-label="Ocultar pesquisa">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
            </form>

            <ul class="navbar-nav flex-row justify-content-end align-items-center gap-3 gap-lg-2 ms-2 ms-lg-2 me-lg-5 mb-0 header-nav-icons">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ url('/favoritos') }}" aria-label="Meus favoritos"><i class="fa-regular fa-heart" aria-hidden="true"></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/carrinho') }}" aria-label="Carrinho de compras">
                        <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                        <span class="badge text-bg-secondary">4</span>
                    </a>
                </li>
                <li class="nav-item dropdown d-none d-lg-block">
                    <a class="nav-link dropdown-toggle" href="{{ url('/minha-conta') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu da conta">
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ url('/minha-conta') }}">Minha Conta</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/meus-pedidos') }}">Meus Pedidos</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/login') }}">Entrar / Cadastrar</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/atendimento') }}" aria-label="Atendimento ao cliente"><i class="fa-solid fa-headset" aria-hidden="true"></i></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container-fluid justify-content-center mt-2">
        <ul class="nav flex-wrap justify-content-center">
            <li class="nav-item">
                <a class="nav-link active text-white" aria-current="page" href="{{ url('/lancamentos') }}">Lançamentos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ url('/moda-feminina') }}">Moda Feminina</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ url('/moda-masculina') }}">Moda Masculina</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ url('/ofertas') }}">Ofertas</a>
            </li>
        </ul>
    </div>
</nav>
       
