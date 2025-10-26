<?php
// auth.php - Core Security Library

// --- 1. SESSION MANAGEMENT ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- 2. DATABASE INITIALIZATION & CONNECTION ---
// **FIX:** Changed the database file name as requested.
$db_file = __DIR__ . '/users.db';
$db_new = !file_exists($db_file);

try {
    // Connect to the SQLite database.
    $db = new PDO('sqlite:' . $db_file);
    // Set PDO to throw exceptions on error, which is a good practice.
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If connection fails, stop everything and show an error.
    die("Database connection failed: " . $e->getMessage());
}

// If the database was just created, set up the necessary tables and default data.
if ($db_new) {
    try {
        // SQL for creating tables as per the PRD.
        $db->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                is_admin INTEGER DEFAULT 0
            );

            CREATE TABLE groups (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                group_name TEXT UNIQUE NOT NULL
            );

            CREATE TABLE apps (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                app_name TEXT NOT NULL,
                app_link TEXT NOT NULL
            );

            CREATE TABLE user_groups (
                user_id INTEGER,
                group_id INTEGER,
                FOREIGN KEY (user_id) REFERENCES users(id),
                FOREIGN KEY (group_id) REFERENCES groups(id)
            );

            CREATE TABLE group_apps (
                group_id INTEGER,
                app_id INTEGER,
                FOREIGN KEY (group_id) REFERENCES groups(id),
                FOREIGN KEY (app_id) REFERENCES apps(id)
            );
        ");

        // --- Create Default Admin User and Group ---
        $admin_user = 'admin';
        $admin_pass = password_hash('password', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (username, password, is_admin) VALUES (?, ?, 1)");
        $stmt->execute([$admin_user, $admin_pass]);
        $admin_user_id = $db->lastInsertId();

        $stmt = $db->prepare("INSERT INTO groups (group_name) VALUES ('admin')");
        $stmt->execute();
        $admin_group_id = $db->lastInsertId();

        // Assign the new admin user to the new admin group.
        $stmt = $db->prepare("INSERT INTO user_groups (user_id, group_id) VALUES (?, ?)");
        $stmt->execute([$admin_user_id, $admin_group_id]);

    } catch (PDOException $e) {
        die("Database setup failed: " . $e->getMessage());
    }
}


// --- 3. AUTHENTICATION & AUTHORIZATION LOGIC ---
// (The rest of the file remains unchanged)

$current_page = basename($_SERVER['PHP_SELF']);
$public_pages = ['login.php'];

if (!in_array($current_page, $public_pages) && !isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit();
}

if (isset($_SESSION['user_id'])) {
    if ($current_page === 'admin.php' && $_SESSION['is_admin'] != 1) {
        header('Location: /access_denied.php');
        exit();
    }

    if (strpos($_SERVER['REQUEST_URI'], '/app/') !== false) {
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM apps a
            JOIN group_apps ga ON a.id = ga.app_id
            JOIN user_groups ug ON ga.group_id = ug.group_id
            WHERE ug.user_id = ? AND a.app_link = ?
        ");
        $app_link = 'app/' . $current_page;
        $stmt->execute([$_SESSION['user_id'], $app_link]);
        $has_access = $stmt->fetchColumn();

        if ($has_access == 0) {
            header('Location: /access_denied.php');
            exit();
        }
    }
}