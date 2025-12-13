<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Levering product</title>
    <meta http-equiv="refresh" content="{{ ($redirectDelayMs ?? 4000) / 1000 }};url={{ $redirectUrl }}">
    <style>
        body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
        .alert { border: 1px solid #f5c2c7; background: #f8d7da; color: #842029; padding: 1rem; border-radius: 6px; }
        .small { color: #555; margin-top: .75rem; }
    </style>
</head>
<body>
    <div class="alert">
        {{ $message }}
    </div>
    <div class="small">Je wordt automatisch teruggestuurd naar het overzicht van geleverde producten...</div>
    <p><a href="{{ $redirectUrl }}">Klik hier als je niet wilt wachten.</a></p>
</body>
</html>