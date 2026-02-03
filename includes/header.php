<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        
        .page-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        
        .main-content {
            flex: 1;
        }

        
        .header {
            background: #2c3e50;
            color: white;
            padding: 15px 0;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 5px 10px;
        }

        .nav a:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
        }

        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .alert {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin: 20px 0;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
</head>

<body>
<div class="page-wrapper">

    <!-- HEADER -->
    <div class="header">
        <div class="container">
            <div class="logo">Student Management</div>
            <nav class="nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="students.php">Students</a>
                        <a href="manage_grades.php">Manage Grades</a>
                        <a href="add.php">Add Student</a>
                        <a href="search.php">Search</a>
                    <?php else: ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="profile.php">My Profile</a>
                        <a href="view_grades.php">My Grades</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn" style="background: #e74c3c; color: white;">
    Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)
</a>

                <?php else: ?>
                    <a href="../login.php">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>

    
    <main class="main-content">
        <div class="container">

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert error">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
