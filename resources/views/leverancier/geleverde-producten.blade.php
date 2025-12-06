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

        @if(!$heeftProducten)
            <div class="alert alert-danger mb-3">
                Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = "{{ route('leverancier.index') }}";
                }, 3000);
            </script>
        @else
            @if($producten->isEmpty())
                <div class="alert alert-warning">Geen geleverde producten beschikbaar.</div>
            @else
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Naam product</th>
                            <th>Aantal in Magazijn</th>
                            <th>Verpakkingseenheid</th>
                            <th>Laatste levering</th>
                            <th>Eerstvolgende levering</th>
                            <th class="text-center">Nieuwe levering</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($producten as $product)
                            <tr>
                                <td>{{ $product['ProductNaam'] }}</td>
                                <td class="fw-semibold">{{ $product['AantalInMagazijn'] ?? 'N/A' }}</td>
                                <td>{{ $product['VerpakkingsEenheid'] }} kg</td>
                                <td>{{ \Carbon\Carbon::parse($product['LaasteLevering'])->format('d-m-Y') }}</td>
                                <td>{{ $product['DatumEerstVolgendeLevering'] ? \Carbon\Carbon::parse($product['DatumEerstVolgendeLevering'])->format('d-m-Y') : 'N/A' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('delivery.create', ['leverancierId' => $leverancier['Id'], 'productId' => $product['ProductId']]) }}" class="btn btn-success btn-sm" title="Nieuwe levering">Nieuwe levering</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endif

        <div class="mt-3">
            <a href="{{ route('leverancier.index') }}" class="btn btn-primary me-2">Terug</a>
            <a href="/" class="btn btn-secondary">Home</a>
        </div>
    </div>
</body>
</html>
