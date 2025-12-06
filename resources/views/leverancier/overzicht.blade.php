@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Overzicht Leveranciers</h1>

    @if($leveranciers->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            Geen leveranciers beschikbaar.
        </div>
    @else
        <div class="overflow-x-auto shadow-md rounded-lg">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Naam</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Contactpersoon</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Leveranciernummer</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Mobiel</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold">Aantal verschillende producten</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold">Toon producten</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leveranciers as $leverancier)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $leverancier['Naam'] }}</td>
                        <td class="px-6 py-4">{{ $leverancier['ContactPersoon'] }}</td>
                        <td class="px-6 py-4">{{ $leverancier['LeverancierNummer'] }}</td>
                        <td class="px-6 py-4">{{ $leverancier['Mobiel'] }}</td>
                        <td class="px-6 py-4 text-center font-semibold">{{ $leverancier['AantalVerschillendeProducten'] }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('leverancier.products', $leverancier['Id']) }}" 
                               class="inline-flex items-center justify-center w-10 h-10 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition">
                                📦
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="mt-6">
        <a href="/" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Home
        </a>
    </div>
</div>
@endsection
