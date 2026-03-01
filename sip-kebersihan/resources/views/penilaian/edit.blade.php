<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-10 rounded-[3rem] shadow-xl">
                <h2 class="text-2xl font-black text-slate-800 mb-8">✏️ Edit Penilaian</h2>
                
                <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-black text-slate-700 mb-2">Unit Kelas</label>
                            <select name="kelas_id" class="w-full rounded-2xl border-slate-200 py-3">
                                @foreach($daftar_kelas as $kelas)
                                    <option value="{{ $kelas->id }}" {{ $penilaian->kelas_id == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-black text-slate-700 mb-2">Skor (0-100)</label>
                            <input type="number" name="skor" value="{{ $penilaian->skor_total }}" class="w-full rounded-2xl border-slate-200 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-black text-slate-700 mb-2">Ganti Foto Bukti (Opsional)</label>
                            <input type="file" name="foto" class="w-full text-sm">
                        </div>

                        <div class="flex gap-4 pt-6">
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-black shadow-lg hover:bg-indigo-700 transition">SIMPAN PERUBAHAN</button>
                            <a href="{{ route('penilaian.index') }}" class="bg-slate-200 text-slate-600 px-8 py-3 rounded-2xl font-black hover:bg-slate-300 transition">BATAL</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>