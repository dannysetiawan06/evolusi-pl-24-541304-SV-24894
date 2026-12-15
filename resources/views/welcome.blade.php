<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabInventory — Sistem Manajemen Inventaris Laboratorium</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            line-height: 1.6;
        }
        header {
            background: #0f3460;
            color: #ffffff;
            padding: 2.5rem 1.5rem;
            text-align: center;
        }
        header h1 { font-size: 2rem; margin-bottom: 0.5rem; }
        header p { opacity: 0.9; font-size: 1rem; }
        main {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }
        .card {
            background: #ffffff;
            border-radius: 10px;
            padding: 1.75rem;
            box-shadow: 0 2px 10px rgba(15, 52, 96, 0.08);
            margin-bottom: 1.5rem;
        }
        .card h2 { color: #0f3460; margin-bottom: 0.75rem; font-size: 1.25rem; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .feature {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
        }
        .feature h3 { font-size: 1rem; color: #1d4ed8; margin-bottom: 0.35rem; }
        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }
        footer {
            text-align: center;
            color: #64748b;
            font-size: 0.875rem;
            padding: 1.5rem 1rem 2.5rem;
            border-top: 1px solid #e2e8f0;
            margin-top: 2rem;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.75rem;
        }
        .meta-table td {
            padding: 0.5rem 0.25rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .meta-table td:first-child {
            font-weight: 600;
            width: 180px;
            color: #334155;
        }
    </style>
</head>
<body>
    <header>
        <h1>LabInventory</h1>
        <p>Sistem Manajemen Inventaris Peralatan Laboratorium — KEPL 2026</p>
    </header>
    <main>
        <section class="card">
            <span class="badge">Laravel {{ app()->version() }} &bull; PHP {{ PHP_VERSION }}</span>
            <h2>Tentang Aplikasi</h2>
            <p>
                LabInventory dirancang untuk membantu pengelolaan, pemantauan kondisi, dan pencatatan
                peralatan laboratorium di lingkungan D-IV Teknologi Rekayasa Perangkat Lunak UGM.
            </p>
            <div class="grid">
                <div class="feature">
                    <h3>Pencatatan Terpusat</h3>
                    <p>Mendata kode alat, kategori, jumlah unit, kondisi fisik, dan lokasi penyimpanan.</p>
                </div>
                <div class="feature">
                    <h3>Git Flow &amp; CI/CD</h3>
                    <p>Pengembangan terstruktur dengan cabang main, dev, dan feature serta otomasi GitHub Actions.</p>
                </div>
                <div class="feature">
                    <h3>Siap Berevolusi</h3>
                    <p>Dirancang modular untuk mendukung REST API, SPA Vue 3, Docker, dan observabilitas.</p>
                </div>
            </div>
        </section>
        <section class="card">
            <h2>Informasi Praktikum</h2>
            <table class="meta-table">
                <tr><td>Mahasiswa</td><td>Danny Setiawan</td></tr>
                <tr><td>NIM</td><td>24/541304/SV/24894</td></tr>
                <tr><td>Kelas</td><td>AA</td></tr>
                <tr><td>Mata Kuliah</td><td>Konstruksi dan Evolusi Perangkat Lunak (KEPL 2026)</td></tr>
            </table>
        </section>
    </main>
    <footer>
        &copy; 2026 LabInventory &mdash; Danny Setiawan (24/541304/SV/24894) &bull; D-IV TRPL Sekolah Vokasi UGM
    </footer>
</body>
</html>
