<?php
require_once __DIR__ . '/auth/session.php';
require_login();
require_once __DIR__ . '/config.php';

$user_id = intval($_SESSION['user_id']);
$user_name = $_SESSION['name'] ?? '';

// fetch user profile
$u_stmt = $conn->prepare("SELECT user_id, name, email, phone, category, role, created_at FROM users WHERE user_id = ? LIMIT 1");
$u_stmt->bind_param('i', $user_id);
$u_stmt->execute();
$u_res = $u_stmt->get_result();
$profile = $u_res ? $u_res->fetch_assoc() : null;
$u_stmt->close();

// fetch events created by this user + COUNT participants
$evt_sql = "SELECT 
                event_id, 
                event_name, 
                event_date, 
                participant_limit, 
                visibility,
                (SELECT COUNT(*) FROM event_registrations WHERE event_id = events.event_id) as p_count 
            FROM events 
            WHERE created_by = ? 
            ORDER BY event_date DESC";

$evt_stmt = $conn->prepare($evt_sql);
$evt_stmt->bind_param('i', $user_id);
$evt_stmt->execute();
$events = $evt_stmt->get_result();
$evt_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | CEMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      :root {
          --bg-light: #f8fafc;
          --card-bg: #ffffff;
          --text-main: #1e293b;
          --text-muted: #64748b;
          --primary: #6366f1;
          --border: #e2e8f0;
          --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
          --shadow-hover: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
      }

      body {
          background-color: var(--bg-light);
          color: var(--text-main);
          font-family: 'Inter', system-ui, sans-serif;
          margin: 0;
      }

      .dashboard-container {
          max-width: 1100px;
          margin: 100px auto 50px;
          padding: 0 20px;
      }

      h1 {
          font-size: 2.2rem;
          font-weight: 800;
          color: var(--text-main);
          margin-bottom: 30px;
          letter-spacing: -0.025em;
      }

      /* --- PROFILE SECTION --- */
      .profile-grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
          gap: 24px;
          background: var(--card-bg);
          border: 1px solid var(--border);
          padding: 32px;
          border-radius: 20px;
          box-shadow: var(--shadow);
          margin-bottom: 48px;
      }

      .profile-item label {
          display: block;
          color: var(--text-muted);
          font-size: 0.75rem;
          font-weight: 700;
          text-transform: uppercase;
          margin-bottom: 6px;
      }

      .profile-item span {
          font-size: 1.05rem;
          font-weight: 600;
          color: var(--text-main);
      }

      /* --- SECTION HEADERS --- */
      .section-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-bottom: 24px;
      }

      .section-header h2 {
          font-size: 1.4rem;
          font-weight: 700;
          display: flex;
          align-items: center;
          gap: 12px;
      }

      .section-header h2::before {
          content: '';
          width: 4px;
          height: 24px;
          background: var(--primary);
          border-radius: 4px;
      }

      /* --- CARDS (Replacing Tables) --- */
      .data-card {
          background: var(--card-bg);
          border: 1px solid var(--border);
          border-radius: 16px;
          padding: 20px 24px;
          margin-bottom: 16px;
          display: grid;
          grid-template-columns: 2fr 1fr 1fr 1.5fr;
          align-items: center;
          transition: all 0.3s ease;
          box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
      }

      .data-card:hover {
          transform: translateY(-2px);
          box-shadow: var(--shadow-hover);
          border-color: var(--primary);
      }

      .event-title { font-weight: 700; font-size: 1.1rem; color: var(--text-main); }
      .event-meta { color: var(--text-muted); font-size: 0.85rem; margin-top: 4px; }

      .status-pill {
          padding: 6px 12px;
          border-radius: 50px;
          font-size: 0.75rem;
          font-weight: 700;
          background: #f1f5f9;
          color: #475569;
          border: 1px solid #e2e8f0;
      }

      /* --- BUTTONS --- */
      .btn-icon {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          height: 40px;
          width: 40px;
          border-radius: 10px;
          text-decoration: none;
          transition: 0.2s;
          border: 1px solid var(--border);
          background: white;
          color: var(--text-muted);
      }

      .btn-icon:hover {
          background: var(--primary);
          color: white;
          border-color: var(--primary);
      }

      .btn-new-event {
          background: var(--primary);
          color: white;
          padding: 10px 20px;
          border-radius: 12px;
          text-decoration: none;
          font-weight: 700;
          font-size: 0.9rem;
          box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
      }

      /* Red "Unregister" Button */
      .btn-unreg {
          background: #fff;
          color: #ef4444;
          border: 1px solid #fee2e2;
          padding: 8px 16px;
          border-radius: 8px;
          font-weight: 600;
          cursor: pointer;
      }
      .btn-unreg:hover { background: #ef4444; color: white; }

      /* [NEW] Blue "Rate & View" Button */
      .btn-rate {
          background: #fff;
          color: var(--primary);
          border: 1px solid var(--primary);
          padding: 8px 16px;
          border-radius: 8px;
          font-weight: 600;
          text-decoration: none;
          font-size: 0.85rem; /* Match button size */
          display: inline-block;
          transition: 0.2s;
      }
      .btn-rate:hover { background: var(--primary); color: white; }


      .empty-state {
          text-align: center;
          padding: 60px;
          background: #fff;
          border: 2px dashed var(--border);
          border-radius: 20px;
          color: var(--text-muted);
      }

      @media (max-width: 768px) {
          .data-card { grid-template-columns: 1fr; gap: 16px; }
      }
  </style>
</head>
<body>

<?php include __DIR__ . '/include/topNav.php'; ?>

<main class="dashboard-container">
  <h1>Welcome, <?php echo htmlspecialchars($profile['name'] ?? $user_name); ?></h1>

  <div class="profile-grid">
    <div class="profile-item">
        <label>Full Name</label>
        <span><?php echo htmlspecialchars($profile['name'] ?? ''); ?></span>
    </div>
    <div class="profile-item">
        <label>Email</label>
        <span><?php echo htmlspecialchars($profile['email'] ?? ''); ?></span>
    </div>
    <div class="profile-item">
        <label>Category</label>
        <span><?php echo htmlspecialchars($profile['category'] ?? 'N/A'); ?></span>
    </div>
    <div class="profile-item">
        <label>Role</label>
        <span><?php echo htmlspecialchars($profile['role'] ?? ''); ?></span>
    </div>
  </div>

  <section>
    <div class="section-header">
        <h2>Your Registrations</h2>
    </div>
    <?php
    $reg_stmt = $conn->prepare("SELECT r.registration_id, r.event_id, r.status, r.created_at, e.event_name, e.event_date FROM event_registrations r LEFT JOIN events e ON r.event_id = e.event_id WHERE r.user_id = ? ORDER BY r.created_at DESC");
    $reg_stmt->bind_param('i', $user_id);
    $reg_stmt->execute();
    $regs = $reg_stmt->get_result();
    $reg_stmt->close();

    if ($regs && $regs->num_rows > 0): 
        while ($r = $regs->fetch_assoc()): ?>
          <div class="data-card">
            <div>
                <div class="event-title"><?= htmlspecialchars($r['event_name'] ?? 'Untitled Event') ?></div>
                <div class="event-meta"><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($r['event_date'] ?? '') ?></div>
            </div>
            <div class="event-meta">Joined: <?= date('d M Y', strtotime($r['created_at'])) ?></div>
            
            <div></div> 

            <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center;">
                <a href="<?= BASE_URL ?>/events/event_details.php?id=<?= $r['event_id'] ?>" class="btn-rate">
                    Rate & View
                </a>
                
                <form method="post" action="<?= BASE_URL ?>/events/unregister.php" onsubmit="return confirm('Unregister?');" style="margin:0;">
                    <input type="hidden" name="registration_id" value="<?= $r['registration_id'] ?>">
                    <button class="btn-unreg" type="submit">Unregister</button>
                </form>
            </div>

          </div>
        <?php endwhile; 
    else: ?>
        <div class="empty-state">No events joined yet.</div>
    <?php endif; ?>
  </section>

  <section style="margin-top: 64px;">
    <div class="section-header">
        <h2>Manage Your Events</h2>
        <a class="btn-new-event" href="<?= BASE_URL ?>/events/create.php"><i class="fas fa-plus"></i> Create New</a>
    </div>
    
    <?php if ($events && $events->num_rows > 0): 
        while ($ev = $events->fetch_assoc()): ?>
          <div class="data-card">
            <div>
                <div class="event-title"><?= htmlspecialchars($ev['event_name']) ?></div>
                <div class="event-meta"><i class="far fa-calendar"></i> <?= htmlspecialchars($ev['event_date']) ?></div>
            </div>
            <div class="event-meta">
                Participant: <strong><?= intval($ev['p_count']) ?></strong><br>
                Status: <?= htmlspecialchars($ev['visibility'] ?? 'Public') ?>
            </div>
            <div></div>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
              <a class="btn-icon" href="<?= BASE_URL ?>/events/edit.php?id=<?= $ev['event_id']; ?>" title="Edit"><i class="fas fa-pen"></i></a>
              <a class="btn-icon" href="<?= BASE_URL ?>/events/participants.php?id=<?= $ev['event_id']; ?>" title="Participants"><i class="fas fa-users"></i></a>
              <a class="btn-icon" href="<?= BASE_URL ?>/events/view_feedbacks.php?event_id=<?= $ev['event_id']; ?>" title="Feedback"><i class="fas fa-comment"></i></a>
              <a class="btn-icon" style="color:#ef4444" href="<?= BASE_URL ?>/events/delete.php?id=<?= $ev['event_id']; ?>" onclick="return confirm('Delete?')" title="Delete"><i class="fas fa-trash-alt"></i></a>
            </div>
          </div>
        <?php endwhile; 
    else: ?>
        <div class="empty-state">You haven't hosted any events yet.</div>
    <?php endif; ?>
  </section>
</main>

    <?php include __DIR__ . '/include/footer.php'; ?>
</body>
</html>