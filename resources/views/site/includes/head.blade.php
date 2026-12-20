<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="@yield('description')">

<title>@yield('title')</title>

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
