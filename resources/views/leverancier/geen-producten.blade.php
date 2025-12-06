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

    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "{{ route('leverancier.index') }}";
        }, 3000);
    </script>

    <div class="mt-6">
        <a href="{{ route('leverancier.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Terug
        </a>
    </div>
</div>
@endsection
