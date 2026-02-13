<!DOCTYPE html>
<html>
<head>
    <title>News Feed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1 class="text-center mb-4">ព័ត៌មានថ្មីៗ</h1>

    <div class="row">
        @foreach ($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card">
                    @if ($post->image)
                        <img src="/images/{{ $post->image }}" class="card-img-top" alt="Image" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300" class="card-img-top">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                        <small class="text-muted">Post date: {{ $post->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>