<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overzicht Leveranciers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; }
    </style>
    </head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Overzicht Leveranciers</h1>

        @if($leveranciers->isEmpty())
            <div class="alert alert-warning">Geen leveranciers beschikbaar.</div>
        @else
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Naam</th>
                        <th>Contactpersoon</th>
                        <th>Leveranciernummer</th>
                        <th>Mobiel</th>
                        <th class="text-center">Aantal verschillende producten</th>
                        <th class="text-center">Toon producten</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leveranciers as $leverancier)
                        <tr>
                            <td>{{ $leverancier['Naam'] }}</td>
                            <td>{{ $leverancier['ContactPersoon'] }}</td>
                            <td>{{ $leverancier['LeverancierNummer'] }}</td>
                            <td>{{ $leverancier['Mobiel'] }}</td>
                            <td class="text-center fw-semibold">{{ $leverancier['AantalVerschillendeProducten'] }}</td>
                            <td class="text-center">
                                <a href="{{ route('leverancier.products', $leverancier['Id']) }}" class="btn btn-primary btn-sm icon-btn" title="Toon producten">📦</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="mt-3">
            <a href="/" class="btn btn-secondary">Home</a>
        </div>
    </div>
</body>
</html>
