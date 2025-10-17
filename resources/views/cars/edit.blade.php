@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
</head>
<html>
    <h1>Edit Rocket League Car</h1>

    <form method="POST" action="{{ route('cars.update', $car->id) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Car Name:</label>
            <input type="text" id="name" name="name" value="{{ $car->name }}" required>
        </div>
        <div class="form-group">
            <label for="decal">Decal:</label>
            <input type="text" id="decal" name="decal" value="{{ $car->decal }}" required>
        </div>
        <div class="form-group">
            <label for="wheels">Wheels:</label>
            <input type="text" id="wheels" name="wheels" value="{{ $car->wheels }}" required>
        </div>
        <div class="form-group">
            <label for="boost">Boost:</label>
            <input type="text" id="boost" name="boost" value="{{ $car->boost }}" required>
        </div>
        <div class="form-group">
            <label for="trail">Trail:</label>
            <input type="text" id="trail" name="trail" value="{{ $car->trail }}" required>
        </div>
        <button type="submit" class="btn">Update</button>
    </form>
    <a href="{{ route('cars.index') }}" class="back-link">Back to the list</a>
</html>