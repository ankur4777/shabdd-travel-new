<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <title>Page not found | Shabdd Travels</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; font: 16px/1.6 system-ui, sans-serif; color: #172033; background: #fff8f7; }
        .error-header, .error-footer { padding: 18px clamp(16px, 5vw, 64px); background: #fff; }
        .error-header { border-bottom: 1px solid #f0dfdc; }
        .error-header a { display: inline-block; }
        .error-header img { display: block; width: 164px; max-width: 100%; height: auto; }
        .error-main { flex: 1; display: grid; place-items: center; padding: 48px 16px; text-align: center; }
        .error-panel { width: 100%; max-width: 660px; padding: clamp(24px, 6vw, 56px); background: #fff; border: 1px solid #f0dfdc; border-radius: 24px; }
        .error-code { margin: 0; font-size: clamp(68px, 14vw, 120px); line-height: 1; font-weight: 800; color: #a9231c; }
        h1 { margin: 16px 0 12px; font-size: clamp(26px, 4vw, 40px); line-height: 1.2; }
        .error-description { max-width: 440px; margin: 0 auto 28px; color: #475569; }
        .error-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        .error-actions a { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 10px 20px; border: 2px solid #a9231c; border-radius: 8px; text-decoration: none; font-weight: 700; color: #a9231c; background: #fff; }
        .error-actions .error-primary { background: #a9231c; color: #fff; }
        .error-actions a:hover { background: #ffe9e7; color: #841b16; }
        a:focus-visible { outline: 3px solid #172033; outline-offset: 4px; }
        .error-footer { border-top: 1px solid #f0dfdc; text-align: center; color: #475569; font-size: 14px; }
        @media (max-width: 420px) { .error-actions { flex-direction: column; } }
    </style>
</head>
<body>
    {{-- Keep this error view independent of database-backed navigation composers. --}}
    <header class="error-header">
        <a href="{{ route('home') }}"><img src="{{ asset('images/header-logo.png') }}" alt="Shabdd Travels home"></a>
    </header>
    <main class="error-main">
        <section class="error-panel" aria-labelledby="error-title">
            <p class="error-code">404</p>
            <h1 id="error-title">Page not found</h1>
            <p class="error-description">The page you are looking for may have moved or no longer exists. Your next journey is still waiting.</p>
            <nav class="error-actions" aria-label="Find your way back">
                <a class="error-primary" href="{{ route('home') }}">Back to Home</a>
                <a href="{{ route('packages.index') }}">Explore Packages</a>
            </nav>
        </section>
    </main>
    <footer class="error-footer">Shabdd Travels</footer>
</body>
</html>
