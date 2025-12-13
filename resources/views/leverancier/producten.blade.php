<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Geleverde producten</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="container mt-4">
    <h2>Geleverde producten</h2>
    <p><strong>Naam leverancier:</strong> {{ $leverancier->Naam }}</p>
    <p><strong>Contactpersoon:</strong> {{ $leverancier->ContactPersoon }}</p>
    <p><strong>Leveranciernummer:</strong> {{ $leverancier->LeverancierNummer }}</p>
    <p><strong>Mobiel:</strong> {{ $leverancier->Mobiel }}</p>

    @if ($producten->isEmpty())
        <div class="alert alert-warning">Geen geleverde producten beschikbaar.</div>
    @else
        <table class="table table-hover">
            <thead>
            <tr>
                <th>Product</th>
                <th>Barcode</th>
                <th>In magazijn</th>
                <th>Verpakkings-eenheid</th>
                <th>Laatste levering</th>
                <th>Eerstvolgende levering</th>
                <th>Status</th>
                <th class="text-center">Nieuwe levering</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($producten as $item)
                <tr>
                    <td>{{ $item->ProductNaam }}</td>
                    <td>{{ $item->Barcode }}</td>
                    <td>{{ $item->AantalInMagazijn }}</td>
                    <td>{{ $item->VerpakkingsEenheid }}</td>
                    <td>{{ $item->LaasteLevering ? date('d-m-Y', strtotime($item->LaasteLevering)) : '-' }}</td>
                    <td>{{ $item->DatumEerstVolgendeLevering ? date('d-m-Y', strtotime($item->DatumEerstVolgendeLevering)) : '-' }}</td>
                    <td>
                        @if (isset($item->IsActief) && (int)$item->IsActief === 0)
                            <span class="badge bg-danger">Niet actief</span>
                        @else
                            <span class="badge bg-success">Actief</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a class="btn btn-outline-primary btn-sm"
                           href="{{ route('delivery.create', ['leverancierId' => $leverancierId, 'productId' => $item->ProductId]) }}">+</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <div class="mt-3">
        <a href="{{ route('leverancier.index') }}" class="btn btn-secondary">Terug naar overzicht</a>
    </div>
</div>
</body>
</html>