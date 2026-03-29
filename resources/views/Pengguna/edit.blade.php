<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pengguna</title>
</head>
<body class="antialiased bg-gray-100 p-6">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-semibold">Edit Pengguna</h1>
            <a href="{{ route('pengguna.index') }}" class="text-blue-600 underline">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Alamat</label>
                <textarea name="alamat" class="w-full border px-3 py-2 rounded" rows="3" required>{{ old('alamat', $pengguna->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Nomer Telepon</label>
                    <input type="text" name="nomer_telepon" value="{{ old('nomer_telepon', $pengguna->nomer_telepon) }}" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Telepon Lain</label>
                    <input type="text" name="telepon_lain" value="{{ old('telepon_lain', $pengguna->telepon_lain) }}" class="w-full border px-3 py-2 rounded">
                </div>
            </div>

            <div class="mb-4 mt-4">
                <label class="block text-sm font-medium">KTP</label>
                <input type="text" name="ktp" value="{{ old('ktp', $pengguna->ktp) }}" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                <a href="{{ route('pengguna.index') }}" class="text-gray-600">Batal</a>
            </div>
        </form>

        <hr class="my-6">

        <form action="{{ route('pengguna.destroy', $pengguna->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Hapus Pengguna</button>
        </form>
    </div>
</body>
</html>
