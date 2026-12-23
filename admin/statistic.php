<?php 
require_once __DIR__ . '/../config.php'; 
require_once __DIR__ . '/../auth/session.php';
require_admin();

// Fetch basic platform statistics
$users_c  = $conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc()['cnt'] ?? 0;
$events_c = $conn->query("SELECT COUNT(*) AS cnt FROM events")->fetch_assoc()['cnt'] ?? 0;
$regs_c   = $conn->query("SELECT COUNT(*) AS cnt FROM event_registrations")->fetch_assoc()['cnt'] ?? 0;
$avg      = $conn->query("SELECT AVG(rating) AS avg FROM event_feedback")->fetch_assoc()['avg'] ?? null;
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMS Admin | Platform Statistics</title> 
    
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> 
    
    <style>
        body {
            background-color: #f8fafc;
        }

        /* Main Content Padding */
        .main-content {
            padding: 40px; 
            max-width: 100%;
        }

        /* Statistics Grid - HORIZONTAL */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 25px;
            margin-bottom: 20px; 
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .stat-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); 
        }

        .stat-card i { 
            font-size: 2rem; 
            color: #6366f1; 
            margin-bottom: 15px; 
            display: inline-flex;
            background: #e0e7ff;
            padding: 15px;
            border-radius: 12px;
            align-items: center; 
            justify-content: center;
            width: 60px; height: 60px;
        }

        .stat-card h3 { 
            color: #64748b; 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            letter-spacing: 0.05em;
            font-weight: 700;
            margin: 0 0 10px 0; 
        }

        .stat-value { 
            font-size: 2.2rem; 
            font-weight: 800; 
            color: #0f172a; 
            line-height: 1;
        }

        /* Mobile Responsive */
        @media (max-width: 1000px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); } 
        }
        @media (max-width: 600px) {
            .stats-grid { grid-template-columns: 1fr; } 
            .main-wrapper { margin-left: 0 !important; width: 100% !important; }
        }
    </style>
</head> 
<body> 
    
    <?php include ROOT_PATH_ADMIN . 'include/sidebar.php'; ?> 

    <div class="main-wrapper" style="margin-left: 260px; width: calc(100% - 260px);">
        
        <main class="main-content">
            <h2 style="font-weight:800; margin-bottom:25px; color: #0f172a; font-size: 1.5rem;">Platform Overview</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users" style="color: #2563eb; background: #dbeafe;"></i>
                    <h3>Total Users</h3>
                    <div class="stat-value"><?= number_format($users_c) ?></div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-calendar-check" style="color: #059669; background: #d1fae5;"></i>
                    <h3>Total Events</h3>
                    <div class="stat-value"><?= number_format($events_c) ?></div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-id-card" style="color: #d97706; background: #fef3c7;"></i>
                    <h3>Registrations</h3>
                    <div class="stat-value"><?= number_format($regs_c) ?></div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-star" style="color: #db2777; background: #fce7f3;"></i>
                    <h3>Avg Rating</h3>
                    <div class="stat-value"><?= $avg ? number_format($avg, 1) : '0.0' ?></div>
                </div>
            </div>

        </main>
        
        <?php include ROOT_PATH_ADMIN . 'include/footer.php'; ?>
    </div>
</body>
</html>