<?php
ob_start();
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
require_once "config.php";

// Get user email for display
$user_id = $_SESSION["id"];
$user_email = "";
$sql = "SELECT email FROM users WHERE id = ?";
if($stmt = mysqli_prepare($link, $sql)){
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $user_email);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YMIR Perfume | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
    
    <!-- SIDEBAR NAVIGATION -->
    <div class="sidebar" id="sidebar">
        <div class="logo-area">
            <span class="logo-icon crown-icon">♛ YMIR</span>
            <span class="logo-text">PERFUME</span>
        </div>
        
        <div class="nav-menu">
            <a href="dashboard.php" class="nav-item active">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="records.php" class="nav-item">
                <span class="nav-icon">👥</span>
                <span>Subscriber</span>
            </a>
            <a href="analytics.php" class="nav-item">
                <span class="nav-icon">📈</span>
                <span>Insights</span>
            </a>
            <a href="settings.php" class="nav-item">
                <span class="nav-icon">⚙️</span>
                <span>Settings</span>
            </a>
        </div>
        
        <div class="user-menu">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION["username"], 0, 1)); ?></div>
            <div class="user-info">
                <div class="user-name"><?php echo htmlspecialchars($_SESSION["username"]); ?></div>
                <div class="user-email"><?php echo htmlspecialchars($user_email); ?></div>
            </div>
            <a href="logout.php" class="logout-btn">
                <span>🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="main-container">
        <div class="page-header">
            <h1 style="color: white;">Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION["username"]); ?> — explore the world of fine fragrances.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-wrapper">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Total Subscriber</div>
                    <div class="stat-number counter" data-target="187" style="color: white;">0</div>
                    <div class="stat-trend"><span class="trend-up">▲ +2.2%</span> vs last month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Active Fragrances</div>
                    <div class="stat-number counter" data-target="24" style="color: white;">0</div>
                    <div class="stat-trend"><span class="trend-up">▲ +3 new</span> this quarter</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Atelier Status</div>
                     <div class="stat-number" style="color:white;">99.9%</div>
                    <div class="stat-trend"><span class="trend-up">● All systems operational</span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Pending Orders</div>
                     <div class="stat-number counter" data-target="12" style="color: white;">0</div>
                    <div class="stat-trend"><span class="trend-up">→ +2 this week</span></div>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="two-columns">
            <div class="card">
                <div class="card-header">
                    <h3>📊 Earnings revenue</h3>
                    <span class="card-badge">Last 6 months</span>
                </div>
                <div class="card-body">
                    <div class="chart-bars">
                        <div class="chart-bar-item"><div class="bar" style="height: 35px;"></div><div class="bar-label">Jan</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 48px;"></div><div class="bar-label">Feb</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 42px;"></div><div class="bar-label">Mar</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 65px;"></div><div class="bar-label">Apr</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 78px;"></div><div class="bar-label">May</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 92px;"></div><div class="bar-label">Jun</div></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>♕ Sale by category</h3>
                    <span class="card-badge">By category</span>
                </div>
                <div class="card-body">
                    <div class="donut-container">
                        <div class="donut" style="background: conic-gradient(#cc0000 0% 45%, #333 45% 70%, #1a1a1a 70% 100%);">45%</div>
                        <div class="legend">
                            <div class="legend-item"><div class="legend-color" style="background:#cc0000;"></div> Eau de Parfum</div>
                            <div class="legend-item"><div class="legend-color" style="background:#333;"></div> Eau de Toilette</div>
                            <div class="legend-item"><div class="legend-color" style="background:#1a1a1a;"></div> Extrait</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular Collections -->
        <div class="card" style="margin-bottom: 32px;">
            <div class="card-header">
                <h3>🏆 Top Performing Fragrances</h3>
                <span class="card-badge">By units sold</span>
            </div>
            <div class="card-body">
                <div class="progress-list">
                    <div class="progress-item">
                        <div class="progress-header"><span>Noir Intense</span><span>124 units</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width: 78%;"></div></div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header"><span>Rose Royale</span><span>89 units</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width: 56%;"></div></div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header"><span>Oud Mystique</span><span>67 units</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width: 42%;"></div></div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header"><span>Amber Supreme</span><span>54 units</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width: 34%;"></div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h3>🕰️ Recent Acquisitions</h3>
                <span class="card-badge">Last 7 days</span>
            </div>
            <div class="card-body">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr><th>Item</th><th>Fragrance</th><th>Collection</th><th>Subscriber</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>🧴</td><td>Noir Intense</td><td>Eau de Parfum</td><td>James Whitfield</td><td>May 12, 2026</td></tr>
                            <tr><td>♟</td><td>Rose Royale</td><td>Extrait</td><td>Eleanor Vance</td><td>May 10, 2026</td></tr>
                            <tr><td>🫧</td><td>Oud Mystique</td><td>Eau de Parfum</td><td>Marcus Chen</td><td>May 8, 2026</td></tr>
                            <tr><td>✨</td><td>Amber Supreme</td><td>Eau de Toilette</td><td>Sarah Williams</td><td>May 5, 2026</td></tr>
                            <tr><td>🧴</td><td>Santal Blanc</td><td>Extrait</td><td>Robert Kim</td><td>May 3, 2026</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Counter animation
    document.querySelectorAll('.counter').forEach(function(counter) {
        const target = +counter.getAttribute('data-target');
        let count = 0;
        const inc = target / 50;
        const update = function() {
            count += inc;
            if (count < target) {
                counter.innerText = Math.ceil(count);
                setTimeout(update, 20);
            } else {
                counter.innerText = target;
            }
        };
        update();
    });
    
    // Sidebar toggle for mobile
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.querySelector('.menu-toggle');
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                sidebar.classList.remove('open');
            }
        }
    });
    </script>
</body>
</html>