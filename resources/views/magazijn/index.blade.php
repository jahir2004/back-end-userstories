<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overzicht Magazijn Jamin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Overzicht Magazijn Jamin</h1>
        
        @if($producten->count() > 0)
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Barcode</th>
                        <th>Naam</th>
                        <th>Verpakkingseenheid (kg)</th>
                        <th>Aantal Aanwezig</th>
                        <th>Allergenen Info</th>
                        <th>Leverantie Info</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($producten as $product)
                        <tr>
                            <td>{{ $product->Barcode }}</td>
                            <td>{{ $product->Naam }}</td>
                            <td>
                                @if($product->magazijn)
                                    {{ $product->magazijn->VerpakkingsEenheid }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($product->magazijn)
                                    {{ $product->magazijn->AantalAanwezig }}
                                @else
                                    0
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('magazijn.allergenen', $product->Id) }}" 
                                   class="btn btn-danger btn-sm">
                                    Allergenen
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('magazijn.leveringinfo', $product->Id) }}" 
                                   class="btn btn-warning btn-sm">
                                    Leveringen
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-warning text-center">
                Er zijn momenteel geen producten in het magazijn.
            </div>
        @endif
        
        <div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-secondary">
                Terug naar Home
            </a>
        </div>
    </div>
</body>
</html>