@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergenen pagina</title>
</head>
<body>
    <div class="container">
    <h1>{{ $title }}</h1>
    
        <form  method="POST" action="{{ route('Allergeen.store') }}" >  
            @csrf
            <div class="mb-3">
                <label for="Naam" class="form-label">Naam</label>
                <input type="text" class="form-control" id="Naam" name="Naam" required>
                <div class="form-text">Vul hier de naam van het allergeen in.</div>
            </div>
            <div class="mb-3">
                <label for="Omschrijving" class="form-label">Omschrijving</label>
                <textarea class="form-control" id="Omschrijving" name="Omschrijving" rows="3" required></textarea>
                <div class="form-text">Vul hier een korte omschrijving van het allergeen in.</div>
            </div>


            <button type="submit" class="btn btn-primary">Opslaan</button>
        </form>
</div>
</body>
</html>




