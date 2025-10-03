@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergenen pagina</title>
</head>
<body>
    <div class="container d-flex justify-content-center">

        <div class="col-md-8">

            <h1>{{ $title }}</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                           <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('Allergeen.update', $allergenen->Id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="Naam" class="form-label">Naam</label>
                    <input type="text" class="form-control" id="Naam" name="Naam" value="{{ old('Naam', $allergenen->Naam) }}" required>
                    <div class="form-text">Vul hier de naam van het allergeen in.</div>
                </div>

                <div class="mb-3">
                    <label for="Omschrijving" class="form-label">Omschrijving</label>
                    <textarea class="form-control" id="Omschrijving" name="Omschrijving" rows="3" required>{{ old('Omschrijving', $allergenen->Omschrijving) }}</textarea>
                    <div class="form-text">Vul hier een korte omschrijving van het allergeen in.</div>
                </div>

                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('Allergeen.index') }}" class="btn btn-secondary">Annuleren</a>
            </form>
        </div>
    </div>
</body>

                  
   

