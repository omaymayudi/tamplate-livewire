<!DOCTYPE html>
<html lang="en" id="portfolio-root" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Portfolio' }}</title>

    {{-- Favicon dari avatar --}}
    @php $avatarUser = \App\Models\User::select('avatar')->first(); @endphp
    @if ($avatarUser?->avatar)
    <link rel="icon" type="image/jpeg" href="{{ asset('storage/' . $avatarUser->avatar) }}" />
    @else
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🧑‍💻</text></svg>" />
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script>
        (function () {
            const saved = localStorage.getItem('portfolio-theme');
            const osDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.getElementById('portfolio-root')
                .setAttribute('data-theme', saved ?? (osDark ? 'mydark' : 'light'));
        })();
    </script>
</head>

<body class="bg-base-100 text-base-content antialiased">
    {{ $slot }}
    @livewireScripts
</body>

</html>