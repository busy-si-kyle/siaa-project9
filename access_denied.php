<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - SIAA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4F46E5;
            --background-color: #F3F4F6;
            --card-background: #FFFFFF;
            --text-color: #1F2937;
            --label-color: #4B5563;
            --error-color: #EF4444;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text-color);
        }
        .access-denied-container {
            text-align: center;
            background-color: var(--card-background);
            padding: 3rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            max-width: 500px;
        }
        .icon {
            color: var(--error-color);
            width: 50px;
            height: 50px;
            margin-bottom: 1.5rem;
        }
        h1 {
            font-size: 1.875rem;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 0.5rem;
        }
        p {
            color: var(--label-color);
            margin-bottom: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 0.875rem 1.75rem;
            border: none;
            background-color: var(--primary-color);
            color: white;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 0.375rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #4338CA;
        }
    </style>
</head>
<body>
    <div class="access-denied-container">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
        </svg>
        <h1>Access Denied</h1>
        <p>You do not have the necessary permissions to view this page.</p>
        <?php 
        if (isset($_SESSION['user_id'])) {
            $dashboard_link = $_SESSION['is_admin'] ? 'admin.php' : 'index.php';
            echo '<a href="' . $dashboard_link . '" class="btn">Return to Dashboard</a>';
        } else {
            echo '<a href="login.php" class="btn">Return to Login</a>';
        }
        ?>
    </div>
</body>
</html>
