<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Ruangan</title>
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

/* CONTENT */
.container {
    padding: 24px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: white;
    border-radius: 16px; /* Sudut lebih bulat */
    padding: 24px;
    border: 1px solid rgba(0,0,0,0.05); /* Garis tipis halus */
    box-shadow: 0 4px 6px rgba(0,0,0,0.02); /* Bayangan awal tipis */
    transition: all 0.3s ease; /* Animasi halus */
    position: relative;
    overflow: hidden;
}

/* Efek saat mouse nempel */
.card:hover {
    transform: translateY(-8px); /* Naik ke atas sedikit */
    box-shadow: 0 20px 40px rgba(198, 40, 40, 0.15); /* Bayangan merah pudar */
    border-color: rgba(198, 40, 40, 0.3);
}

.status {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 50px; /* Bentuk kapsul penuh */
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* Hijau Mint Segar */
.available {
    background: #e0f2f1;
    color: #00695c;
    border: 1px solid #b2dfdb;
}

/* Merah Soft tapi Tegas */
.inuse {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

.card h3 {
    margin: 14px 0 10px;
}

.card a {
    display: inline-block;
    margin-top: 12px;
    text-decoration: none;
    color: white;
    background: var(--red);
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 14px;
}
</style>
</head>

<body>

<header>
    <h1>Study Zone Finder</h1>
    <form action="/logout" method="POST">
        @csrf
        <button style="background:white;color:#c62828;border:none;padding:8px 14px;border-radius:8px;">
            Logout
        </button>
    </form>
</header>

<div class="container">
    <div class="grid">
        @foreach($rooms as $room)
            <div class="card">
                <span class="status {{ $room['status'] === 'Available' ? 'available' : 'inuse' }}">
                    {{ $room['status'] }}
                </span>

                <h3>{{ $room['name'] }}</h3>
                <p>Kapasitas: {{ $room['capacity'] }} orang</p>

                <a href="/rooms/{{ $room['roomId'] }}">Lihat Detail</a>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
