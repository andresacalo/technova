<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technova - Catálogo Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ml-blue: #3483fa;
            --ml-blue-strong: #1f66d1;
            --ink: #0f172a;
            --muted: #6b7280;
            --bg: #eef3fb;
        }
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            min-height: 100vh;
            color: var(--ink);
        }
        .topbar {
            background: linear-gradient(90deg, var(--ml-blue), var(--ml-blue-strong));
            padding: 12px 0;
            box-shadow: 0 8px 18px rgba(0,0,0,0.12);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .search-box {
            background: #fff;
            border-radius: 12px;
            padding: 10px 14px;
            box-shadow: inset 0 0 0 1px rgba(0,0,0,0.03);
        }
        .category-chip {
            border-radius: 999px;
            padding: 8px 14px;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.06);
            color: var(--ink);
            text-decoration: none;
            font-weight: 600;
        }
        .category-chip:hover { background: #f1f5f9; }
        .hero-card {
            background: linear-gradient(120deg, var(--ml-blue), var(--ml-blue-strong));
            color: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .metric-card, .product-card, .empty-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 22px rgba(0,0,0,0.05);
        }
        .metric-card { padding: 16px 18px; }
        .product-card { transition: transform .2s ease, box-shadow .2s ease; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.08); }
        .badge-soft { background: rgba(52,131,250,0.12); color: var(--ml-blue); }
        .product-thumb { width: 140px; height: 140px; object-fit: cover; border-radius: 14px; background: #eef1f5; }
        .price { color: #0b2c6e; }
        .filter-chip {
            background: #fff;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 12px;
            padding: 8px 12px;
            font-weight: 600;
            color: #111827;
        }
    </style>
</head>
<body>
@php
    use Illuminate\Support\Str;
@endphp
<header class="topbar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2 fw-bold text-white">
            <i class="bi bi-cpu fs-4"></i> <span>Technova Market</span>
        </div>
        <div class="flex-grow-1" style="max-width:720px;">
            <form action="/products" method="GET">
                <input type="hidden" name="categoria" value="{{ $categoria ?? 'Todo' }}">
                <div class="search-box d-flex align-items-center gap-2">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" name="buscar" value="{{ $buscar }}" class="form-control border-0 p-0" placeholder="Buscar laptops, monitores, teclados, audífonos...">
                    <button type="submit" class="btn btn-link text-decoration-none text-muted px-2"><i class="bi bi-arrow-right-circle"></i></button>
                </div>
            </form>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="/products/create" class="btn btn-light fw-semibold"><i class="bi bi-plus-lg me-1"></i> Publicar</a>
            <a href="/products" class="btn btn-outline-light fw-semibold"><i class="bi bi-grid"></i></a>
        </div>
    </div>
    <div class="container mt-3 mb-1 d-flex flex-wrap gap-2">
        @foreach(['Todo','Laptops','Periféricos','Videojuegos','Audio','Monitores','Hogar inteligente','Accesorios'] as $cat)
            @php $active = ($categoria ?? 'Todo') === $cat; @endphp
            <a href="/products?categoria={{ urlencode($cat) }}{{ $buscar ? '&buscar='.urlencode($buscar) : '' }}" class="category-chip {{ $active ? 'fw-bold' : '' }}" style="{{ $active ? 'background:#e8f1ff;border-color:#cfe0ff;' : '' }}">{{ $cat }}</a>
        @endforeach
    </div>
</header>

<main class="container py-4">
    <div class="hero-card mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <p class="mb-1 text-uppercase fw-semibold" style="letter-spacing:1px;">Ofertas Tech</p>
            <h1 class="fw-bold mb-1">Tecnología lista para enviar</h1>
            <p class="mb-0">Compra y vende productos tecnológicos con la rapidez de un marketplace.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-light fw-semibold text-dark"><i class="bi bi-lightning-charge-fill me-1"></i> Ofertas relámpago</button>
            <a href="/products/create" class="btn btn-outline-light fw-semibold text-white border-white">Subir producto</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="metric-card"><p class="text-muted small mb-1">Productos</p><h3 class="fw-bold mb-0">{{ $products->count() }}</h3></div></div>
        <div class="col-6 col-md-3"><div class="metric-card"><p class="text-muted small mb-1">Stock total</p><h3 class="fw-bold mb-0">{{ number_format($products->sum('stock')) }}</h3></div></div>
        <div class="col-6 col-md-3"><div class="metric-card"><p class="text-muted small mb-1">Precio promedio</p><h3 class="fw-bold mb-0">${{ $products->count() ? number_format($products->avg('price'), 2) : '0.00' }}</h3></div></div>
        <div class="col-6 col-md-3"><div class="metric-card"><p class="text-muted small mb-1">Categorías</p><h3 class="fw-bold mb-0">{{ $products->pluck('category')->filter()->unique()->count() }}</h3></div></div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach(['Todo','Videojuegos','Audio','Monitores','Periféricos','Hogar inteligente'] as $filter)
            @php $active = ($categoria ?? 'Todo') === $filter; @endphp
            <a href="/products?categoria={{ urlencode($filter) }}{{ $buscar ? '&buscar='.urlencode($buscar) : '' }}" class="filter-chip {{ $active ? 'fw-bold' : '' }}" style="{{ $active ? 'background:#e8f1ff;border-color:#cfe0ff;' : '' }}">{{ $filter }}</a>
        @endforeach
    </div>

    @if($products->isEmpty())
        <div class="empty-card p-5 text-center">
            <p class="fs-5 mb-2">No hay productos publicados.</p>
            <p class="text-muted mb-3">Sube el primero para empezar a vender.</p>
            <a href="/products/create" class="btn btn-primary">Crear producto</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $p)
                @php
                    $img = $p->image
                        ? (Str::startsWith($p->image, ['http', 'https', '//'])
                            ? $p->image
                            : asset('storage/'.$p->image))
                        : 'https://via.placeholder.com/240x240.png?text=Tech';
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card product-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge badge-soft rounded-pill">{{ $p->category ?: 'Tecnología' }}</span>
                                <small class="text-muted">ID #{{ $p->id }}</small>
                            </div>
                            <div class="d-flex gap-3 align-items-start flex-wrap">
                                <img src="{{ $img }}" alt="{{ $p->name }}" class="product-thumb">
                                <div class="flex-grow-1">
                                    <h5 class="fw-semibold mb-1">{{ $p->name }}</h5>
                                    <p class="text-muted small mb-3">{{ Str::limit($p->description, 110) ?: 'Sin descripción' }}</p>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <div class="fw-bold fs-4 mb-0 price">${{ number_format($p->price, 2) }}</div>
                                            <small class="text-muted">Stock: {{ $p->stock ?? 0 }}</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('products.checkout', $p->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-bag-check"></i> Comprar</a>
                                            <a href="/products/{{ $p->id }}/edit" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
                                            <form action="/products/{{ $p->id }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
</body>
</html>
