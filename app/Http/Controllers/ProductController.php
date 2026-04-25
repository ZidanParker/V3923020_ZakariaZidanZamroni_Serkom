<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Exports\ProductExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    // 📌 LIST PRODUCT (PAGINATION 5 DATA)
    public function index()
    {
        $products = Product::orderBy('nama_produk', 'asc')
            ->paginate(5); // 🔥 penting: 5 data per halaman

        return view('products.index', compact('products'));
    }

    // 📌 CREATE PAGE
    public function create()
    {
        return view('products.create');
    }

    // 📌 STORE DATA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|integer',
            'stok'        => 'required|integer|min:0', // ❗ aman dari minus
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // 📌 SHOW DETAIL
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // 📌 EDIT PAGE
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 📌 UPDATE DATA
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|integer',
            'stok'        => 'required|integer|min:0', // ❗ anti minus
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    // 📌 DELETE
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    // 📌 EXPORT EXCEL
    public function export()
    {
        return Excel::download(new ProductExport, 'produk-dadi-tentrem.xlsx');
    }

    // 📌 EXPORT PDF
    public function exportPdf()
    {
        $products = Product::orderBy('nama_produk', 'asc')->get();

        $pdf = Pdf::loadView('products.pdf', compact('products'));

        return $pdf->download('produk-dadi-tentrem.pdf');
    }
}