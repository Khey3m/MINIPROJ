<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Top Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            height: 70px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .navbar-brand i {
            font-size: 1.5rem;
        }

        /* Center nav menu */
        .navbar-menu {
            display: flex;
            list-style: none;
            gap: 0;
            flex: 1;
            justify-content: center;
        }

        .navbar-menu li a {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 16px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            font-size: 0.95rem;
        }

        .navbar-menu li a:hover,
        .navbar-menu li a.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-bottom-color: #fff;
        }

        /* Right side buttons */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .navbar-btn:hover {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.6);
        }

        .navbar-btn.logout {
            border-color: rgba(255,100,100,0.3);
        }

        .navbar-btn.logout:hover {
            background: rgba(255,100,100,0.15);
            border-color: rgba(255,100,100,0.6);
        }

        /* Main content area - CENTERED */
        .main-content {
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 1.5rem 1rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .page-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Mobile menu toggle */
        .navbar-toggle {
            display: none;
            background: transparent;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Dark mode */
        html.dark .navbar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }

        html.dark .main-content {
            background: linear-gradient(135deg, #0f1720 0%, #1a2332 100%);
        }

        /* Page title style */
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin: 0 0 1.5rem 0;
            padding: 0;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .navbar-menu {
                gap: 0;
            }

            .navbar-menu li a {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0.75rem 1rem;
                flex-wrap: wrap;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .navbar-menu {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                flex-direction: column;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                z-index: 999;
            }

            .navbar-menu.active {
                display: flex;
            }

            .navbar-menu li a {
                padding: 12px 1rem;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }

            .navbar-toggle {
                display: block;
            }

            .navbar-right {
                gap: 0.5rem;
            }

            .navbar-btn {
                padding: 6px 12px;
                font-size: 0.8rem;
            }

            .main-content {
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand span {
                display: none;
            }

            .navbar-menu li a {
                font-size: 0.85rem;
                padding: 10px 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-graduation-cap"></i>
            <span>Student Portal</span>
        </div>

        <button class="navbar-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="navbar-menu" id="navMenu">
            <li><a href="/todo-apps/pages/dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="/todo-apps/pages/todos.php"><i class="fas fa-tasks"></i> Assignments</a></li>
            <li><a href="/todo-apps/pages/categories.php"><i class="fas fa-book"></i> Courses</a></li>
            <li><a href="/todo-apps/pages/profile.php"><i class="fas fa-user-circle"></i> Profile</a></li>
            <li><a href="/todo-apps/pages/grades.php"><i class="fas fa-chart-bar"></i> Grades</a></li>
        </ul>

        <div class="navbar-right">
            <button id="themeToggle" class="navbar-btn">🌙</button>
            <a href="/todo-apps/logout.php" class="navbar-btn logout">Logout</a>
        </div>
    </nav>

    <!-- main-content placeholder (keeps existing behavior) -->
    <div class="main-content" id="mainContent"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
    <script src="/todo-apps/assets/js/main.js"></script>
    <script>
    (function(){
      const key = 'student_portal_theme';
      const toggle = document.getElementById('themeToggle');
      
      function setTheme(isDark){
        document.documentElement.classList.toggle('dark', isDark);
        toggle.textContent = isDark ? '☀️' : '🌙';
        localStorage.setItem(key, isDark ? 'dark' : 'light');
      }

      const saved = localStorage.getItem(key);
      if (saved === 'dark') setTheme(true);
      else if (saved === 'light') setTheme(false);
      else {
        const prefers = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        setTheme(prefers);
      }

      toggle.addEventListener('click', () => {
        setTheme(!document.documentElement.classList.contains('dark'));
      });
    })();

    document.getElementById('navToggle').addEventListener('click', () => {
      document.getElementById('navMenu').classList.toggle('active');
    });
    </script>
</body>
</html>
