<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="">
    <div class="max-w-4xl mx-auto mt-10 px-4">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            
            <div class="bg-[#08CB00] text-white p-4">
                <h4 class="text-xl font-bold">Detail Buku</h4>
            </div>

            <div class="p-6">
                <div class="flex flex-col md:flex-row gap-8">
                    
                    <div class="w-full md:w-1/3">
                        @if ($books->cover)
                            <img src="{{ asset('storage/' . $books->cover) }}" 
                                 class="w-full h-auto object-cover rounded-lg shadow-md border border-gray-200">
                        @else
                            <img src="{{ asset('noimage.png') }}" 
                                 class="w-full h-auto object-cover rounded-lg shadow-md border border-gray-200">
                        @endif
                    </div>

                    <div class="w-full md:w-2/3">
                        <table class="w-full text-left border-collapse">
                            <tbody>
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 text-gray-600 w-1/3">Judul</th>
                                    <td class="py-3 text-gray-900 font-semibold">{{ $books->judul }}</td>
                                </tr>
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 text-gray-600">Penulis</th>
                                    <td class="py-3 text-gray-900">{{ $books->penulis }}</td>
                                </tr>
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 text-gray-600">Tahun Terbit</th>
                                    <td class="py-3 text-gray-900">{{ $books->tahun }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="mt-6">
                            <a href="{{ route('buku.index') }}" 
                               class="inline-block bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-6 rounded-lg transition duration-200 shadow-sm">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>