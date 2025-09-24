<?php
include 'config.php';
session_start();

// Check if user is logged in and has role 1 (ketua)
if(!isset($_SESSION['loggedin']) || $_SESSION['role'] != 1) {
    header("Location: dashboardketua.php");
    exit();
}
// Database connection
require_once 'config.php'; // Make sure this file contains your database connection details

// Get counts from database
$ambulan_total = 0;
$ambulan_tersedia = 0;
$total_pembayaran_penyewaan = 0;
$total_pembayaran_operational = 0;

// Query for total ambulances
$query = "SELECT COUNT(*) as total FROM data_ambulans";
$result = mysqli_query($conn, $query);
if($result) {
    $row = mysqli_fetch_assoc($result);
    $ambulan_total = $row['total'];
}

// Query for available ambulances
$query = "SELECT COUNT(*) as tersedia FROM data_ambulans WHERE status = 'tersedia'";
$result = mysqli_query($conn, $query);
if($result) {
    $row = mysqli_fetch_assoc($result);
    $ambulan_tersedia = $row['tersedia'];
}

// Query for total rental payments
$query = "SELECT SUM(nominal) as total FROM data_penyewaan";
$result = mysqli_query($conn, $query);
if($result) {
    $row = mysqli_fetch_assoc($result);
    $total_pembayaran_penyewaan = $row['total'] ? $row['total'] : 0;
}

// Query for total operational payments
$query = "SELECT SUM(nominal) as total FROM data_operational";
$result = mysqli_query($conn, $query);
if($result) {
    $row = mysqli_fetch_assoc($result);
    $total_pembayaran_operational = $row['total'] ? $row['total'] : 0;
}

// Format currency
function format_currency($value) {
    return 'Rp ' . number_format($value, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ketua - Penyewaan Ambulan</title>
    <link href="asset/img/dkm.png" rel="icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f9fc;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #1e90ff, #87ceeb);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo img {
            height: 40px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e90ff;
            font-weight: bold;
        }
        
        .logout-btn {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        .sidebar {
            width: 250px;
            background-color: white;
            height: calc(100vh - 70px);
            position: fixed;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .sidebar.collapsed {
            transform: translateX(-250px);
        }
        
        .nav-menu {
            list-style: none;
        }
        
        .nav-item {
            margin-bottom: 5px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: #f0f7ff;
            color: #1e90ff;
            border-left: 4px solid #1e90ff;
        }
        
        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: 0;
        }
        
        .page-title {
            color: #444;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill);
            gap: 20px;
            margin-bottom: 1rem;
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 1.5rem;
        }
        
        .icon-blue {
            background: linear-gradient(135deg, #1e90ff, #87ceeb);
        }
        
        .icon-green {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .icon-orange {
            background: linear-gradient(135deg, #e67e22, #d35400);
        }

        .icon-red {
            background: linear-gradient(135deg, #e62222ff, #d30000ff);
        }
        
        .card-title {
            font-size: 1rem;
            color: #777;
        }
        
        .card-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #444;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8fafc;
            color: #666;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #1e90ff;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #187bcd;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        
        .toggle-sidebar {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            margin-right: 15px;
        }
        
        .sidebar-toggle-container {
            display: flex;
            align-items: center;
        }
    </style>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="sidebar-toggle-container">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="logo">
                <img src="asset/img/dkm.png" alt="Logo">
                <h1>Penyewaan Ambulan</h1>
            </div>
        </div>
        <div class="user-info">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?></div>
            <span><?php echo $_SESSION['nama']; ?></span>
            <a style='text-decoration:none;' href="index.php" class="logout-btn"><i  class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>
    
    <aside class="sidebar" id="sidebar">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard Ketua</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="dataadmin.php" class="nav-link">
                    <i class="fas fa-user-plus"></i>
                    <span>Data Admin</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="viewdataambulan.php" class="nav-link">
                    <i class="fas fa-ambulance"></i>
                    <span>Data Ambulan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="viewdatapenyewaan.php" class="nav-link">
                    <i class="fas fa-calendar-check"></i>
                    <span>Data Penyewaan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="viewdataoperational.php" class="nav-link">
                    <i class="fas fa-cogs"></i>
                    <span>Data Operational</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="viewlaporan.php" class="nav-link">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan Penyewaan & Operational</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>
    
    <main class="main-content" id="mainContent">
        <div class="page-title">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard Ketua</h2>
            <div>Tanggal: <?php echo date('d F Y'); ?></div>
        </div>
        
        <div class="card-container">
            <!-- Jumlah Ambulan -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon icon-blue">
                        <i class="fas fa-ambulance"></i>
                    </div>
                    <div>
                        <div class="card-title">Jumlah Ambulan</div>
                        <div class="card-value"><?php echo $ambulan_total; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-container">  
            <!-- Ambulan Tersedia -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon icon-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div class="card-title">Ambulan Tersedia</div>
                        <div class="card-value"><?php echo $ambulan_tersedia; ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-container">  
            <!-- Pembayaran Penyewaan -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon icon-orange">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <div class="card-title">Pembayaran Penyewaan</div>
                        <div class="card-value"><?php echo format_currency($total_pembayaran_penyewaan); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-container">  
            <!-- Pembayaran Operational -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon icon-red">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div>
                        <div class="card-title">Pembayaran Operational</div>
                        <div class="card-value"><?php echo format_currency($total_pembayaran_operational); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleSidebar = document.getElementById('toggleSidebar');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            // Check if there's a saved state in localStorage
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
                toggleSidebar.innerHTML = '<i class="fas fa-bars"></i>';
            }
            
            toggleSidebar.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                
                // Save state to localStorage
                const isNowCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', isNowCollapsed);
                
                // Change icon based on state
                if (isNowCollapsed) {
                    toggleSidebar.innerHTML = '<i class="fas fa-bars"></i>';
                } else {
                    toggleSidebar.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        });
    </script>
</body>
</html>