<?php
// Include global configuration
require_once $_SERVER['DOCUMENT_ROOT'] . '/cems/Individual/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | CEMS</title>

  <link rel="stylesheet" href="<?php echo BASE_PATH_CSS; ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
      :root {
          --bg-light: #f8fafc;
          --card-bg: #ffffff;
          --primary: #6366f1;
          --primary-hover: #4f46e5;
          --text-main: #1e293b;
          --text-muted: #64748b;
          --border: #e2e8f0;
          --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
      }

      body {
          background-color: var(--bg-light);
          color: var(--text-main);
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
          margin: 0;
          display: flex;
          flex-direction: column;
          min-height: 100vh;
      }

      /* Adjust main to center the login card */
      main {
          flex: 1;
          display: flex;
          align-items: center;
          justify-content: center;
          padding: 40px 20px;
      }

      .login-card {
          background: var(--card-bg);
          width: 100%;
          max-width: 450px;
          padding: 40px;
          border-radius: 24px;
          border: 1px solid var(--border);
          box-shadow: var(--shadow);
      }

      .login-header {
          text-align: center;
          margin-bottom: 32px;
      }

      .login-header h3 {
          font-size: 1.75rem;
          font-weight: 800;
          margin: 0;
          letter-spacing: -0.025em;
      }

      .login-header p {
          color: var(--text-muted);
          margin-top: 8px;
          font-size: 0.95rem;
      }

      /* --- FORM STYLING --- */
      .form-group {
          margin-bottom: 20px;
      }

      label {
          display: block;
          font-size: 0.85rem;
          font-weight: 700;
          margin-bottom: 8px;
          color: var(--text-main);
      }

      input[type="email"], 
      input[type="password"] {
          width: 100%;
          padding: 12px 16px;
          border-radius: 12px;
          border: 1px solid var(--border);
          background: #fff;
          font-size: 1rem;
          transition: all 0.2s ease;
          box-sizing: border-box;
      }

      input:focus {
          outline: none;
          border-color: var(--primary);
          box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
      }

      input[type="submit"] {
          width: 100%;
          background: var(--primary);
          color: white;
          border: none;
          padding: 14px;
          border-radius: 12px;
          font-size: 1rem;
          font-weight: 700;
          cursor: pointer;
          transition: all 0.2s ease;
          margin-top: 10px;
      }

      input[type="submit"]:hover {
          background: var(--primary-hover);
          transform: translateY(-1px);
          box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
      }

      /* --- LINKS --- */
      .login-footer {
          text-align: center;
          margin-top: 24px;
          padding-top: 24px;
          border-top: 1px solid var(--border);
      }

      .login-footer a {
          display: block;
          color: var(--primary);
          text-decoration: none;
          font-size: 0.9rem;
          font-weight: 600;
          margin-bottom: 10px;
          transition: color 0.2s;
      }

      .login-footer a:hover {
          color: var(--primary-hover);
          text-decoration: underline;
      }

      /* Hide the original Hero banner on the login page for a cleaner look */
      .hero {
          display: none;
      }
  </style>
</head>
<body>

  <?php include ROOT_PATH . '/include/topNav.php'; ?>  

  <main>
    <div class="login-card">
      <div class="login-header">
        <img src="<?php echo BASE_PATH_IMG; ?>logo.png" alt="Logo" style="width: 60px; border-radius: 12px; margin-bottom: 15px;">
        <h3>Welcome Back</h3>
        <p>Login to manage your campus events</p>
      </div>

      <form action="<?php echo BASE_URL; ?>/auth/login_action.php" method="post">
        
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="name@university.edu" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <input type="submit" value="Sign In">

        <div class="login-footer">
          <a href="<?php echo BASE_URL; ?>/auth/register.php">Create an account</a>
          <a href="<?php echo BASE_URL; ?>/auth/forgot_password.php" style="color: var(--text-muted); font-weight: 400; font-size: 0.85rem;">Forgot password?</a>
        </div>
      </form>
    </div>
  </main>

  <?php include ROOT_PATH . '/include/footer.php'; ?>
</body>
</html>