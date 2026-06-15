<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fauziah Hamidah Al Hanief - CV')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
            background-color: #434531;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f8f6f0;
            color: #434531;
        }

        header h1 {
            font-size: 24px;
            color: #434531;
        }

        nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            text-decoration: none;
            color: #434531;
            font-weight: bold;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: #8c8b7d;
        }

        .content-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        footer a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }

        footer a:hover {
            color: #3b9efd;
        }
    </style>
</head>
<body>

<header>
    <h1>Fauziah's Personal Web</h1>
    <nav>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/about">About Me</a></li>
            <li><a href="/cv">Curriculum Vitae</a></li>
            <li><a href="/likes-dislikes">Interest</a></li>
            <li><a href="/pics">My Life in Pictures</a></li>
            <li><a href="/contact">Contact</a></li>
        </ul>
    </nav>
</header>

<div class="content-container">
    @yield('content')
</div>

<footer>
    <p>&copy; 2024 Fauziah. All rights reserved.</p>
    <div class="social-links">
        <a href="https://www.linkedin.com/in/fauziahalhanief/">LinkedIn</a>
        <a href="https://www.instagram.com/fauziahalhanief/">Instagram</a>
    </div>
</footer>

</body>
</html>
