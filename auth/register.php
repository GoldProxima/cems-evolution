<?php
// Include global configuration
require_once $_SERVER['DOCUMENT_ROOT'] . '/cems/Individual/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | CEMS</title>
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
          --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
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

      main {
          flex: 1;
          display: flex;
          align-items: center;
          justify-content: center;
          padding: 60px 20px;
      }

      .register-card {
          background: var(--card-bg);
          width: 100%;
          max-width: 600px;
          padding: 40px;
          border-radius: 24px;
          border: 1px solid var(--border);
          box-shadow: var(--shadow);
      }

      .register-header {
          text-align: center;
          margin-bottom: 35px;
      }

      .register-header h3 {
          font-size: 1.8rem;
          font-weight: 800;
          margin: 0;
          letter-spacing: -0.025em;
      }

      /* --- FORM GROUPING --- */
      .form-section-title {
          font-size: 0.9rem;
          font-weight: 700;
          color: var(--primary);
          text-transform: uppercase;
          letter-spacing: 0.05em;
          margin: 25px 0 15px 0;
          display: flex;
          align-items: center;
          gap: 10px;
      }

      .form-section-title::after {
          content: "";
          height: 1px;
          background: var(--border);
          flex: 1;
      }

      .input-grid {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 20px;
      }

      @media (max-width: 600px) {
          .input-grid { grid-template-columns: 1fr; }
      }

      label {
          display: block;
          font-size: 0.85rem;
          font-weight: 600;
          margin-bottom: 8px;
          color: var(--text-main);
      }

      input[type="text"], input[type="email"], input[type="tel"], input[type="password"] {
          width: 100%;
          padding: 12px 16px;
          border-radius: 12px;
          border: 1px solid var(--border);
          font-size: 0.95rem;
          transition: all 0.2s;
          box-sizing: border-box;
      }

      input:focus {
          outline: none;
          border-color: var(--primary);
          box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
      }

      /* --- SELECTION GROUPS --- */
      .selection-group {
          display: flex;
          flex-wrap: wrap;
          gap: 12px;
          margin-top: 10px;
      }

      .chip-label {
          cursor: pointer;
          display: flex;
          align-items: center;
          gap: 8px;
          padding: 8px 16px;
          border: 1px solid var(--border);
          border-radius: 50px;
          font-size: 0.85rem;
          transition: 0.2s;
          background: #fff;
      }

      .chip-label:hover { background: #f1f5f9; }

      input[type="radio"]:checked + span, 
      input[type="checkbox"]:checked + span {
          color: var(--primary);
          font-weight: 700;
      }

      /* --- BUTTONS --- */
      .btn-container {
          display: flex;
          gap: 15px;
          margin-top: 40px;
      }

      button {
          flex: 1;
          padding: 14px;
          border-radius: 12px;
          font-size: 0.95rem;
          font-weight: 700;
          cursor: pointer;
          transition: all 0.2s;
          border: none;
      }

      button[type="submit"] {
          background: var(--primary);
          color: white;
      }

      button[type="submit"]:hover {
          background: var(--primary-hover);
          transform: translateY(-1px);
          box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
      }

      button[type="reset"] {
          background: #f1f5f9;
          color: #475569;
      }

      .hero { display: none; } /* Hide hero for clean register look */
  </style>
</head>
<body>

  <?php include ROOT_PATH . '/include/topNav.php'; ?> 

  <main>
    <div class="register-card">
      <div class="register-header">
        <h3>Create Account</h3>
        <p style="color: var(--text-muted); margin-top: 5px;">Join the campus community today</p>
      </div>

      <form action="register_action.php" method="post" name="registerForm">
        
        <div class="form-section-title">Identity</div>
        <div class="selection-group">
          <label class="chip-label">
            <input type="radio" name="category" value="staff" required> <span>Staff</span>
          </label>
          <label class="chip-label">
            <input type="radio" name="category" value="student"> <span>Student</span>
          </label>
          <label class="chip-label">
            <input type="radio" name="category" value="public"> <span>Public</span>
          </label>
        </div>

        <div class="form-section-title">Personal Details</div>
        <div class="input-grid">
            <div>
              <label for="name">Full Name</label>
              <input type="text" id="name" name="name" required placeholder="Jane Doe">
            </div>
            <div>
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" placeholder="+60 12-345 6789">
            </div>
        </div>

        <div style="margin-top: 20px;">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="you@university.edu">
        </div>

        <div style="margin-top: 20px;">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required minlength="6" placeholder="At least 6 characters">
        </div>

        <div class="form-section-title">Interests</div>
        <label>Recommend events about:</label>
        <div class="selection-group">
            <?php $interests = ['Workshop', 'Seminar', 'Competition', 'Festival', 'Sport', 'Course']; 
            foreach($interests as $item): ?>
            <label class="chip-label">
                <input type="checkbox" name="event[]" value="<?= strtolower($item) ?>"> <span><?= $item ?></span>
            </label>
            <?php endforeach; ?>
        </div>

        <div class="btn-container">
          <button type="submit">Create Account</button>
          <button type="reset">Clear Form</button>
        </div>
      </form>
      <p id="output" style="text-align: center; margin-top: 20px; font-weight: 600;"></p>
      
      <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--text-muted);">
          Already have an account? <a href="login.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Login here</a>
      </p>
    </div>
  </main>

  <?php include ROOT_PATH . '/include/footer.php'; ?>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const form = document.querySelector("form");    
      form.addEventListener("submit", function (e) {
        const checkboxes = document.querySelectorAll('input[name="event[]"]');
        let checked = Array.from(checkboxes).some(cb => cb.checked);

        if (!checked) {
          e.preventDefault();
          const output = document.getElementById("output");
          output.style.color = "#ef4444";
          output.textContent = "Please select at least one interest.";
          return;
        }    
      });
    }); 
  </script>
</body>
</html>