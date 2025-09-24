<?php
session_start();

// Check if user is logged in and has role 1 (ketua)
if(!isset($_SESSION['loggedin']) || $_SESSION['role'] != 1) {
    header("Location: dataadmin.php");
    exit();
}

// Include database connection
require_once 'config.php';

// Set default date range (current month)
$start_date = date('Y-m-01');
$end_date = date('Y-m-t');

// Handle filter submission
if(isset($_GET['filter'])) {
    $start_date = $_GET['start_date'] ?? $start_date;
    $end_date = $_GET['end_date'] ?? $end_date;
}

// Handle reset filter
if(isset($_GET['reset'])) {
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-t');
}

// Get penyewaan data within date range
$penyewaan = $conn->query("
    SELECT p.*, a.mobil, a.plat, u.nama as nama_admin 
    FROM data_penyewaan p
    JOIN data_ambulans a ON p.id_ambulans = a.id_ambulans
    JOIN user u ON p.id_user = u.id
    WHERE p.created_at BETWEEN '$start_date' AND '$end_date 23:59:59'
    ORDER BY p.created_at DESC
");

// Get operational data within date range
$operational = $conn->query("
    SELECT o.*, a.mobil, a.plat, u.nama as nama_admin 
    FROM data_operational o
    JOIN data_ambulans a ON o.id_ambulans = a.id_ambulans
    JOIN user u ON o.id_user = u.id
    WHERE o.created_at BETWEEN '$start_date' AND '$end_date 23:59:59'
    ORDER BY o.created_at DESC
");

// Calculate totals
$total_penyewaan = 0;
$total_operational = 0;

while($row = $penyewaan->fetch_assoc()) {
    $total_penyewaan += str_replace('.', '', $row['nominal']);
}
$penyewaan->data_seek(0); // Reset pointer

while($row = $operational->fetch_assoc()) {
    $total_operational += str_replace('.', '', $row['nominal']);
}
$operational->data_seek(0); // Reset pointer

$total_bersih = $total_penyewaan - $total_operational;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Admin - Penyewaan Ambulan</title>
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
        
        .filter-container {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }
        
        .filter-form {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: 500;
        }
        
        .form-control {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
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
        
        .btn-print {
            background-color: #28a745;
            color: white;
        }
        
        .btn-print:hover {
            background-color: #218838;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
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
        
        .summary-card {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        
        .summary-item {
            text-align: center;
            padding: 1rem;
            border-radius: 8px;
        }
        
        .summary-item.penyewaan {
            background-color: #e7f5ff;
            border-left: 4px solid #1e90ff;
        }
        
        .summary-item.operational {
            background-color: #fff4e6;
            border-left: 4px solid #e67e22;
        }
        
        .summary-item.bersih {
            background-color: #ebfbee;
            border-left: 4px solid #2ecc71;
        }
        
        .summary-value {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .summary-label {
            color: #666;
            font-size: 0.9rem;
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
        
        .bukti-img {
            max-width: 100px;
            max-height: 100px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .bukti-img:hover {
            transform: scale(1.5);
        }
        
        .section-title {
            color: #444;
            margin: 1.5rem 0;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #eee;
        }
        
        @media print {
            .sidebar, .header, .filter-container, .btn-print {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            body {
                background-color: white;
                color: #333;
                font-size: 12pt;
            }
            
            table {
                font-size: 10pt;
            }
            
            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        .tab-container {
            margin-bottom: 1.5rem;
        }
        
        .tab-buttons {
            display: flex;
            border-bottom: 1px solid #ddd;
        }
        
        .tab-button {
            padding: 10px 20px;
            background-color: #f8f9fa;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }
        
        .tab-button.active {
            background-color: white;
            border-bottom: 3px solid #1e90ff;
            color: #1e90ff;
        }
        
        .tab-button:first-child {
            border-top-left-radius: 5px;
        }
        
        .tab-button:last-child {
            border-top-right-radius: 5px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .btn-reset {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-reset:hover {
            background-color: #5a6268;
        }
        .btn-eye {
            background-color: transparent;
            border: none;
            color: #1e90ff;
            cursor: pointer;
            padding: 5px;
            font-size: 1rem;
        }

        .btn-eye:hover {
            color: #187bcd;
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
                <a href="dashboardketua.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard Ketua</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="dataadmin.php" class="nav-link ">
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
                <a href="viewlaporan.php" class="nav-link active">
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
            <h2><i class="fas fa-file-alt"></i> Laporan Penyewaan & Operational</h2>
            <div>Tanggal: <?php echo date('d F Y'); ?></div>
        </div>
        
        <div class="filter-container">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label for="start_date">Dari Tanggal</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" 
                           value="<?php echo htmlspecialchars($start_date); ?>" required>
                </div>
                <div class="form-group">
                    <label for="end_date">Sampai Tanggal</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" 
                           value="<?php echo htmlspecialchars($end_date); ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="filter" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <button type="submit" name="reset" class="btn btn-reset">
                        <i class="fas fa-sync-alt"></i> Reset
                    </button>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-print" onclick="window.print()">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </form>
        </div>
        
        <div class="summary-card">
            <h3 class="section-title">Ringkasan Laporan</h3>
            <div class="summary-grid">
                <div class="summary-item penyewaan">
                    <div class="summary-label">Total Penyewaan</div>
                    <div class="summary-value">Rp <?php echo number_format($total_penyewaan, 0, ',', '.'); ?></div>
                    <div class="summary-label">Periode: <?php echo date('d M Y', strtotime($start_date)) . ' - ' . date('d M Y', strtotime($end_date)); ?></div>
                </div>
                <div class="summary-item operational">
                    <div class="summary-label">Total Operational</div>
                    <div class="summary-value">Rp <?php echo number_format($total_operational, 0, ',', '.'); ?></div>
                    <div class="summary-label">Periode: <?php echo date('d M Y', strtotime($start_date)) . ' - ' . date('d M Y', strtotime($end_date)); ?></div>
                </div>
                <div class="summary-item bersih">
                    <div class="summary-label">Pendapatan Bersih</div>
                    <div class="summary-value">Rp <?php echo number_format($total_bersih, 0, ',', '.'); ?></div>
                    <div class="summary-label">Periode: <?php echo date('d M Y', strtotime($start_date)) . ' - ' . date('d M Y', strtotime($end_date)); ?></div>
                </div>
            </div>
        </div>
        
        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-button active" data-tab="penyewaan">Data Penyewaan</button>
                <button class="tab-button" data-tab="operational">Data Operational</button>
            </div>
            
            <div id="penyewaan-tab" class="tab-content active">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ambulan</th>
                                <th>Penyewa</th>
                                <th>Nominal</th>
                                <th>Jarak</th>
                                <th>Rute</th>
                                <th>Admin</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($penyewaan->num_rows > 0): ?>
                                <?php while($sewa = $penyewaan->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sewa['id_penyewaan']); ?></td>
                                        <td><?php echo htmlspecialchars($sewa['mobil']); ?></td>
                                        <td><?php echo htmlspecialchars($sewa['nama_penyewa']); ?></td>
                                        <td>Rp <?php echo number_format($sewa['nominal']); ?></td>
                                        <td><?php echo htmlspecialchars($sewa['jarak']); ?></td>
                                        <td><?php echo htmlspecialchars($sewa['rute']); ?></td>
                                        <td><?php echo htmlspecialchars($sewa['nama_admin']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($sewa['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" style="text-align: center;">Tidak ada data penyewaan</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div id="operational-tab" class="tab-content">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ambulan</th>
                                <th>Kegiatan</th>
                                <th>Nominal</th>
                                <th>Admin</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($operational->num_rows > 0): ?>
                                <?php while($op = $operational->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($op['id_operational']); ?></td>
                                        <td><?php echo htmlspecialchars($op['mobil']); ?></td>
                                        <td><?php echo htmlspecialchars($op['kegiatan']); ?></td>
                                        <td>Rp <?php echo number_format($op['nominal']); ?></td>
                                        <td><?php echo htmlspecialchars($op['nama_admin']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($op['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Tidak ada data operational</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
            
            // Tab functionality
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    // Add active class to clicked button and corresponding content
                    this.classList.add('active');
                    const tabId = this.getAttribute('data-tab') + '-tab';
                    document.getElementById(tabId).classList.add('active');
                });
            });
        });
    </script>
</body>
</html>