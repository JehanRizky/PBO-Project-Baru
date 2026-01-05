<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RoomController extends Controller
{
    // --- HALAMAN PUBLIK ---

    public function index()
    {
        // Ambil data dari Java untuk halaman depan
        $response = Http::get('http://localhost:8080/StudyZoneFinderBackend/api/rooms');
        $rooms = $response->json();
        return view('rooms', ['rooms' => $rooms]);
    }

    public function show($id)
    {
        // Panggil Java (Endpoint detail sekarang bawa history)
        $response = Http::get('http://localhost:8080/StudyZoneFinderBackend/api/rooms/detail/' . $id);
        
        // Data dari Java sekarang berbentuk Array: [0 => DataRuang, 1 => DataHistory]
        $data = $response->json();
        
        // Kita rapikan biar blade tidak bingung
        $room = $data[0];
        $rawHistory = $data[1];
        
        // Ubah format history biar cocok sama detail.blade.php
        $formattedHistory = [];
        foreach($rawHistory as $h) {
            $formattedHistory[] = [
                'date' => $h[0],
                'time' => $h[1],
                'activity' => $h[2]
            ];
        }

        return view('detail', [
            'room' => $room,
            'roomHistories' => $formattedHistory
        ]);
    }

    // --- HALAMAN LOGIN ---

    public function loginPage()
    {
        return view('login');
    }

    // --- HALAMAN ADMIN ---

    public function adminIndex()
    {
        // Admin juga butuh daftar ruangan
        $response = Http::get('http://localhost:8080/StudyZoneFinderBackend/api/rooms');
        $rooms = $response->json();
        return view('admin_rooms', ['rooms' => $rooms]);
    }

    // Form Tambah Ruangan
    public function create()
    {
        return view('add_room');
    }

    // Form Edit Ruangan
    public function edit($id)
    {
        // Ambil data dari Java (Sekarang isinya Paket [Room, History])
        $response = Http::get('http://localhost:8080/StudyZoneFinderBackend/api/rooms/detail/' . $id);
        
        // Terima Paketnya
        $packet = $response->json(); 
        
        // Ambil isinya saja (Index ke-0 adalah data Ruangan)
        $room = $packet[0]; 

        // Kirim data ruangan yang sudah bersih ke tampilan edit
        return view('edit_room', ['room' => $room]);
    }

    // --- LOGIKA PROSES LOGIN & LOGOUT ---

    public function loginProcess(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        // 1. Cek jika yang login adalah ADMIN
        if ($username === 'admin' && $password === 'admin123') {
            // Simpan status login di sesi browser
            session(['role' => 'admin', 'username' => 'Admin Utama']);
            return redirect('/admin/rooms'); // Lempar ke halaman admin
        }

        // 2. Cek jika yang login adalah MAHASISWA (mhs1)
        if ($username === 'mhs1' && $password === '123') {
            session(['role' => 'mahasiswa', 'username' => 'Mahasiswa 1']);
            // Siapkan wadah untuk mencatat ruangan yang dipakai (biar tidak error di detail)
            session(['active_usages' => []]); 
            return redirect('/rooms'); // Lempar ke halaman daftar ruangan
        }

        // 3. Jika salah password
        return back()->withErrors(['msg' => 'Username atau Password salah!']);
    }

    public function logout()
    {
        session()->flush(); // Hapus semua data sesi (Logout)
        return redirect('/login');
    }

    // --- FUNGSI ADMIN: SIMPAN, UPDATE, HAPUS ---

    // 1. Aksi Simpan Data Baru (Dipanggil saat tombol "Simpan Ruangan" diklik)
    public function store(Request $request)
    {
        // Ambil semua data yang diisi di form
        $data = $request->except(['_token']);

        // Kirim ke Java (Endpoint /add)
        $response = Http::post('http://localhost:8080/StudyZoneFinderBackend/api/rooms/add', $data);

        // Kembali ke tabel admin
        return redirect('/admin/rooms');
    }

    // 2. Aksi Update Data (Dipanggil saat tombol "Simpan Perubahan" diklik)
    public function update(Request $request, $id)
    {
        $data = $request->except(['_token', '_method']);

        // Kirim ke Java (Endpoint /update/{id})
        Http::put('http://localhost:8080/StudyZoneFinderBackend/api/rooms/update/' . $id, $data);

        return redirect('/admin/rooms');
    }

    // 3. Aksi Hapus Data (Dipanggil saat tombol "Hapus" diklik)
    public function destroy($id)
    {
        // Kirim ke Java (Endpoint /delete/{id})
        Http::delete('http://localhost:8080/StudyZoneFinderBackend/api/rooms/delete/' . $id);

        return redirect('/admin/rooms');
    }

    public function useRoom($id)
    {
        // Kirim Nama User yang sedang login ke Java
        // Kita pakai field 'description' sebagai tumpangan pengirim nama
        $userName = session('username', 'Tamu');
        
        Http::post('http://localhost:8080/StudyZoneFinderBackend/api/rooms/use/' . $id, [
            'description' => $userName 
        ]);

        // Tandai di sesi browser bahwa user ini sedang pakai ruangan ini
        // (Supaya tombol 'Selesai' muncul nanti)
        $usageSession = session('active_usages', []);
        $usageSession[$id] = session('username');
        session(['active_usages' => $usageSession]);

        return back(); // Refresh halaman
    }

    public function finishRoom($id)
    {
        $userName = session('username', 'Tamu');
        
        Http::post('http://localhost:8080/StudyZoneFinderBackend/api/rooms/finish/' . $id, [
            'description' => $userName
        ]);

        // Hapus catatan pemakaian di sesi
        $usageSession = session('active_usages', []);
        unset($usageSession[$id]);
        session(['active_usages' => $usageSession]);

        return back();
    }
}