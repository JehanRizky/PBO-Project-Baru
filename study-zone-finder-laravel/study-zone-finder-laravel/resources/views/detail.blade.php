<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Ruangan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

<style>
:root {
    --red: #c62828;
    --red-dark: #8e0000;
    --bg: #f9f9f9;
}

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
}

/* HEADER */
header {
    background: linear-gradient(135deg, var(--red), var(--red-dark));
    color: white;
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    margin: 0;
    font-size: 22px;
}

/* CONTAINER */
.container {
    max-width: 900px;
    margin: auto;
    padding: 24px;
}

/* CARD */
.card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    margin-bottom: 24px;
}

.card h2 {
    margin-top: 0;
    color: var(--red);
}

/* INFO GRID */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-top: 16px;
}

.info {
    background: #fafafa;
    border-radius: 10px;
    padding: 14px;
    font-size: 14px;
}

.info b {
    display: block;
    color: var(--red);
    margin-bottom: 4px;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.available {
    background: #e8f5e9;
    color: #2e7d32;
}

.inuse {
    background: #ffebee;
    color: var(--red);
}

/* ACTIONS */
.actions form {
    display: inline-block;
    margin-right: 10px;
}

.actions button {
    padding: 10px 16px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 14px;
}

.use-btn {
    background: var(--red);
    color: white;
}

.finish-btn {
    background: #2e7d32;
    color: white;
}

/* HISTORY */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 14px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

th {
    background: #fce4ec;
    color: var(--red);
}

/* BACK */
.back {
    display: inline-block;
    margin-top: 12px;
    color: var(--red);
    text-decoration: none;
    font-weight: 600;
}
</style>
</head>

<body>

<header>
    <h1>Study Zone Finder</h1>
</header>

<div class="container">

    <!-- DETAIL RUANGAN -->
    <div class="card">
        <h2>{{ $room['name'] }}</h2>

        <span class="status {{ $room['status'] === 'Available' ? 'available' : 'inuse' }}">
            {{ $room['status'] }}
        </span>

        <div class="info-grid">
            <div class="info"><b>Tipe</b>{{ $room['type'] }}</div>
            <div class="info"><b>Lokasi</b>{{ $room['location'] }}</div>
            <div class="info"><b>Kapasitas</b>{{ $room['capacity'] }}</div>
            <div class="info"><b>Jam Operasional</b>{{ $room['schedule'] }}</div>
            <div class="info"><b>Fasilitas</b>{{ $room['facilities'] }}</div>
            <div class="info"><b>Deskripsi</b>{{ $room['description'] }}</div>
            <div class="info"><b>Aturan</b>{{ $room['rules'] }}</div>
        </div>

        {{-- AKSI MAHASISWA (LOGIKA ASLI TETAP) --}}
        @if(session('role') === 'mahasiswa')
            <div class="actions">

                @if($room['status'] === 'Available')
                    <form action="/rooms/{{ $room['roomId'] }}/use" method="POST">
                        @csrf
                        <button class="use-btn">Gunakan Ruangan</button>
                    </form>
                @endif

                @if(
                    $room['status'] === 'In Use' &&
                    (session('active_usages')[$room['roomId']] ?? '') === session('username')
                )
                    <form action="/rooms/{{ $room['roomId'] }}/use" method="POST">
                        @csrf
                        <button class="finish-btn">Selesai Menggunakan</button>
                    </form>
                @endif

            </div>
        @endif
    </div>

    <!-- RIWAYAT -->
    <div class="card">
        <h2>Riwayat Penggunaan Ruangan</h2>

        @if(count($roomHistories) > 0)
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Kegiatan</th>
            </tr>

            @foreach($roomHistories as $history)
                <tr>
                    <td>{{ $history['date'] }}</td>
                    <td>{{ $history['time'] }}</td>
                    <td>{{ $history['activity'] }}</td>
                </tr>
            @endforeach
        </table>
        @else
            <p><i>Belum ada riwayat penggunaan ruangan.</i></p>
        @endif
    </div>

    <!-- BACK -->
    @if(session('role') === 'admin')
        <a href="/admin/rooms" class="back">← Kembali ke Daftar Ruangan (Admin)</a>
    @else
        <a href="/rooms" class="back">← Kembali ke Daftar Ruangan</a>
    @endif

</div>

</body>
</html>
