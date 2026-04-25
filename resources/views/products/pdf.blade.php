<!DOCTYPE html>
<html>
<head>
    <title>Export Produk PDF</title>

    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 8px;
            font-size: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

<h2>Data Produk Dadi Tentrem</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Created (WIB)</th>
            <th>Updated (WIB)</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->nama_produk }}</td>
            <td>{{ $product->deskripsi }}</td>
            <td>Rp {{ number_format($product->harga,0,',','.') }}</td>
            <td>{{ $product->stok }}</td>

            <!-- WIB FIX -->
            <td>
                {{ $product->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
            </td>

            <td>
                {{ $product->updated_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>