<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Music Gallery</title>
        <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
        <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="music-container">
            <div class="d-flex justify-content-start">
                <h1 class="fw-bold mb-4 display-4">Music Gallery</h1>
            </div>
            <div class="mb-4">
                <a href="{{ route('music.create') }}" class="add-music-link">Add Music</a>
            </div>

            @foreach($allSongs as $song)
            <div class="music-card shadow-sm">
                <div>
                    <div class="song-title">{{ $song->songtitle }}</div>
                    <div class="song-artist">{{ $song->songartist }}</div>
                    <div class="song-genre">{{ $song->songgenre }}</div>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-outline-dark btn-sm dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                        Actions
                    </button>
                    <ul class="dropdown-menu shadow">
                        <li><a class="dropdown-item" href="{{ route('music.edit', $song->songid) }}">Edit</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('music.destroy', $song->songid) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </body>
</html>