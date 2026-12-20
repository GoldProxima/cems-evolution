<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die('Invalid event specified.');
}
$event_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param('i', $event_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$result || $result->num_rows == 0) {
  die('Event not found.');
}
$event = $result->fetch_assoc();
$stmt->close();

// If user is logged in, perform automatic registration flow
if (is_logged_in()) {
  $user_id = intval($_SESSION['user_id']);

  // check event visibility
  if (($event['visibility'] ?? 'Public') === 'Private') {
    // ensure user is Staff or Student
    $u = $conn->prepare("SELECT category, name, email, phone FROM users WHERE user_id = ? LIMIT 1");
    $u->bind_param('i', $user_id);
    $u->execute();
    $ur = $u->get_result()->fetch_assoc();
    $u->close();
    if (!in_array($ur['category'] ?? '', ['Staff','Student'])) {
      die('This is a private event. Only university staff or students may register.');
    }
    $name = $ur['name'];
    $email = $ur['email'];
    $phone = $ur['phone'];
  } else {
    // public event: fetch user details if available
    $u = $conn->prepare("SELECT name, email, phone FROM users WHERE user_id = ? LIMIT 1");
    $u->bind_param('i', $user_id);
    $u->execute();
    $ur = $u->get_result()->fetch_assoc();
    $u->close();
    $name = $ur['name'];
    $email = $ur['email'];
    $phone = $ur['phone'];
  }

  // check existing registration to avoid duplicates
  $chk = $conn->prepare("SELECT registration_id FROM event_registrations WHERE event_id = ? AND (user_id = ? OR email = ?) LIMIT 1");
  $chk->bind_param('iis', $event_id, $user_id, $email);
  $chk->execute();
  $cres = $chk->get_result();
  if ($cres && $cres->num_rows > 0) {
    $existing = $cres->fetch_assoc();
    $chk->close();
    $reg_id = intval($existing['registration_id']);
    // show confirmation
    include_once __DIR__ . '/../include/topNav.php';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Registration</title>
    </head>
    <body>
    <?php include_once __DIR__ . '/../include/topNav.php'; ?>
    <main>
      <div class="container card">
      <h2>Registration Exists</h2>
      <p>You have already registered for <?php echo htmlspecialchars($event['event_name']); ?> (Registration ID: <?php echo $reg_id; ?>).</p>
      <p><a href="<?php echo BASE_URL; ?>">Back to events</a></p>
      </div>
    </main>
    </body>
    </html>
    <?php
    exit;
  }

  // enforce participant limit
  if (!empty($event['participant_limit'])) {
    $limit = intval($event['participant_limit']);
    $cntq = $conn->prepare("SELECT COUNT(*) AS cnt FROM event_registrations WHERE event_id = ? AND status IN ('Pending','Approved')");
    $cntq->bind_param('i', $event_id);
    $cntq->execute();
    $cres = $cntq->get_result();
    $crow = $cres->fetch_assoc();
    $cntq->close();
    $current = intval($crow['cnt'] ?? 0);
    if ($current >= $limit) {
      die('Registration closed: participant limit reached.');
    }
  }

  // insert registration
  $stmti = $conn->prepare("INSERT INTO event_registrations (event_id, user_id, name, email, phone, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
  $stmti->bind_param('iisss', $event_id, $user_id, $name, $email, $phone);
  $ok = $stmti->execute();
  $reg_id = $stmti->insert_id;
  $stmti->close();

  if (!$ok) {
    die('Could not register. Error: ' . $conn->error);
  }

  // create notification for registrant
  $msg_user = "Your registration for event ID {$event_id} has been received (Registration ID: {$reg_id}).";
  $stmtn = $conn->prepare("INSERT INTO notifications (user_id, email, message, is_read) VALUES (?, ?, ?, 0)");
  $stmtn->bind_param('iss', $user_id, $email, $msg_user);
  $stmtn->execute();
  $stmtn->close();

  // notify event organizer if any
  $res_e = $conn->prepare("SELECT created_by FROM events WHERE event_id = ? LIMIT 1");
  $res_e->bind_param('i', $event_id);
  $res_e->execute();
  $re = $res_e->get_result();
  if ($re && $re->num_rows > 0) {
    $rowe = $re->fetch_assoc();
    $organizer_id = intval($rowe['created_by']);
    if ($organizer_id > 0) {
      $msg_org = "New registration for event ID {$event_id} (Registration ID: {$reg_id}).";
      $storg = $conn->prepare("INSERT INTO notifications (user_id, email, message, is_read) VALUES (?, NULL, ?, 0)");
      $storg->bind_param('is', $organizer_id, $msg_org);
      $storg->execute();
      $storg->close();
    }
  }
  $res_e->close();

  // show confirmation page
  include_once __DIR__ . '/../include/topNav.php';
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Registration Received</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH_CSS; ?>style.css">
  </head>
  <body>
  <?php include_once __DIR__ . '/../include/topNav.php'; ?>
  <main>
    <div class="container card">
    <h2>Registration Received</h2>
    <p>Thank you, <?php echo htmlspecialchars($name); ?>. Your registration has been submitted.</p>
    <p>Registration ID: <?php echo intval($reg_id); ?></p>
    <p><a href="<?php echo BASE_URL; ?>/index.php">Back to events</a></p>
    </div>
  </main>
  </body>
  </html>
  <?php
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register for <?php echo htmlspecialchars($event['event_name']); ?></title>
  <link rel="stylesheet" href="<?php echo BASE_PATH_CSS; ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include_once __DIR__ . '/../include/topNav.php'; ?>
<main>
  <div class="container">
    <div class="card">
      <h2>Register for: <?php echo htmlspecialchars($event['event_name']); ?></h2>
      <p class="muted"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
      <form action="register_action.php" method="post">
        <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Phone</label>
        <input type="text" name="phone">
        <div style="margin-top:12px">
          <button class="btn btn-primary" type="submit">Register</button>
        </div>
      </form>
    </div>
  </div>
</main>
</body>
</html>
