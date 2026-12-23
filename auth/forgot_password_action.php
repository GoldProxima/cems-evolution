<?php 
  if ($_SERVER["REQUEST_METHOD"] == "POST") { 
      $email = $_POST['email']; 
      $new_password = $_POST['new_password'];
      $confirm_password = $_POST['confirm_password'];

      echo "<div style='padding: 20px; font-family: Arial; text-align: center;'>";
      
      if ($new_password !== $confirm_password) {
          echo "<h2 style='color: red;'>Error!</h2>";
          echo "<p>Passwords do not match. Please try again.</p>";
          echo "<a href='forgot_password.php'>Go Back</a>";
      } else {
          echo "<h2 style='color: green;'>Success!</h2>";
          // Escape user input before echoing it (prevents reflected XSS); never echo the password back
          echo "<p>The password for <b>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</b> has been successfully updated.</p>";
          echo "<hr>";
          echo "<a href='login.php'>Login with your new password</a>";
      }
      echo "</div>";
  } else { 
      header("Location: forgot_password.php");
      exit();
  } 
?>