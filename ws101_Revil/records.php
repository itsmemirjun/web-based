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

// Get all users (will be filtered by JavaScript for live search)
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($link, $sql);
$all_users = array();
while($row = mysqli_fetch_assoc($result)){
    $all_users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REVIL Perfume | Collectors</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Search bar styling */
        .search-container {
            margin-bottom: 20px;
            position: relative;
        }
        
        .search-input {
            width: 100%;
            max-width: 350px;
            padding: 12px 16px 12px 42px;
            background: var(--secondary);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(204, 0, 0, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 16px;
        }
        
        .search-results-count {
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 10px;
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: var(--text-secondary);
        }
        
        .clear-search {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 16px;
            padding: 5px;
            display: none;
        }
        
        .clear-search:hover {
            color: var(--accent);
        }
        
        .table-row-hidden {
            display: none;
        }
        
        /* Highlight matching text */
        .highlight {
            background-color: rgba(204, 0, 0, 0.3);
            border-radius: 3px;
            padding: 0 2px;
        }
    </style>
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
            <a href="records.php" class="nav-item active">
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
            <h1 style="color: white;">Subscriber Directory</h1>
            <p>Manage your fragrance atelier's distinguished clientele.</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>👥 All Subscribers</h3>
                <button class="fab" style="position:static; width:auto; height:auto; padding:8px 20px; font-size:13px; border-radius:6px;" onclick="openModal('addModal')">+ Add Subscriber</button>
            </div>
            <div class="card-body">
                <!-- Search Bar -->
                <div class="search-container">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by name, email, username, or ID..." onkeyup="performSearch()">
                    <button class="clear-search" id="clearSearch" onclick="clearSearch()">✕</button>
                </div>
                <div class="search-results-count" id="resultsCount"></div>
                
                <div class="table-wrapper">
                    <table class="data-table" id="usersTable">
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Joined</th><th>Actions</th></tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if(count($all_users) > 0): ?>
                                <?php foreach($all_users as $row): ?>
                                    <tr data-id="<?php echo $row['id']; ?>" 
                                        data-firstname="<?php echo htmlspecialchars(isset($row['firstname']) ? $row['firstname'] : (isset($row['first_name']) ? $row['first_name'] : '')); ?>"
                                        data-lastname="<?php echo htmlspecialchars(isset($row['lastname']) ? $row['lastname'] : (isset($row['last_name']) ? $row['last_name'] : '')); ?>"
                                        data-email="<?php echo htmlspecialchars($row['email']); ?>"
                                        data-username="<?php echo htmlspecialchars($row['username']); ?>">
                                        <tr>
                                            <?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?>
                                        </td>
                                        <td>
                                            <span class="user-firstname"><?php 
                                                $f = isset($row['firstname']) ? $row['firstname'] : (isset($row['first_name']) ? $row['first_name'] : '');
                                                echo htmlspecialchars($f);
                                            ?></span> 
                                            <span class="user-lastname"><?php 
                                                $l = isset($row['lastname']) ? $row['lastname'] : (isset($row['last_name']) ? $row['last_name'] : '');
                                                echo htmlspecialchars($l);
                                            ?></span>
                                         </td>
                                        <td><span class="user-email"><?php echo htmlspecialchars($row['email']); ?></span></td>
                                        <td><span class="user-username"><?php echo htmlspecialchars($row['username']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                                        <td class="action-btns">
                                            <button class="action-btn edit-btn" onclick='openEditModal(<?php echo json_encode($row); ?>)'>✏️</button>
                                            <button class="action-btn delete-btn" onclick="openDeleteModal(<?php echo $row['id']; ?>)">🗑️</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noDataRow"><td colspan="6" style="text-align:center;">No Subscriber found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('addModal')">&times;</span>
            <h2>Add New Subscriber</h2>
            <form action="adduser.php" method="POST">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div class="form-group"><label>First Name</label><input type="text" name="first_name" required></div>
                    <div class="form-group"><label>Last Name</label><input type="text" name="last_name" required></div>
                </div>
                <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Phone</label><input type="tel" name="phone"></div>
                <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <button type="submit" class="btn-primary">Add Subscriber</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('editModal')">&times;</span>
            <h2>Edit Subscriber</h2>
            <form action="updateuser.php" method="POST">
                <input type="hidden" name="id" id="editId">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div class="form-group"><label>First Name</label><input type="text" name="first_name" id="editFirstname"></div>
                    <div class="form-group"><label>Last Name</label><input type="text" name="last_name" id="editLastname"></div>
                </div>
                <div class="form-group"><label>Email</label><input type="email" name="email" id="editEmail"></div>
                <div class="form-group"><label>Phone</label><input type="tel" name="phone" id="editPhone"></div>
                <div class="form-group"><label>Username</label><input type="text" name="username" id="editUsername"></div>
                <div class="form-group"><label>New Password (leave blank to keep)</label><input type="password" name="password" id="editPassword" placeholder="Optional"></div>
                <button type="submit" class="btn-primary">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content" style="max-width:350px; text-align:center;">
            <span class="modal-close" onclick="closeModal('deleteModal')">&times;</span>
            <h2>Remove Subscriber?</h2>
            <p style="margin:16px 0; color:var(--text-secondary);">This action cannot be undone.</p>
            <button class="btn-primary" style="background:var(--accent); color:white;" onclick="confirmDelete()">Confirm Delete</button>
        </div>
    </div>

    <script>
        let deleteId = null;
        let searchTimeout = null;
        
        function openModal(id){ document.getElementById(id).style.display = "flex"; }
        function closeModal(id){ document.getElementById(id).style.display = "none"; }
        function openDeleteModal(id){ deleteId = id; openModal('deleteModal'); }
        function confirmDelete(){ if(deleteId) window.location.href = 'deleteuser.php?id=' + deleteId; }
        
        function openEditModal(user){
            document.getElementById('editId').value = user.id;
            document.getElementById('editFirstname').value = user.first_name || user.firstname || '';
            document.getElementById('editLastname').value = user.last_name || user.lastname || '';
            document.getElementById('editEmail').value = user.email || '';
            document.getElementById('editPhone').value = user.phone || user.contactno || '';
            document.getElementById('editUsername').value = user.username || '';
            openModal('editModal');
        }
        
        // Live Search Function
        function performSearch() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const clearBtn = document.getElementById('clearSearch');
            const rows = document.querySelectorAll('#tableBody tr');
            let visibleCount = 0;
            
            // Show/hide clear button
            if (searchTerm.length > 0) {
                clearBtn.style.display = 'block';
            } else {
                clearBtn.style.display = 'none';
            }
            
            // Check if there's a "no data" row and remove it
            const noDataRow = document.getElementById('noDataRow');
            if (noDataRow) {
                noDataRow.remove();
            }
            
            rows.forEach(row => {
                // Skip if it's a "no data" row
                if (row.id === 'noDataRow') return;
                
                // Get all searchable data from the row
                const id = row.querySelector('td:first-child')?.innerText || '';
                const firstName = row.querySelector('.user-firstname')?.innerText || '';
                const lastName = row.querySelector('.user-lastname')?.innerText || '';
                const fullName = firstName + ' ' + lastName;
                const email = row.querySelector('.user-email')?.innerText || '';
                const username = row.querySelector('.user-username')?.innerText || '';
                
                // Check if search term matches any field
                const matches = searchTerm === '' || 
                    id.toLowerCase().includes(searchTerm) ||
                    firstName.toLowerCase().includes(searchTerm) ||
                    lastName.toLowerCase().includes(searchTerm) ||
                    fullName.toLowerCase().includes(searchTerm) ||
                    email.toLowerCase().includes(searchTerm) ||
                    username.toLowerCase().includes(searchTerm);
                
                if (matches) {
                    row.style.display = '';
                    visibleCount++;
                    
                    // Highlight matching text if search term exists
                    if (searchTerm !== '') {
                        highlightText(row, searchTerm);
                    } else {
                        removeHighlights(row);
                    }
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Update results count
            const resultsCountDiv = document.getElementById('resultsCount');
            const totalRows = document.querySelectorAll('#tableBody tr:not([style*="display: none"])').length;
            
            if (visibleCount === 0 && searchTerm !== '') {
                // Show no results message
                const tbody = document.getElementById('tableBody');
                if (!document.getElementById('noResultsRow')) {
                    const noResultsRow = document.createElement('tr');
                    noResultsRow.id = 'noResultsRow';
                    noResultsRow.innerHTML = '<td colspan="6" class="no-results">🔍 No subscribers found matching "' + escapeHtml(searchTerm) + '"</td>';
                    tbody.appendChild(noResultsRow);
                } else {
                    document.getElementById('noResultsRow').innerHTML = '<td colspan="6" class="no-results">🔍 No subscribers found matching "' + escapeHtml(searchTerm) + '"</td>';
                }
                resultsCountDiv.innerHTML = '0 results found';
            } else {
                // Remove no results message if exists
                const noResultsRow = document.getElementById('noResultsRow');
                if (noResultsRow) {
                    noResultsRow.remove();
                }
                resultsCountDiv.innerHTML = visibleCount + ' subscriber' + (visibleCount !== 1 ? 's' : '') + ' found';
            }
        }
        
        // Highlight matching text in row
        function highlightText(row, searchTerm) {
            // Remove existing highlights first
            removeHighlights(row);
            
            // Get text cells to highlight
            const nameCell = row.querySelector('td:nth-child(2)');
            const emailCell = row.querySelector('td:nth-child(3)');
            const usernameCell = row.querySelector('td:nth-child(4)');
            
            if (nameCell) highlightInElement(nameCell, searchTerm);
            if (emailCell) highlightInElement(emailCell, searchTerm);
            if (usernameCell) highlightInElement(usernameCell, searchTerm);
        }
        
        function highlightInElement(element, searchTerm) {
            const html = element.innerHTML;
            const regex = new RegExp(`(${escapeRegex(searchTerm)})`, 'gi');
            element.innerHTML = html.replace(regex, '<span class="highlight">$1</span>');
        }
        
        function removeHighlights(row) {
            const highlights = row.querySelectorAll('.highlight');
            highlights.forEach(highlight => {
                const parent = highlight.parentNode;
                parent.replaceChild(document.createTextNode(highlight.innerText), highlight);
                parent.normalize();
            });
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function escapeRegex(text) {
            return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }
        
        function clearSearch() {
            document.getElementById('searchInput').value = '';
            performSearch();
            document.getElementById('searchInput').focus();
        }
        
        // Debounced search for better performance
        function debouncedSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        }
        
        // Replace onkeyup with debounced version
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.onkeyup = debouncedSearch;
            }
        });
        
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