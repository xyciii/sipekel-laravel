<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Kendali SIPEKEL') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            
            {{-- Welcome Banner --}}
            <div class="p-10 rounded-3xl shadow-2xl text-white relative overflow-hidden" style="background: linear-gradient(to bottom right, #4f46e5, #1d4ed8, #06b6d4);">
                <div class="relative z-10">
                    <h1 class="text-4xl font-extrabold tracking-tight">Selamat Datang! ✨</h1>
                    <p class="mt-3 text-blue-50 text-lg opacity-90 max-w-xl">
                        Sistem Informasi Penilaian Kebersihan Lingkungan (SIPEKEL) siap digunakan untuk memantau data secara real-time.
                    </p>
                </div>
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-80 h-80 bg-white opacity-10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 ml-20 mb-[-50px] w-40 h-40 bg-cyan-300 opacity-20 rounded-full blur-2xl"></div>
            </div>

            {{-- Ranking Section --}}
            @if($top_kelas && $top_kelas->count() > 0)
            <div class="bg-white rounded-[3rem] p-10 shadow-sm border border-slate-100 relative overflow-hidden">
                <h3 class="text-center font-black text-slate-800 text-xl mb-12 flex items-center justify-center gap-3">
                    <span class="animate-bounce">👑</span> RANKING TERBERSIH PEKAN INI <span class="animate-bounce">👑</span>
                </h3>

                <div class="flex flex-col md:flex-row items-end justify-center gap-4 min-h-[300px]">
                    @if(isset($top_kelas[1]))
                    <div class="order-2 md:order-1 flex flex-col items-center w-full md:w-1/4 group">
                        <div class="mb-4 text-center text-xs font-bold text-slate-400">JUARA 2</div>
                        <div class="mb-4 text-center">
                            <span class="text-4xl">🥈</span>
                            <h4 class="font-black text-slate-700 text-sm mt-2">{{ $top_kelas[1]->kelas->nama_kelas }}</h4>
                            <p class="font-bold text-slate-400 text-xs">{{ $top_kelas[1]->skor_total }}%</p>
                        </div>
                        <div class="bg-slate-200 w-full h-32 rounded-t-[2rem] shadow-inner flex items-center justify-center group-hover:bg-slate-300 transition-colors">
                            <span class="text-5xl font-black text-slate-400">2</span>
                        </div>
                    </div>
                    @endif

                    @if(isset($top_kelas[0]))
                    <div class="order-1 md:order-2 flex flex-col items-center w-full md:w-1/3 group">
                        <div class="mb-4 text-center text-xs font-bold text-amber-500 uppercase tracking-widest">Peringkat Tertinggi</div>
                        <div class="mb-4 text-center">
                            <div class="relative inline-block">
                                <span class="text-6xl animate-pulse inline-block">🥇</span>
                                <span class="absolute -top-4 -right-4 bg-amber-400 text-white text-[10px] px-2 py-1 rounded-full font-black shadow-sm">BEST</span>
                            </div>
                            <h4 class="font-black text-slate-800 text-xl mt-2">{{ $top_kelas[0]->kelas->nama_kelas }}</h4>
                            <p class="font-black text-amber-600 text-lg">{{ $top_kelas[0]->skor_total }}%</p>
                        </div>
                        <div class="bg-gradient-to-t from-amber-400 to-amber-300 w-full h-48 rounded-t-[2.5rem] shadow-lg flex items-center justify-center group-hover:scale-105 transition-transform duration-500">
                            <span class="text-7xl font-black text-white/50">1</span>
                        </div>
                    </div>
                    @endif

                    @if(isset($top_kelas[2]))
                    <div class="order-3 md:order-3 flex flex-col items-center w-full md:w-1/4 group">
                        <div class="mb-4 text-center text-xs font-bold text-slate-400">JUARA 3</div>
                        <div class="mb-4 text-center">
                            <span class="text-4xl">🥉</span>
                            <h4 class="font-black text-slate-700 text-sm mt-2">{{ $top_kelas[2]->kelas->nama_kelas }}</h4>
                            <p class="font-bold text-slate-400 text-xs">{{ $top_kelas[2]->skor_total }}%</p>
                        </div>
                        <div class="bg-orange-200 w-full h-24 rounded-t-[2rem] shadow-inner flex items-center justify-center group-hover:bg-orange-300 transition-colors">
                            <span class="text-5xl font-black text-orange-400">3</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:border-blue-300 transition-all duration-300 hover:-translate-y-2 text-center">
                    <div class="mx-auto mb-4 p-4 bg-blue-600 rounded-2xl text-white shadow-xl shadow-blue-200 w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                    </div>
                    <p class="text-xs font-black text-blue-500 uppercase tracking-[0.2em] mb-1">Total Penilaian</p>
                    <h3 class="text-5xl font-black text-slate-800">{{ $total_lokasi }}</h3>
                </div>

                <div class="group bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:border-emerald-300 transition-all duration-300 hover:-translate-y-2 text-center">
                    <div class="mx-auto mb-4 p-4 bg-emerald-500 rounded-2xl text-white shadow-xl shadow-emerald-200 w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138z" />
                        </svg>
                    </div>
                    <p class="text-xs font-black text-emerald-500 uppercase tracking-[0.2em] mb-1">Skor Rata-rata</p>
                    <h3 class="text-5xl font-black text-slate-800">{{ round($rata_rata) }}<span class="text-2xl text-slate-400">%</span></h3>
                </div>

                <div class="group p-8 rounded-[2rem] shadow-2xl transition-all duration-300 relative overflow-hidden hover:scale-105" style="background-color: #4338ca;">
                    <a href="{{ route('penilaian.index') }}" class="flex flex-col items-center text-center h-full justify-center text-white">
                        <div class="mb-4 p-4 bg-white/20 rounded-2xl text-white backdrop-blur-sm group-hover:rotate-12 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <p class="font-bold text-xl leading-tight">Input Data<br>Baru</p>
                        <div class="mt-4 bg-white px-6 py-1 rounded-full text-xs font-black uppercase shadow-lg" style="color: #4338ca;">Klik Disini</div>
                    </a>
                </div>
            </div>

            {{-- Chart --}}
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
                <h3 class="text-xl font-black text-slate-800 mb-8 flex items-center gap-3">
                    <span class="bg-amber-100 p-2 rounded-xl text-amber-600">📊</span> Tren Kebersihan 5 Penilaian Terakhir
                </h3>
                <div class="h-[350px]">
                    <canvas id="myChart"></canvas>
                </div>
            </div>

            {{-- Monitoring Table --}}
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-slate-800 flex items-center gap-3">
                        <span class="bg-indigo-100 p-2 rounded-xl text-indigo-600">📋</span> Status Monitoring Seluruh Kelas
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-slate-400 text-[10px] uppercase tracking-[0.2em]">
                                <th class="pb-4 pl-6">Unit & Wali Kelas</th>
                                <th class="pb-4">Progress Skor</th>
                                <th class="pb-4">Status</th>
                                <th class="pb-4">Waktu Update</th>
                                <th class="pb-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftar_kelas as $kelas)
                                @php
                                    $latest = \App\Models\Penilaian::where('kelas_id', $kelas->id)->latest()->first();
                                @endphp
                                <tr class="bg-slate-50/50 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                                    <td class="py-5 pl-6 rounded-l-2xl border-y border-l border-transparent group-hover:border-indigo-100">
                                        <div class="flex items-center gap-3">
                                            <div class="relative">
                                                <div class="w-2.5 h-2.5 rounded-full {{ $latest ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></div>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-black text-slate-700 text-lg leading-tight">{{ $kelas->nama_kelas }}</span>
                                                <span class="text-[10px] font-bold text-indigo-500 uppercase mt-0.5 italic">
                                                    👨‍🏫 {{ $kelas->wali_kelas ?? 'Belum Diset' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-5 border-y border-transparent group-hover:border-indigo-100">
                                        @if($latest)
                                            <div class="flex items-center gap-3">
                                                <div class="w-24 h-2 bg-slate-200 rounded-full overflow-hidden">
                                                    <div class="h-full {{ $latest->skor_total >= 80 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $latest->skor_total }}%"></div>
                                                </div>
                                                <span class="font-bold text-slate-600 text-xs">{{ $latest->skor_total }}%</span>
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-[10px] italic">Belum Ada Data</span>
                                        @endif
                                    </td>
                                    <td class="py-5 border-y border-transparent group-hover:border-indigo-100">
                                        @if($latest)
                                            <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-wider shadow-sm border {{ $latest->skor_total >= 80 ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }}">
                                                {{ $latest->skor_total >= 80 ? '✨ SANGAT BERSIH' : '⚠️ PERLU TINDAKAN' }}
                                            </span>
                                        @else
                                            <span class="text-slate-300">-</span>
                                        @endif
                                    </td>
                                    <td class="py-5 border-y border-transparent group-hover:border-indigo-100">
                                        @if($latest)
                                            <span class="block text-[11px] font-black text-slate-700">{{ $latest->created_at->translatedFormat('d F Y') }}</span>
                                            <span class="text-[9px] text-slate-400 font-medium italic">{{ $latest->created_at->format('H:i') }} WIB</span>
                                        @else
                                            <span class="text-slate-300">N/A</span>
                                        @endif
                                    </td>
                                    <td class="py-5 pr-6 rounded-r-2xl border-y border-r border-transparent group-hover:border-indigo-100 text-center">
                                        @if($latest)
                                            <button onclick="showDetail('{{ $kelas->nama_kelas }}', '{{ $kelas->wali_kelas }}', '{{ $latest->skor_total }}', '{{ addslashes($latest->catatan) }}', '{{ asset('storage/' . $latest->foto_bukti) }}', '{{ $latest->created_at->translatedFormat('d F Y - H:i') }}')" 
                                                class="bg-white border border-indigo-100 text-indigo-600 hover:bg-indigo-600 hover:text-white px-5 py-2 rounded-xl text-[10px] font-black transition-all shadow-sm">
                                                LIHAT BUKTI 🔍
                                            </button>
                                        @else
                                            <button disabled class="opacity-30 cursor-not-allowed bg-slate-100 text-slate-400 px-5 py-2 rounded-xl text-[10px] font-black italic">
                                                KOSONG
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Footer CTA --}}
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-3/5 text-left">
                    <h2 class="text-3xl font-black text-slate-800 mb-4">Laporan Siap! 📄</h2>
                    <p class="text-slate-500 text-lg mb-8">
                        Seluruh riwayat penilaian dapat dicetak dalam format dokumen yang rapi untuk keperluan administrasi.
                    </p>
                    <a href="{{ route('penilaian.cetak') }}" target="_blank" class="inline-flex items-center px-8 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-slate-800 transition shadow-2xl">
                        CETAK LAPORAN
                    </a>
                </div>
                <div class="lg:w-2/5 mt-10 lg:mt-0 flex justify-center">
                    <img src="https://illustrations.popsy.co/blue/customer-support.svg" alt="Support Illustration" class="h-48">
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div id="modalDetail" class="fixed inset-0 z-[100] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 transition-opacity bg-slate-900/70 backdrop-blur-md" onclick="closeModal()"></div>
            
            <div class="relative z-10 w-full max-w-lg overflow-hidden bg-white rounded-[2.5rem] shadow-2xl animate-in zoom-in-95 duration-300">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-2xl font-black text-slate-800" id="modalTitle">Detail</h3>
                            <p class="text-xs font-bold text-indigo-600" id="modalWaliTitle">👨‍🏫 Wali Kelas: -</p>
                        </div>
                        <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition">✕</button>
                    </div>
                    
                    <div class="space-y-6 text-left">
                        <div class="rounded-3xl overflow-hidden h-64 bg-slate-100 shadow-inner group">
                            <img id="modalImage" src="" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-indigo-50 p-5 rounded-2xl border border-indigo-100 text-center">
                                <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Skor Kebersihan</p>
                                <p class="text-3xl font-black text-indigo-700" id="modalSkor">0%</p>
                            </div>
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 text-center">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Waktu Penilaian</p>
                                <p class="text-[10px] font-black text-slate-700 uppercase" id="modalTanggal">-</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Keterangan Petugas</p>
                            <div class="bg-slate-50 p-5 rounded-2xl border border-dashed border-slate-200 italic">
                                <p class="text-sm text-slate-600 leading-relaxed" id="modalCatatan"></p>
                            </div>
                        </div>
                    </div>

                    <button onclick="closeModal()" class="w-full mt-8 bg-slate-900 text-white py-4 rounded-2xl font-black hover:bg-slate-800 transition shadow-lg">TUTUP INFORMASI</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function showDetail(nama, wali, skor, catatan, foto, tanggal) {
            document.getElementById('modalTitle').innerText = 'Kondisi ' + nama;
            document.getElementById('modalWaliTitle').innerText = '👨‍🏫 Wali Kelas: ' + (wali || 'Belum Diset');
            document.getElementById('modalSkor').innerText = skor + '%';
            document.getElementById('modalCatatan').innerText = catatan || 'Tidak ada catatan khusus.';
            document.getElementById('modalTanggal').innerText = tanggal;
            
            const img = document.getElementById('modalImage');
            img.src = (!foto || foto.includes('null') || foto.endsWith('/')) 
                ? 'https://placehold.co/600x400/e2e8f0/94a3b8?text=Tidak+Ada+Foto' 
                : foto;

            document.getElementById('modalDetail').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('modalDetail').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('myChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(67, 56, 202, 0.8)');
            gradient.addColorStop(1, 'rgba(67, 56, 202, 0.05)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [{
                        label: 'Skor Kebersihan',
                        data: {!! json_encode($skor) !!},
                        backgroundColor: gradient,
                        borderColor: '#4338ca',
                        borderWidth: 2,
                        borderRadius: 12,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, max: 100, grid: { borderDash: [5, 5] } },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</x-app-layout>