<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Ruangan</title>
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
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
}

.field {
    display: flex;
    flex-direction: column;
    font-size: 14px;
}

.field label {
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--red);
}

.field input,
.field textarea,
.field select {
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 14px;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

/* ACTION */
.actions {
    margin-top: 24px;
    display: flex;
    gap: 12px;
}

.save-btn {
    background: var(--red);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
}

.cancel-btn {
    background: transparent;
    border: 1.5px solid var(--red);
    color: var(--red);
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
}
</style>
</head>

<body>

<header>
    <h1>Edit Ruangan</h1>
</header>

<div class="container">
    <div class="card">

        <form action="/admin/rooms/{{ $room['roomId'] }}/update" method="POST">
            @csrf

            <div class="form-grid">

                <div class="field">
                    <label>Nama Ruangan</label>
                    <input type="text" name="name" value="{{ $room['name'] }}" required>
                </div>

                <div class="field">
                    <label>Tipe Ruangan</label>
                    <input type="text" name="type" value="{{ $room['type'] }}">
                </div>

                <div class="field">
                    <label>Lokasi</label>
                    <input type="text" name="location" value="{{ $room['location'] }}">
                </div>

                <div class="field">
                    <label>Kapasitas</label>
                    <input type="number" name="capacity" value="{{ $room['capacity'] }}">
                </div>

                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="Available" {{ $room['status']=='Available' ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="In Use" {{ $room['status']=='In Use' ? 'selected' : '' }}>
                            In Use
                        </option>
                    </select>
                </div>

                <div class="field">
                    <label>Jam Operasional</label>
                    <input type="text" name="schedule" value="{{ $room['schedule'] }}">
                </div>

                <div class="field">
                    <label>Fasilitas</label>
                    <textarea name="facilities">{{ $room['facilities'] }}</textarea>
                </div>

                <div class="field">
                    <label>Deskripsi</label>
                    <textarea name="description">{{ $room['description'] }}</textarea>
                </div>

                <div class="field">
                    <label>Aturan</label>
                    <textarea name="rules">{{ $room['rules'] }}</textarea>
                </div>

            </div>

            <div class="actions">
                <button type="submit" class="save-btn">Simpan Perubahan</button>
                <a href="/admin/rooms" class="cancel-btn">Batal</a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
