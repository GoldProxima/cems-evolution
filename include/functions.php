<?php
// include/functions.php

/**
 * Sends an In-System Notification AND an Email
 *
 * NOTE: The arguments must match the order in broadcast_action.php:
 * 1. $conn      (Database connection)
 * 2. $user_id   (Who gets the alert)
 * 3. $message   (The actual text/HTML message)
 * 4. $email     (User's email for the mail function)
 * 5. $name      (User's name for the greeting)
 */
function sendNotification($conn, $user_id, $message, $email, $name) {
    
    // 1. IN-SYSTEM ALERT: Insert into Database
    // Escape the message for SQL safety
    $safe_msg = $conn->real_escape_string($message);
    $sql = "INSERT INTO notifications (user_id, message, is_read) VALUES ('$user_id', '$safe_msg', 0)";
    $conn->query($sql);

    // 2. EMAIL ALERT
    // Since the specific subject is now part of the HTML message body (from broadcast_action),
    // we can use a generic email subject line here.
    $email_subject = "New Notification from CEMS";

    $headers = "From: no-reply@cems-system.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Format the email body
    $email_body = "
    <html>
    <head>
      <title>CEMS Notification</title>
    </head>
    <body style='font-family: Arial, sans-serif; color: #333;'>
      <h2 style='color: #1A1C2C;'>CEMS Notification</h2>
      <p>Hi <strong>" . htmlspecialchars($name) . "</strong>,</p>
      
      <div style='background: #f9f9f9; padding: 15px; border-left: 4px solid #1A1C2C;'>
        $message
      </div>
      
      <br>
      <hr>
      <p style='font-size: 0.9em; color: #666;'>- The CEMS Team</p>
    </body>
    </html>
    ";

    // Attempt to send email
    @mail($email, $email_subject, $email_body, $headers);
}

/**
 * Records whether a participant attended an event (CR-001).
 * Used by both events/ and admin/events/ so the rule lives in one place.
 *
 * $status must be 'Attended' or 'Absent'. Only approved registrations can be marked.
 * The check-in time is saved for 'Attended' and cleared for 'Absent'.
 */
function markAttendance($conn, $registration_id, $status) {
    if (!in_array($status, ['Attended', 'Absent'], true)) {
        return false;
    }
    $stmt = $conn->prepare("UPDATE event_registrations
                            SET attendance_status = ?, checked_in_at = IF(? = 'Attended', NOW(), NULL)
                            WHERE registration_id = ? AND status = 'Approved'");
    $stmt->bind_param('ssi', $status, $status, $registration_id);
    $stmt->execute();
    $ok = $stmt->affected_rows > 0;
    $stmt->close();
    return $ok;
}
?>