<?php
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

$total_users = 0;
$sql = "SELECT COUNT(*) as count FROM users";
$result = mysqli_query($link, $sql);
if($row = mysqli_fetch_assoc($result)){ $total_users = $row['count']; }

$recent_users = 0;
$sql = "SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
$result = mysqli_query($link, $sql);
if($row = mysqli_fetch_assoc($result)){ $recent_users = $row['count']; }

$latest_user = "";
$sql = "SELECT username FROM users ORDER BY created_at DESC LIMIT 1";
$result = mysqli_query($link, $sql);
if($row = mysqli_fetch_assoc($result)){ $latest_user = $row['username']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YMIR Perfume | Analytics</title>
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
            <a href="dashboard.php" class="nav-item">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="records.php" class="nav-item">
                <span class="nav-icon">👥</span>
                <span>Subscriber</span>
            </a>
            <a href="analytics.php" class="nav-item active">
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
            <h1 style="color: white;">Insights Dashboard</h1>
            <p>Key metrics and performance indicators for YMIR Parfumerie.</p>
        </div>

        <div class="stats-wrapper">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Total Subscriber</div>
                   <div class="stat-number" style="color:white;">
    <?php echo $total_users; ?></div>
                    <div class="stat-trend"><span class="trend-up">▲ Lifetime</span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">New (30 days)</div>
                    <div class="stat-number" style="color:white;">
    <?php echo $total_users; ?></div>
                    <div class="stat-trend"><span class="trend-up">▲ Recent signups</span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Latest Subscriber</div>
                    <div class="stat-number" style="font-size:18px; color:white;">
    <?php echo htmlspecialchars($latest_user); ?></div>
                    <div class="stat-trend">Just joined</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Revenue Rate</div>
                    <div class="stat-number" style="color:white;">+15.5%</div>
                    <div class="stat-trend"><span class="trend-up">▲ vs last quarter</span></div>
                </div>
            </div>
        </div>

        <div class="two-columns">
            <div class="card">
                <div class="card-header"><h3>📊 Earnings revenue</h3><span class="card-badge">Last 6 months</span></div>
                <div class="card-body">
                    <div class="chart-bars">
                        <div class="chart-bar-item"><div class="bar" style="height: 28px;"></div><div class="bar-label">Jan</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 35px;"></div><div class="bar-label">Feb</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 42px;"></div><div class="bar-label">Mar</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 58px;"></div><div class="bar-label">Apr</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 71px;"></div><div class="bar-label">May</div></div>
                        <div class="chart-bar-item"><div class="bar" style="height: 85px;"></div><div class="bar-label">Jun</div></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3>♛ Sale by category</h3><span class="card-badge">Active vs New</span></div>
                <div class="card-body">
                    <div class="donut-container">
                        <div class="donut" style="background: conic-gradient(#cc0000 0% <?php echo round(($total_users - $recent_users) / max($total_users,1) * 100); ?>%, #333 <?php echo round(($total_users - $recent_users) / max($total_users,1) * 100); ?>% 100%);">
                            <?php echo round($recent_users / max($total_users,1) * 100); ?>%
                        </div>
                        <div class="legend">
                            <div class="legend-item"><div class="legend-color" style="background:#cc0000;"></div> New (30 days)</div>
                            <div class="legend-item"><div class="legend-color" style="background:#333;"></div> Established</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>🕰️ Recent Subscriber Registrations</h3><span class="card-badge">Latest 10</span></div>
            <div class="card-body">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Registered</th></tr></thead>
                        <tbody>
                            <?php
                            $sql = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC LIMIT 10";
                            $result = mysqli_query($link, $sql);
                            if(mysqli_num_rows($result) > 0):
                                while($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr>
                                <td><?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }
        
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
<?php mysqli_close($link); ?>