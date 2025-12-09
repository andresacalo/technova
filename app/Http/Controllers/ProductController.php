<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categoria = $request->query('categoria', 'Todo');
        $buscar = trim((string) $request->query('buscar', ''));

        $products = Product::query();

        if ($categoria && strtolower($categoria) !== 'todo') {
            $products->where('category', 'like', '%' . $categoria . '%');
        }

        if ($buscar !== '') {
            $terms = preg_split('/\s+/', $buscar);
            foreach ($terms as $term) {
                if ($term === '') {
                    continue;
                }
                $products->where(function ($q) use ($term) {
                    $q->where('name', 'like', '%' . $term . '%')
                      ->orWhere('description', 'like', '%' . $term . '%')
                      ->orWhere('category', 'like', '%' . $term . '%');
                });
            }
        }

        $products = $products->get();

        return view('products.index', [
            'products' => $products,
            'categoria' => $categoria,
            'buscar' => $buscar,
        ]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'stock' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:191',
            // allow images up to 10 MB
            'image' => 'nullable|image|max:10240'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['stock'] = $data['stock'] ?? 0;

        Product::create($data);
        return redirect('/products')->with('success', 'Producto creado!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * (Optional) Show a product detail. Currently redirect back to index to avoid 404 when hitting /products/{id}.
     */
    public function show($id)
    {
        return redirect()->route('products.index');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'stock' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:191',
            // allow images up to 10 MB
            'image' => 'nullable|image|max:10240'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['stock'] = $data['stock'] ?? 0;

        $product->update($data);
        return redirect('/products')->with('success', 'Producto actualizado!');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/products')->with('success', 'Producto eliminado!');
    }

    public function checkout($id)
    {
        $product = Product::findOrFail($id);
        return view('checkout', compact('product'));
    }

    public function processCheckout(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'payment_method' => 'required|in:nequi,tarjeta,pse,efecty',
            'nombre' => 'required|string|max:191',
            'email' => 'required|email',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'required|string|max:191',
            'codigo_postal' => 'nullable|string|max:20',
        ]);

        // Aquí iría la integración real con la pasarela. Simulamos éxito.
        return redirect('/products')->with('success', 'Pago realizado con ' . ucfirst($data['payment_method']) . ' para el producto ID ' . $data['product_id']);
    }
}
