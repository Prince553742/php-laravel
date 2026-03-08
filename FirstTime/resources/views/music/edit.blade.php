<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Song</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="music-container">
        <div class="d-flex justify-content-start">
            <h1 class="fw-bold mb-4 display-2">Edit Details</h1>
        </div>

        <form action="{{ route('music.update', $song->songid) }}" method="POST">
            @csrf
            @method('PUT') <div class="form-group">
                <label>Song Title</label>
                <input type="text" name="songtitle" value="{{ $song->songtitle }}" required maxlength="30">
            </div>

            <div class="form-group">
                <label>Song Artist</label>
                <input type="text" name="songartist" value="{{ $song->songartist }}" required maxlength="30">
            </div>

            <div class="form-group">
                <label>Song Genre</label>
                <input type="text" name="songgenre" value="{{ $song->songgenre }}" required>
            </div>

            <div class="mt-4">
                <button type="submit" class="save-btn">Update Song</button>
                <a href="{{ route('music.index') }}" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>