<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    // 1. TAMPILKAN DAFTAR SISWA (Menampilkan Nama Kelas dari tabel relasi)
    public function index(Request $request) {
        $limit = $request->input('limit', 10);
        $kelas = $request->input('kelas');
        $search = $request->input('search');

        // Join dengan tabel kelas agar admin bisa lihat Nama Kelas, bukan cuma ID
        $query = DB::table('attendance_dubes_siswa')
            ->leftJoin('attendance_dubes_kelas', 'attendance_dubes_siswa.id_kelas', '=', 'attendance_dubes_kelas.id_kelas')
            ->select('attendance_dubes_siswa.*', 'attendance_dubes_kelas.nama_kelas')
            ->orderBy('id_siswa', 'desc');

        if ($kelas) {
            $query->where('attendance_dubes_siswa.id_kelas', $kelas);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $siswa = $query->paginate($limit)->withQueryString();
        $dataKelas = DB::table('attendance_dubes_kelas')->get(); // Untuk dropdown filter

        return view('siswa.index', [
            'dataSiswa' => $siswa,
            'dataKelas' => $dataKelas,
            'kelasSelected' => $kelas,
            'search' => $search,
            'limit' => $limit
        ]);
    }

    // 2. FORM TAMBAH (Mengambil data kelas dinamis untuk admin)
    public function create() {
        $dataKelas = DB::table('attendance_dubes_kelas')->get();
        return view('siswa.create', compact('dataKelas'));
    }

    // 3. PROSES SIMPAN SISWA (Validasi NIS Unique)
    public function store(Request $request) {
        $request->validate([
            'nis' => 'required|unique:attendance_dubes_siswa,nis', 
            'nama' => 'required',
            'id_kelas' => 'required',
            'gender' => 'required',
        ], [
            'nis.unique' => 'Gagal! NIS ' . $request->nis . ' sudah terdaftar di sistem.',
            'nis.required' => 'NIS tidak boleh kosong.',
            'nama.required' => 'Nama wajib diisi.',
            'id_kelas.required' => 'Silakan pilih kelas/jurusan.',
        ]);

        DB::table('attendance_dubes_siswa')->insert([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'id_kelas' => $request->id_kelas,
            'gender' => $request->gender,
            'created_at' => now(),
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    // 4. FORM EDIT
    public function edit($id) {
        $siswa = DB::table('attendance_dubes_siswa')->where('id_siswa', $id)->first();
        $dataKelas = DB::table('attendance_dubes_kelas')->get();

        if (!$siswa) return abort(404);

        return view('siswa.edit', [
            'siswa' => $siswa,
            'dataKelas' => $dataKelas
        ]);
    }

    // 5. PROSES UPDATE (Solusi agar TIDAK ERROR Duplicate Entry)
    public function update(Request $request, $id) {
        // VALIDASI KRUSIAL: Mengizinkan update jika NIS tetap sama milik sendiri, 
        // tapi menolak jika NIS baru sudah dipakai orang lain.
        $request->validate([
            'nis' => 'required|unique:attendance_dubes_siswa,nis,' . $id . ',id_siswa',
            'nama' => 'required',
            'id_kelas' => 'required',
            'gender' => 'required',
        ], [
            'nis.unique' => 'Maaf, Nomor NIS ' . $request->nis . ' sudah dimiliki siswa lain!',
            'nis.required' => 'NIS tidak boleh kosong.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        DB::table('attendance_dubes_siswa')->where('id_siswa', $id)->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'id_kelas' => $request->id_kelas,
            'gender' => $request->gender,
            'updated_at' => now(),
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    // 6. PROSES HAPUS
    public function destroy($id) {
        DB::table('attendance_dubes_siswa')->where('id_siswa', $id)->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}