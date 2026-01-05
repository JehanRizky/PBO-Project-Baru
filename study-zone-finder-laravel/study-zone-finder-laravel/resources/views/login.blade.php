<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Study Zone Finder</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
:root {
    --red: #c62828;
    --red-dark: #8e0000;
    --white: #ffffff;
    --soft: #f5f5f5;
}

* {
    box-sizing: border-box;
    font-family: 'Segoe UI', system-ui, sans-serif;
}

body {
    margin: 0;
    height: 100vh;
    background:
        radial-gradient(circle at top left, #ffebee, transparent),
        linear-gradient(135deg, var(--red), var(--red-dark));
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.login-card {
    width: 380px;
    padding: 36px 32px;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.25);
    animation: fadeUp 0.6s ease;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* HEADER */
.login-card h1 {
    margin: 0;
    color: var(--red);
    text-align: center;
    font-size: 24px;
}

.login-card p {
    text-align: center;
    font-size: 14px;
    color: #666;
    margin: 8px 0 28px;
}

/* INPUT */
.field {
    position: relative;
    margin-bottom: 18px;
}

.field input {
    width: 100%;
    padding: 14px 12px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 14px;
    background: var(--soft);
}

.field label {
    position: absolute;
    top: 50%;
    left: 12px;
    font-size: 13px;
    color: #777;
    background: white;
    padding: 0 6px;
    transform: translateY(-50%);
    pointer-events: none;
    transition: 0.25s;
}

.field input:focus,
.field input:not(:placeholder-shown) {
    border-color: var(--red);
    outline: none;
}

.field input:focus + label,
.field input:not(:placeholder-shown) + label {
    top: -6px;
    font-size: 11px;
    color: var(--red);
}

/* Cari bagian ini di dalam <style> */
button {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 12px; /* Lebih bulat */
    /* GANTI BACKGROUND LAMA DENGAN GRADIENT INI: */
    background: linear-gradient(135deg, #ef5350 0%, #c62828 100%);
    color: white;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 4px 15px rgba(198, 40, 40, 0.3); /* Efek glowing */
}

button:hover {
    transform: translateY(-2px); /* Efek naik saat disentuh */
    box-shadow: 0 8px 25px rgba(198, 40, 40, 0.5);
}

/* DEMO INFO */
.demo {
    margin-top: 22px;
    padding: 14px;
    background: #fafafa;
    border-left: 4px solid var(--red);
    border-radius: 8px;
    font-size: 13px;
    color: #444;
}

.demo span {
    font-weight: 600;
    color: var(--red);
}
</style>
</head>

<body>

<div class="login-card">
    <h1>Study Zone Finder</h1>
    <p>Silakan login untuk melanjutkan</p>

    <form action="/login" method="POST">
        @csrf

        <div class="field">
            <input type="text" name="username" required placeholder=" ">
            <label>Username</label>
        </div>

        <div class="field">
            <input type="password" name="password" required placeholder=" ">
            <label>Password</label>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="demo">
        <b>Akun Demo:</b><br>
        <span>admin</span> / admin123<br>
        <span>mhs1</span> / 123<br>
        <span>mhs2</span> / 123
    </div>
</div>

</body>
</html>
