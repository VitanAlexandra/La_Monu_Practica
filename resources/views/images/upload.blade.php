<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrare Imagini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4">Administrare Imagini</h1>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('images.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="category" class="form-label">Categoria imagine</label>
                        <select id="category" name="category" class="form-select">
                            @foreach($categories as $path => $label)
                                <option value="{{ $path }}" @selected(old('category') === $path)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="image" class="form-label">Alege fișierul</label>
                        <input id="image" type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Încarcă imagine</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="accordion" id="imageCategories">
        @foreach($categories as $path => $label)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-{{ md5($path) }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ md5($path) }}" aria-expanded="false" aria-controls="collapse-{{ md5($path) }}">
                        {{ $label }} ({{ count($images[$path] ?? []) }})
                    </button>
                </h2>
                <div id="collapse-{{ md5($path) }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ md5($path) }}" data-bs-parent="#imageCategories">
                    <div class="accordion-body">
                        @if(!empty($images[$path]) && count($images[$path]) > 0)
                            <div class="row g-3">
                                @foreach($images[$path] as $filename)
                                    <div class="col-6 col-md-3">
                                        <div class="card">
                                            <img src="{{ asset('images/' . $path . '/' . $filename) }}" class="card-img-top" alt="{{ $filename }}">
                                            <div class="card-body p-2">
                                                <p class="small text-truncate mb-0">{{ $filename }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="mb-0">Nu exista imagini încă în această categorie.</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
