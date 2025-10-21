
<style>
    input, textarea, button{
        border:none;
        box-shadow:4px 3px 1px lightgreen;
        
    }
    button{
        height:15;
        position: relative;
        right:20px;
        top:20px;
    }

 
</style>
<x-app-layout>
     <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Mahasiswa') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="w-auto bg-yellow-200 h-auto sm:rounded-lg h-auto">
            <h2 class="mb-4 p-6">Kuy isi dulu</h2>
            <form action="{{ route('matakuliah.store')}}" class="p-6" method="post">
                @csrf
                <label for="Nama">nama pelajaran</label>
                <br>
                <input type="text" name="nama" placeholder="example:antropologi" class="bg-transparent text-black w-full ">
                <br><br> 
                <label for="Nama">Dosen pengampu</label>
                 <br>
                <input type="text" name="dp" placeholder="example:Koentjaraningrat" class="bg-transparent text-black w-full ">
                <br><br>
                <label for="Nama">deskripsi</label>
                 <br>
                <textarea name="deskripsi" id="" cols="15" rows="5" class="bg-transparent text-black w-full" placeholder="jelaskan secar singkat pelajaran tersebut"></textarea>
            <button type="submit" class="px-6 py-6 sm:rounded-lg">Simpan</button>
            

            </form>
        <div class="py-2 w-full bg-green-300 ">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-black leading-tight">list matakuliah</h2>
            <table class="table-auto w-full bg-transparent border">
                <thead class="bg-yellow-200 text-black py-4">
                    <tr>
                        <th class="py-4 w-16 text-center">No</th>
                        <th class="py-4 w-16 text-center">Nama</th>
                        <th class="py-4 w-16 text-center">dosen pengampu</th>
                        <th class="py-4 w-16 text-center">deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wkwk as $haha)

                    <tr>
                         <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
                        <td class="border py-2 px-4 text-center">{{$haha->nama}}</td>
                        <td class="border py-2 px-4 text-center">{{$haha->dp}}</td>
                        <td class="border py-2 px-4 text-center">{{$haha->deskripsi}}</td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        </div>
</div>
</x-app-layout>