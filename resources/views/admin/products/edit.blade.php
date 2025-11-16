<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">✏️ Edit Produk</h1>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold">Nama Produk</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ $product->name }}" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Deskripsi</label>
                <textarea name="description" class="w-full border rounded p-2">{{ $product->description }}</textarea>
            </div>

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold">Harga</label>
                    <input type="number" name="price" class="w-full border rounded p-2" value="{{ $product->price }}" required>
                </div>
                <div>
                    <label class="block font-semibold">Stok</label>
                    <input type="number" name="stock" class="w-full border rounded p-2" value="{{ $product->stock }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Gambar Saat Ini</label>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover rounded mb-3">
                @else
                    <p class="text-gray-500">Tidak ada gambar</p>
                @endif

                <label class="block font-semibold">Ganti Gambar (opsional)</label>
                <input type="file" name="image" class="w-full border rounded p-2">
            </div>

            <div class="flex justify-between mt-6">
                <a href="{{ route('admin.products') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Kembali</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>
