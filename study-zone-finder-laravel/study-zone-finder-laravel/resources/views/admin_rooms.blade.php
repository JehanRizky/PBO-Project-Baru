<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Kelola Ruangan</title>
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
    padding: 24px;
}

/* TOP BAR */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.top-bar a {
    background: var(--red);
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: #fce4ec;
    color: var(--red);
}

/* ACTION BUTTONS */
.action a,
.action button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: 0.2s;
}

/* DETAIL */
.action .btn-detail {
    background: #e3f2fd;
    color: #1565c0;
}

.action .btn-detail:hover {
    background: #bbdefb;
}

/* EDIT */
.action .btn-edit {
    background: #fff8e1;
    color: #ef6c00;
}

.action .btn-edit:hover {
    background: #ffecb3;
}

/* DELETE */
.action .btn-delete {
    background: #ffebee;
    color: #c62828;
}

.action .btn-delete:hover {
    background: #ffcdd2;
}
</style>
</head>

<body>

<header>
    <h1>Admin Panel</h1>
    <form action="/logout" method="POST">
        @csrf
        <button style="background:white;color:#c62828;border:none;padding:8px 14px;border-radius:8px;">
            Logout
        </button>
    </form>
</header>

<div class="container">

    <div class="top-bar">
        <h2>Daftar Ruangan</h2>
        <a href="/admin/rooms/create">+ Tambah Ruangan</a>
    </div>

    <table>
        <tr>
            <th>Nama</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($rooms as $room)
        <tr>
            <td>{{ $room['name'] }}</td>
            <td>{{ $room['status'] }}</td>
            <td class="action">
                <a href="/rooms/{{ $room['roomId'] }}" class="btn-detail">
                    Detail
                </a>

                <a href="/admin/rooms/{{ $room['roomId'] }}/edit" class="btn-edit">
                    Edit
                </a>

                <form action="/admin/rooms/{{ $room['roomId'] }}/delete"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    <button type="submit"
                            class="btn-delete"
                            onclick="return confirm('Hapus ruangan ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>
