@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<html>
    <h1>Add a New Rocket League Car</h1>

    <form method="POST" action="{{ route('cars.store') }}">
        @csrf
        <div class="form-group">
            <label for="name">Car Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="decal">Decal:</label>
            <input type="text" id="decal" name="decal" required>
        </div>
        <div class="form-group">
            <label for="wheels">Wheels:</label>
            <input type="text" id="wheels" name="wheels" required>
        </div>
        <div class="form-group">
            <label for="boost">Boost:</label>
            <input type="text" id="boost" name="boost" required>
        </div>
        <div class="form-group">
            <label for="trail">Trail:</label>
            <input type="text" id="trail" name="trail" required>
        </div>
        <button type="submit" class="btn">Submit</button>
    </form>
    <a href="{{ route('cars.index') }}" class="back-link">Back to the list</a>
</html>