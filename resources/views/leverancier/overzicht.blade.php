<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Overzicht Leveranciers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            @foreach($leveranciers as $lev)
                <tr>
                    <td>{{ $lev->Naam }}</td>
                    <td>{{ $lev->ContactPersoon }}</td>
                    <td>{{ $lev->LeverancierNummer }}</td>
                    <td>{{ $lev->Mobiel }}</td>
                    <td class="text-center">{{ $lev->AantalVerschillendeProducten }}</td>
                    <td class="text-center">
                        <a href="{{ route('leverancier.products', $lev->Id) }}" class="btn btn-primary btn-sm">
                            Toon producten
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
</body>
</html>

    <div class="mt-3">
        <a href="{{ route('home') }}" class="btn btn-secondary">Terug naar Home</a>
    </div>