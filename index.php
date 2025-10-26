<?php
require_once 'auth.php';

// Fetch the apps this user has access to.
$stmt = $db->prepare("
    SELECT DISTINCT a.app_name, a.app_link
    FROM apps a
    JOIN group_apps ga ON a.id = ga.app_id
    JOIN user_groups ug ON ga.group_id = ug.group_id
    WHERE ug.user_id = ?
    ORDER BY a.app_name
");
$stmt->execute([$_SESSION['user_id']]);
$accessible_apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4F46E5;
            --background-color: #F3F4F6;
            --card-background: #FFFFFF;
            --text-color: #1F2937;
            --subtle-text-color: #6B7280;
            --border-color: #E5E7EB;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            margin: 0;
            color: var(--text-color);
        }
        .header {
            background-color: var(--card-background);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header .logo {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-color);
        }
        .header .user-info {
            display: flex;
            align-items: center;
        }
        .header .user-info span {
            margin-right: 1rem;
        }
        .header .logout-link {
            color: var(--subtle-text-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .header .logout-link:hover {
            color: var(--primary-color);
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        h1 {
            font-size: 1.875rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }
        .app-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .app-card {
            background-color: var(--card-background);
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 1.5rem;
            text-decoration: none;
            color: var(--text-color);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .app-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .app-card h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--primary-color);
        }
        .no-apps {
            background-color: var(--card-background);
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            color: var(--subtle-text-color);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">SIAA</div>
        <div class="user-info">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</span>
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <div class="container">
        <h1>Your Dashboard</h1>
        
        <h2>Accessible Applications</h2>
        <?php if (count($accessible_apps) > 0): ?>
            <div class="app-grid">
                <?php foreach ($accessible_apps as $app): ?>
                    <a href="<?= htmlspecialchars($app['app_link']) ?>" class="app-card">
                        <h3><?= htmlspecialchars($app['app_name']) ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-apps">
                <p>You have not been assigned to any applications yet.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
