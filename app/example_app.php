<?php
// This line is all you need to protect this application.
// It will handle session checks and authorization.
require_once '../auth.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Example App</title>
    <style>
        body { font-family: sans-serif; margin: 2em; }
        .content { border: 1px solid #007bff; padding: 1em; background-color: #e7f3ff; }
        a { color: #007bff; }
    </style>
</head>
<body>
    <h1>Welcome to the Example Application!</h1>
    <div class="content">
        <p>If you can see this page, it means you have been granted access through your user group.</p>
    </div>
</body>
</html>