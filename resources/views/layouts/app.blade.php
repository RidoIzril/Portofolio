<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rido Izril Qonata — Portofolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&family=Silkscreen:wght@400&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
    <div class="noise-overlay" aria-hidden="true"></div>

    <div class="mons-loader" id="ld" aria-hidden="true">
        <div class="ld-strips">
            @for ($s = 0; $s < 10; $s++)
                <div class="ld-strip"></div>
            @endfor
        </div>
        <div class="ld-word">
            @foreach (str_split('HELLO') as $i => $ch)
                <span class="ld-char {{ $i === 0 ? 'ld-char-first' : '' }}" style="--i:{{ $i }}" data-ch="{{ $ch }}">{{ $ch }}</span>
            @endforeach
        </div>
        <div class="ld-bar"><span></span></div>
    </div>

    <div class="cursor-dot" aria-hidden="true"></div>
    <div class="cursor-ring" aria-hidden="true"><span class="cursor-label"></span></div>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Particles JS -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <!-- Motion & Interactions -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>