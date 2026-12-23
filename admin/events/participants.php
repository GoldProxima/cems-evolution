<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
require_admin();

// 1. Handle Sorting
$sort_option = $_GET['sort'] ?? 'date'; // Default to 'date'

switch ($sort_option) {
    case 'alpha':
        $order_clause = "e.event_name ASC";
        break;
    case 'date':
    default:
        $order_clause = "e.event_date DESC";
        break;
}

// 2. Fetch Events & Participants with Dynamic Sorting
$sql = "SELECT 
            e.event_id, e.event_name, e.event_date,
            r.registration_id, r.created_at as reg_date, r.status, r.attendance_status, r.checked_in_at,
            u.user_id, u.name as user_name, u.email as user_email
        FROM events e
        LEFT JOIN event_registrations r ON e.event_id = r.event_id
        LEFT JOIN users u ON r.user_id = u.user_id
        ORDER BY $order_clause, r.created_at DESC";

$result = $conn->query($sql);

// 3. Group data by Event
$events_data = [];
while ($row = $result->fetch_assoc()) {
    $e_id = $row['event_id'];
    
    if (!isset($events_data[$e_id])) {
        $events_data[$e_id] = [
            'name' => $row['event_name'],
            'date' => $row['event_date'],
            'participants' => []
        ];
    }

    if (!empty($row['registration_id'])) {
        $events_data[$e_id]['participants'][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Participants | UMS Admin</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- LAYOUT OVERRIDES --- */
        body { background-color: #f1f5f9; margin: 0; }
        .main-wrapper { margin-left: 260px; padding: 30px 40px; transition: margin-left 0.3s ease; }
        @media (max-width: 768px) { .main-wrapper { margin-left: 0; padding: 20px; } }

        /* --- Header & Controls --- */
        .page-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
        }
        .page-title h2 { margin: 0; color: #1e293b; font-size: 1.8rem; }
        .page-title p { margin: 5px 0 0; color: #64748b; }

        .sort-select {
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: white;
            color: #475569;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        /* --- ACCORDION STYLING --- */
        .event-card {
            background: white;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            transition: box-shadow 0.2s;
        }
        .event-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

        .event-header {
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            background: white;
            transition: background 0.2s;
        }
        .event-header:hover { background: #f8fafc; }

        .event-info h3 { margin: 0; font-size: 1.1rem; color: #1e293b; }
        .event-info span { font-size: 0.85rem; color: #64748b; }
        
        .participant-count {
            background: #e0e7ff; color: #4338ca;
            padding: 5px 12px; border-radius: 20px;
            font-size: 0.8rem; font-weight: 700;
        }

        /* Expandable Content */
        .event-body {
            display: none; 
            border-top: 1px solid #e2e8f0;
            padding: 0;
            animation: slideDown 0.3s ease-out;
        }
        .event-card.open .event-body { display: block; }
        .event-card.open .chevron { transform: rotate(180deg); }
        .chevron { transition: transform 0.3s; color: #94a3b8; margin-left: 15px; }

        /* --- Inner Table --- */
        .inner-table { width: 100%; border-collapse: collapse; }
        .inner-table th {
            text-align: left; padding: 12px 25px;
            background: #f8fafc; color: #64748b;
            font-size: 0.8rem; text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }
        .inner-table td {
            padding: 12px 25px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155; font-size: 0.95rem;
        }
        .inner-table tr:last-child td { border-bottom: none; }

        /* --- Attendance (CR-001) --- */
        .att-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; }
        .att-attended { background: #dcfce7; color: #15803d; }
        .att-absent { background: #fee2e2; color: #b91c1c; }
        .att-pending { background: #f1f5f9; color: #64748b; }
        .att-btn { border: 1px solid #cbd5e1; background: white; border-radius: 6px; padding: 5px 10px; cursor: pointer; }
        .export-link { display: block; text-align: right; padding: 12px 25px; color: #4338ca; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

    <div class="main-wrapper">
        
        <header class="page-header">
            <div class="page-title">
                <h2>Participants List</h2>
                <p>Click on an event to expand details.</p>
            </div>
            
            <form method="GET" style="display:flex; align-items:center; gap:10px;">
                <label style="font-weight:600; color:#64748b;">Sort by:</label>
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="date" <?= $sort_option === 'date' ? 'selected' : '' ?>>Date Created (Newest)</option>
                    <option value="alpha" <?= $sort_option === 'alpha' ? 'selected' : '' ?>>Alphabetical (A-Z)</option>
                </select>
            </form>
        </header>

        <main>
            <?php if (!empty($events_data)): ?>
                <?php foreach ($events_data as $eid => $event): ?>
                    <?php $count = count($event['participants']); ?>
                    
                    <div class="event-card <?= (intval($_GET['id'] ?? 0) === $eid) ? 'open' : '' ?>" id="card-<?= $eid ?>">
                        <div class="event-header" onclick="toggleEvent(<?= $eid ?>)">
                            <div class="event-info">
                                <h3><?= htmlspecialchars($event['name']) ?></h3>
                                <span><i class="far fa-calendar"></i> <?= date('d M Y', strtotime($event['date'])) ?></span>
                            </div>
                            
                            <div style="display:flex; align-items:center;">
                                <span class="participant-count"><?= $count ?> Students</span>
                                <i class="fas fa-chevron-down chevron"></i>
                            </div>
                        </div>

                        <div class="event-body">
                            <?php if ($count > 0): ?>
                                <a class="export-link" href="participant_action.php?action=export&event_id=<?= $eid ?>"><i class="fas fa-file-csv"></i> Export CSV</a>
                                <table class="inner-table">
                                    <thead>
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Email</th>
                                            <th>Registered Date</th>
                                            <th>Attendance</th>
                                            <th>Mark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($event['participants'] as $p): ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($p['user_name']) ?></strong></td>
                                                <td><?= htmlspecialchars($p['user_email']) ?></td>
                                                <td><?= date('d M Y, h:i A', strtotime($p['reg_date'])) ?></td>
                                                <td>
                                                    <span class="att-badge att-<?= strtolower($p['attendance_status']) ?>"><?= htmlspecialchars($p['attendance_status']) ?></span>
                                                    <?php if ($p['checked_in_at']): ?>
                                                        <br><small><?= date('d M Y, h:i A', strtotime($p['checked_in_at'])) ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($p['status'] === 'Approved'): ?>
                                                        <form action="participant_action.php" method="POST" style="display:inline;">
                                                            <input type="hidden" name="registration_id" value="<?= $p['registration_id'] ?>">
                                                            <input type="hidden" name="event_id" value="<?= $eid ?>">
                                                            <button type="submit" name="action" value="attended" class="att-btn">Attended</button>
                                                            <button type="submit" name="action" value="absent" class="att-btn">Absent</button>
                                                        </form>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div style="padding:20px; text-align:center; color:#94a3b8; font-style:italic;">
                                    No participants registered yet.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align:center; padding:50px; color:#94a3b8;">No events found.</div>
            <?php endif; ?>
        </main>

    </div>

    <script>
        function toggleEvent(id) {
            const card = document.getElementById('card-' + id);
            card.classList.toggle('open');
        }
    </script>
</body>
</html>