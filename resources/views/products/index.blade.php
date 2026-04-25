<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dadi Tentrem - Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-black text-white min-h-screen">

<!-- NAVBAR -->
<nav class="flex items-center justify-between px-10 py-5
bg-gradient-to-b from-black/90 to-transparent
fixed top-0 w-full z-50
shadow-[0_4px_20px_rgba(120,120,120,0.25)]
backdrop-blur-md border-b border-zinc-800">

<div class="text-3xl font-bold text-green-500">
Dadi Tentrem
</div>

<div class="flex gap-3 items-center">
<a href="/product/create"
class="bg-green-600 hover:bg-green-700 px-5 py-2 rounded-full font-semibold shadow-md">
+ Tambah Produk
</a>
</div>
</nav>

<!-- CONTENT -->
<div class="px-10 py-24">

<h2 class="text-3xl font-bold mb-6">Daftar Produk</h2>

<!-- TOP BAR -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

<input type="text" id="searchInput" onkeyup="searchTable()"
placeholder="🔍 Cari produk..."
class="w-full md:w-1/3 px-4 py-2 rounded-lg bg-zinc-900 border border-zinc-700 text-white">

<a href="/product-export-pdf"
class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded-full font-semibold shadow-md">
⬇ PDF
</a>

</div>

@if($products->count() == 0)
<p class="text-gray-400">Belum ada produk</p>
@endif

<!-- TABLE -->
<div class="overflow-x-auto">

<table id="productTable" class="w-full text-sm text-left text-gray-300">

<thead class="text-xs text-gray-400 uppercase bg-zinc-900">
<tr>

<th class="px-6 py-3 cursor-pointer" onclick="sortTable(0)">Nama Produk ↕</th>
<th class="px-6 py-3">Deskripsi</th>
<th class="px-6 py-3 cursor-pointer" onclick="sortTable(2)">Harga ↕</th>
<th class="px-6 py-3 cursor-pointer" onclick="sortTable(3)">Stok ↕</th>
<th class="px-6 py-3">Created</th>
<th class="px-6 py-3">Updated</th>
<th class="px-6 py-3 text-center">Aksi</th>

</tr>
</thead>

<tbody>

@foreach($products as $product)
<tr class="bg-zinc-900 border-b border-zinc-800 hover:bg-zinc-800">

<td class="px-6 py-4 font-semibold text-white">
{{ $product->nama_produk }}
</td>

<td class="px-6 py-4 text-gray-400 max-w-xs truncate">
{{ $product->deskripsi }}
</td>

<td class="px-6 py-4 text-green-400 font-semibold">
Rp {{ number_format($product->harga,0,',','.') }}
</td>

<td class="px-6 py-4">
{{ $product->stok }}
</td>

<td class="px-6 py-4 text-gray-400 text-xs">
{{ $product->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
</td>

<td class="px-6 py-4 text-gray-500 text-xs">
{{ $product->updated_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
</td>

<td class="px-6 py-4">
<div class="flex gap-2 justify-center">

<a href="/product/{{ $product->id }}"
class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-xs">
Detail
</a>

<a href="/product/{{ $product->id }}/edit"
class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded text-xs text-black font-semibold">
Edit
</a>

<form id="delete-form-{{ $product->id }}"
action="/product/{{ $product->id }}"
method="POST">
@csrf
@method('DELETE')

<button type="button"
onclick="confirmDelete({{ $product->id }})"
class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-xs">
Delete
</button>

</form>

</div>
</td>

</tr>
@endforeach

</tbody>
</table>

</div>

<!-- PAGINATION (KANAN BAWAH) -->
<div class="flex justify-end mt-6">
    <div class="bg-zinc-900 px-4 py-2 rounded-lg">
        {{ $products->links() }}
    </div>
</div>

</div>

<!-- SUCCESS -->
@if(session('success'))
<script>
Swal.fire({
icon:'success',
title:'Berhasil',
text:'{{ session("success") }}',
background:'#18181b',
color:'#fff',
confirmButtonColor:'#22c55e'
});
</script>
@endif

<!-- DELETE -->
<script>
function confirmDelete(id){
Swal.fire({
title:'Hapus Produk?',
text:'Data akan dihapus permanen.',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#dc2626',
cancelButtonColor:'#52525b',
confirmButtonText:'Ya, Hapus',
cancelButtonText:'Batal',
background:'#18181b',
color:'#fff'
}).then((result)=>{
if(result.isConfirmed){
document.getElementById('delete-form-'+id).submit();
}
});
}
</script>

<!-- SEARCH -->
<script>
function searchTable() {
let input = document.getElementById("searchInput");
let filter = input.value.toLowerCase();
let table = document.getElementById("productTable");
let tr = table.getElementsByTagName("tr");

for (let i = 1; i < tr.length; i++) {
let rowText = tr[i].textContent.toLowerCase();
tr[i].style.display = rowText.includes(filter) ? "" : "none";
}
}
</script>

<!-- SORT -->
<script>
function sortTable(colIndex) {
let table = document.getElementById("productTable");
let rows = Array.from(table.rows).slice(1);
let asc = table.getAttribute("data-sort") !== "asc";

rows.sort((a, b) => {
let A = a.cells[colIndex].innerText.replace(/[^0-9]/g,'');
let B = b.cells[colIndex].innerText.replace(/[^0-9]/g,'');

if (!isNaN(A) && !isNaN(B) && A !== '' && B !== '') {
return asc ? A - B : B - A;
}

return asc
? a.cells[colIndex].innerText.localeCompare(b.cells[colIndex].innerText)
: b.cells[colIndex].innerText.localeCompare(a.cells[colIndex].innerText);
});

rows.forEach(row => table.tBodies[0].appendChild(row));
table.setAttribute("data-sort", asc ? "asc" : "desc");
}
</script>

</body>
</html>