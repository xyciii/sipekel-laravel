<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <h2 class="font-bold text-2xl text-gray-800 flex items-center gap-3">
                <span>📜</span> {{ __('Riwayat & Input Penilaian') }}
            </h2>
            {{-- Tombol Cetak --}}
            <a href="{{ route('penilaian.cetak', request()->all()) }}" target="_blank" class="w-full md:w-auto bg-slate-900 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-slate-800 transition shadow-lg text-sm text-center">
                🖨️ CETAK LAPORAN (HASIL FILTER)
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#f8fafc] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Form Input --}}
            <div class="bg-white shadow-sm rounded-[2.5rem] overflow-hidden border border-slate-100">
                <div class="px-8 py-5 border-b border-slate-50 bg-indigo-600 text-white font-bold text-lg">
                    <span>➕</span> Input Penilaian Baru
                </div>

                <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-black text-slate-600 ml-1">Pilih Kelas</label>
                            <select name="kelas_id" class="w-full rounded-2xl border-slate-200 py-3.5 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($daftar_kelas as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-black text-slate-600 ml-1">Foto Bukti (Opsional)</label>
                            <input type="file" name="foto" accept="image/*"
                                   class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer"/>
                        </div>
                    </div>

                    <div class="mt-8 bg-slate-50 p-6 rounded-[2rem] border border-slate-200">
                        <h4 class="text-xs font-black text-indigo-500 uppercase tracking-widest mb-4 flex items-center gap-2">
                            ⭐ Skor Komponen (0-100)
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($kriterias as $kri)
                            <div class="flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-slate-100">
                                <label class="text-sm font-bold text-slate-700">{{ $kri->nama_kriteria }}</label>
                                <div class="flex items-center gap-3">
                                    <input type="number" name="skor_kriteria[{{ $kri->id }}]" 
                                           class="w-20 border-none bg-slate-100 rounded-xl text-sm font-black text-center focus:ring-2 focus:ring-indigo-500" 
                                           min="0" max="100" required 
                                           value="{{ old('skor_kriteria.'.$kri->id) ?? 0 }}">
                                    <span class="text-[10px] font-black text-slate-400">{{ $kri->bobot }}%</span>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-2 text-center py-4 text-amber-600 font-bold italic">⚠️ Belum ada kriteria penilaian di database.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="text-sm font-black text-slate-600 ml-1">Catatan Tambahan</label>
                        <textarea name="catatan" rows="2" placeholder="Misal: Lantai masih ada debu..." class="w-full rounded-2xl border-slate-200 py-3 focus:ring-4 focus:ring-indigo-500/10 transition-all">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-12 py-4 rounded-2xl shadow-xl transition-all font-black uppercase tracking-widest active:scale-95">
                            🚀 Simpan Penilaian
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form Filter --}}
            <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <form action="{{ route('penilaian.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px] space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-1 tracking-widest">Dari Tanggal</label>
                        <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
                    </div>
                    <div class="flex-1 min-w-[200px] space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-1 tracking-widest">Sampai Tanggal</label>
                        <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-indigo-100 text-indigo-700 px-6 py-2.5 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition shadow-sm text-sm">
                            🔍 Filter
                        </button>
                        <a href="{{ route('penilaian.index') }}" class="bg-slate-100 text-slate-500 px-6 py-2.5 rounded-xl font-bold hover:bg-slate-200 transition text-sm">
                            🔄 Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Tabel Riwayat --}}
            <div class="bg-white shadow-sm rounded-[2.5rem] border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-lg font-black text-slate-800">Riwayat Penilaian</h3>
                    <div class="flex items-center gap-2">
                         @if(request('tgl_mulai'))
                            <span class="text-[10px] bg-indigo-600 text-white px-3 py-1 rounded-full font-bold">Filter Aktif</span>
                         @endif
                         <span class="text-xs bg-white border border-slate-200 text-slate-500 px-3 py-1 rounded-full font-bold">{{ $penilaians->count() }} Data</span>
                    </div>
                </div>
                <div class="p-8 overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-slate-400 text-xs uppercase tracking-widest">
                                <th class="pb-4 pl-4">Foto</th>
                                <th class="pb-4">Nama Kelas</th>
                                <th class="pb-4">Skor Akhir</th>
                                <th class="pb-4">Petugas</th>
                                <th class="pb-4">Tanggal</th>
                                <th class="pb-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penilaians as $p)
                            <tr class="bg-slate-50/50 hover:bg-white transition-all group">
                                <td class="py-4 pl-4 rounded-l-2xl border-y border-l border-transparent group-hover:border-slate-100">
                                    @if($p->foto_bukti)
                                        <a href="{{ asset('storage/' . $p->foto_bukti) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $p->foto_bukti) }}" class="w-12 h-12 object-cover rounded-xl shadow-sm border-2 border-white hover:scale-110 transition-transform">
                                        </a>
                                    @else
                                        <div class="w-12 h-12 bg-slate-200 rounded-xl flex items-center justify-center text-[10px] text-slate-400 font-bold">NO IMG</div>
                                    @endif
                                </td>
                                <td class="py-4 border-y border-transparent group-hover:border-slate-100 font-black text-slate-700">
                                    {{ $p->kelas->nama_kelas ?? 'N/A' }}
                                </td>
                                <td class="py-4 border-y border-transparent group-hover:border-slate-100">
                                    <span class="px-3 py-1.5 {{ $p->skor_total >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }} rounded-xl font-black text-xs">
                                        {{ number_format($p->skor_total, 1) }}%
                                    </span>
                                </td>
                                <td class="py-4 border-y border-transparent group-hover:border-slate-100 text-slate-600 text-xs font-bold">
                                    {{ $p->user->name ?? 'User' }}
                                </td>
                                <td class="py-4 border-y border-transparent group-hover:border-slate-100 text-slate-500 text-xs font-bold">
                                    {{ $p->created_at->format('d M Y') }}
                                </td>
                                <td class="py-4 pr-4 rounded-r-2xl border-y border-r border-transparent group-hover:border-slate-100">
                                    <div class="flex justify-center items-center gap-3">
                                        <a href="{{ route('penilaian.edit', $p->id) }}" class="flex items-center justify-center w-10 h-10 bg-amber-100 text-amber-600 rounded-xl hover:bg-amber-500 hover:text-white transition-all shadow-sm" title="Edit">
                                            ✏️
                                        </a>
                                        
                                        {{-- Tombol Hapus (Hanya Admin) --}}
                                        @if(auth()->user()->role == 'admin')
                                        <form action="{{ route('penilaian.destroy', $p->id) }}" method="POST" class="form-hapus">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="button" class="btn-hapus flex items-center justify-center w-10 h-10 bg-rose-100 text-rose-600 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                                                🗑️
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-20 bg-slate-50/50 rounded-[2rem]">
                                    <div class="flex flex-col items-center gap-2 text-slate-400">
                                        <span class="text-5xl mb-2">🍃</span>
                                        <p class="font-bold italic text-sm">Belum ada data penilaian.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Notifikasi Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                customClass: { popup: 'rounded-[2rem]' }
            });
        @endif

        // Konfirmasi Hapus
        document.addEventListener('click', function (e) {
            if (e.target.closest('.btn-hapus')) {
                const button = e.target.closest('.btn-hapus');
                const form = button.closest('.form-hapus');
                
                Swal.fire({
                    title: 'Hapus data ini?',
                    text: "Tindakan ini tidak bisa dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-[2rem]' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    </script>
</x-app-layout>