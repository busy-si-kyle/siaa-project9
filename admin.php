<?php
require_once 'auth.php';

$users = $db->query("SELECT * FROM users ORDER BY username")->fetchAll(PDO::FETCH_ASSOC);
$groups = $db->query("SELECT * FROM groups ORDER BY group_name")->fetchAll(PDO::FETCH_ASSOC);
$apps = $db->query("SELECT * FROM apps ORDER BY app_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SIAA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4F46E5;
            --background-color: #F3F4F6;
            --card-background: #FFFFFF;
            --text-color: #1F2937;
            --label-color: #4B5563;
            --border-color: #D1D5DB;
            --toast-success-bg: #D1FAE5;
            --toast-success-text: #065F46;
            --toast-success-border: #A7F3D0;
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
            color: var(--label-color);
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
            margin-bottom: 1rem;
        }
        .card {
            background-color: var(--card-background);
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 2rem;
        }
        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        .card-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
        }
        .card-body {
            padding: 1.5rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-row:last-child {
            margin-bottom: 0;
        }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--label-color);
            margin-bottom: 0.5rem;
        }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        .form-group .checkbox-label {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
        }
        .form-group .checkbox-label input {
            margin-right: 0.5rem;
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            background-color: var(--primary-color);
            color: white;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #4338CA;
        }
        .btn.btn-danger {
            background-color: #DC2626;
        }
        .btn.btn-danger:hover {
            background-color: #B91C1C;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }
        th, td {
            padding: 1rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            background-color: #F9FAFB;
            font-weight: 500;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--label-color);
        }
        td .btn { padding: 0.5rem 1rem; }
        #toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }
        .toast {
            background-color: var(--toast-success-bg);
            color: var(--toast-success-text);
            border: 1px solid var(--toast-success-border);
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            border-radius: 0.375rem;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.3s, transform 0.3s;
        }
        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">SIAA - Admin</div>
        <div class="user-info">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</span>
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <div class="container">
        <h1>Admin Dashboard</h1>

        <div class="card">
            <div class="card-header"><h3>Create New Entities</h3></div>
            <div class="card-body">
                <div class="form-row">
                    <form id="createUserForm" class="form-group">
                        <h4>New User</h4>
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                        <label for="password" style="margin-top:1rem;">Password</label>
                        <input type="password" id="password" name="password" required>
                        <label class="checkbox-label" style="margin-top:1rem;">
                            <input type="checkbox" name="is_admin" value="1"> Is Admin?
                        </label>
                        <button type="submit" class="btn" style="margin-top:1rem;">Create User</button>
                    </form>
                </div>
                <div class="form-row">
                    <form id="createGroupForm" class="form-group">
                        <h4>New Group</h4>
                        <label for="group_name">Group Name</label>
                        <input type="text" id="group_name" name="group_name" required>
                        <button type="submit" class="btn" style="margin-top:1rem;">Create Group</button>
                    </form>
                </div>
                <div class="form-row">
                    <form id="createAppForm" class="form-group">
                        <h4>New App</h4>
                        <label for="app_name">App Name</label>
                        <input type="text" id="app_name" name="app_name" required>
                        <label for="app_link" style="margin-top:1rem;">App Link</label>
                        <input type="text" id="app_link" name="app_link" placeholder="e.g., app/stats.php" required>
                        <button type="submit" class="btn" style="margin-top:1rem;">Create App</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Assign Users to Groups</h3></div>
            <div class="card-body">
                <table>
                    <thead><tr><th>User</th><th>Groups</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <form class="assignUserGroupsForm">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <td>
                                    <?php 
                                    $user_groups_stmt = $db->prepare("SELECT group_id FROM user_groups WHERE user_id = ?");
                                    $user_groups_stmt->execute([$user['id']]);
                                    $assigned_groups = $user_groups_stmt->fetchAll(PDO::FETCH_COLUMN);
                                    foreach ($groups as $group): ?>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="groups[]" value="<?= $group['id'] ?>" <?= in_array($group['id'], $assigned_groups) ? 'checked' : '' ?>>
                                            <?= htmlspecialchars($group['group_name'])
                                        ?></label>
                                    <?php endforeach; ?>
                                </td>
                                <td><button type="submit" class="btn">Save</button></td>
                            </form>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Assign Apps to Groups</h3></div>
            <div class="card-body">
                <table>
                    <thead><tr><th>App</th><th>Link</th><th>Assigned to Groups</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($apps as $app): ?>
                        <tr id="app-row-<?= $app['id'] ?>">
                            <td><?= htmlspecialchars($app['app_name']) ?></td>
                            <td><a href="<?= htmlspecialchars($app['app_link']) ?>" target="_blank"><?= htmlspecialchars($app['app_link']) ?></a></td>
                            <form class="assignAppGroupsForm">
                                <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                <td>
                                    <?php 
                                    $app_groups_stmt = $db->prepare("SELECT group_id FROM group_apps WHERE app_id = ?");
                                    $app_groups_stmt->execute([$app['id']]);
                                    $assigned_groups = $app_groups_stmt->fetchAll(PDO::FETCH_COLUMN);
                                    foreach ($groups as $group): ?>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="groups[]" value="<?= $group['id'] ?>" <?= in_array($group['id'], $assigned_groups) ? 'checked' : '' ?>>
                                            <?= htmlspecialchars($group['group_name'])
                                        ?></label>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <button type="submit" class="btn">Save</button>
                                    <button type="button" class="btn btn-danger delete-app-btn" data-app-id="<?= $app['id'] ?>">Delete</button>
                                </td>
                            </form>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div id="toast-container"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const showToast = (message, isSuccess = true) => {
            const toastContainer = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${isSuccess ? 'toast-success' : 'toast-error'}`;
            toast.textContent = message;
            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        };

        const handleFormSubmit = async (form, action) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(form);
                formData.append('action', action);

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (result.success) {
                        showToast(result.message);
                        // Here you would typically update the UI, for now we just show a message
                        // For example, you could reload the page to see the changes:
                        // location.reload();
                    } else {
                        showToast(result.message, false);
                    }
                } catch (error) {
                    showToast('An unexpected error occurred.', false);
                }
            });
        };

        handleFormSubmit(document.getElementById('createUserForm'), 'create_user');
        handleFormSubmit(document.getElementById('createGroupForm'), 'create_group');
        handleFormSubmit(document.getElementById('createAppForm'), 'create_app');

        document.querySelectorAll('.assignUserGroupsForm').forEach(form => {
            handleFormSubmit(form, 'assign_user_groups');
        });

        document.querySelectorAll('.assignAppGroupsForm').forEach(form => {
            handleFormSubmit(form, 'assign_app_groups');
        });

        document.querySelectorAll('.delete-app-btn').forEach(button => {
            button.addEventListener('click', async (e) => {
                if (!confirm('Are you sure you want to delete this app?')) {
                    return;
                }

                const appId = e.target.dataset.appId;
                const formData = new FormData();
                formData.append('action', 'delete_app');
                formData.append('app_id', appId);

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (result.success) {
                        showToast(result.message);
                        document.getElementById(`app-row-${appId}`).remove();
                    } else {
                        showToast(result.message, false);
                    }
                } catch (error) {
                    showToast('An unexpected error occurred.', false);
                }
            });
        });
    });
    </script>
</body>
</html>
