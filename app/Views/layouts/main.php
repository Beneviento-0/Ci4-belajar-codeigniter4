<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Toko Web II') ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b;
            background: #ffffff;
            line-height: 1.5;
        }
        .navbar {
            background-color: #1a3b8b;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 30px;
        }
        .navbar .brand {
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 700;
            text-decoration: none;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
            gap: 6px;
        }
        .navbar ul li a {
            color: #ffffff;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 0.95rem;
            transition: background-color 0.15s;
        }
        .navbar ul li a:hover,
        .navbar ul li a.active {
            background-color: #2563eb;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h1 {
            margin-top: 0;
            font-size: 1.85rem;
            color: #0f172a;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table.info th,
        table.info td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        table.info th {
            font-weight: 600;
            color: #475569;
            background-color: #f8fafc;
        }
        a {
            color: #2563eb;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff !important;
            padding: 6px 14px;
            border-radius: 4px;
            text-decoration: none !important;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .btn:hover {
            background-color: #1d4ed8;
        }
        .muted {
            color: #64748b;
        }
        code {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: Consolas, Monaco, "Courier New", monospace;
            font-size: 0.9em;
        }
        footer {
            margin-top: 60px;
            padding: 20px 0;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <?= $this->include('partials/navbar') ?>

    <main class="container">
        <?= $this->renderSection('content') ?>
    </main>

    <footer>
        &copy; 2026 Pemrograman Web II - Toko Web II
    </footer>
</body>
</html>
