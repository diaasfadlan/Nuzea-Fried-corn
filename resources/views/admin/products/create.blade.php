<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Tambah Produk</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold">Nama Produk</label>
                <input type="text" name="name" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Deskripsi</label>
                <textarea name="description" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold">Harga</label>
                    <input type="number" name="price" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block font-semibold">Stok</label>
                    <input type="number" name="stock" class="w-full border rounded p-2" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Gambar Produk</label>
                <input type="file" name="image" class="w-full border rounded p-2">
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.products') }}" class="px-4 py-2 bg-gray-600 text-white rounded">Kembali</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
