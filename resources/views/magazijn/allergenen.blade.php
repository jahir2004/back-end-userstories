<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overzicht Allergenen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @if(!$heeftAllergenen)
    <script>
        setTimeout(function() {
            window.location.href = '{{ route("magazijn.index") }}';
        }, 4000);
    </script>
    @endif
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Overzicht Allergenen</h1>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Product Informatie</h5>
                <p class="mb-1"><strong>Naam:</strong> {{ $product->Naam }}</p>
                <p class="mb-0"><strong>Barcode:</strong> {{ $product->Barcode }}</p>
            </div>
        </div>
        
        @if(!$heeftAllergenen)
            <div class="alert alert-success text-center">
                <p class="mb-2"><strong>In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken</strong></p>
                <p class="mb-0"><em>U wordt over 4 seconden doorverwezen...</em></p>
            </div>
        @else
            <h2 class="h4 mb-3">Allergenen in dit product</h2>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Naam</th>
                        <th>Omschrijving</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allergenen as $allergeen)
                        <tr>
                            <td><strong>{{ $allergeen->Naam }}</strong></td>
                            <td>{{ $allergeen->Omschrijving }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        
        <div class="mt-3">
            <a href="{{ route('magazijn.index') }}" class="btn btn-secondary">
                Terug naar Overzicht
            </a>
        </div>
    </div>
</body>
</html>