<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Levering Product</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Levering Product</h1>

        <div class="card mb-4">
            <div class="card-body">
                <p class="mb-1"><strong>Product:</strong> {{ $product['Naam'] }}</p>
                <p class="mb-1"><strong>Leverancier:</strong> {{ $leverancier['Naam'] }}</p>
                <p class="mb-1"><strong>Contactpersoon:</strong> {{ $leverancier['ContactPersoon'] }}</p>
                <p class="mb-0"><strong>Mobiel:</strong> {{ $leverancier['Mobiel'] }}</p>
            </div>
        </div>

        <form id="deliveryForm" class="card p-3" style="max-width: 480px;">
            @csrf

            <input type="hidden" name="leverancier_id" value="{{ $leverancierId }}">
            <input type="hidden" name="product_id" value="{{ $productId }}">

            <div class="mb-3">
                <label for="aantal" class="form-label">Aantal producteenheden</label>
                <input type="number" id="aantal" name="aantal" min="1" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="datum_eerstvolgende" class="form-label">Datum eerstvolgende levering</label>
                <input type="date" id="datum_eerstvolgende" name="datum_eerstvolgende" required class="form-control">
            </div>

            <div id="error-message" class="alert alert-danger d-none mb-3"></div>
            <div id="success-message" class="alert alert-success d-none mb-3"></div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Sla op</button>
                <a href="{{ route('leverancier.products', $leverancierId) }}" class="btn btn-primary">Terug</a>
                <a href="/" class="btn btn-secondary">Home</a>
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

        console.log('Sending data:', data);

        fetch("{{ route('delivery.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || 'Server error');
                });
            }
            return response.json();
        })
        .then(result => {
            console.log('Result:', result);
            if (result.success) {
                const success = document.getElementById('success-message');
                success.textContent = 'Levering opgeslagen! Je wordt doorgestuurd...';
                success.classList.remove('d-none');
                setTimeout(() => {
                    window.location.href = result.redirectUrl;
                }, 1000);
            } else {
                const err = document.getElementById('error-message');
                if (result.type === 'inactive') {
                    err.textContent = result.message;
                    err.classList.remove('d-none');
                    setTimeout(function() {
                        window.location.href = "{{ route('leverancier.products', $leverancierId) }}";
                    }, 4000);
                } else {
                    err.textContent = result.message;
                    err.classList.remove('d-none');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            const err = document.getElementById('error-message');
            err.textContent = 'Er is een fout opgetreden: ' + error.message;
            err.classList.remove('d-none');
        });
    });
    </script>
</body>
</html>
