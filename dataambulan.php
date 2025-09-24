<?php
session_start();

// Check if user is logged in and has role 0 (admin)
if(!isset($_SESSION['loggedin']) || $_SESSION['role'] != 0) {
    header("Location: dataambulan.php");
    exit();
}

// Include database connection
require_once 'config.php';

// Handle status toggle
if(isset($_GET['toggle_status'])) {
    $id = $_GET['toggle_status'];
    
    // Get current status
    $stmt = $conn->prepare("SELECT status FROM data_ambulans WHERE id_ambulans = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $ambulans = $result->fetch_assoc();
    $stmt->close();
    
    // Toggle status
    $new_status = ($ambulans['status'] == 'tersedia') ? 'tidak tersedia' : 'tersedia';
    
    // Update status
    $stmt = $conn->prepare("UPDATE data_ambulans SET status = ?, updated_at = NOW() WHERE id_ambulans = ?");
    $stmt->bind_param("si", $new_status, $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: dataambulan.php?success=Status+updated+successfully");
    exit();
}

// Handle add new ambulans
if(isset($_POST['add_ambulans'])) {
    $mobil = trim($_POST['mobil']);
    $plat = trim($_POST['plat']);
    $status = 'tersedia'; // Default status
    
    // Insert new ambulans
    $stmt = $conn->prepare("INSERT INTO data_ambulans (mobil, plat, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $mobil, $plat, $status);
    
    if($stmt->execute()) {
        header("Location: dataambulan.php?success=Ambulans+added+successfully");
        exit();
    } else {
        header("Location: dataambulan.php?error=Error+adding+ambulans");
        exit();
    }
}

// Get all ambulans
$ambulans = $conn->query("SELECT * FROM data_ambulans ORDER BY status DESC, mobil ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ambulan - Penyewaan Ambulan</title>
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
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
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
            width: 400px;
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
        
        .add-ambulans-btn {
            margin-bottom: 20px;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-tersedia {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-tidak-tersedia {
            background-color: #f8d7da;
            color: #721c24;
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
            <a style='text-decoration:none;' href="index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>
    
    <aside class="sidebar" id="sidebar">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboardadmin.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard Admin</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="dataambulan.php" class="nav-link active">
                    <i class="fas fa-ambulance"></i>
                    <span>Data Ambulan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="datapenyewaan.php" class="nav-link">
                    <i class="fas fa-calendar-plus"></i>
                    <span>Data Penyewaan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="dataoperational.php" class="nav-link">
                    <i class="fas fa-tools"></i>
                    <span>Data Operational</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="laporan.php" class="nav-link">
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
            <h2><i class="fas fa-ambulance"></i> Data Ambulan</h2>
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
        
        <button class="btn btn-primary add-ambulans-btn" id="addAmbulansBtn">
            <i class="fas fa-plus"></i> Tambah Ambulan
        </button>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Id Mobil</th>
                        <th>Mobil</th>
                        <th>Plat</th>
                        <th>Sejak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($ambulans->num_rows > 0): ?>
                        <?php $no = 1; while($ambulan = $ambulans->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ambulan['id_ambulans'])?></td>
                                <td><?php echo htmlspecialchars($ambulan['mobil']); ?></td>
                                <td><?php echo htmlspecialchars($ambulan['plat']); ?></td>
                                <td><?php echo htmlspecialchars($ambulan['created_at']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo str_replace(' ', '-', $ambulan['status']); ?>">
                                        <?php echo ucfirst($ambulan['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="dataambulan.php?toggle_status=<?php echo $ambulan['id_ambulans']; ?>" 
                                       class="btn btn-<?php echo ($ambulan['status'] == 'tersedia') ? 'danger' : 'success'; ?> btn-sm">
                                        <i class="fas fa-power-off"></i> <?php echo ($ambulan['status'] == 'tersedia') ? '' : ''; ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Tidak ada data ambulan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <!-- Add Ambulans Modal -->
    <div id="addAmbulansModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Ambulan Baru</h3>
                <span class="close">&times;</span>
            </div>
            <form action="dataambulan.php" method="POST">
                <div class="form-group">
                    <label for="mobil">Mobil</label>
                    <input type="text" id="mobil" name="mobil" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="plat">Plat Nomor</label>
                    <input type="text" id="plat" name="plat" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger close-modal">Batal</button>
                    <button type="submit" name="add_ambulans" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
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
            
            // Modal functionality
            const modal = document.getElementById('addAmbulansModal');
            const btn = document.getElementById('addAmbulansBtn');
            const span = document.getElementsByClassName('close')[0];
            const closeBtn = document.getElementsByClassName('close-modal')[0];
            
            btn.onclick = function() {
                modal.style.display = 'block';
            }
            
            span.onclick = function() {
                modal.style.display = 'none';
            }
            
            closeBtn.onclick = function() {
                modal.style.display = 'none';
            }
            
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>