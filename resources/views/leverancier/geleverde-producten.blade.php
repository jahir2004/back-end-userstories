@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-2">Geleverde producten</h2>
    <div class="text-gray-600 mb-6">
        <p><strong>Naam leverancier:</strong> {{ $leverancier['Naam'] }}</p>
        <p><strong>Contactpersoon:</strong> {{ $leverancier['ContactPersoon'] }}</p>
        <p><strong>Leveranciernummer:</strong> {{ $leverancier['LeverancierNummer'] }}</p>
        <p><strong>Mobiel:</strong> {{ $leverancier['Mobiel'] }}</p>
    </div>

    @if(!$heeftProducten)
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
        </div>
        <script>
            setTimeout(function() {
                window.location.href = "{{ route('leverancier.index') }}";
            }, 3000);
        </script>
    @else
        @if($producten->isEmpty())
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                Geen geleverde producten beschikbaar.
            </div>
        @else
            <div class="overflow-x-auto shadow-md rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Naam product</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Aantal in Magazijn</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Verpakkingseenheid</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Laatste levering</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Eerstvolgende levering</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Nieuwe levering</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($producten as $product)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $product['ProductNaam'] }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $product['AantalInMagazijn'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $product['VerpakkingsEenheid'] }} kg</td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($product['LaasteLevering'])->format('d-m-Y') }}</td>
                            <td class="px-6 py-4">{{ $product['DatumEerstVolgendeLevering'] ? \Carbon\Carbon::parse($product['DatumEerstVolgendeLevering'])->format('d-m-Y') : 'N/A' }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('delivery.create', ['leverancierId' => $leverancier['Id'], 'productId' => $product['ProductId']]) }}" 
                                   class="inline-flex items-center justify-center w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-lg transition">
                                    ➕
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    <div class="mt-6 space-x-2">
        <a href="{{ route('leverancier.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Terug
        </a>
        <a href="/" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Home
        </a>
    </div>
</div>
@endsection
