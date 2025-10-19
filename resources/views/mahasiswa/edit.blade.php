<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('mahasiswa.update', $mhs->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700">Nama</label>
                        <input type="text" name="nama" value=" {{ old('nama',$mhs->nama) }}"
                            class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">NIM</label>
                        <input type="text" name="nim" value="{{ old('nim', $mhs->nim) }}"
                            class="border rounded w-full px-3 py-2">
                    </div>
                     <div class="mb-4">
                        <label class="block text-gray-700">Kelas</label>
                        <select name="kelas_id" class="border rounded w-full px-3 py-2">
                            <option value="">~~pilih kelas~~</option>
                            @foreach($kelas as $kls)
                                <option value="{{ $kls->id }}" {{ $mhs->kelas_id == $kls->id ? 'selected' : '' }}>
                                    {{ $kls->NamaKelas }}
                                </option>
                            @endforeach
                        </select>
                        </div>
                     <div class="mb-4">
                        <label class="block text-gray-700">alamat</label>
                        <textarea name="alamat" id="alamat" rows="4" cols="50" class="border-gray-300 rounded-md w-full"  placeholder="alamat"
                            class="border rounded w-full px-3 py-2">{{ old('alamat', $mhs->alamat) }}</textarea>
                    </div>
                   

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>