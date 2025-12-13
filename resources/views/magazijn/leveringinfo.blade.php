<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Levering Informatie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @if($geenVoorraad)
    <script>
        setTimeout(function() {
            window.location.href = '{{ route("magazijn.index") }}';
        }, 4000);
    </script>
    @endif
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Levering Informatie</h1>
        
        @if($geenVoorraad)
            <div class="alert alert-warning text-center">
                <p class="mb-2"><strong>Er is van dit product op dit moment geen voorraad aanwezig.</strong></p>
                <p class="mb-2">De verwachte eerstvolgende levering is: <strong>{{ $eerstVolgendeLevering ?? 'Onbekend' }}</strong></p>
                <p class="mb-0"><em>U wordt over 4 seconden doorverwezen...</em></p>
            </div>
        @else
            @if($leverancier)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Leverancier Informatie</h5>
                        <p class="mb-1"><strong>Naam leverancier:</strong> {{ $leverancier['Naam'] ?? '' }}</p>
                        <p class="mb-1"><strong>Contactpersoon leverancier:</strong> {{ $leverancier['ContactPersoon'] ?? '' }}</p>
                        <p class="mb-1"><strong>Leveranciernummer:</strong> {{ $leverancier['LeverancierNummer'] ?? '' }}</p>
                        <p class="mb-0"><strong>Mobiel:</strong> {{ $leverancier['Mobiel'] ?? '' }}</p>
                    </div>
                </div>
            @endif
            
            @if($leveringen->count() > 0)
                <h2 class="h4 mb-3">Leveringen</h2>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Naam Product</th>
                            <th>Datum laatste levering</th>
                            <th>Aantal</th>
                            <th>Eerstvolgende levering</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leveringen as $levering)
                            <tr>
                                <td>{{ $levering['ProductNaam'] }}</td>
                                <td>{{ date('d-m-Y', strtotime($levering['DatumLevering'])) }}</td>
                                <td>{{ $levering['Aantal'] }}</td>
                                <td>
                                    @if(!empty($levering['DatumEerstVolgendeLevering']))
                                        {{ date('d-m-Y', strtotime($levering['DatumEerstVolgendeLevering'])) }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endif
        
        <div class="mt-3">
            <a href="{{ route('magazijn.index') }}" class="btn btn-secondary">
                Terug naar Overzicht
            </a>
        </div>
    </div>
</body>
</html>