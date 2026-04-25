<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dadi Tentrem - Edit Produk</title>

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

<div class="flex gap-6 items-center">

<a href="/"
class="border border-white px-4 py-2 rounded-full hover:bg-white hover:text-black">
Collection
</a>

</div>

</nav>

<!-- FORM -->
<div class="pt-32 pb-16 flex justify-center">

<div class="bg-zinc-900 p-10 rounded-2xl w-full max-w-2xl shadow-2xl">

<h2 class="text-3xl font-bold mb-8 text-center">
Edit Produk
</h2>

<form method="POST" action="/product/{{ $product->id }}" onsubmit="return validateForm()">
@csrf
@method('PUT')

<!-- Nama -->
<label class="block mb-2">Nama Produk</label>
<input type="text"
name="nama_produk"
value="{{ $product->nama_produk }}"
class="w-full bg-zinc-800 p-3 rounded-lg mb-5"
required>

<!-- Deskripsi -->
<label class="block mb-2">Deskripsi</label>
<textarea name="deskripsi"
rows="5"
class="w-full bg-zinc-800 p-3 rounded-lg mb-5"
required>{{ $product->deskripsi }}</textarea>

<!-- Harga -->
<label class="block mb-2">Harga</label>
<input type="number"
name="harga"
id="harga"
value="{{ $product->harga }}"
min="0"
class="w-full bg-zinc-800 p-3 rounded-lg mb-2"
required>

<p id="hargaError" class="text-red-500 text-sm hidden mb-4">
Harga tidak boleh kurang dari 0
</p>

<!-- Stok -->
<label class="block mb-2">Stok</label>
<input type="number"
name="stok"
id="stok"
value="{{ $product->stok }}"
min="0"
class="w-full bg-zinc-800 p-3 rounded-lg mb-2"
required>

<p id="stokError" class="text-red-500 text-sm hidden mb-4">
Stok tidak boleh kurang dari 0
</p>

<!-- BUTTON -->
<div class="flex gap-3 mt-6">

<a href="/"
class="flex-1 border border-white text-center py-3 rounded-lg hover:bg-white hover:text-black">
Cancel
</a>

<button type="submit"
class="flex-1 bg-yellow-500 hover:bg-yellow-600 py-3 rounded-lg font-semibold">
Update Produk
</button>

</div>

</form>

</div>

</div>

<!-- VALIDASI JS -->
<script>
const stok = document.getElementById('stok');
const harga = document.getElementById('harga');

const stokError = document.getElementById('stokError');
const hargaError = document.getElementById('hargaError');

// realtime stok
stok.addEventListener('input', function () {
    if (this.value < 0) {
        stokError.classList.remove('hidden');
        this.value = 0;
    } else {
        stokError.classList.add('hidden');
    }
});

// realtime harga
harga.addEventListener('input', function () {
    if (this.value < 0) {
        hargaError.classList.remove('hidden');
        this.value = 0;
    } else {
        hargaError.classList.add('hidden');
    }
});

// submit validation
function validateForm() {
    if (stok.value < 0 || harga.value < 0) {
        Swal.fire({
            icon: 'error',
            title: 'Data tidak valid',
            text: 'Harga dan stok tidak boleh kurang dari 0',
            background: '#18181b',
            color: '#fff'
        });
        return false;
    }

    return true;
}
</script>

</body>
</html>