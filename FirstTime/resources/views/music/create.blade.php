<!DOCTYPE html>
<html>
<head>
    <title>Add New Song</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Add New Song</h1>
    <form action="{{ route('music.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Song Title:</label>
            <input type="text" name="songtitle" required maxlength="30">
        </div>
        <div class="form-group">
            <label>Song Artist:</label>
            <input type="text" name="songartist" required maxlength="30">
        </div>
        <div class="form-group">
            <label>Song Genre:</label>
            <input type="text" name="songgenre" required maxlength="30">
        </div>
        <button type="submit" class="save-btn">Save Song</button>
        <a href="{{ route('music.index') }}" class="cancel-btn">Cancel</a>
    </form>
</body>
</html>