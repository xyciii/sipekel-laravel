<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight flex items-center gap-3">
            <span>🏫</span> {{ __('Manajemen Master Data Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- FORM TAMBAH KELAS --}}
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
                <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                    <span class="bg-indigo-100 p-2 rounded-xl text-indigo-600">➕</span> Tambah Kelas Baru
                </h3>
                
                <form action="{{ route('kelas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Kelas</label>
                        <input type="text" name="nama_kelas" placeholder="Misal: XII RPL 1" required
                            class="w-full px-5 py-3 rounded-2xl border-none bg-slate-100 focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 shadow-inner">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Wali Kelas</label>
                        <input type="text" name="wali_kelas" placeholder="Nama Guru..." required
                            class="w-full px-5 py-3 rounded-2xl border-none bg-slate-100 focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 shadow-inner">
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3.5 rounded-2xl transition shadow-lg shadow-indigo-200 uppercase text-sm">
                        Simpan Kelas 💾
                    </button>
                </form>
            </div>

            {{-- TABEL DATA KELAS --}}
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
                <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                    <span class="bg-emerald-100 p-2 rounded-xl text-emerald-600">📋</span> Daftar Kelas Saat Ini
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-slate-400 text-[10px] uppercase tracking-widest">
                                <th class="pb-4 pl-6">No</th>
                                <th class="pb-4">Nama Kelas</th>
                                <th class="pb-4">Wali Kelas</th>
                                <th class="pb-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftar_kelas as $index => $kelas)
                            <tr class="bg-slate-50/50 hover:bg-white hover:shadow-md transition-all group">
                                <td class="py-4 pl-6 rounded-l-2xl font-black text-slate-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-4 font-black text-slate-700">
                                    {{ $kelas->nama_kelas }}
                                </td>
                                <td class="py-4 font-bold text-indigo-500 italic">
                                    {{ $kelas->wali_kelas }}
                                </td>
                                <td class="py-4 pr-6 rounded-r-2xl text-center">
                                    <div class="flex justify-center gap-2">
                                        {{-- TOMBOL EDIT --}}
                                        <a href="{{ route('kelas.edit', $kelas->id) }}" class="bg-amber-100 text-amber-600 px-4 py-2 rounded-xl text-xs font-black hover:bg-amber-500 hover:text-white transition-all">
                                            EDIT ✏️
                                        </a>

                                        {{-- TOMBOL HAPUS --}}
                                        <form action="{{ route('kelas.destroy', $kelas->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin mau hapus?')" class="bg-rose-100 text-rose-600 px-4 py-2 rounded-xl text-xs font-black hover:bg-rose-600 hover:text-white transition-all">
                                                HAPUS 🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-slate-400 italic font-bold">Belum ada data kelas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>