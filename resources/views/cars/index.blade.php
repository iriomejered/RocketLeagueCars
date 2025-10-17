<!DOCTYPE html>
<html lang="en">

<head>
    <title>Cars</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>
    <h1>Cars List</h1>
    <ul>
        @foreach ($cars as $car)
            <li>
                <strong>{{ $car->name }}</strong>
                <ul class="details-list">
                    <li>Decal: {{ $car->decal }}</li>
                    <li>Wheels: {{ $car->wheels }}</li>
                    <li>Boost: {{ $car->boost }}</li>
                    <li>Trail: {{ $car->trail }}</li>
                </ul>

                <div class="actions">
                    <a href="{{ route('cars.edit', $car->id) }}" class="btn edit-btn">Editar</a>
                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn delete-btn">Borrar</button>
                    </form>
                </div>
            </li>
        @endforeach

    </ul>
</body>
</html>