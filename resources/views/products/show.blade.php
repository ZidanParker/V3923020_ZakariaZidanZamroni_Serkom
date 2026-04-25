<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dadi Tentrem - Detail Produk</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-black text-white min-h-screen">

<!-- NAVBAR -->
<nav class="flex items-center justify-between px-10 py-5
bg-gradient-to-b from-black/90 to-transparent
fixed top-0 w-full z-50
backdrop-blur-md border-b border-zinc-800">

<div class="text-3xl font-bold text-green-500">
Dadi Tentrem
</div>

<a href="/"
class="border border-white px-5 py-2 rounded-full hover:bg-white hover:text-black">
Back
</a>

</nav>

<!-- CONTENT -->
<div class="pt-32 pb-16 flex justify-center px-6">

<div class="bg-zinc-900 rounded-3xl shadow-2xl
max-w-5xl w-full overflow-hidden">

<div class="grid md:grid-cols-2 gap-10 p-8">

<!-- LEFT -->
<div class="bg-zinc-800 rounded-2xl p-8 flex flex-col justify-center">

<h1 class="text-4xl font-bold mb-6">
{{ $product->nama_produk }}
</h1>

<p class="text-gray-300 text-lg mb-6 leading-8">
{{ $product->deskripsi }}
</p>

</div>

<!-- RIGHT -->
<div class="bg-gradient-to-br from-zinc-800 to-zinc-900 rounded-2xl p-8 flex flex-col justify-center">

<h2 class="text-2xl font-bold mb-6 border-b border-zinc-700 pb-3">
Detail Produk
</h2>

<div class="space-y-5 text-gray-300">

<div>
<p class="text-sm text-gray-400">Nama Produk</p>
<p class="text-lg font-semibold text-white">
{{ $product->nama_produk }}
</p>
</div>

<div>
<p class="text-sm text-gray-400">Harga</p>
<p class="text-lg font-semibold text-white">
Rp {{ number_format($product->harga,0,',','.') }}
</p>
</div>

<div>
<p class="text-sm text-gray-400">Stok</p>
<p class="text-lg font-semibold text-green-400">
{{ $product->stok }} Unit
</p>
</div>

<!-- 🔥 CREATED WIB -->
<div>
<p class="text-sm text-gray-400">Created</p>
<p class="text-sm text-white">
{{ $product->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
</p>
</div>

<!-- 🔥 UPDATED WIB -->
<div>
<p class="text-sm text-gray-400">Updated</p>
<p class="text-sm text-white">
{{ $product->updated_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
</p>
</div>

<div>
<p class="text-sm text-gray-400">Status</p>

@if($product->stok > 0)
<span class="inline-block mt-1 px-3 py-1 text-sm bg-green-600 rounded-full">
Tersedia
</span>
@else
<span class="inline-block mt-1 px-3 py-1 text-sm bg-red-600 rounded-full">
Habis
</span>
@endif

</div>

</div>

</div>

</div>

<!-- BUTTON -->
<div class="mt-10 flex gap-3 px-8 pb-8">

<a href="/product/{{ $product->id }}/edit"
class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-center py-3 rounded-lg font-semibold text-black">
Edit
</a>

<form id="delete-form" action="/product/{{ $product->id }}" method="POST" class="flex-1">
@csrf
@method('DELETE')

<button type="button"
onclick="confirmDelete()"
class="w-full bg-red-600 hover:bg-red-700 py-3 rounded-lg font-semibold">
Delete
</button>

</form>

</div>

</div>

</div>

<!-- CONFIRM DELETE -->
<script>
function confirmDelete(){
Swal.fire({
title: 'Yakin hapus produk?',
text: "Data akan dihapus permanen!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc2626',
cancelButtonColor: '#6b7280',
confirmButtonText: 'Ya, Hapus',
cancelButtonText: 'Batal',
background: '#18181b',
color: '#fff'
}).then((result) => {
if (result.isConfirmed) {
document.getElementById('delete-form').submit();
}
});
}
</script>

</body>
</html>