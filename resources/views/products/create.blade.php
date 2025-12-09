<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto - Technova</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ml-blue: #3483fa;
            --ml-blue-strong: #1f66d1;
            --bg: #eef3fb;
            --ink: #0f172a;
        }
        body { font-family: 'Poppins', system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--ink); }
        .hero { background: linear-gradient(120deg, var(--ml-blue), var(--ml-blue-strong)); color: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 12px 28px rgba(0,0,0,0.08); }
        .form-card { border: none; border-radius: 16px; box-shadow: 0 10px 24px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="hero mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <p class="mb-1 text-uppercase fw-semibold" style="letter-spacing: 1px;">Catálogo</p>
            <h1 class="fw-bold mb-0">Crear producto</h1>
            <p class="mb-0">Publica un nuevo artículo tecnológico para vender en línea.</p>
        </div>
        <a href="/products" class="btn btn-light fw-semibold shadow-sm"><i class="bi bi-arrow-left-short me-1"></i> Volver al listado</a>
    </div>

    <div class="card form-card">
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-warning">Revisa los campos resaltados.</div>
            @endif
            <form action="/products" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-12 col-md-6">
                    <label class="form-label">Nombre</label>
                    <input name="name" class="form-control @error('name') is-invalid @enderror" required placeholder="Ej. Teclado mecánico" value="{{ old('name') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Precio</label>
                    <input name="price" type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" required placeholder="0.00" value="{{ old('price') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Categoría</label>
                    <input name="category" class="form-control @error('category') is-invalid @enderror" placeholder="Ej. Periféricos" value="{{ old('category') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Stock</label>
                    <input name="stock" type="number" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Detalles, materiales, compatibilidad...">{{ old('description') }}</textarea>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Imagen (hasta 10 MB)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                </div>
                <div class="col-12 d-flex gap-2 mt-3">
                    <button class="btn btn-primary px-4" type="submit"><i class="bi bi-cloud-upload me-1"></i> Guardar producto</button>
                    <a href="/products" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
