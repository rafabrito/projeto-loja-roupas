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

        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@graph": [
                {
                    "@type": "ClothingStore",
                    "@id": "{{ url('/') }}#store",
                    "name": "FS Modas",
                    "url": "{{ url('/') }}",
                    "image": "{{ asset('image/banner1.png') }}",
                    "description": "Loja online de roupas masculinas, femininas e acessórios com entrega para todo o Brasil.",
                    "currenciesAccepted": "BRL",
                    "paymentAccepted": "Pix, Cartão de Crédito, PayPal"
                },
                {
                    "@type": "WebSite",
                    "@id": "{{ url('/') }}#website",
                    "url": "{{ url('/') }}",
                    "name": "FS Modas",
                    "inLanguage": "{{ str_replace('_', '-', app()->getLocale()) }}",
                    "potentialAction": {
                        "@type": "SearchAction",
                        "target": "{{ url('/busca') }}?q={search_term_string}",
                        "query-input": "required name=search_term_string"
                    }
                },
                {
                    "@type": "ItemList",
                    "name": "Produtos em Destaque",
                    "itemListElement": [
                        {
                            "@type": "ListItem",
                            "position": 1,
                            "item": {
                                "@type": "Product",
                                "name": "Camiseta Oversized Algodão Premium",
                                "image": "{{ asset('image/foto1.jpg') }}",
                                "url": "{{ url('/produtos/camiseta-oversized-algodao-premium') }}",
                                "offers": {
                                    "@type": "Offer",
                                    "priceCurrency": "BRL",
                                    "price": "120.00",
                                    "availability": "https://schema.org/InStock"
                                }
                            }
                        },
                        {
                            "@type": "ListItem",
                            "position": 2,
                            "item": {
                                "@type": "Product",
                                "name": "Jaqueta Jeans Clássica Azul",
                                "image": "{{ asset('image/foto2.jpg') }}",
                                "url": "{{ url('/produtos/jaqueta-jeans-classica-azul') }}",
                                "offers": {
                                    "@type": "Offer",
                                    "priceCurrency": "BRL",
                                    "price": "249.90",
                                    "availability": "https://schema.org/InStock"
                                }
                            }
                        },
                        {
                            "@type": "ListItem",
                            "position": 3,
                            "item": {
                                "@type": "Product",
                                "name": "Vestido Midi Canelado Preto",
                                "image": "{{ asset('image/foto3.jpg') }}",
                                "url": "{{ url('/produtos/vestido-midi-canelado-preto') }}",
                                "offers": {
                                    "@type": "Offer",
                                    "priceCurrency": "BRL",
                                    "price": "189.90",
                                    "availability": "https://schema.org/InStock"
                                }
                            }
                        }
                    ]
                }
            ]
        }
        </script>
    </head>

    <body>
        <header>
            <nav class="navbar navbar-expand-lg bg-dark d-flex flex-column" data-bs-theme="dark" aria-label="Navegação principal">
                <div class="container-fluid px-3 px-lg-4">
                    <a class="navbar-brand ms-2 ms-lg-5 me-2 me-lg-5 d-flex align-items-center py-1" href="{{ url('/') }}" aria-label="FS Modas — Página inicial">
                        <img src="{{ asset('image/logo-fs-modas.svg') }}" alt="FS Modas" width="184" height="42">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Alternar navegação">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-around search mt-2 mt-lg-0" id="navbarSupportedContent">
                        <form class="search-form my-2 my-lg-0" action="{{ url('/busca') }}" method="GET" role="search">
                            <div class="search-box">
                                <input class="form-control me-2 bg-white text-dark border-0" name="q" type="search" placeholder="Buscar roupas, marcas e categorias..." aria-label="Buscar produtos"/>
                                <button class="btn btn-dark" type="submit" aria-label="Pesquisar"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                            </div>
                        </form>
                        <ul class="navbar-nav flex-row justify-content-center align-items-center gap-3 gap-lg-0 ms-lg-5 me-lg-5 mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="{{ url('/favoritos') }}" aria-label="Meus favoritos"><i class="fa-regular fa-heart" aria-hidden="true"></i></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/carrinho') }}" aria-label="Carrinho de compras"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i></a>
                            </li>
                            <li class="nav-item dropdown">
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
                                        <a class="dropdown-item" href="{{ url('/entrar') }}">Entrar / Cadastrar</a>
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
        </header>

        <main>
            <section aria-label="Destaques da loja">
                <div class="container-fluid">
                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Banner 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Banner 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Banner 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('image/banner1_safezone.jpg') }}" class="d-block w-100 carousel-image" width="1200" height="400" fetchpriority="high" alt="Nova coleção de roupas FS Modas com peças masculinas e femininas em promoção">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('image/banner2_final.jpg') }}" class="d-block w-100 carousel-image" width="1200" height="400" loading="lazy" alt="Lançamentos de jaquetas, camisetas e moda casual na FS Modas">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('image/banner3_safezone.jpg') }}" class="d-block w-100 carousel-image" width="1200" height="400" loading="lazy" alt="Ofertas especiais com parcelamento e pagamento via Pix na FS Modas">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Próximo</span>
                        </button>
                    </div>
                </div>

                <h1 class="visually-hidden">FS Modas — Roupas Masculinas, Femininas e Lançamentos</h1>
            </section>

            <section class="container-xl mt-4 mb-4" aria-labelledby="titulo-categorias">
                <h2 id="titulo-categorias" class="h5 fw-bold mb-3">Navegue por Categorias</h2>
                <div id="carouselExample" class="carousel slide px-4 px-md-5">
                    <div class="carousel-inner" id="option_carousel">
                        <div class="carousel-item active">
                            <div class="categories">
                                <div class="category-body">
                                    <a href="{{ url('/categorias/camisetas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto1.jpg') }}" alt="Categoria Camisetas masculinas e femininas" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Camisetas</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/vestidos') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto2.jpg') }}" alt="Categoria Vestidos casuais e elegantes" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Vestidos</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/calcas-jeans') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto3.jpg') }}" alt="Categoria Calças Jeans" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Calças Jeans</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/jaquetas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto1.jpg') }}" alt="Categoria Jaquetas e Casacos" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Jaquetas</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/moletons') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto2.jpg') }}" alt="Categoria Moletons unissex" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Moletons</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/camisas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto3.jpg') }}" alt="Categoria Camisas sociais e casuais" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Camisas</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/saias') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto1.jpg') }}" alt="Categoria Saias midi e curtas" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Saias</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/moda-fitness') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto2.jpg') }}" alt="Categoria Moda Fitness e esportiva" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Moda Fitness</small></p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="categories">
                                <div class="category-body">
                                    <a href="{{ url('/categorias/acessorios') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto3.jpg') }}" alt="Categoria Acessórios de moda" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Acessórios</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/calcados') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto1.jpg') }}" alt="Categoria Calçados e tênis" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Calçados</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/blazers') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto2.jpg') }}" alt="Categoria Blazers e alfaiataria" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Blazers</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/shorts-bermudas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto3.jpg') }}" alt="Categoria Shorts e Bermudas" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Shorts</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/tricos-malhas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto1.jpg') }}" alt="Categoria Tricôs e Malhas" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Tricôs</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/moda-praia') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto2.jpg') }}" alt="Categoria Moda Praia" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Moda Praia</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/lingerie-pijamas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto3.jpg') }}" alt="Categoria Lingerie e Pijamas" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Pijamas</small></p>
                                        </div>
                                    </a>
                                </div>

                                <div class="category-body">
                                    <a href="{{ url('/categorias/bolsas-mochilas') }}" class="text-decoration-none text-dark text-center">
                                        <div class="category-image">
                                            <img src="{{ asset('image/foto1.jpg') }}" alt="Categoria Bolsas e Mochilas" width="70" height="70" loading="lazy">
                                        </div>
                                        <div class="category-label mt-1">
                                            <p><small>Bolsas</small></p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>
                </div>
            </section>

            <section class="container-xl mt-4 mb-4" aria-labelledby="titulo-colecoes">
                <h2 id="titulo-colecoes" class="h5 fw-bold mb-3">Coleções em Destaque</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <div class="card h-100 p-3 shadow-sm border">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-semibold text-uppercase small text-body-secondary">Tendências da Estação</span>
                                <a href="{{ url('/colecoes') }}" class="small text-decoration-none">Ver mais &rsaquo;</a>
                            </div>
                            <div class="row g-3">
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/outono-inverno') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('image/foto1.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Look completo da Coleção Outono Inverno 2026 FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Coleção Outono/Inverno</h3>
                                        <p class="small text-body-secondary mb-0">Jaquetas e tricôs confortáveis.</p>
                                    </a>
                                </article>
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/basicos-essenciais') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('image/foto2.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Camisetas e peças básicas em algodão FS Modas">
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
                                        <img src="{{ asset('image/foto3.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Peças urbanas da Coleção Streetwear FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Tendências Streetwear</h3>
                                        <p class="small text-body-secondary mb-0">Modelagens oversized e estilo urbano.</p>
                                    </a>
                                </article>
                                <article class="col-6">
                                    <a href="{{ url('/colecoes/alfaiataria') }}" class="text-decoration-none text-dark d-block">
                                        <img src="{{ asset('image/foto1.jpg') }}" class="rounded-2 collection-thumb" width="240" height="145" loading="lazy" alt="Calças e blazers da linha Alfaiataria e Elegância FS Modas">
                                        <h3 class="h6 fw-semibold mt-2 mb-1">Alfaiataria &amp; Elegância</h3>
                                        <p class="small text-body-secondary mb-0">Cortes sofisticados para trabalho e eventos.</p>
                                    </a>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="container-fluid px-3 px-lg-4 mt-4" aria-labelledby="titulo-produtos">
                <h2 id="titulo-produtos" class="h4 fw-bold text-center mb-3">Produtos em Destaque</h2>
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3 m-auto" id="clothes">
                    <div class="col d-flex align-items-center flex-column p-1">
                        <article class="card">
                            <a href="{{ url('/produtos/camiseta-oversized-algodao-premium') }}">
                                <img src="{{ asset('image/foto1.jpg') }}" class="card-img-top" width="216" height="250" loading="lazy" alt="Camiseta Oversized Algodão Premium cor preta">
                            </a>
                            <div class="card-body">
                                <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                    <a href="{{ url('/produtos/camiseta-oversized-algodao-premium') }}" class="text-decoration-none text-dark">Camiseta Oversized Algodão Premium</a>
                                </h3>
                                <p class="card-text fw-bold fs-5">R$ 120,00</p>
                                <a href="{{ url('/carrinho/adicionar/1') }}" class="btn btn-dark btn-float" aria-label="Adicionar Camiseta Oversized ao carrinho"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                    <div class="col d-flex align-items-center flex-column p-1">
                        <article class="card">
                            <a href="{{ url('/produtos/jaqueta-jeans-classica-azul') }}">
                                <img src="{{ asset('image/foto2.jpg') }}" class="card-img-top" width="216" height="250" loading="lazy" alt="Jaqueta Jeans Clássica Azul unissex">
                            </a>
                            <div class="card-body">
                                <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                    <a href="{{ url('/produtos/jaqueta-jeans-classica-azul') }}" class="text-decoration-none text-dark">Jaqueta Jeans Clássica Azul</a>
                                </h3>
                                <p class="card-text fw-bold fs-5">R$ 249,90</p>
                                <a href="{{ url('/carrinho/adicionar/2') }}" class="btn btn-dark btn-float" aria-label="Adicionar Jaqueta Jeans ao carrinho"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                    <div class="col d-flex align-items-center flex-column p-1">
                        <article class="card">
                            <a href="{{ url('/produtos/vestido-midi-canelado-preto') }}">
                                <img src="{{ asset('image/foto3.jpg') }}" class="card-img-top" width="216" height="250" loading="lazy" alt="Vestido Midi Canelado Preto feminino">
                            </a>
                            <div class="card-body">
                                <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                    <a href="{{ url('/produtos/vestido-midi-canelado-preto') }}" class="text-decoration-none text-dark">Vestido Midi Canelado Preto</a>
                                </h3>
                                <p class="card-text fw-bold fs-5">R$ 189,90</p>
                                <a href="{{ url('/carrinho/adicionar/3') }}" class="btn btn-dark btn-float" aria-label="Adicionar Vestido Midi ao carrinho"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                    <div class="col d-flex align-items-center flex-column p-1">
                        <article class="card">
                            <a href="{{ url('/produtos/moletom-canguru-unissex') }}">
                                <img src="{{ asset('image/foto1.jpg') }}" class="card-img-top" width="216" height="250" loading="lazy" alt="Moletom Canguru Unissex com capuz">
                            </a>
                            <div class="card-body">
                                <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                    <a href="{{ url('/produtos/moletom-canguru-unissex') }}" class="text-decoration-none text-dark">Moletom Canguru Unissex</a>
                                </h3>
                                <p class="card-text fw-bold fs-5">R$ 159,90</p>
                                <a href="{{ url('/carrinho/adicionar/4') }}" class="btn btn-dark btn-float" aria-label="Adicionar Moletom Canguru ao carrinho"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                    <div class="col d-flex align-items-center flex-column p-1">
                        <article class="card">
                            <a href="{{ url('/produtos/calca-alfaiataria-slim') }}">
                                <img src="{{ asset('image/foto2.jpg') }}" class="card-img-top" width="216" height="250" loading="lazy" alt="Calça Alfaiataria Slim corte reto">
                            </a>
                            <div class="card-body">
                                <h3 class="card-title fs-6 fw-normal text-truncate mb-1">
                                    <a href="{{ url('/produtos/calca-alfaiataria-slim') }}" class="text-decoration-none text-dark">Calça Alfaiataria Slim</a>
                                </h3>
                                <p class="card-text fw-bold fs-5">R$ 199,90</p>
                                <a href="{{ url('/carrinho/adicionar/5') }}" class="btn btn-dark btn-float" aria-label="Adicionar Calça Alfaiataria ao carrinho"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <div class="container-xl px-4 mt-5 border-top">
            <footer class="py-5">
                <div class="row g-4 justify-content-between">
                    <div class="col-6 col-sm-4 col-lg-2 mb-3">
                        <h2 class="h5 mb-3">Institucional</h2>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a href="{{ url('/') }}" class="nav-link p-0 text-body-secondary">Início</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/sobre') }}" class="nav-link p-0 text-body-secondary">Sobre a FS Modas</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/politica-de-privacidade') }}" class="nav-link p-0 text-body-secondary">Privacidade</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/termos-de-uso') }}" class="nav-link p-0 text-body-secondary">Termos de Uso</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-6 col-sm-4 col-lg-2 mb-3">
                        <h2 class="h5 mb-3">Atendimento</h2>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a href="{{ url('/perguntas-frequentes') }}" class="nav-link p-0 text-body-secondary">Dúvidas Frequentes</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/trocas-e-devolucoes') }}" class="nav-link p-0 text-body-secondary">Trocas e Devoluções</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/prazos-de-entrega') }}" class="nav-link p-0 text-body-secondary">Frete e Prazos</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/contato') }}" class="nav-link p-0 text-body-secondary">Fale Conosco</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-6 col-sm-4 col-lg-2 mb-3">
                        <h2 class="h5 mb-3">Categorias</h2>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a href="{{ url('/lancamentos') }}" class="nav-link p-0 text-body-secondary">Lançamentos</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/moda-feminina') }}" class="nav-link p-0 text-body-secondary">Moda Feminina</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/moda-masculina') }}" class="nav-link p-0 text-body-secondary">Moda Masculina</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/ofertas') }}" class="nav-link p-0 text-body-secondary">Ofertas</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12 col-lg-5 mb-3">
                        <div class="row">
                            <form action="{{ url('/newsletter') }}" method="POST">
                                @csrf
                                <h2 class="h5 mb-2">Assine nossa newsletter</h2>
                                <p>Receba novidades, lançamentos e promoções exclusivas.</p>
                                <div class="d-flex flex-column flex-sm-row w-100 gap-2">
                                    <label for="newsletter1" class="visually-hidden">Seu e-mail</label>
                                    <input id="newsletter1" name="email" type="email" class="form-control" placeholder="Seu melhor e-mail" required>
                                    <button class="btn btn-primary" type="submit">Inscrever</button>
                                </div>
                            </form>
                        </div>
                        <div class="row mt-4">
                            <p class="payment-title"><small>FORMAS DE PAGAMENTO</small></p>
                            <div class="method-pay d-flex gap-3">
                                <i class="fa-brands fa-cc-mastercard" role="img" aria-label="Mastercard" title="Mastercard"></i>
                                <i class="fa-brands fa-pix" role="img" aria-label="Pix" title="Pix"></i>
                                <i class="fa-brands fa-cc-visa" role="img" aria-label="Visa" title="Visa"></i>
                                <i class="fa-brands fa-cc-paypal" role="img" aria-label="PayPal" title="PayPal"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-4 my-4 border-top">
                    <p class="mb-0">&copy; 2026 FS Modas. Todos os direitos reservados.</p>
                    <ul class="list-unstyled d-flex mb-0">
                        <li class="ms-3">
                            <a class="link-body-emphasis social-link" href="https://instagram.com" aria-label="Instagram da FS Modas"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                        </li>
                        <li class="ms-3">
                            <a class="link-body-emphasis social-link" href="https://facebook.com" aria-label="Facebook da FS Modas"><i class="fa-brands fa-facebook" aria-hidden="true"></i></a>
                        </li>
                    </ul>
                </div>
            </footer>
        </div>

        <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
    </body>
</html>
