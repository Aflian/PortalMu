<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:"Instrument Sans",sans-serif; background:#F6FBF4; color:#181D19; }
        .font-display { font-family:"Playfair Display",serif; }
        [hidden] { display:none !important; }
        a, button, select, input[type="checkbox"], input[type="radio"] { cursor: pointer; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; } }
    </style>
</head>
<body class="min-h-screen">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden p-4 sm:p-6">
        <div class="pointer-events-none fixed inset-0 select-none" aria-hidden="true">
            <div class="absolute inset-0 scale-[1.01] bg-[#F6FBF4] blur-sm">
                <div class="mx-auto h-16 max-w-7xl border-b border-[#BEC9BF] bg-white"></div>
                <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-6 py-8 lg:grid-cols-[3fr_2fr]">
                    <div class="min-h-[420px] rounded-md border border-[#BEC9BF] bg-cover bg-center" style="background-image:url('{{ asset('images/template/template-1.jpg') }}')"></div>
                    <div class="grid gap-4"><div class="h-32 rounded-md border border-[#BEC9BF] bg-white"></div><div class="h-32 rounded-md border border-[#BEC9BF] bg-white"></div><div class="h-32 rounded-md border border-[#BEC9BF] bg-white"></div></div>
                </div>
            </div>
            <div class="absolute inset-0 bg-[#F6FBF4]/70"></div>
        </div>
        <main class="relative z-10 w-full max-w-md">
            @yield('content')
        </main>
    </div>
</body>
</html>
