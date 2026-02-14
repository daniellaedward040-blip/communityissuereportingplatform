<?php
// admin.php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CommunityCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Add your admin dashboard styles here */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: var(--primary);
            color: white;
            padding: 2rem 0;
        }
        
        .main-content {
            flex: 1;
            padding: 2rem;
            background: #f5f7fa;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .issues-table {
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .issues-table th,
        .issues-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .status-select {
            padding: 0.3rem;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div style="padding: 0 1.5rem; margin-bottom: 2rem;">
                <h2><i class="fas fa-hands-helping"></i> Admin</h2>
            </div>
            <ul style="list-style: none;">
                <li style="padding: 0.8rem 1.5rem;">
                    <a href="#dashboard" style="color: white;"><i class="fas fa-dashboard"></i> Dashboard</a>
                </li>
                <li style="padding: 0.8rem 1.5rem;">
                    <a href="#issues" style="color: white;"><i class="fas fa-list"></i> All Issues</a>
                </li>
                <li style="padding: 0.8rem 1.5rem;">
                    <a href="#users" style="color: white;"><i class="fas fa-users"></i> Users</a>
                </li>
                <li style="padding: 0.8rem 1.5rem;">
                    <a href="index.php" style="color: white;"><i class="fas fa-arrow-left"></i> Back to Site</a>
                </li>
            </ul>
        </div>
        
        <div class="main-content">
            <h1>Dashboard</h1>
            
            <div class="stats-grid" id="statsContainer">
                <!-- Stats will be loaded here -->
            </div>
            
            <div style="margin-top: 2rem;">
                <h2>Recent Issues</h2>
                <div id="issuesContainer">
                    <!-- Issues table will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        async function loadStats() {
            try {
                const response = await fetch('api/issues.php?action=stats');
                const data = await response.json();
                
                if (data.success) {
                    displayStats(data.stats);
                }
            } catch (error) {
                console.error('Failed to load stats:', error);
            }
        }

        async function loadAllIssues() {
            try {
                const response = await fetch('api/issues.php?action=all');
                const data = await response.json();
                
                if (data.success) {
                    displayIssuesTable(data.issues);
                }
            } catch (error) {
                console.error('Failed to load issues:', error);
            }
        }

        async function updateIssueStatus(issueId, status) {
            try {
                const response = await fetch(`api/issues.php?action=update_status&id=${issueId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Status updated successfully');
                    loadAllIssues();
                    loadStats();
                }
            } catch (error) {
                console.error('Failed to update status:', error);
            }
        }

        function displayStats(stats) {
            const container = document.getElementById('statsContainer');
            container.innerHTML = `
                <div class="stat-card">
                    <h3>Total Issues</h3>
                    <p style="font-size: 2rem; color: var(--secondary);">${stats.total}</p>
                </div>
                <div class="stat-card">
                    <h3>Pending</h3>
                    <p style="font-size: 2rem; color: #f39c12;">${stats.by_status?.pending || 0}</p>
                </div>
                <div class="stat-card">
                    <h3>In Progress</h3>
                    <p style="font-size: 2rem; color: #3498db;">${stats.by_status?.in_progress || 0}</p>
                </div>
                <div class="stat-card">
                    <h3>Resolved</h3>
                    <p style="font-size: 2rem; color: #27ae60;">${stats.by_status?.resolved || 0}</p>
                </div>
            `;
        }

        function displayIssuesTable(issues) {
            const container = document.getElementById('issuesContainer');
            
            let html = '<table class="issues-table">';
            html += `
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Reporter</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
            `;
            
            issues.forEach(issue => {
                html += `
                    <tr>
                        <td>#${issue.id}</td>
                        <td>${issue.title}</td>
                        <td>${issue.category}</td>
                        <td>${issue.reporter_name}</td>
                        <td>${new Date(issue.created_at).toLocaleDateString()}</td>
                        <td>
                            <select class="status-select" onchange="updateIssueStatus(${issue.id}, this.value)">
                                <option value="pending" ${issue.status === 'pending' ? 'selected' : ''}>Pending</option>
                                <option value="in_progress" ${issue.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                                <option value="resolved" ${issue.status === 'resolved' ? 'selected' : ''}>Resolved</option>
                            </select>
                        </td>
                        <td>
                            <button onclick="viewIssue(${issue.id})" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            container.innerHTML = html;
        }

        function viewIssue(id) {
            window.location.href = `issue-details.php?id=${id}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadStats();
            loadAllIssues();
        });
    </script>
</body>
</html>