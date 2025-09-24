<?php
session_start();

// Check if user is logged in and has role 0 (admin)
if(!isset($_SESSION['loggedin']) || $_SESSION['role'] != 0) {
    header("Location: dashboardadmin.php");
    exit();
}

// Include database connection
require_once 'config.php';

// Handle add new operational
if(isset($_POST['add_operational'])) {
    $id_ambulans = $_POST['id_ambulans'];
    $nominal = trim($_POST['nominal']);
    $kegiatan = trim($_POST['kegiatan']);
    $id_user = $_SESSION['id']; // ID user yang login
    
    // Insert new operational
    $stmt = $conn->prepare("INSERT INTO data_operational (id_user, id_ambulans, nominal, kegiatan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id_user, $id_ambulans, $nominal, $kegiatan);
    
    if($stmt->execute()) {
        header("Location: dataoperational.php?success=Operational+added+successfully");
        exit();
    } else {
        header("Location: dataoperational.php?error=Error+adding+operational");
        exit();
    }
}

// Get all operational with ambulans and user data
$operational = $conn->query("
    SELECT o.*, a.mobil, a.plat, u.nama as nama_admin 
    FROM data_operational o
    JOIN data_ambulans a ON o.id_ambulans = a.id_ambulans
    JOIN user u ON o.id_user = u.id
    ORDER BY o.created_at DESC
");

// Get all ambulans for dropdown
$ambulans = $conn->query("SELECT * FROM data_ambulans ORDER BY mobil");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Operational - Penyewaan Ambulan</title>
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
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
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
        
        .add-operational-btn {
            margin-bottom: 20px;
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
                <a href="dataambulan.php" class="nav-link">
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
                <a href="dataoperational.php" class="nav-link active">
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
            <h2><i class="fas fa-tools"></i> Data Operational</h2>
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
        
        <button class="btn btn-primary add-operational-btn" id="addOperationalBtn">
            <i class="fas fa-plus"></i> Tambah Operational
        </button>
        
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
    </main>
    
    <!-- Add Operational Modal -->
    <div id="addOperationalModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Data Operational</h3>
                <span class="close">&times;</span>
            </div>
            <form action="dataoperational.php" method="POST">
                <div class="form-group">
                    <label for="id_ambulans">Ambulan</label>
                    <select id="id_ambulans" name="id_ambulans" class="form-control" required>
                        <option value="">Pilih Ambulan</option>
                        <?php if($ambulans->num_rows > 0): ?>
                            <?php while($ambulan = $ambulans->fetch_assoc()): ?>
                                <option value="<?php echo $ambulan['id_ambulans']; ?>">
                                    <?php echo htmlspecialchars($ambulan['mobil'] . ' (' . $ambulan['plat'] . ')'); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="kegiatan">Kegiatan</label>
                    <textarea id="kegiatan" name="kegiatan" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label for="nominal">Nominal (Rp)</label>
                    <input type="text" id="nominal" name="nominal" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger close-modal">Batal</button>
                    <button type="submit" name="add_operational" class="btn btn-primary">Simpan</button>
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
            const modal = document.getElementById('addOperationalModal');
            const btn = document.getElementById('addOperationalBtn');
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