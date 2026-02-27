<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; background-color: #f4f6f9; }

        /* Sidebar Styling */
        .sidebar { width: 250px; background-color: #2c3e50; color: white; height: 100vh; position: fixed; }
        .sidebar .logo { padding: 20px; text-align: center; font-size: 24px; font-weight: bold; background-color: #1a252f; border-bottom: 1px solid #34495e; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { border-bottom: 1px solid #34495e; }
        .sidebar ul li a { display: block; padding: 15px 20px; color: #ecf0f1; text-decoration: none; font-size: 15px; }
        .sidebar ul li a:hover { background-color: #34495e; border-left: 4px solid #3498db; padding-left: 16px; transition: 0.3s; }

        /* Main Content Styling */
        .main-content { margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; }

        /* Header Styling */
        .header { background-color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        .header .badge { background-color: #3498db; color: white; padding: 5px 15px; border-radius: 20px; font-size: 14px; font-weight: bold; }
        .header .badge span { background-color: #e74c3c; padding: 3px 8px; border-radius: 12px; margin-left: 5px; font-size: 12px;}

        /* Content Area & Global Styles */
        .content { padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        select, input { padding: 10px; width: 100%; max-width: 400px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 10px 15px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; display: inline-block; }
        .btn:hover { background: #2980b9; }
        .btn-success { background: #2ecc71; }
        .btn-success:hover { background: #27ae60; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">Dashboard</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="data_barang.php">List Produk</a></li>
            <li><a href="data_pelanggan.php">Customer</a></li>
            <li><a href="laporan.php">Laporan</a></li>
            <li><a href="kasir.php">Transaksi</a></li>
            <li><a href="#">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <div>Sistem Informasi Penjualan</div>
            <div class="badge">Admin <span>Admin</span></div>
        </div>

        <div class="content">