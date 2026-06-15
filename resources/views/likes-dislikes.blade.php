<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interest - Fauziah's Personal Web</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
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

        section {
            font-family : Bookman Old Style;
            padding: 50px 20px;
            text-align: center;
            background-color:#434531;
        }

        h2 {
            font-size: 36px;
            margin-bottom: 30px;
            color: #f8f6f0;
        }

        p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .gallery img {
            width: 200px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .gallery img:hover {
            transform: scale(1.05);
        }

        footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .social-links a {
            margin: 0 10px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .social-links a:hover {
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

    <section id="pics" class="container">
        <h2>These are what I am interested in</h2>
        <div class="gallery">
            <img src="images/like1.jpg" alt="Life Pic 1">
            <img src="images/like2.jpg" alt="Life Pic 2">
            <img src="images/like3.jpg" alt="Life Pic 3">
            <img src="images/like4.jpg" alt="Life Pic 4">
            <img src="images/like5.jpg" alt="Life Pic 1">
            <img src="images/like6.jpg" alt="Life Pic 2">
            <img src="images/like7.jpg" alt="Life Pic 3">
            <img src="images/like8.jpg" alt="Life Pic 4">
        </div>

    </section>

    <footer>
        <p>&copy; 2026 Fauziah. All rights reserved.</p>
        <div class="social-links">
            <a href="https://www.linkedin.com/in/fauziahalhanief74/">LinkedIn</a>
            <a href="https://www.instagram.com/fauziahalhanief/">Instagram</a>
        </div>
    </footer>

</body>
</html>
