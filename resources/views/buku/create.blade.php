@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="flex items-center justify-center py-10">
        
        <div class="w-full max-w-md bg-white rounded-xl shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Tambah Buku Baru</h2>

            <form action="{{ route('buku.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                @csrf

                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                    <input type="text" id="judul" name="judul" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200"
                        placeholder="Masukkan judul buku" value="{{ old('judul') }}">
                </div>

                <div>
                    <label for="penulis" class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                    <input type="text" id="penulis" name="penulis" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200"
                        placeholder="Nama penulis" value="{{ old('penulis') }}">
                </div>

                <div>
                    <label for="penerbit" class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                    <input type="text" id="penerbit" name="penerbit" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200"
                        placeholder="Nama penerbit" value="{{ old('penerbit') }}">
                </div>

                <div>
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                    <input type="number" id="tahun" name="tahun" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200 cursor-pointer"
                        value="{{ old('tahun') }}">
                </div>

                <div>
                    <label for="cover" class="block text-sm font-medium text-gray-700 mb-1">Cover</label>
                    <input type="file" id="cover" name="cover" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition duration-200 cursor-pointer">
                </div>

                <div class="pt-4 flex justify-center mx-auto gap-x-3">
                    <a href="{{ route('buku.index') }}"
                        class="inline-block bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 px-4 rounded-lg transition duration-200 shadow-sm">
                        Kembali
                    </a>
                    <button type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 px-4 rounded-lg shadow hover:shadow-md">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection