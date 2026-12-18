<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Modular CRUD - Lab 10</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
        }
        header {
            background: #1e3a8a;
            color: #ffffff;
            padding: 14px 24px;
        }
        header h1 {
            margin: 0;
            font-size: 20px;
        }
        .layout {
            display: flex;
            min-height: calc(100vh - 104px);
        }
        nav.sidebar {
            width: 230px;
            background: #eff6ff;
            border-right: 1px solid #cbd5e1;
            padding: 18px 14px;
            flex-shrink: 0;
        }
        nav.sidebar .menu-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #475569;
            margin: 14px 0 6px;
        }
        nav.sidebar .menu-title:first-child {
            margin-top: 0;
        }
        nav.sidebar a {
            display: block;
            padding: 7px 10px;
            margin-bottom: 4px;
            border-radius: 6px;
            color: #1e40af;
            text-decoration: none;
            font-size: 14px;
        }
        nav.sidebar a:hover {
            background: #dbeafe;
        }
        main.content {
            flex: 1;
            padding: 24px;
            background: #ffffff;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            font-size: 14px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 9px 10px;
            text-align: left;
            vertical-align: middle;
        }
        table.data-table th {
            background: #f8fafc;
            font-weight: bold;
        }
        .btn-link {
            display: inline-block;
            padding: 7px 12px;
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }
        .btn-link:hover {
            background: #1e40af;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 14px;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 14px;
        }
        footer {
            background: #1e3a8a;
            color: #e2e8f0;
            padding: 12px 24px;
            font-size: 13px;
        }
        footer p {
            margin: 0;
        }
    </style>
    <!-- style untuk semua halaman -->
<link rel="stylesheet" href="/lab10_php_oop/assets/css/style.css">
</head>
<body>
<header>
    <h1>Aplikasi Modular CRUD (PHP OOP)</h1>
    <nav class="top-right" style=": 8px;color: #ffffff;padding: 6px 0;" align="right">
            <a href="<?= $baseUrl ?>/index.php/home"" style="color: #e2e8f0; text-decoration: underline;">Home</a>
            <a href="<?= $baseUrl ?>/index.php/profil" style="color: #e2e8f0; text-decoration: underline;">Profil</a>
            <a href="<?= $baseUrl ?>/index.php/kontak" style="color: #e2e8f0; text-decoration: underline;">Kontak</a>
    </nav>
</header>



<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main class="content">