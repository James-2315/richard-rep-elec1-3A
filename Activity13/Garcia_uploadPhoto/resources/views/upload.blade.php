<!DOCTYPE html>
<html>
<head>
    <title>Laravel Image Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h1 class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('photos.index') }}" class="btn btn-secondary">Go to Gallery</a>
    </h1>

    <h1 class="mb-4">Single Image Upload</h1>
    <form action="{{ route('photos.store.single') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <input type="file" name="image" class="form-control mb-2" required>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <h1 class="mb-4">Multiple Images Upload</h1>
    <form action="{{ route('photos.store.multiple') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="images[]" class="form-control mb-2" multiple required>
        <button type="submit" class="btn btn-success">Upload Multiple</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success mt-4">{{ session('success') }}</div>
    @endif

</body>
</html>
