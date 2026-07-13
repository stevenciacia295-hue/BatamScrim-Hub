<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">LAPORAN PDF</h1>
                <p class="text-slate-400 text-sm mt-1">Download laporan dalam format PDF</p>
            </div>
        </div>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('reports.scrims') }}"
                   class="group relative bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden hover:border-amber-400/50 transition-all duration-500 hover:shadow-[0_0_30px_-5px_rgba(251,191,36,0.25)] hover:-translate-y-1 p-6 text-center">
                    <div class="text-5xl mb-4">📋</div>
                    <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-2">Laporan Scrim</h3>
                    <p class="text-sm text-slate-400">Semua data scrim dan tim terdaftar</p>
                </a>

                <a href="{{ route('reports.users') }}"
                   class="group relative bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden hover:border-amber-400/50 transition-all duration-500 hover:shadow-[0_0_30px_-5px_rgba(251,191,36,0.25)] hover:-translate-y-1 p-6 text-center">
                    <div class="text-5xl mb-4">👥</div>
                    <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-2">Laporan User</h3>
                    <p class="text-sm text-slate-400">Semua data akun pengguna</p>
                </a>

                <a href="{{ route('reports.matches') }}"
                   class="group relative bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden hover:border-amber-400/50 transition-all duration-500 hover:shadow-[0_0_30px_-5px_rgba(251,191,36,0.25)] hover:-translate-y-1 p-6 text-center">
                    <div class="text-5xl mb-4">🏆</div>
                    <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-2">Hasil Pertandingan</h3>
                    <p class="text-sm text-slate-400">Skor dan hasil match scrim</p>
                </a>

                <a href="{{ route('reports.full') }}"
                   class="group relative bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden hover:border-amber-400/50 transition-all duration-500 hover:shadow-[0_0_30px_-5px_rgba(251,191,36,0.25)] hover:-translate-y-1 p-6 text-center">
                    <div class="text-5xl mb-4">📊</div>
                    <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-2">Laporan Lengkap</h3>
                    <p class="text-sm text-slate-400">Semua data dalam satu PDF</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
