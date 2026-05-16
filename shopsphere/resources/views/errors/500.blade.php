<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShopSphere is warming up</title>
    <style>
        body {
            align-items: center;
            background: #f7faf7;
            color: #132018;
            display: flex;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            justify-content: center;
            margin: 0;
            min-height: 100vh;
        }

        main {
            max-width: 560px;
            padding: 32px;
            text-align: center;
        }

        h1 {
            color: #d8344f;
            font-size: clamp(2rem, 7vw, 4rem);
            line-height: 1;
            margin: 0 0 16px;
        }

        p {
            color: #52615a;
            font-size: 1.05rem;
            line-height: 1.7;
            margin: 0 auto 24px;
        }

        a {
            background: #183d2d;
            border-radius: 999px;
            color: #fff;
            display: inline-flex;
            font-weight: 700;
            padding: 12px 20px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main>
        <h1>500</h1>
        <p>ShopSphere hit a temporary server issue. Please refresh the page, or return to the storefront.</p>
        <a href="{{ url('/') }}">Back to ShopSphere</a>
    </main>
</body>
</html>
