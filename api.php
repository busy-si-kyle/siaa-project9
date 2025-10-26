<?php
require_once 'auth.php';

header('Content-Type: application/json');

// Simple error handling
function json_error($message) {
    echo json_encode(['success' => false, 'message' => $message]);
    exit();
}

// Simple success handling
function json_success($message) {
    echo json_encode(['success' => true, 'message' => $message]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Invalid request method.');
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create_user':
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            if (empty($username) || empty($password)) {
                json_error('Username and password are required.');
            }
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $is_admin = isset($_POST['is_admin']) ? 1 : 0;
            $stmt = $db->prepare("INSERT INTO users (username, password, is_admin) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $is_admin]);
            json_success("User '" . htmlspecialchars($username) . "' created successfully.");
            break;

        case 'create_group':
            $group_name = $_POST['group_name'] ?? '';
            if (empty($group_name)) {
                json_error('Group name is required.');
            }
            $stmt = $db->prepare("INSERT INTO groups (group_name) VALUES (?)");
            $stmt->execute([$group_name]);
            json_success("Group '" . htmlspecialchars($group_name) . "' created successfully.");
            break;

        case 'create_app':
            $app_name = $_POST['app_name'] ?? '';
            $app_link = $_POST['app_link'] ?? '';
            if (empty($app_name) || empty($app_link)) {
                json_error('App name and link are required.');
            }
            $stmt = $db->prepare("INSERT INTO apps (app_name, app_link) VALUES (?, ?)");
            $stmt->execute([$app_name, $app_link]);
            json_success("App '" . htmlspecialchars($app_name) . "' created successfully.");
            break;

        case 'assign_user_groups':
            $user_id = $_POST['user_id'] ?? '';
            if (empty($user_id)) {
                json_error('User ID is required.');
            }
            $db->prepare("DELETE FROM user_groups WHERE user_id = ?")->execute([$user_id]);
            if (!empty($_POST['groups'])) {
                $stmt = $db->prepare("INSERT INTO user_groups (user_id, group_id) VALUES (?, ?)");
                foreach ($_POST['groups'] as $group_id) {
                    $stmt->execute([$user_id, $group_id]);
                }
            }
            json_success('User groups updated successfully.');
            break;

        case 'assign_app_groups':
            $app_id = $_POST['app_id'] ?? '';
            if (empty($app_id)) {
                json_error('App ID is required.');
            }
            $db->prepare("DELETE FROM group_apps WHERE app_id = ?")->execute([$app_id]);
            if (!empty($_POST['groups'])) {
                $stmt = $db->prepare("INSERT INTO group_apps (group_id, app_id) VALUES (?, ?)");
                foreach ($_POST['groups'] as $group_id) {
                    $stmt->execute([$group_id, $app_id]);
                }
            }
            json_success('App groups updated successfully.');
            break;

        case 'delete_app':
            if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
                json_error('You are not authorized to perform this action.');
            }
            $app_id = $_POST['app_id'] ?? '';
            if (empty($app_id)) {
                json_error('App ID is required.');
            }
            $db->prepare("DELETE FROM group_apps WHERE app_id = ?")->execute([$app_id]);
            $stmt = $db->prepare("DELETE FROM apps WHERE id = ?");
            $stmt->execute([$app_id]);
            if ($stmt->rowCount() > 0) {
                json_success('App deleted successfully.');
            } else {
                json_error('App not found or could not be deleted.');
            }
            break;

        default:
            json_error('Invalid action.');
            break;
    }
} catch (PDOException $e) {
    json_error('Database error: ' . $e->getMessage());
}
