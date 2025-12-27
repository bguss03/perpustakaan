@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

    <h1 class="text-center mt-4 mb-8 text-5xl font-bold text-gray-800">DAFTAR BUKU</h1>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200 text-gray-600 text-xs uppercase tracking-wider">
                    <th class="px-5 py-3 text-left font-semibold">No</th>
                    <th class="px-5 py-3 text-left font-semibold">Cover</th>
                    <th class="px-5 py-3 text-left font-semibold">Judul</th>
                    <th class="px-5 py-3 text-left font-semibold">Penulis</th>
                    <th class="px-5 py-3 text-left font-semibold">Penerbit</th>
                    <th class="px-5 py-3 text-center font-semibold">Tahun</th>
                    <th class="px-5 py-3 text-center font-semibold">Action</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @foreach($books as $book)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-5 py-5 bg-white text-center">{{ $books->firstItem() + $loop->index }}</td>
                        <td class="px-5 py-5 bg-white">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" class="w-16 h-20 object-cover rounded shadow-sm">
                            @else
                                <span class="text-gray-400">No Image</span>
                            @endif
                        </td>
                        <td class="px-5 py-5 bg-white font-medium">{{ $book['judul'] }}</td>
                        <td class="px-5 py-5 bg-white">{{ $book['penulis'] }}</td>
                        <td class="px-5 py-5 bg-white">{{ $book['penerbit'] }}</td>
                        <td class="px-5 py-5 bg-white text-center">{{ $book['tahun'] }}</td>
                        <td class="px-5 py-5 bg-white text-center">
                            <div class="flex justify-center items-center space-x-2">
                                <a href="{{ route('buku.edit', $book->id) }}" class="bg-sky-600 text-white px-3 py-1 rounded hover:bg-sky-700 text-xs transition">Edit</a>
                                <a href="{{ route('buku.show', $book->id) }}" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-xs transition">Detail</a>
                                <form action="{{ route('buku.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus Buku?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 px-4">
        {{ $books->links() }}
    </div>

@endsection