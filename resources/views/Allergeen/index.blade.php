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

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <meta http-equiv="refresh" content="3;url={{ route('Allergeen.index') }}">
    @elseif (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <meta http-equiv="refresh" content="3;url={{ route('Allergeen.index') }}">
    @endif

        <a href="{{ route('Allergeen.create') }}" class="btn btn-primary mb-3">Nieuw allergeen</a>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Naam</th>
                <th>Omschrijving</th>
                <th>Verwijder</th>
                <th>Wijzig</th>
                
            </tr>
        </thead>
        <tbody>
            @forelse ($allergenen as $allergen)
                <tr>
                    <td>{{ $allergen->Id }}</td>
                    <td>{{ $allergen->Naam }}</td>
                    <td>{{ $allergen->Omschrijving }}</td>
                    <td>
                        <form action="{{ route('Allergeen.destroy', $allergen->Id) }}" method="POST"
                              onsubmit="return confirm('Weet je zeker dat je dit allergeen wilt verwijderen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Verwijderen</button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('Allergeen.edit', $allergen->Id) }}" class="btn btn-warning">Wijzig</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Geen allergenen gevonden.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>




