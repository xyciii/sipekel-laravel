<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 flex items-center gap-3">
            <span>✏️</span> Edit Data Kelas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] p-10 shadow-xl border border-slate-100">
                <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nama Kelas</label>
                        <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" 
                            class="w-full px-5 py-3 rounded-2xl border-none bg-slate-100 focus:ring-2 focus:ring-indigo-500 font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Wali Kelas</label>
                        <input type="text" name="wali_kelas" value="{{ $kelas->wali_kelas }}" 
                            class="w-full px-5 py-3 rounded-2xl border-none bg-slate-100 focus:ring-2 focus:ring-indigo-500 font-bold">
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-indigo-700 transition">
                            UPDATE DATA ✅
                        </button>
                        <a href="{{ route('kelas.index') }}" class="flex-1 bg-slate-100 text-slate-500 font-black py-4 rounded-2xl text-center hover:bg-slate-200 transition">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>