<?php 
require_once __DIR__ . '/../config.php'; 
require_once __DIR__ . '/../auth/session.php'; 
require_admin();

// 1. Fetch Dynamic Statistics
$user_count   = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$event_count  = $conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
$reg_count    = $conn->query("SELECT COUNT(*) FROM event_registrations")->fetch_row()[0];

// 2. Fetch Recent Events (Last 5)
$recent_sql   = "SELECT event_id, event_name, event_date, category_id, created_at FROM events ORDER BY created_at DESC LIMIT 5";
$recent_events = $conn->query($recent_sql);
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMS Admin | Dashboard</title> 
    
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> 
    
    <style>
        /* --- DASHBOARD STYLES (MATCHING MANAGE.PHP SCALE) --- */
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            background-color: #f1f5f9; /* Changed to match manage.php */
            font-size: 1rem; /* Reset to standard size */
        }

        /* Dashboard Container - Matches manage.php padding */
        .dashboard-container {
            width: 100%;
            padding-top: 10px; /* Slight top adjustment */
        }

        /* Header Area - Matches .page-header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px; /* Matched */
        }
        
        .header-content h2 { 
            font-size: 1.8rem; /* Matched */
            color: var(--text-dark); 
            margin: 0; 
            font-weight: 700; /* Standard bold */
        }
        .header-content p { 
            color: var(--text-muted); 
            margin: 5px 0 0; 
            font-size: 1rem;
        }

        /* Create Button - Matches .btn-primary */
        .btn-create {
            background: var(--primary);
            color: white;
            padding: 10px 20px; /* Matched */
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(99, 102, 241, 0.3);
            transition: all 0.2s ease;
        }
        .btn-create:hover { 
            background: var(--primary-dark); 
            transform: translateY(-2px); 
            box-shadow: 0 6px 12px rgba(99, 102, 241, 0.3);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px; /* Standard gap */
            margin-bottom: 40px; 
        }

        .stat-card {
            background: white;
            border-radius: 16px; /* Matched table-card radius */
            padding: 24px; 
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); /* Matched shadow */
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 12px 20px -5px rgba(0,0,0,0.08); 
            border-color: #cbd5e1;
        }

        .stat-info h3 { font-size: 2rem; margin: 0; color: var(--text-dark); font-weight: 700; }
        .stat-info p { margin: 4px 0 0; color: var(--text-muted); font-weight: 500; font-size: 0.95rem; }

        .stat-icon {
            width: 56px; height: 56px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
        }

        .blue-icon { background: #e0e7ff; color: #6366f1; }
        .green-icon { background: #dcfce7; color: #166534; }
        .orange-icon { background: #ffedd5; color: #9a3412; }

        /* Recent Activity Section - Matches .table-card */
        .section-card {
            background: white;
            border-radius: 16px; /* Matched */
            padding: 20px;       /* Matched padding */
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px; /* Spacing for internal table */
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .section-header h3 { margin: 0; color: var(--text-dark); font-size: 1.1rem; }
        .view-all { color: var(--primary); text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .view-all:hover { text-decoration: underline; }

        .table-responsive { width: 100%; overflow-x: auto; }
        
        .dashboard-table { width: 100%; border-collapse: collapse; }
        
        .dashboard-table th { 
            text-align: left; 
            padding: 15px; /* Matched manage.php */
            color: #64748b; 
            font-weight: 600; 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            border-bottom: 2px solid #f1f5f9; /* Matched manage.php */
            background: transparent; /* Removed grey bg to match clean look */
        }
        
        .dashboard-table td { 
            padding: 15px; /* Matched manage.php */
            border-bottom: 1px solid #f1f5f9; 
            color: #1e293b; 
            font-size: 1rem; 
            vertical-align: middle;
        }
        .dashboard-table tr:hover { background-color: #f8fafc; }

        .status-badge {
            padding: 5px 12px;
            background: #f1f5f9;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #475569;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            display: inline-block;
        }
        .status-badge:hover { background: #e2e8f0; color: var(--text-dark); }
        
        /* Mobile overrides */
        @media (max-width: 900px) {
            .main-wrapper { margin-left: 0 !important; width: 100% !important; }
            .dashboard-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .btn-create { width: 100%; justify-content: center; }
        }
    </style>
</head> 
<body> 
    
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?> 

    <div class="main-wrapper" style="margin-left: 260px; padding: 30px 40px; width: calc(100% - 260px);">
        <main class="dashboard-container"> 
            
            <div class="dashboard-header">
                <div class="header-content">
                    <h2>Overview Dashboard</h2>
                    <p>Welcome back, Admin. Here is today's summary.</p>
                </div>
                <a href="events/create.php" class="btn-create">
                    <i class="fas fa-plus"></i> Create Event
                </a>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?= number_format($event_count) ?></h3>
                        <p>Total Events</p>
                    </div>
                    <div class="stat-icon blue-icon"><i class="fas fa-calendar-alt"></i></div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?= number_format($user_count) ?></h3>
                        <p>Active Users</p>
                    </div>
                    <div class="stat-icon green-icon"><i class="fas fa-users"></i></div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?= number_format($reg_count) ?></h3>
                        <p>Registrations</p>
                    </div>
                    <div class="stat-icon orange-icon"><i class="fas fa-clipboard-check"></i></div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h3>Recent Events Created</h3>
                    <a href="events/manage.php" class="view-all">View All Events &rarr;</a>
                </div>

                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Event Name</th>
                                <th>Date</th>
                                <th>Created At</th>
                                <th style="text-align:right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_events && $recent_events->num_rows > 0): ?>
                                <?php while($row = $recent_events->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 700; font-size: 1.05rem; color: #1e293b;"><?= htmlspecialchars($row['event_name']) ?></div>
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:6px; font-weight: 600; color: #475569;">
                                            <i class="far fa-calendar" style="font-size:0.9rem;"></i>
                                            <?= date('d M Y', strtotime($row['event_date'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="color:#64748b; font-size:0.9rem;"><?= date('d M, h:i A', strtotime($row['created_at'])) ?></span>
                                    </td>
                                    <td style="text-align:right;">
                                        <a href="events/manage.php" class="status-badge">Manage</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; padding: 40px; color: #94a3b8;">
                                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display:block;"></i>
                                        No recent events found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main> 
        
        <?php include ROOT_PATH_ADMIN . 'include/footer.php'; ?>
    </div>
</body>
</html>