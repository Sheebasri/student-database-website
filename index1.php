<!DOCTYPE html>
<html>
<head>
    <title>Student Database Management System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background-color: #34495e;
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
            font-size: 16px;
        }

        nav a:hover {
            color: #f1c40f;
        }

        .hero {
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 40px;
            color: #2c3e50;
        }

        .hero p {
            font-size: 18px;
            color: #555;
        }

        .btn {
            display: inline-block;
            margin: 20px;
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>

<header>
    <h2>Student Database Management System</h2>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="add.php">Add Student</a>
    <a href="view.php">View Students</a>
</nav>

<div class="hero">
    <h1>Welcome to Student DBMS</h1>
    <p>Manage student records easily and efficiently.</p>

    <a href="add.php" class="btn">Add Student</a>
    <a href="view.php" class="btn">View Students</a>
</div>

<footer>
    © 2026 Student DBMS | Developed by You
</footer>

</body>
</html>