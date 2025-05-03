<!DOCTYPE html>
<html>
<head>
    <title>Photo Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h1 class="mb-4 d-flex justify-content-between align-items-center">
    <a href="{{ url('/upload') }}" class="btn btn-primary">Go to Upload</a>
    </h1>

    <h1 class="mb-4">Uploaded Photos</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($photos as $photo)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('images/' . $photo->image) }}" class="card-img-top" alt="Uploaded Photo">
                    <div class="card-body text-center">
                        <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $photos->links() }}
    </div>
</body>
</html>
