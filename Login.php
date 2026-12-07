
<?php
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION["admin"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Akun demo sementara
    if ($username === "admin" && $password === "admin123") {
        $_SESSION["admin"] = "Administrator Utama";

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIAKAD Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-5">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

        <!-- Bagian Kiri -->
        <div class="bg-teal-700 text-white p-10 md:p-14 flex flex-col justify-center">
            <div class="mb-10">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl font-bold mb-6">
                    S
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold mb-4">
                    SIAKAD Digital
                </h1>

                <p class="text-blue-100 leading-relaxed">
                    Sistem Informasi Akademik Sekolah
                    SMA Cakrawala Nusantara.
                </p>
            </div>

            <div class="border-t border-white/20 pt-6">
                <p class="text-sm text-blue-100">
                    Tahun Ajaran 2026/2027
                </p>
                <p class="text-xs text-blue-200 mt-2">
                    Sistem Informasi Akademik Terpadu
                </p>
            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="p-8 md:p-14 flex flex-col justify-center">

            <h2 class="text-3xl font-bold text-slate-800 mb-2">
                Selamat Datang!
            </h2>

            <p class="text-slate-500 mb-8">
                Silakan masuk menggunakan akun administrator.
            </p>

            <?php if ($error !== ""): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5 text-sm">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required
                    autocomplete="username"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 mb-5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                >

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 mb-7 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                >

                <button
                    type="submit"
                    class="w-full bg-teal-700 hover:bg-teal-800 text-white font-bold py-3 rounded-xl transition duration-200 shadow-lg shadow-teal-200"
                >
                    Masuk ke Dashboard
                </button>

            </form>

            <p class="text-center text-xs text-slate-400 mt-8">
                © 2026 SIAKAD Digital - SMA Cakrawala Nusantara
            </p>

        </div>
    </div>

</body>
</html>
