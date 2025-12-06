@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Levering Product</h1>

    <div class="bg-gray-100 p-6 rounded-lg mb-6">
        <p class="mb-2"><strong>Product:</strong> {{ $product['Naam'] }}</p>
        <p class="mb-2"><strong>Leverancier:</strong> {{ $leverancier['Naam'] }}</p>
        <p class="mb-2"><strong>Contactpersoon:</strong> {{ $leverancier['ContactPersoon'] }}</p>
        <p><strong>Mobiel:</strong> {{ $leverancier['Mobiel'] }}</p>
    </div>

    <form id="deliveryForm" class="bg-white p-6 rounded-lg shadow-md max-w-md">
        @csrf

        <input type="hidden" name="leverancier_id" value="{{ $leverancierId }}">
        <input type="hidden" name="product_id" value="{{ $productId }}">

        <div class="mb-4">
            <label for="aantal" class="block text-gray-700 font-bold mb-2">Aantal producteenheden:</label>
            <input type="number" id="aantal" name="aantal" min="1" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label for="datum_eerstvolgende" class="block text-gray-700 font-bold mb-2">Datum eerstvolgende levering:</label>
            <input type="date" id="datum_eerstvolgende" name="datum_eerstvolgende" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div id="error-message" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"></div>

        <div class="space-x-2">
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                Sla op
            </button>
            <a href="{{ route('leverancier.products', $leverancierId) }}" 
               class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                Terug
            </a>
            <a href="/" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                Home
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('deliveryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = {
        leverancier_id: parseInt(formData.get('leverancier_id')),
        product_id: parseInt(formData.get('product_id')),
        aantal: parseInt(formData.get('aantal')),
        datum_eerstvolgende: formData.get('datum_eerstvolgende')
    };

    fetch("{{ route('delivery.store') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            // Success - redirect
            window.location.href = result.redirectUrl;
        } else {
            // Show error message
            if (result.type === 'inactive') {
                // Product is inactive - show message for 4 seconds then redirect
                document.getElementById('error-message').textContent = result.message;
                document.getElementById('error-message').classList.remove('hidden');
                
                setTimeout(function() {
                    window.location.href = "{{ route('leverancier.products', $leverancierId) }}";
                }, 4000);
            } else {
                // Other error
                document.getElementById('error-message').textContent = result.message;
                document.getElementById('error-message').classList.remove('hidden');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('error-message').textContent = 'Er is een fout opgetreden';
        document.getElementById('error-message').classList.remove('hidden');
    });
});
</script>
@endsection
