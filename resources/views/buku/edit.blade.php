<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class=" min-h-screen flex items-center justify-center font-sans">

    <div class="w-full max-w-md bg-white rounded-xl shadow-md p-8 m-4">

        <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Edit Buku</h2>

        <form action="{{ route('buku.update', $book->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div>
                <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                <input type="text" id="judul" name="judul" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200"
                    placeholder="Masukkan judul buku" value="{{ old('judul', $book->judul) }}">
            </div>

            <div>
                <label for="penulis" class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                <input type="text" id="penulis" name="penulis" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200"
                    placeholder="Nama penulis" value="{{ old('penulis', $book->penulis) }}">
            </div>

            <div>
                <label for="penerbit" class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200"
                    placeholder="Nama penerbit" value="{{ old('penerbit', $book->penerbit) }}">
            </div>

            <div>
                <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                <input type="number" id="tahun" name="tahun" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200 cursor-pointer"
                    value="{{ old('tahun', $book->tahun) }}">
            </div>

           <div>
                <label for="cover" class="block text-sm font-medium text-gray-700 mb-1">Cover</label>
                
                @if($book->cover)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover Buku" class="w-32 h-auto rounded shadow-md border border-gray-200">
                        <p class="text-xs text-gray-500 mt-1">*Cover saat ini</p>
                    </div>
                @endif

                <input type="file" id="cover" name="cover"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200 cursor-pointer">
                
            </div>

            <div class="pt-4 flex justify-center mx-auto gap-x-3">
                <a href="{{ route('buku.index') }}"
                    class="inline-block bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 px-4 rounded-lg transition duration-200 shadow-sm">
                    Kembali
                </a>
                <button type="submit"
                    class="wsubmit-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 px-4 rounded-lg shadow hover:shadow-md">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

</body>

</html>