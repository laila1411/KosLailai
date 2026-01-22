<!doctype html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="{{ asset('assets/output.css') }}" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }

        .bg-primary { background-color: #234C6A; }

        .bg-secondary { background-color: #6D94C5; }

        .text-dark-grey { color: #57595B; }

        .text-main { color: #234C6A; }

    </style>

</head>

<body>

    <div id="Content-Container"

        class="relative flex flex-col w-full max-w-[640px] min-h-screen mx-auto bg-white overflow-x-hidden shadow-2xl">

        @yield('content')

    </div>



    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="{{ asset('assets/js/index.js') }}"></script>

    @yield('scripts')

</body>

</html>

