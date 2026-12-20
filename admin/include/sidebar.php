<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../config.php';
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* --- RESET --- */
    #my-custom-sidebar, #my-custom-sidebar * {
        box-sizing: border-box;
    }

    /* --- SIDEBAR CONTAINER (Desktop Default) --- */
    #my-custom-sidebar {
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #1e293b;
        color: #cbd5e1;
        display: flex;
        flex-direction: column;
        z-index: 10000; /* Highest priority */
        font-family: 'Inter', sans-serif;
        border-right: 1px solid rgba(255,255,255,0.05);
        transition: height 0.3s ease;
    }

    /* --- HEADER (Logo + Toggle) --- */
    .sidebar-header {
        height: 80px;
        min-height: 80px; /* Don't shrink */
        display: flex;
        align-items: center;
        justify-content: space-between; /* Space out Logo and Btn */
        padding: 0 20px;
        background-color: #1e293b; 
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        width: 100%;
    }

    .brand-area {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-logo {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    .brand-text {
        font-size: 1.2rem;
        color: #fff;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    /* --- HAMBURGER BUTTON --- */
    .mobile-toggle {
        display: none; /* Hidden on Desktop */
        background: transparent;
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 6px;
        flex-shrink: 0; /* CRITICAL: Prevents button from disappearing */
    }

    .mobile-toggle:hover {
        background: rgba(255,255,255,0.1);
    }

    /* --- MENU LIST --- */
    .menu {
        flex: 1;
        padding: 20px 10px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    /* --- MENU ITEMS --- */
    .custom-menu-item {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 12px 15px;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 8px;
        border: none;
        background: none;
        cursor: pointer;
        transition: 0.2s;
        text-align: left;
        font-size: 0.95rem;
        font-family: inherit;
    }

    .custom-menu-item:hover {
        background-color: #334155;
        color: #fff;
    }

    .custom-menu-item.active {
        background-color: #6366f1;
        color: #fff;
        font-weight: 600;
    }

    .custom-menu-item i {
        width: 25px;
        text-align: center;
        margin-right: 12px;
        font-size: 1.1rem;
    }

    .menu-text {
        flex: 1;
    }

    /* --- SUBMENU --- */
    .custom-submenu {
        display: none;
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 8px;
        margin-top: 5px;
        overflow: hidden;
    }
    
    .custom-submenu.show {
        display: block;
    }

    /* --- MOBILE TRANSFORMATION (Max-Width 900px to be safe) --- */
    @media (max-width: 900px) {
        
        /* 1. Transform Sidebar to Top Bar */
        #my-custom-sidebar {
            width: 100%;
            height: auto;     /* Height adapts to content */
            position: relative; /* Not fixed, so it pushes content down */
            border-bottom: 1px solid #334155;
            overflow: visible;
        }

        /* 2. Show Hamburger Button */
        .mobile-toggle {
            display: block;
        }

        /* 3. Hide Menu Initially */
        .menu {
            display: none;
            width: 100%;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
        }

        /* 4. Show Menu when Active */
        .menu.mobile-open {
            display: flex;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    }
</style>

<aside id="my-custom-sidebar">
    <div class="sidebar-header">
        <div class="brand-area">
            <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Logo" class="sidebar-logo">
            <span class="brand-text">ADMIN</span>
        </div>

        <button class="mobile-toggle" id="mobileMenuBtn" type="button">
            <i class="fas fa-bars"></i>
        </button>
    </div>
  
    <nav class="menu" id="mainMenu">
        <a href="<?= BASE_URL ?>/admin/index.php" class="custom-menu-item <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i> 
            <span class="menu-text">Dashboard</span>
        </a>

        <div style="width:100%">
            <button class="custom-menu-item" id="eventToggle" type="button">
                <i class="fas fa-calendar-alt"></i> 
                <span class="menu-text">Events</span>
                <i class="fas fa-chevron-down arrow" style="margin-left:auto; font-size:0.8rem;"></i>
            </button>
            
            <div class="custom-submenu" id="eventSubmenu">
                <a href="<?= BASE_URL ?>/admin/events/manage.php" class="custom-menu-item" style="padding-left: 50px;">
                    <span class="menu-text">Manage</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/events/create.php" class="custom-menu-item" style="padding-left: 50px;">
                    <span class="menu-text">Create</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/events/participants.php" class="custom-menu-item" style="padding-left: 50px;">
                    <span class="menu-text">Participants</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/events/feedbacks_list.php" class="custom-menu-item" style="padding-left: 50px;">
                    <span class="menu-text">Feedbacks</span>
                </a>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/admin/statistic.php" class="custom-menu-item <?= (basename($_SERVER['PHP_SELF']) == 'statistic.php') ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> 
            <span class="menu-text">Statistics</span>
        </a>

        <a href="<?= BASE_URL ?>/auth/logout.php" class="custom-menu-item" style="color: #f87171; margin-top: 10px;">
            <i class="fas fa-sign-out-alt"></i> 
            <span class="menu-text">Logout</span>
        </a>
    </nav>
</aside>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- 1. Event Dropdown Logic ---
        const eventToggle = document.getElementById('eventToggle');
        const eventSubmenu = document.getElementById('eventSubmenu');
        
        if(eventToggle && eventSubmenu) {
            const arrow = eventToggle.querySelector('.arrow');
            
            eventToggle.addEventListener('click', function() {
                eventSubmenu.classList.toggle('show');
                if (eventSubmenu.classList.contains('show')) {
                    arrow.style.transform = "rotate(180deg)";
                } else {
                    arrow.style.transform = "rotate(0deg)";
                }
            });

            // Auto-open if active
            if (window.location.pathname.includes('/events/')) {
                eventSubmenu.classList.add('show');
                if(arrow) arrow.style.transform = "rotate(180deg)";
            }
        }

        // --- 2. Mobile Menu Logic ---
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mainMenu = document.getElementById('mainMenu');
        
        if(mobileBtn && mainMenu) {
            const icon = mobileBtn.querySelector('i');
            
            mobileBtn.addEventListener('click', function() {
                console.log("Mobile Menu Clicked"); // Debug check
                mainMenu.classList.toggle('mobile-open');

                // Switch Icon
                if (mainMenu.classList.contains('mobile-open')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        }
    });
</script>