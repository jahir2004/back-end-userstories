<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geleverde producten</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-2">Geleverde producten</h2>
        <div class="text-muted mb-3">
            <p class="mb-1"><strong>Naam leverancier:</strong> {{ $leverancier['Naam'] }}</p>
            <p class="mb-1"><strong>Contactpersoon:</strong> {{ $leverancier['ContactPersoon'] }}</p>
            <p class="mb-1"><strong>Leveranciernummer:</strong> {{ $leverancier['LeverancierNummer'] }}</p>
            <p class="mb-0"><strong>Mobiel:</strong> {{ $leverancier['Mobiel'] }}</p>
        </div>

        <div class="alert alert-danger mb-3">
            Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
        </div>

        <script>
            setTimeout(function() {
                window.location.href = "{{ route('leverancier.index') }}";
            }, 3000);
        </script>

        <div class="mt-3">
            <a href="{{ route('leverancier.index') }}" class="btn btn-primary">Terug</a>
        </div>
    </div>
</body>
</html>
