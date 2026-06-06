<x-app-layout>
    <x-slot name="header">
        Ringkasan Dashboard
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 flex items-center">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mr-6">
                <i class="fas fa-images"></i>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider mb-1">Slider Aktif</p>
                <h3 class="text-3xl font-extrabold text-slate-800">{{ DB::table('sliders')->count() }}</h3>
            </div>
        </div>
        
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 flex items-center">
            <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-2xl mr-6">
                <i class="fas fa-list-check"></i>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider mb-1">Total Layanan</p>
                <h3 class="text-3xl font-extrabold text-slate-800">{{ DB::table('services')->count() }}</h3>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 flex items-center">
            <div class="w-16 h-16 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-2xl mr-6">
                <i class="fas fa-newspaper"></i>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider mb-1">Berita/News</p>
                <h3 class="text-3xl font-extrabold text-slate-800">{{ DB::table('news')->count() }}</h3>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 flex items-center">
            <div class="w-16 h-16 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl mr-6">
                <i class="fas fa-question-circle"></i>
            </div>
            <div>
                <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider mb-1">Total FAQ</p>
                <h3 class="text-3xl font-extrabold text-slate-800">{{ DB::table('faqs')->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xl font-extrabold text-slate-800">Aktivitas Terbaru</h3>
                <span class="px-4 py-1.5 bg-slate-100 text-slate-500 rounded-full text-xs font-bold uppercase tracking-widest">Sistem Normal</span>
            </div>
            
            <div class="space-y-6">
                <div class="flex items-start p-4 hover:bg-slate-50 rounded-2xl transition-all cursor-pointer border border-transparent hover:border-slate-100">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mr-4 mt-1">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Database Berhasil Dimigrasi ke MySQL</h4>
                        <p class="text-slate-500 text-sm mt-1">Struktur tabel dan data seeder berhasil diimpor ke server database lokal.</p>
                        <span class="text-[10px] text-slate-400 font-bold uppercase mt-2 block">10 Menit yang lalu</span>
                    </div>
                </div>

                <div class="flex items-start p-4 hover:bg-slate-50 rounded-2xl transition-all cursor-pointer border border-transparent hover:border-slate-100">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mr-4 mt-1">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Login Administrator Berhasil</h4>
                        <p class="text-slate-500 text-sm mt-1">Sesi login aman untuk pengguna <strong>{{ Auth::user()->name }}</strong> telah dibuat.</p>
                        <span class="text-[10px] text-slate-400 font-bold uppercase mt-2 block">15 Menit yang lalu</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-[#0056b3] to-[#004494] p-10 rounded-[2.5rem] shadow-xl text-white">
            <h3 class="text-xl font-bold mb-6">Status Server</h3>
            <div class="space-y-8">
                <div>
                    <div class="flex justify-between text-sm font-bold mb-2 uppercase tracking-widest opacity-80">
                        <span>Penyimpanan</span>
                        <span>45%</span>
                    </div>
                    <div class="w-full h-2 bg-white/20 rounded-full overflow-hidden">
                        <div class="w-[45%] h-full bg-white rounded-full"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm font-bold mb-2 uppercase tracking-widest opacity-80">
                        <span>Database Load</span>
                        <span>12%</span>
                    </div>
                    <div class="w-full h-2 bg-white/20 rounded-full overflow-hidden">
                        <div class="w-[12%] h-full bg-green-400 rounded-full"></div>
                    </div>
                </div>

                <div class="pt-6 border-t border-white/10 mt-6">
                    <p class="text-sm opacity-80 leading-relaxed italic">
                        "Website Anda saat ini berjalan dengan performa maksimal menggunakan engine Laravel 12 & PHP 8.2."
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
