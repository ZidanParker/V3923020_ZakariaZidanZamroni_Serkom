<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::all()->map(function ($product) {
            return [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'deskripsi' => $product->deskripsi,
                'harga' => $product->harga,

                // 🔥 XLSX RULE:
                // 0 atau null → kosong
                'stok' => ($product->stok === 0 || $product->stok === null)
                    ? ''
                    : $product->stok,

                // WIB
                'created_at' => $product->created_at
                    ->timezone('Asia/Jakarta')
                    ->format('d M Y H:i'),

                'updated_at' => $product->updated_at
                    ->timezone('Asia/Jakarta')
                    ->format('d M Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Deskripsi',
            'Harga',
            'Stok',
            'Created',
            'Updated',
        ];
    }
}