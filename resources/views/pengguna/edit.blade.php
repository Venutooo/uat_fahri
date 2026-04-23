<x-app-layout>
    @include('components.sidebar')

    <div class="ml-64 p-8 min-h-screen bg-[#0f172a] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-900/10 rounded-full blur-[120px] -z-10"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-cyan-900/10 rounded-full blur-[100px] -z-10"></div>

        <div class="mb-10 relative z-10">
            <h2 class="text-3xl font-black text-white tracking-tight italic uppercase">Edit <span class="text-cyan-400">Pengguna</span></h2>
            <div class="h-1 w-20 bg-cyan-500 mt-2 rounded-full"></div>
        </div>

        <div class="bg-[#1e293b]/50 backdrop-blur-xl border border-white/10 p-8 rounded-2xl shadow-2xl max-w-3xl relative z-10">
            <form action="{{ route('pengguna.update', $user->id_users) }}" method="POST" class="space-y-6">
                @csrf 
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="group">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-2 group-focus-within:text-cyan-400 transition-colors">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required 
                            class="w-full bg-slate-800/50 border border-slate-700 text-white rounded-xl p-3.5 outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all">
                        @error('nama') <p class="text-rose-400 text-[10px] mt-1 uppercase font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="group">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-2 group-focus-within:text-cyan-400 transition-colors">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required 
                            class="w-full bg-slate-800/50 border border-slate-700 text-white rounded-xl p-3.5 outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all @error('email') border-rose-500/50 @enderror">
                        @error('email') 
                            <p class="text-rose-400 text-[10px] mt-1 uppercase font-bold tracking-widest">{{ $message }}</p> 
                        @enderror
                    </div>
                </div>

                <div class="group">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-2 group-focus-within:text-cyan-400 transition-colors">Akses Sistem (Role)</label>
                    <select name="role" class="w-full bg-slate-800/50 border border-slate-700 text-white rounded-xl p-3.5 outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas Absensi</option>
                    </select>
                </div>

                <div class="p-5 bg-yellow-500/5 rounded-2xl border border-yellow-500/10">
                    <label class="block text-xs font-bold text-yellow-500 uppercase tracking-[0.2em] mb-2">Update Password</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" 
                        class="w-full bg-slate-900/50 border border-slate-700 text-white placeholder-slate-600 rounded-xl p-3.5 outline-none focus:ring-2 focus:ring-yellow-500/50 focus:border-yellow-500 transition-all">
                    <p class="text-[9px] text-slate-500 mt-2 italic font-mono uppercase tracking-tighter">*Sistem menggunakan enkripsi satu arah untuk keamanan password.</p>
                </div>

                <div class="flex flex-col md:flex-row gap-4 pt-4 border-t border-white/5">
                    <button type="submit" 
                        class="flex-1 bg-cyan-600 hover:bg-cyan-500 text-white font-black py-4 rounded-xl transition-all duration-300 shadow-[0_10px_20px_-10px_rgba(6,182,212,0.4)] uppercase tracking-[0.3em] text-xs">
                        Update Database
                    </button>
                    <a href="{{ route('pengguna.index') }}" 
                        class="px-8 py-4 bg-slate-800 text-slate-400 font-bold rounded-xl hover:bg-slate-700 hover:text-white transition-all text-xs uppercase tracking-[0.2em] border border-slate-700 text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>