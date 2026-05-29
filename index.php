<?php
session_start();
$user = "admin";
$pass = "mswdo";

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['authenticated'])) {
    if (isset($_POST['username']) && $_POST['username'] === $user && isset($_POST['password']) && $_POST['password'] === $pass) {
        $_SESSION['authenticated'] = true;
    } else {
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Admin Login</title>
            <style>
                body { font-family: "Segoe UI", sans-serif; background: #e8f5e9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .login-card { background: white; padding: 60px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); width: 400px; text-align: center; }
                h2 { color: #2e7d32; font-size: 2rem; margin-bottom: 30px; }
                input { width: 100%; padding: 18px; margin: 15px 0; border: 2px solid #c8e6c9; border-radius: 12px; font-size: 1.1rem; box-sizing: border-box; }
                button { width: 100%; padding: 18px; background: #4caf50; color: white; border: none; border-radius: 12px; font-size: 1.2rem; font-weight: bold; cursor: pointer; }
            </style>
        </head>
        <body>
            <div class="login-card">
                <h2>Booklet Printer Log-in</h2>
                <form method="post"><input type="text" name="username" placeholder="Username" required><input type="password" name="password" placeholder="Password" required><button type="submit">Sign In</button></form>
            </div>
        </body>
        </html>';
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Management Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f8e9;
            margin: 0;
        }

        /* Top Navigation Bar */
        nav {
            background: #2e7d32;
            color: white;
            padding: 25px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .nav-brand {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .btn-out {
            color: #ffcdd2;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: bold;
            border: 1px solid #ffcdd2;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .btn-out:hover {
            background: #c62828;
            color: white;
        }

        main {
            padding: 60px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            font-size: 2.5rem;
            color: #1b5e20;
            margin-bottom: 40px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            display: block;
            text-decoration: none;
            color: #1b5e20;
            border: 2px solid #c8e6c9;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.1);
            border-color: #81c784;
        }

        .card h3 {
            font-size: 1.8rem;
            margin: 20px 0;
        }

        .card p {
            font-size: 1.1rem;
            color: #558b2f;
        }

        .icon {
            font-size: 4rem;
        }
    </style>
</head>

<body>
    <nav>
        <div>
            <div class="nav-brand">MSWDO Portal</div>
            <div style="opacity: 0.8; font-size: 0.9rem;">Municipality of Balaoan</div>
        </div>
        <a href="?logout=true" class="btn-out">Logout</a>
    </nav>

    <main>
        <h1>Booklet Printer</h1>
        <div class="card-grid">
            <a href="medicine_pwds.php" class="card">
                <span class="icon">💊</span>
                <h3>Medicine (PWD)</h3>
                <p>Generate and print PWD medical booklets.</p>
            </a>
            <a href="medicine_senior.php" class="card">
                <span class="icon">🏥</span>
                <h3>Medicine (Senior)</h3>
                <p>Generate and print Senior medical booklets.</p>
            </a>
            <a href="groceries_senior.php" class="card">
                <span class="icon">🛒</span>
                <h3>Groceries (Senior)</h3>
                <p>Generate and print Senior grocery booklets.</p>
            </a>
        </div>
    </main>
</body>

</html>