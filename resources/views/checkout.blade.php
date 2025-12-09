<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Technova</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --ml-blue: #3483fa; --ml-blue-strong: #1f66d1; --bg: #eef3fb; --ink:#0f172a; }
        body { background: var(--bg); color: var(--ink); font-family: 'Poppins', system-ui, sans-serif; }
        .card { border: none; border-radius: 16px; box-shadow: 0 10px 24px rgba(0,0,0,0.08); }
        .hero { background: linear-gradient(120deg, var(--ml-blue), var(--ml-blue-strong)); color: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 12px 28px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="hero mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <p class="mb-1 text-uppercase fw-semibold" style="letter-spacing:1px;">Checkout</p>
            <h1 class="fw-bold mb-1">Finaliza tu compra</h1>
            <p class="mb-0">Selecciona un medio de pago y confirma tu pedido.</p>
        </div>
        <a href="/products" class="btn btn-light fw-semibold"><i class="bi bi-arrow-left-short me-1"></i> Volver</a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-3">Resumen del producto</h5>
                <div class="d-flex align-items-start gap-3">
                    @php
                        $img = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : 'https://via.placeholder.com/200x200.png?text=Tech';
                    @endphp
                    <img src="{{ $img }}" alt="{{ $product->name }}" class="rounded" style="width:120px;height:120px;object-fit:cover;">
                    <div>
                        <h6 class="fw-semibold mb-1">{{ $product->name }}</h6>
                        <p class="text-muted small mb-2">{{ $product->category ?: 'Tecnología' }}</p>
                        <p class="fw-bold fs-4 mb-0">${{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-3">Método de pago y envío</h5>
                <form action="{{ route('products.processCheckout') }}" method="POST" class="row g-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="col-12">
                        <label class="form-label">Nombre y apellidos</label>
                        <input type="text" name="nombre" class="form-control" required placeholder="Tu nombre completo">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required placeholder="tucorreo@mail.com">
                    </div>
                    <div class="col-12 col-md-8">
                        <label class="form-label">Dirección de envío</label>
                        <input type="text" name="direccion" class="form-control" required placeholder="Calle 123 #45-67, apto 301">
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Ciudad</label>
                        <input type="text" name="ciudad" class="form-control" required placeholder="Ciudad">
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Código postal</label>
                        <input type="text" name="codigo_postal" class="form-control" placeholder="Opcional">
                    </div>
                    <div class="col-12">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay-nequi" value="nequi" checked>
                            <label class="form-check-label" for="pay-nequi">Nequi</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay-tarjeta" value="tarjeta">
                            <label class="form-check-label" for="pay-tarjeta">Tarjeta de crédito o débito</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay-pse" value="pse">
                            <label class="form-check-label" for="pay-pse">PSE / Transferencia bancaria</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay-efecty" value="efecty">
                            <label class="form-check-label" for="pay-efecty">Efecty / Pago en punto</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-bag-check me-1"></i> Confirmar pago</button>
                        <a href="/products" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
