<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POLITAP MART | Kasir</title>
    <link rel="stylesheet" href="{{ url('public/kasir/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/kasir/assets/css/icofont.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/kasir/assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ url('public/kasir/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('public/kasir/assets/css/pos.css') }}">
</head>

<body class="pos-app">
    <x-layout.kasir.header />

    <main class="pos-page">
        {{ $slot }}
    </main>

    <x-layout.kasir.footer />
</body>

</html>
