<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Baru</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-2xl">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Form Tambah Material Bangunan</h2>

        <form action="/produk/simpan" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Misal: BRG-004">
                    @error('kode_barang') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Misal: Paku Beton 5cm">
                    @error('nama_barang') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                    <select name="kategori" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Material Dasar">Material Dasar</option>
                        <option value="Cat & Pelapis">Cat & Pelapis</option>
                        <option value="Plumbing">Plumbing</option>
                        <option value="Alat Pertukangan">Alat Pertukangan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok Awal</label>
                    <input type="number" name="stok_tersedia" value="{{ old('stok_tersedia') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('stok_tersedia') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan') }}" class="shadow appearance-none border rounded w-full py-2 px-3
                     text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Sak, Dus, Kg">
                    @error('satuan') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga Satuan (Rp)</label>
                <input type="number" name="harga_satuan" value="{{ old('harga_satuan') }}" class="shadow appearance-none border rounded w-full py-2 px-3
                 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('harga_satuan') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between">
                <a href="/katalog" class="text-gray-500 hover:text-gray-800 text-sm">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700
                 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition">
                    Simpan Barang
                </button>
            </div>
        </form>
    </div>

</body> <!--  ambacup -->
</html>