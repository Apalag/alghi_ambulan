<?php
session_start();

// Check if user is logged in and has role 1 (ketua)
if(!isset($_SESSION['loggedin']) || $_SESSION['role'] != 1) {
    header("Location: dashboarketua.php");
    exit();
}

// Include database connection
require_once 'config.php';


// Get all penyewaan with ambulans and user data
$penyewaan = $conn->query("
    SELECT p.*, a.mobil, a.plat, u.nama as nama_admin 
    FROM data_penyewaan p
    JOIN data_ambulans a ON p.id_ambulans = a.id_ambulans
    JOIN user u ON p.id_user = u.id
    ORDER BY p.created_at DESC
");

// Get available ambulans for dropdown
$ambulans = $conn->query("SELECT * FROM data_ambulans WHERE status = 'tersedia' ORDER BY mobil");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan - Penyewaan Ambulan</title>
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
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 500px;
            max-width: 90%;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .modal-title {
            font-size: 1.2rem;
            color: #444;
        }
        
        .close {
            color: #aaa;
            font-size: 1.5rem;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #333;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .form-control:focus {
            border-color: #1e90ff;
            outline: none;
        }
        
        select.form-control {
            height: 40px;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .alert {
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .add-penyewaan-btn {
            margin-bottom: 20px;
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
        
        .modal-img {
            max-width: 100%;
            max-height: 80vh;
        }
        
        #imgModal {
            display: none;
            position: fixed;
            z-index: 1002;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            text-align: center;
        }
        
        #imgModalContent {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90%;
            margin-top: 50px;
        }
        
        #closeImgModal {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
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
                <a href="viewdatapenyewaan.php" class="nav-link active ">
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
            <h2><i class="fas fa-calendar-plus"></i> Data Penyewaan</h2>
            <div>Tanggal: <?php echo date('d F Y'); ?></div>
        </div>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Penyewaan</th>
                        <th>Ambulan</th>
                        <th>Penyewa</th>
                        <th>Nominal</th>
                        <th>Jarak</th>
                        <th>Rute</th>
                        <th>Admin</th>
                        <th>Tanggal</th>
                        <th>Bukti</th>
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
                                <td>
                                    <?php if(!empty($sewa['bukti'])): ?>
                                        <a href="#" onclick="showImageModal('<?php echo htmlspecialchars($sewa['bukti']); ?>')" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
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
    </main>
    
    <!-- Image Modal -->
    <div id="imgModal" class="modal">
        <span id="closeImgModal" class="close">&times;</span>
        <img class="modal-img" id="imgModalContent">
    </div>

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
        
        // Image modal functionality
        function showImageModal(src) {
            const modal = document.getElementById('imgModal');
            const modalImg = document.getElementById('imgModalContent');
            const span = document.getElementById('closeImgModal');
            
            modal.style.display = 'block';
            modalImg.src = src;
            
            span.onclick = function() {
                modal.style.display = 'none';
            }
            
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>