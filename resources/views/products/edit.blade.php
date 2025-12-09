<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Technova</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --ml-blue: #3483fa; --ml-blue-strong: #1f66d1; --bg: #eef3fb; --ink: #0f172a; }
        body { font-family: 'Poppins', system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--ink); }
        .hero { background: linear-gradient(120deg, var(--ml-blue), var(--ml-blue-strong)); color: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 12px 28px rgba(0,0,0,0.08); }
        .form-card { border: none; border-radius: 16px; box-shadow: 0 10px 24px rgba(0,0,0,0.08); }
        .img-preview { max-height: 200px; object-fit: cover; border-radius: 12px; }
    </style>
</head>
<body>
@php
    use Illuminate\Support\Str;
@endphp
<div class="container py-5">
    <div class="hero mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <p class="mb-1 text-uppercase fw-semibold" style="letter-spacing: 1px;">Catálogo</p>
            <h1 class="fw-bold mb-0">Editar producto</h1>
            <p class="mb-0">Actualiza la información del artículo tecnológico.</p>
        </div>
        <a href="/products" class="btn btn-light fw-semibold shadow-sm"><i class="bi bi-arrow-left-short me-1"></i> Volver al listado</a>
    </div>

    <div class="card form-card">
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-warning">Revisa los campos resaltados.</div>
            @endif
            <form action="/products/{{ $product->id }}" method="POST" class="row g-3" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="col-12 col-md-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Categoría</label>
                    <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $product->category) }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Stock</label>
                    <input type="number" min="0" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Imagen (hasta 10 MB)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                    @if($product->image)
                        @php
                            $currentImage = Str::startsWith($product->image, ['http', 'https', '//'])
                                ? $product->image
                                : asset('storage/'.$product->image);
                        @endphp
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Imagen actual:</small>
                            <img src="{{ $currentImage }}" alt="{{ $product->name }}" class="img-preview w-100">
                        </div>
                    @endif
                </div>
                <div class="col-12 d-flex gap-2 mt-3">
                    <button class="btn btn-primary px-4" type="submit"><i class="bi bi-save me-1"></i> Actualizar</button>
                    <a href="/products" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
