<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
require_admin(); 

// Fetch all events with category names for the table
$sql = "SELECT e.*, c.categoryName FROM events AS e 
        LEFT JOIN event_category AS c ON e.category_id = c.category_id 
        ORDER BY e.event_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMS Admin | Manage Events</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- LAYOUT FIX: Push Content to Right --- */
        body {
            background-color: #f1f5f9;
            margin: 0; /* Reset default margin */
        }

        .main-wrapper {
            margin-left: 260px; /* SAME AS SIDEBAR WIDTH */
            padding: 30px 40px;
            transition: margin-left 0.3s ease;
        }

        /* Mobile Responsive: If sidebar hides on mobile, remove margin */
        @media (max-width: 768px) {
            .main-wrapper { margin-left: 0; padding: 20px; }
        }

        /* --- Page Specific Styles --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title h2 { margin: 0; color: #1e293b; font-size: 1.8rem; }
        .page-title p { margin: 5px 0 0; color: #64748b; }

        .btn-primary {
            background: #6366f1;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(99, 102, 241, 0.3);
            transition: 0.2s;
        }
        .btn-primary:hover { background: #4f46e5; transform: translateY(-2px); }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-responsive { width: 100%; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        th {
            text-align: left;
            padding: 15px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            border-bottom: 2px solid #f1f5f9;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fafc; }

        /* Status Badge */
        .category-badge {
            padding: 5px 12px;
            background: #e0e7ff;
            color: #4338ca;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Action Buttons */
        .action-group { display: flex; gap: 8px; justify-content: flex-end; }
        
        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: 0.2s;
        }
        
        .btn-edit { background: #eff6ff; color: #3b82f6; }
        .btn-edit:hover { background: #3b82f6; color: white; }
        
        .btn-users { background: #f3e8ff; color: #9333ea; }
        .btn-users:hover { background: #9333ea; color: white; }
        
        .btn-feed { background: #fff7ed; color: #ea580c; }
        .btn-feed:hover { background: #ea580c; color: white; }

        .btn-delete { background: #fef2f2; color: #ef4444; }
        .btn-delete:hover { background: #ef4444; color: white; }

        /* Date Box */
        .date-box {
            font-weight: 600;
            color: #475569;
        }
    </style>
</head>
<body>
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>
    
    <div class="main-wrapper">
        
        <header class="page-header">
            <div class="page-title">
                <h2>Manage Events</h2>
                <p>View, edit, or delete events in the system.</p>
            </div>
            <a href="create.php" class="btn-primary">
                <i class="fas fa-plus"></i> Create Event
            </a>
        </header>

        <main class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40%;">Event Details</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:700; font-size:1.05rem; margin-bottom:4px;">
                                        <?= htmlspecialchars($row['event_name']) ?>
                                    </div>
                                    <div style="color:#64748b; font-size:0.9rem;">
                                        <i class="fas fa-map-marker-alt" style="margin-right:5px; width:15px; text-align:center;"></i> 
                                        <?= htmlspecialchars($row['venue']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="category-badge">
                                        <?= htmlspecialchars($row['categoryName'] ?? 'Uncategorized') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="date-box">
                                        <i class="far fa-calendar" style="margin-right:5px;"></i>
                                        <?= date('d M Y', strtotime($row['event_date'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="participants.php?id=<?= $row['event_id'] ?>" class="btn-icon btn-users" title="Participants">
                                            <i class="fas fa-users"></i>
                                        </a>

                                        <a href="feedbacks.php?event_id=<?= $row['event_id'] ?>" class="btn-icon btn-feed" title="Feedback">
                                            <i class="fas fa-comments"></i>
                                        </a>

                                        <a href="edit.php?id=<?= $row['event_id'] ?>" class="btn-icon btn-edit" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        
                                        <a href="delete.php?id=<?= $row['event_id'] ?>" class="btn-icon btn-delete" title="Delete" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; padding:50px; color:#94a3b8;">No events found in the system.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>