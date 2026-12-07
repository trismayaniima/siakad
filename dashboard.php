<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: Login.php");
    exit;
}

if (file_exists("koneksi.php")) {
    require_once "koneksi.php";
}

$namaAdmin = htmlspecialchars($_SESSION["admin"]);
?>

<?php
if (file_exists("koneksi.php")) {
    require_once "koneksi.php";
}

$namaAdmin = isset($_SESSION["admin"]) && $_SESSION["admin"] !== ""
    ? htmlspecialchars($_SESSION["admin"])
    : "Dr. Andika Pratama, S.Pd., M.Pd.";
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Sistem Informasi Akademik Sekolah</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Roboto & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- SheetJS for Exporting Real Excel Files -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Roboto', 'sans-serif'],
                },
                colors: {
                    md: {
                        primary: '#008B8B',
                        primaryLight: '#DDF5F2',
                        primaryHover: '#006D70',
                        secondary: '#20B2AA',
                        surface: '#FFFFFF',
                        background: '#F5FAFA',
                        text: '#1E293B',
                        subtext: '#64748B',
                        border: '#DCEBE9',
                        accent: '#14B8A6',
                        success: '#10B981',
                        warning: '#F59E0B',
                        error: '#EF4444'
                    }
                },
                boxShadow: {
                    'md-1': '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
                    'md-2': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                    'md-3': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                    'md-card': '0 2px 8px 0 rgba(15, 23, 42, 0.08)'
                }
            }
        }
    }
</script>
    <style>
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
        .material-symbols-outlined {
            font-size: 24px;
            display: inline-block;
            line-height: 1;
        }
        .active-tab {
    background-color: #DDF5F2 !important;
    color: #008B8B !important;
    font-weight: 600 !important;
    border-right: 4px solid #008B8B;
}
    </style>
</head>
<body class="h-full text-slate-800 bg-slate-50 font-sans flex flex-col antialiased">

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- TOP APP BAR -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm flex items-center justify-between px-4 lg:px-6 h-16">
        <div class="flex items-center space-x-3">
            <button id="sidebarToggleBtn" onclick="toggleSidebar()" class="p-2 rounded-full hover:bg-slate-100 text-slate-600 transition-colors focus:outline-none">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <div class="flex items-center space-x-2.5">
                <div class="w-10 h-10 rounded-xl bg-md-primary flex items-center justify-center text-white font-bold shadow-md shadow-blue-500/20">
                    <span class="material-symbols-outlined text-2xl">school</span>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-slate-900 leading-tight">SIAKAD Digital</h1>
                    <p class="text-xs text-slate-500 font-medium">SMA Cakrawala Nusantara • Thn Ajaran 2026/2027</p>
                </div>
            </div>
        </div>

        <div class="hidden md:flex items-center flex-1 max-w-md mx-8">
            <div class="relative w-full">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400">search</span>
                <input type="text" id="globalSearch" oninput="handleGlobalSearch(this.value)" placeholder="Cari NISN, Nama Siswa, Guru, atau Kelas..." class="w-full pl-10 pr-4 py-2 bg-slate-100 hover:bg-slate-200/70 focus:bg-white border border-transparent focus:border-md-primary rounded-full text-sm transition-all outline-none">
            </div>
        </div>

        <div class="flex items-center space-x-2 sm:space-x-4">
            <button class="relative p-2 rounded-full hover:bg-slate-100 text-slate-600 transition-colors" title="Notifikasi" onclick="showToast('3 Notifikasi baru: Batas input nilai UTS & rapat guru')">
                <span class="material-symbols-outlined text-2xl">notifications</span>
                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
            </button>
            <button onclick="showToast('Pengaturan sistem SIAKAD v4.2 aktif')" class="p-2 rounded-full hover:bg-slate-100 text-slate-600 transition-colors hidden sm:block" title="Pengaturan">
                <span class="material-symbols-outlined text-2xl">settings</span>
            </button>
            <div class="h-8 w-[1px] bg-slate-200 mx-1"></div>
            <div class="flex items-center space-x-3 cursor-pointer p-1 rounded-full hover:bg-slate-100 transition-colors">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=120" alt="Avatar Admin" class="w-9 h-9 rounded-full object-cover ring-2 ring-md-primary/20">
                <div class="hidden lg:block text-left pr-2">
                    <p class="text-xs font-semibold text-slate-800 leading-tight"><?= $namaAdmin; ?></p>
                    <p class="text-[11px] text-slate-500">Administrator Utama</p>
                </div>
                <span class="material-symbols-outlined text-slate-400 hidden lg:block text-sm">expand_more</span>
            </div>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">

        <!-- NAVIGATION SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between transition-all duration-300 ease-in-out shrink-0 z-20">
            <div class="p-3 space-y-1 overflow-y-auto">
                <p class="px-3 pt-2 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Menu Utama</p>

                <button onclick="switchTab('dashboard')" id="nav-dashboard" class="nav-item active-tab w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors text-left font-medium text-sm">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Dashboard Admin</span>
                </button>

                <button onclick="switchTab('siswa')" id="nav-siswa" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors text-left font-medium text-sm">
                    <span class="material-symbols-outlined">groups</span>
                    <span>Direktori & Data Siswa</span>
                </button>

                <button onclick="switchTab('penilaian')" id="nav-penilaian" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors text-left font-medium text-sm">
                    <span class="material-symbols-outlined">assignment</span>
                    <span>Penilaian & E-Rapor</span>
                </button>

                <button onclick="switchTab('jadwal')" id="nav-jadwal" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors text-left font-medium text-sm">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <span>Jadwal Pelajaran</span>
                </button>

                <p class="px-3 pt-4 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Kepegawaian & Laporan</p>

                <button onclick="switchTab('guru')" id="nav-guru" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors text-left font-medium text-sm">
                    <span class="material-symbols-outlined">badge</span>
                    <span>Data Tenaga Pendidik</span>
                </button>

                <button onclick="switchTab('analitik')" id="nav-analitik" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors text-left font-medium text-sm">
                    <span class="material-symbols-outlined">analytics</span>
                    <span>Laporan & Analitik</span>
                </button>
            </div>

            <div class="p-3 border-t border-slate-200 bg-slate-50/50 m-2 rounded-xl">
                <div class="flex items-center space-x-2 text-xs text-slate-500">
                    <span class="material-symbols-outlined text-green-500 text-sm">verified</span>
                    <span class="font-medium text-slate-700">Status Server: Normal</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">SIAKAD v4.2.0 • Material M3</p>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-50">

            <!-- TAB 1: DASHBOARD -->
            <section id="tab-dashboard" class="space-y-6">
                <div class="bg-gradient-to-r from-teal-700 via-teal-600 to-teal-700 text-white p-6 rounded-2xl shadow-md flex flex-col md:flex-row justify-between items-start md:items-center relative overflow-hidden">
                    <div class="z-10 max-w-xl">
                        <span class="bg-white/20 text-xs px-3 py-1 rounded-full uppercase tracking-wider font-semibold">Tahun Ajaran 2026/2027</span>
                        <h2 class="text-2xl font-bold mt-2">Selamat Datang Kembali, <?= $namaAdmin; ?></h2>
                        <p class="text-blue-100 text-sm mt-1">Sistem berjalan dengan optimal. Anda memiliki 4 agenda penilaian e-Rapor minggu ini.</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex gap-3 z-10 flex-wrap">
                        <button onclick="openModal('modalTambahSiswa')" class="bg-white text-md-primary font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-blue-50 transition-colors shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">person_add</span> Tambah Siswa
                        </button>
                        <button onclick="openModal('modalInputNilai')" class="bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-sm px-4 py-2.5 rounded-xl transition-colors shadow-md flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">edit_square</span> Input Nilai
                        </button>
                    </div>
                    <span class="material-symbols-outlined absolute -right-6 -bottom-8 text-white/10 text-9xl pointer-events-none">school</span>
                </div>

                <!-- Metric Summary Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase text-slate-500">Total Siswa</span>
                            <span class="p-2 bg-blue-50 text-blue-600 rounded-xl material-symbols-outlined text-xl">groups</span>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900">1,248</h3>
                            <p class="text-xs text-green-600 font-medium mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">trending_up</span> +3.2% dari sem. lalu
                            </p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase text-slate-500">Guru & Staf</span>
                            <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl material-symbols-outlined text-xl">badge</span>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900">84</h3>
                            <p class="text-xs text-slate-500 mt-1">48 Guru Tetap, 36 Honorer</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase text-slate-500">Rombongan Belajar</span>
                            <span class="p-2 bg-purple-50 text-purple-600 rounded-xl material-symbols-outlined text-xl">meeting_room</span>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900">36 Kelas</h3>
                            <p class="text-xs text-slate-500 mt-1">X: 12 | XI: 12 | XII: 12</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase text-slate-500">Rata-Rata Kehadiran</span>
                            <span class="p-2 bg-amber-50 text-amber-600 rounded-xl material-symbols-outlined text-xl">fact_check</span>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900">96.4%</h3>
                            <p class="text-xs text-green-600 font-medium mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">arrow_upward</span> +0.8% bulan ini
                            </p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase text-slate-500">Rata-Rata Nilai</span>
                            <span class="p-2 bg-rose-50 text-rose-600 rounded-xl material-symbols-outlined text-xl">grade</span>
                        </div>
                        <div class="mt-2">
                            <h3 id="dashRataNilai" class="text-2xl font-bold text-slate-900">84.8</h3>
                            <button onclick="openModal('modalInputNilai')" class="mt-2 w-full py-1.5 bg-blue-50 hover:bg-blue-100 text-md-primary font-semibold text-xs rounded-lg transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">edit</span> Input Nilai Siswa
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-md-card">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="font-bold text-slate-800 text-base">Grafik Rata-Rata Nilai Per Angkatan</h3>
                                <p class="text-xs text-slate-500">Perbandingan KKM dan Capaian Kelas Semester Ganjil</p>
                            </div>
                            <select class="text-xs bg-slate-100 border border-slate-200 rounded-lg px-3 py-1.5 font-medium outline-none">
                                <option>Tahun 2026/2027</option>
                                <option>Tahun 2025/2026</option>
                            </select>
                        </div>
                        <div class="h-64 relative">
                            <canvas id="chartNilaiDashboard"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-md-card flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-slate-800 text-base">Pengumuman Akademik</h3>
                                <span onclick="switchTab('penilaian')" class="text-xs text-md-primary font-semibold hover:underline cursor-pointer">Lihat Semua</span>
                            </div>
                            <div class="space-y-3">
                                <div class="p-3 bg-blue-50/60 rounded-xl border border-blue-100">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-blue-700 uppercase">Penting</span>
                                        <span class="text-[11px] text-slate-400">12 Sep 2026</span>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-800 mt-1">Batas Akhir Input Nilai UTS Semester Ganjil</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Seluruh wali kelas & guru mata pelajaran wajib melengkapi penilaian.</p>
                                </div>

                                <div class="p-3 bg-amber-50/60 rounded-xl border border-amber-100">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-amber-700 uppercase">Kegiatan</span>
                                        <span class="text-[11px] text-slate-400">18 Sep 2026</span>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-800 mt-1">Rapat Pleno Komite Sekolah & Evaluasi KKM</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Dilaksanakan di Aula Utama pukul 09.00 WIB.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>Sistem Informasi v4.2</span>
                            <span class="font-medium text-green-600 flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span> Live Sync
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: DATA SISWA -->
            <section id="tab-siswa" class="space-y-6 hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Direktori & Data Siswa</h2>
                        <p class="text-xs text-slate-500">Kelola master data murid, pencarian NISN, dan status keaktifan kelas.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="openModal('modalTambahSiswa')" class="bg-md-primary hover:bg-md-primaryHover text-white text-xs font-medium px-4 py-2.5 rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">add</span> Tambah Siswa Baru
                        </button>
                        <button onclick="exportSiswaToExcel()" class="bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-medium px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">file_download</span> Export Excel Siswa
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-semibold">
                                <tr>
                                    <th class="p-4">NISN / NIS</th>
                                    <th class="p-4">Nama Lengkap</th>
                                    <th class="p-4">Kelas / Jurusan</th>
                                    <th class="p-4">Jenis Kelamin</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="siswaTableBody" class="divide-y divide-slate-100 text-slate-700"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 3: PENILAIAN & E-RAPOR -->
            <section id="tab-penilaian" class="space-y-6 hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Penilaian Akademik & E-Rapor Siswa</h2>
                        <p class="text-xs text-slate-500">Transkrip nilai, rekapitulasi capaian pembelajaran, dan pembuatan e-Rapor resmi.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button onclick="openModal('modalInputNilai')" class="bg-md-primary hover:bg-md-primaryHover text-white text-xs font-medium px-4 py-2.5 rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">edit</span> Input Nilai Baru
                        </button>
                        <!-- TOMBOL EKSPOR EXCEL NIKAI YANG DIMINTA -->
                        <button onclick="exportNilaiToExcel()" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">description</span> Export Excel Nilai
                        </button>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card flex flex-wrap gap-4 items-center justify-between">
                    <div class="flex flex-wrap gap-3 items-center">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Kelas Target</label>
                            <select class="bg-slate-100 text-xs font-medium rounded-xl px-3 py-2 border border-slate-200 outline-none">
                                <option>X IPA 1 (Wali: Drs. Ahmad)</option>
                                <option>XI IPA 2 (Wali: Siti Nurhaliza M.Pd)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Mata Pelajaran</label>
                            <select class="bg-slate-100 text-xs font-medium rounded-xl px-3 py-2 border border-slate-200 outline-none">
                                <option>Matematika Tingkat Lanjut</option>
                                <option>Fisika Dasar</option>
                                <option>Bahasa Indonesia</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Semester</label>
                            <select class="bg-slate-100 text-xs font-medium rounded-xl px-3 py-2 border border-slate-200 outline-none">
                                <option>Ganjil 2026/2027</option>
                                <option>Genap 2025/2026</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500">KKM Mata Pelajaran:</span>
                        <span class="text-sm font-bold text-md-primary block">75.00</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md-card overflow-hidden">
                    <div class="p-4 border-b border-slate-200 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 text-sm">Input Nilai Formatif & Sumatif</h3>
                        <span class="text-xs text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full font-medium">Auto-Calculated Grade</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold">
                                <tr>
                                    <th class="p-3">Nama Siswa</th>
                                    <th class="p-3">Tugas / Harian (30%)</th>
                                    <th class="p-3">UTS (30%)</th>
                                    <th class="p-3">UAS (40%)</th>
                                    <th class="p-3">Nilai Akhir</th>
                                    <th class="p-3">Predikat</th>
                                    <th class="p-3">Status KKM</th>
                                    <th class="p-3 text-center">E-Rapor Preview</th>
                                </tr>
                            </thead>
                            <tbody id="penilaianTableBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 4: JADWAL PELAJARAN -->
            <section id="tab-jadwal" class="space-y-6 hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Jadwal Pelajaran Mingguan</h2>
                        <p class="text-xs text-slate-500">Pengaturan jam pelajaran, ruang kelas, dan guru pengampu semester ganjil.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select id="filterHariJadwal" onchange="renderJadwalTable()" class="bg-white border border-slate-200 text-xs font-semibold px-3.5 py-2.5 rounded-xl outline-none">
                            <option value="Senin">Hari Senin</option>
                            <option value="Selasa">Hari Selasa</option>
                            <option value="Rabu">Hari Rabu</option>
                            <option value="Kamis">Hari Kamis</option>
                        </select>
                        <button onclick="showToast('Jadwal pelajaran berhasil dicetak')" class="bg-md-primary hover:bg-md-primaryHover text-white text-xs font-medium px-4 py-2.5 rounded-xl flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">print</span> Cetak Jadwal
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold">
                                <tr>
                                    <th class="p-4">Jam Ke</th>
                                    <th class="p-4">Waktu</th>
                                    <th class="p-4">Mata Pelajaran</th>
                                    <th class="p-4">Kelas</th>
                                    <th class="p-4">Guru Pengampu</th>
                                    <th class="p-4">Ruang</th>
                                </tr>
                            </thead>
                            <tbody id="jadwalTableBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 5: DATA TENAGA PENDIDIK -->
            <section id="tab-guru" class="space-y-6 hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Data Tenaga Pendidik & Staf</h2>
                        <p class="text-xs text-slate-500">Direktori lengkap guru mata pelajaran, wali kelas, dan tenaga kependidikan SMA Cakrawala Nusantara.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="filterStatusGuru" onchange="renderGuruCards()" class="bg-white border border-slate-200 text-xs font-semibold px-3.5 py-2.5 rounded-xl outline-none">
                            <option value="">Semua Status</option>
                            <option value="Guru Tetap">Guru Tetap</option>
                            <option value="Honorer">Honorer</option>
                        </select>
                        <button onclick="exportGuruToExcel()" class="bg-md-primary hover:bg-md-primaryHover text-white text-xs font-medium px-4 py-2.5 rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-lg">download</span> Unduh Excel Guru
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-teal-600 to-teal-700 text-white p-4 rounded-2xl shadow-md flex items-center justify-between">
                        <div>
                            <p class="text-xs text-blue-100 uppercase font-semibold">Total Pendidik & Staf</p>
                            <p class="text-2xl font-bold mt-1">84 Orang</p>
                        </div>
                        <span class="material-symbols-outlined text-4xl text-white/30">badge</span>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card flex items-center justify-between">
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-semibold">Guru Tetap (PNS / Yayasan)</p>
                            <p class="text-2xl font-bold text-emerald-600 mt-1">48 Guru</p>
                        </div>
                        <span class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl material-symbols-outlined">verified_user</span>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card flex items-center justify-between">
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-semibold">Guru Mapel & Staf Pendukung</p>
                            <p class="text-2xl font-bold text-amber-600 mt-1">36 Orang</p>
                        </div>
                        <span class="p-2.5 bg-amber-50 text-amber-600 rounded-xl material-symbols-outlined">groups</span>
                    </div>
                </div>

                <div id="guruCardsGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
            </section>

            <!-- TAB 6: LAPORAN & ANALITIK -->
            <section id="tab-analitik" class="space-y-6 hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Laporan & Analitik Akademik</h2>
                        <p class="text-xs text-slate-500">Evaluasi ketuntasan KKM, tren kehadiran siswa, dan unduhan laporan resmi sekolah.</p>
                    </div>
                    <button onclick="exportNilaiToExcel()" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium px-4 py-2.5 rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-lg">summarize</span> Export Excel Laporan
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card">
                        <p class="text-xs font-semibold text-slate-500 uppercase">Ketuntasan KKM</p>
                        <p class="text-2xl font-bold text-emerald-600 mt-2">91.8%</p>
                        <p class="text-xs text-slate-400 mt-1">1,146 dari 1,248 siswa tuntas</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card">
                        <p class="text-xs font-semibold text-slate-500 uppercase">Mapel Tertinggi</p>
                        <p class="text-lg font-bold text-slate-900 mt-2">Bahasa Inggris</p>
                        <p class="text-xs text-blue-600 font-medium mt-1">Rata-rata nilai 87.6</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card">
                        <p class="text-xs font-semibold text-slate-500 uppercase">Perlu Pendampingan</p>
                        <p class="text-2xl font-bold text-amber-600 mt-2">102 Siswa</p>
                        <p class="text-xs text-slate-400 mt-1">Jadwal remidial pekan depan</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-md-card">
                        <p class="text-xs font-semibold text-slate-500 uppercase">Kelengkapan Nilai Guru</p>
                        <p class="text-2xl font-bold text-md-primary mt-2">94.0%</p>
                        <p class="text-xs text-slate-400 mt-1">79 dari 84 guru sudah submit</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-md-card">
                        <div class="mb-4">
                            <h3 class="font-bold text-slate-800 text-base">Tren Kehadiran & Ketuntasan Bulanan</h3>
                            <p class="text-xs text-slate-500">Persentase kehadiran siswa sepanjang Semester Ganjil 2026/2027</p>
                        </div>
                        <div class="h-64 relative">
                            <canvas id="chartAnalitikLaporan"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-md-card space-y-3">
                        <h3 class="font-bold text-slate-800 text-base">Dokumen Laporan Siap Unduh</h3>
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Rekap Nilai UTS Ganjil</p>
                                <p class="text-[11px] text-slate-500">Format Excel (.xlsx) • 36 Kelas</p>
                            </div>
                            <button onclick="exportNilaiToExcel()" class="p-2 text-md-primary hover:bg-blue-100 rounded-lg">
                                <span class="material-symbols-outlined text-lg">download</span>
                            </button>
                        </div>
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Laporan Data Siswa</p>
                                <p class="text-[11px] text-slate-500">Format Excel (.xlsx)</p>
                            </div>
                            <button onclick="exportSiswaToExcel()" class="p-2 text-md-primary hover:bg-blue-100 rounded-lg">
                                <span class="material-symbols-outlined text-lg">download</span>
                            </button>
                        </div>
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Laporan Direktori Guru</p>
                                <p class="text-[11px] text-slate-500">Format Excel (.xlsx)</p>
                            </div>
                            <button onclick="exportGuruToExcel()" class="p-2 text-md-primary hover:bg-blue-100 rounded-lg">
                                <span class="material-symbols-outlined text-lg">download</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- MODAL INPUT NILAI -->
    <div id="modalInputNilai" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="p-4 bg-md-primary text-white flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <span class="material-symbols-outlined">edit_square</span>
                    <h3 class="font-bold text-base">Input Nilai Siswa Baru</h3>
                </div>
                <button onclick="closeModal('modalInputNilai')" class="text-white/80 hover:text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="formInputNilai" onsubmit="simpanInputNilai(event)" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Siswa</label>
                    <select id="modalSelectSiswa" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-md-primary outline-none" required>
                        <option value="Ahmad Rizky Pratama">Ahmad Rizky Pratama (X IPA 1)</option>
                        <option value="Siti Nur Haliza">Siti Nur Haliza (X IPA 1)</option>
                        <option value="Budi Santoso">Budi Santoso (X IPS 2)</option>
                        <option value="Dewi Lestari">Dewi Lestari (XI IPA 1)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Mata Pelajaran</label>
                    <select id="modalSelectMapel" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-md-primary outline-none" required>
                        <option value="Matematika Tingkat Lanjut">Matematika Tingkat Lanjut</option>
                        <option value="Fisika Dasar">Fisika Dasar</option>
                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                        <option value="Bahasa Inggris">Bahasa Inggris</option>
                    </select>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tugas (30%)</label>
                        <input type="number" min="0" max="100" id="valTugas" oninput="hitungNilaiOtomatisModal()" placeholder="0-100" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-md-primary outline-none text-center font-bold" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">UTS (30%)</label>
                        <input type="number" min="0" max="100" id="valUTS" oninput="hitungNilaiOtomatisModal()" placeholder="0-100" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-md-primary outline-none text-center font-bold" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">UAS (40%)</label>
                        <input type="number" min="0" max="100" id="valUAS" oninput="hitungNilaiOtomatisModal()" placeholder="0-100" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:border-md-primary outline-none text-center font-bold" required>
                    </div>
                </div>

                <div class="p-3 bg-slate-100 rounded-xl flex items-center justify-between text-xs">
                    <div>
                        <p class="text-slate-500 text-[11px]">Nilai Akhir Estimasi:</p>
                        <p id="previewNilaiAkhir" class="text-base font-bold text-md-primary">0.00</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-[11px]">Predikat / Status KKM:</p>
                        <div class="flex items-center gap-2">
                            <span id="previewPredikat" class="font-bold text-slate-700 bg-slate-200 px-2 py-0.5 rounded text-xs">-</span>
                            <span id="previewKKM" class="font-semibold text-slate-500 bg-white px-2 py-0.5 rounded border border-slate-200 text-[11px]">-</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeModal('modalInputNilai')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-md-primary hover:bg-md-primaryHover text-white text-xs font-semibold rounded-xl shadow-md">Simpan Data Nilai</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH SISWA -->
    <div id="modalTambahSiswa" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
            <div class="p-4 bg-md-primary text-white flex justify-between items-center">
                <h3 class="font-bold text-sm">Tambah Siswa Baru</h3>
                <button onclick="closeModal('modalTambahSiswa')" class="text-white/80 hover:text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form onsubmit="tambahSiswaBaru(event)" class="p-6 space-y-3 text-xs">
                <div>
                    <label class="block text-slate-600 mb-1 font-semibold">Nama Lengkap</label>
                    <input type="text" id="inputNamaSiswa" placeholder="Masukkan nama lengkap..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-md-primary" required>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1 font-semibold">NISN</label>
                    <input type="text" id="inputNisnSiswa" placeholder="10 Digit NISN..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-md-primary" required>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1 font-semibold">Kelas / Jurusan</label>
                    <select id="inputKelasSiswa" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-md-primary">
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="X IPS 2">X IPS 2</option>
                        <option value="XI IPA 1">XI IPA 1</option>
                        <option value="XII IPA 1">XII IPA 1</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-4">
                    <button type="button" onclick="closeModal('modalTambahSiswa')" class="px-3 py-2 bg-slate-100 rounded-xl font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-md-primary text-white rounded-xl font-semibold">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let dataPenilaian = [
            { id: 1, nama: "Ahmad Rizky Pratama", kelas: "X IPA 1", tugas: 88, uts: 82, uas: 85 },
            { id: 2, nama: "Siti Nur Haliza", kelas: "X IPA 1", tugas: 95, uts: 90, uas: 92 },
            { id: 3, nama: "Budi Santoso", kelas: "X IPS 2", tugas: 70, uts: 65, uas: 72 },
            { id: 4, nama: "Dewi Lestari", kelas: "XI IPA 1", tugas: 80, uts: 85, uas: 88 }
        ];

        let dataSiswa = [
            { nisn: "0051234567", nama: "Ahmad Rizky Pratama", jurusan: "X IPA 1", gender: "Laki-Laki", status: "Aktif" },
            { nisn: "0057654321", nama: "Siti Nur Haliza", jurusan: "X IPA 1", gender: "Perempuan", status: "Aktif" },
            { nisn: "0059876543", nama: "Budi Santoso", jurusan: "X IPS 2", gender: "Laki-Laki", status: "Aktif" },
            { nisn: "0053456789", nama: "Dewi Lestari", jurusan: "XI IPA 1", gender: "Perempuan", status: "Aktif" }
        ];

        const dataGuru = [
            { nip: "198405122010011004", nama: "Drs. Ahmad Hidayat, M.Si.", mapel: "Matematika Tingkat Lanjut", wali: "Wali Kelas X IPA 1", status: "Guru Tetap", kontak: "ahmad.hidayat@siakad.sch.id", warna: "bg-blue-100 text-blue-700" },
            { nip: "198809232014022002", nama: "Siti Nurhaliza, S.Pd., M.Pd.", mapel: "Fisika Dasar", wali: "Wali Kelas XI IPA 2", status: "Guru Tetap", kontak: "siti.nurhaliza@siakad.sch.id", warna: "bg-emerald-100 text-emerald-700" },
            { nip: "199203112019031001", nama: "Rendra Wijaya, S.S.", mapel: "Bahasa Indonesia", wali: "Wali Kelas X IPS 2", status: "Guru Tetap", kontak: "rendra.wijaya@siakad.sch.id", warna: "bg-purple-100 text-purple-700" },
            { nip: "199511042022012005", nama: "Nadia Kusuma, S.Pd.", mapel: "Bahasa Inggris", wali: "Pembina Ekstrakurikuler", status: "Honorer", kontak: "nadia.kusuma@siakad.sch.id", warna: "bg-amber-100 text-amber-700" },
            { nip: "199107192020041002", nama: "Hendra Gunawan, S.Kom.", mapel: "Informatika & TIK", wali: "Koordinator Lab Komputer", status: "Guru Tetap", kontak: "hendra.gunawan@siakad.sch.id", warna: "bg-cyan-100 text-cyan-700" },
            { nip: "199602282023012003", nama: "Ayu Rahmawati, S.Pd.", mapel: "Biologi", wali: "Wali Kelas XI IPA 1", status: "Honorer", kontak: "ayu.rahmawati@siakad.sch.id", warna: "bg-rose-100 text-rose-700" }
        ];

        const dataJadwal = {
            Senin: [
                { jam: "1 - 2", waktu: "07.15 - 08.45", mapel: "Matematika Tingkat Lanjut", kelas: "X IPA 1", guru: "Drs. Ahmad Hidayat, M.Si.", ruang: "R. Lab Sains 1" },
                { jam: "3 - 4", waktu: "08.45 - 10.15", mapel: "Bahasa Indonesia", kelas: "X IPS 2", guru: "Rendra Wijaya, S.S.", ruang: "R. Kelas 10B" },
                { jam: "5 - 6", waktu: "10.30 - 12.00", mapel: "Fisika Dasar", kelas: "XI IPA 2", guru: "Siti Nurhaliza, S.Pd., M.Pd.", ruang: "R. Fisika" }
            ],
            Selasa: [
                { jam: "1 - 2", waktu: "07.15 - 08.45", mapel: "Bahasa Inggris", kelas: "XI IPA 1", guru: "Nadia Kusuma, S.Pd.", ruang: "R. Multimedia" },
                { jam: "3 - 4", waktu: "08.45 - 10.15", mapel: "Informatika & TIK", kelas: "X IPA 1", guru: "Hendra Gunawan, S.Kom.", ruang: "Lab Komputer 1" }
            ],
            Rabu: [
                { jam: "1 - 2", waktu: "07.15 - 08.45", mapel: "Biologi", kelas: "XI IPA 1", guru: "Ayu Rahmawati, S.Pd.", ruang: "Lab Biologi" },
                { jam: "3 - 4", waktu: "08.45 - 10.15", mapel: "Matematika Tingkat Lanjut", kelas: "XI IPA 2", guru: "Drs. Ahmad Hidayat, M.Si.", ruang: "R. Kelas 11B" }
            ],
            Kamis: [
                { jam: "1 - 2", waktu: "07.15 - 08.45", mapel: "Fisika Dasar", kelas: "X IPA 1", guru: "Siti Nurhaliza, S.Pd., M.Pd.", ruang: "R. Fisika" },
                { jam: "3 - 4", waktu: "08.45 - 10.15", mapel: "Bahasa Inggris", kelas: "X IPS 2", guru: "Nadia Kusuma, S.Pd.", ruang: "R. Kelas 10B" }
            ]
        };

        function switchTab(tabId) {
            const sections = document.querySelectorAll('main > section');
            sections.forEach(sec => sec.classList.add('hidden'));

            const tabs = document.querySelectorAll('.nav-item');
            tabs.forEach(t => t.classList.remove('active-tab'));

            const activeSection = document.getElementById('tab-' + tabId);
            const activeNav = document.getElementById('nav-' + tabId);
            if (activeSection) activeSection.classList.remove('hidden');
            if (activeNav) activeNav.classList.add('active-tab');
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hidden');
        }

        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function hitungNilai(tugas, uts, uas) {
            const finalScore = (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
            let predikat = 'D';
            if (finalScore >= 85) predikat = 'A';
            else if (finalScore >= 75) predikat = 'B';
            else if (finalScore >= 65) predikat = 'C';

            const statusKKM = finalScore >= 75 ? 'Tuntas' : 'Remidial';
            return {
                finalScore: finalScore.toFixed(2),
                predikat: predikat,
                statusKKM: statusKKM
            };
        }

        function hitungNilaiOtomatisModal() {
            const t = parseFloat(document.getElementById('valTugas').value) || 0;
            const u = parseFloat(document.getElementById('valUTS').value) || 0;
            const a = parseFloat(document.getElementById('valUAS').value) || 0;

            const res = hitungNilai(t, u, a);

            document.getElementById('previewNilaiAkhir').innerText = res.finalScore;
            document.getElementById('previewPredikat').innerText = res.predikat;
            document.getElementById('previewKKM').innerText = res.statusKKM;

            if (res.statusKKM === 'Tuntas') {
                document.getElementById('previewKKM').className = "font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded text-[11px]";
            } else {
                document.getElementById('previewKKM').className = "font-semibold text-rose-700 bg-rose-100 px-2 py-0.5 rounded text-[11px]";
            }
        }

        function simpanInputNilai(event) {
            event.preventDefault();
            const nama = document.getElementById('modalSelectSiswa').value;
            const tugas = parseFloat(document.getElementById('valTugas').value) || 0;
            const uts = parseFloat(document.getElementById('valUTS').value) || 0;
            const uas = parseFloat(document.getElementById('valUAS').value) || 0;

            const idx = dataPenilaian.findIndex(d => d.nama === nama);
            if (idx !== -1) {
                dataPenilaian[idx].tugas = tugas;
                dataPenilaian[idx].uts = uts;
                dataPenilaian[idx].uas = uas;
            } else {
                dataPenilaian.push({ id: Date.now(), nama: nama, kelas: 'X IPA 1', tugas, uts, uas });
            }

            renderPenilaianTable();
            closeModal('modalInputNilai');
            showToast(`Nilai untuk ${nama} berhasil disimpan!`);
            switchTab('penilaian');
        }

        function tambahSiswaBaru(event) {
            event.preventDefault();
            const nama = document.getElementById('inputNamaSiswa').value.trim();
            const nisn = document.getElementById('inputNisnSiswa').value.trim();
            const jurusan = document.getElementById('inputKelasSiswa').value;
            if (!nama || !nisn) return;

            dataSiswa.unshift({
                nisn: nisn,
                nama: nama,
                jurusan: jurusan,
                gender: "Laki-Laki",
                status: "Aktif"
            });

            const selectSiswa = document.getElementById('modalSelectSiswa');
            const opt = document.createElement('option');
            opt.value = nama;
            opt.textContent = `${nama} (${jurusan})`;
            selectSiswa.appendChild(opt);

            renderSiswaTable();
            closeModal('modalTambahSiswa');
            event.target.reset();
            showToast(`Siswa ${nama} berhasil ditambahkan!`);
        }

        function renderPenilaianTable() {
            const tbody = document.getElementById('penilaianTableBody');
            if(!tbody) return;
            tbody.innerHTML = '';

            dataPenilaian.forEach(item => {
                const res = hitungNilai(item.tugas, item.uts, item.uas);
                const badgeKKM = res.statusKKM === 'Tuntas'
                    ? '<span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-1 rounded-full">Tuntas</span>'
                    : '<span class="text-rose-700 font-semibold bg-rose-50 px-2 py-1 rounded-full">Remidial</span>';

                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50 transition-colors";
                tr.innerHTML = `
                    <td class="p-3 font-semibold text-slate-800">${item.nama}</td>
                    <td class="p-3"><input type="number" value="${item.tugas}" onchange="updateDirectScore(${item.id}, 'tugas', this.value)" class="w-16 p-1.5 border border-slate-200 rounded-lg text-center font-medium"></td>
                    <td class="p-3"><input type="number" value="${item.uts}" onchange="updateDirectScore(${item.id}, 'uts', this.value)" class="w-16 p-1.5 border border-slate-200 rounded-lg text-center font-medium"></td>
                    <td class="p-3"><input type="number" value="${item.uas}" onchange="updateDirectScore(${item.id}, 'uas', this.value)" class="w-16 p-1.5 border border-slate-200 rounded-lg text-center font-medium"></td>
                    <td class="p-3 font-bold text-blue-700 text-sm">${res.finalScore}</td>
                    <td class="p-3"><span class="bg-blue-100 text-blue-800 font-bold px-2 py-0.5 rounded">${res.predikat}</span></td>
                    <td class="p-3">${badgeKKM}</td>
                    <td class="p-3 text-center">
                        <button onclick="exportSingleSiswaExcel('${item.nama}')" class="text-md-primary hover:text-md-primaryHover font-medium flex items-center justify-center gap-1 mx-auto">
                            <span class="material-symbols-outlined text-base">download</span> Unduh Excel
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function updateDirectScore(id, field, value) {
            const item = dataPenilaian.find(d => d.id === id);
            if (item) {
                item[field] = parseFloat(value) || 0;
                renderPenilaianTable();
                showToast('Nilai berhasil diperbarui');
            }
        }

        // ==========================================
        // FITUR EKSPOR REAL EXCEL (.XLSX)
        // ==========================================
        function exportNilaiToExcel() {
            if (typeof XLSX === 'undefined') {
                showToast('Gagal mengunduh: pustaka XLSX belum siap');
                return;
            }

            const exportData = dataPenilaian.map((item, idx) => {
                const res = hitungNilai(item.tugas, item.uts, item.uas);
                return {
                    "No": idx + 1,
                    "Nama Siswa": item.nama,
                    "Kelas": item.kelas,
                    "Nilai Tugas (30%)": item.tugas,
                    "Nilai UTS (30%)": item.uts,
                    "Nilai UAS (40%)": item.uas,
                    "Nilai Akhir": parseFloat(res.finalScore),
                    "Predikat": res.predikat,
                    "Status KKM": res.statusKKM
                };
            });

            const worksheet = XLSX.utils.json_to_sheet(exportData);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Rekap Nilai SIAKAD");

            // Otomatis Atur Lebar Kolom
            worksheet['!cols'] = [
                { wch: 5 },  // No
                { wch: 26 }, // Nama
                { wch: 12 }, // Kelas
                { wch: 18 }, // Tugas
                { wch: 16 }, // UTS
                { wch: 16 }, // UAS
                { wch: 14 }, // Nilai Akhir
                { wch: 10 }, // Predikat
                { wch: 14 }  // Status KKM
            ];

            XLSX.writeFile(workbook, "Rekap_Nilai_SIAKAD_Sekolah.xlsx");
            showToast("File Rekap_Nilai_SIAKAD_Sekolah.xlsx berhasil diunduh!");
        }

        function exportSingleSiswaExcel(namaSiswa) {
            const item = dataPenilaian.find(d => d.nama === namaSiswa);
            if (!item) return;

            const res = hitungNilai(item.tugas, item.uts, item.uas);
            const singleData = [{
                "Nama Siswa": item.nama,
                "Kelas": item.kelas,
                "Nilai Tugas": item.tugas,
                "Nilai UTS": item.uts,
                "Nilai UAS": item.uas,
                "Nilai Akhir": parseFloat(res.finalScore),
                "Predikat": res.predikat,
                "Status KKM": res.statusKKM
            }];

            const worksheet = XLSX.utils.json_to_sheet(singleData);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Rapor Siswa");

            const safeName = item.nama.replace(/[^a-zA-Z0-9]/g, "_");
            XLSX.writeFile(workbook, `Rapor_${safeName}.xlsx`);
            showToast(`File Excel Rapor ${item.nama} berhasil diunduh!`);
        }

        function exportSiswaToExcel() {
            const worksheet = XLSX.utils.json_to_sheet(dataSiswa);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Data Siswa");
            XLSX.writeFile(workbook, "Master_Data_Siswa.xlsx");
            showToast("Master Data Siswa berhasil diexport ke Excel!");
        }

        function exportGuruToExcel() {
            const cleanGuru = dataGuru.map(g => ({
                "NIP": g.nip,
                "Nama Pendidik": g.nama,
                "Mata Pelajaran": g.mapel,
                "Wali Kelas": g.wali,
                "Status": g.status,
                "Kontak": g.kontak
            }));
            const worksheet = XLSX.utils.json_to_sheet(cleanGuru);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Data Pendidik");
            XLSX.writeFile(workbook, "Direktori_Guru_Staf.xlsx");
            showToast("Direktori Guru & Staf berhasil diexport ke Excel!");
        }

        function renderSiswaTable(filterText = "") {
            const tbody = document.getElementById('siswaTableBody');
            if(!tbody) return;
            tbody.innerHTML = '';

            const q = filterText.toLowerCase();
            const filtered = dataSiswa.filter(s =>
                s.nama.toLowerCase().includes(q) ||
                s.nisn.toLowerCase().includes(q) ||
                s.jurusan.toLowerCase().includes(q)
            );

            filtered.forEach(s => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50";
                tr.innerHTML = `
                    <td class="p-4 font-mono font-medium text-slate-600">${s.nisn}</td>
                    <td class="p-4 font-bold text-slate-900">${s.nama}</td>
                    <td class="p-4"><span class="bg-slate-100 px-2.5 py-1 rounded-lg text-slate-700 font-medium">${s.jurusan}</span></td>
                    <td class="p-4">${s.gender}</td>
                    <td class="p-4"><span class="bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full text-[11px]">${s.status}</span></td>
                    <td class="p-4 text-center">
                        <button onclick="bukaInputNilaiUntukSiswa('${s.nama}')" class="text-blue-600 hover:text-blue-800 font-semibold">Input Nilai</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function bukaInputNilaiUntukSiswa(nama) {
            const sel = document.getElementById('modalSelectSiswa');
            if (sel) sel.value = nama;
            openModal('modalInputNilai');
        }

        function renderGuruCards(filterText = "") {
            const container = document.getElementById('guruCardsGrid');
            if(!container) return;
            const statusFilter = document.getElementById('filterStatusGuru')?.value || "";
            const q = filterText.toLowerCase();
            container.innerHTML = '';

            const filtered = dataGuru.filter(g => {
                const matchStatus = !statusFilter || g.status === statusFilter;
                const matchSearch = !q || g.nama.toLowerCase().includes(q) || g.mapel.toLowerCase().includes(q) || g.wali.toLowerCase().includes(q);
                return matchStatus && matchSearch;
            });

            filtered.forEach(g => {
                const badgeClass = g.status === 'Guru Tetap'
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                    : 'bg-amber-50 text-amber-700 border-amber-200';

                const card = document.createElement('div');
                card.className = "bg-white p-5 rounded-2xl border border-slate-200/80 shadow-md-card hover:shadow-md transition-all flex flex-col justify-between gap-4";
                card.innerHTML = `
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl ${g.warna} font-bold flex items-center justify-center text-sm shrink-0">
                                ${g.nama.replace(/[^A-Za-z ]/g, '').trim().split(' ').slice(0,2).map(w => w[0]).join('')}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm leading-snug">${g.nama}</h4>
                                <p class="text-[11px] font-mono text-slate-400 mt-0.5">NIP. ${g.nip}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full border shrink-0 ${badgeClass}">${g.status}</span>
                    </div>

                    <div class="space-y-1.5 text-xs text-slate-600 border-t border-slate-100 pt-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base text-slate-400">menu_book</span>
                            <span class="font-medium text-slate-800">${g.mapel}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base text-slate-400">supervisor_account</span>
                            <span>${g.wali}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base text-slate-400">mail</span>
                            <span class="text-slate-500">${g.kontak}</span>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function renderJadwalTable() {
            const tbody = document.getElementById('jadwalTableBody');
            if(!tbody) return;
            const hari = document.getElementById('filterHariJadwal')?.value || "Senin";
            const list = dataJadwal[hari] || [];
            tbody.innerHTML = '';

            list.forEach(j => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50";
                tr.innerHTML = `
                    <td class="p-4 font-bold text-md-primary">${j.jam}</td>
                    <td class="p-4 font-mono text-slate-600">${j.waktu}</td>
                    <td class="p-4 font-bold text-slate-800">${j.mapel}</td>
                    <td class="p-4"><span class="bg-blue-50 text-blue-700 font-semibold px-2.5 py-1 rounded-lg">${j.kelas}</span></td>
                    <td class="p-4">${j.guru}</td>
                    <td class="p-4 text-slate-500">${j.ruang}</td>
                `;
                tbody.appendChild(tr);
            });
        }

        function handleGlobalSearch(val) {
            renderSiswaTable(val);
            renderGuruCards(val);
        }

        function showToast(msg) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = "bg-slate-900 text-white text-xs px-4 py-3 rounded-xl shadow-lg flex items-center gap-2";
            toast.innerHTML = `<span class="material-symbols-outlined text-green-400 text-sm">check_circle</span> ${msg}`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        window.addEventListener('DOMContentLoaded', () => {
            renderPenilaianTable();
            renderSiswaTable();
            renderGuruCards();
            renderJadwalTable();

            const ctx = document.getElementById('chartNilaiDashboard');
            if(ctx) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Kelas X IPA', 'Kelas X IPS', 'Kelas XI IPA', 'Kelas XI IPS', 'Kelas XII IPA', 'Kelas XII IPS'],
                        datasets: [
                            {
                                label: 'Rata-Rata Angkatan',
                                data: [86.5, 82.0, 88.4, 84.2, 90.1, 85.6],
                                backgroundColor: '#008B8B',
                                borderRadius: 8
                            },
                            {
                                label: 'Batas KKM (75)',
                                data: [75, 75, 75, 75, 75, 75],
                                type: 'line',
                                borderColor: '#EF4444',
                                borderDash: [5, 5],
                                fill: false
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }

            const ctxAnalitik = document.getElementById('chartAnalitikLaporan');
            if(ctxAnalitik) {
                new Chart(ctxAnalitik, {
                    type: 'line',
                    data: {
                        labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
                        datasets: [
                            {
                                label: 'Kehadiran Siswa (%)',
                                data: [95.2, 95.8, 96.1, 96.0, 96.4],
                                borderColor: '#1565C0',
                                backgroundColor: 'rgba(21, 101, 192, 0.12)',
                                fill: true,
                                tension: 0.35
                            },
                            {
                                label: 'Ketuntasan KKM (%)',
                                data: [87.5, 89.0, 90.2, 91.1, 91.8],
                                borderColor: '#10B981',
                                backgroundColor: 'transparent',
                                tension: 0.35
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }
        });
    </script>
</body>
</html>