<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Gallery - Fauziah's Personal Web</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
            background-color: #f8f6f0;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f8f6f0;
            color: #434531;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
            font-family: Bookman Old Style;
            font-size: 36px;
            margin-bottom: 30px;
            color: #f8f6f0;
        }

        p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            color: #333;
        }

        /* Gallery styles */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            justify-content: center;
        }

        .gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .gallery img:hover {
            transform: scale(1.1); /* Zoom effect */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* Increased shadow on hover */
        }

        /* Lightbox overlay effect */
        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .lightbox img {
            max-width: 90%;
            max-height: 80%;
            border-radius: 10px;
        }

        .lightbox:target {
            display: flex;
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
        <h2>My Life in Pictures!</h2>
        <div class="gallery">
            <a href="#img1"><img src="images/pics1.jpg" alt="Like 1"></a>
            <a href="#img2"><img src="images/pics2.jpg" alt="Like 2"></a>
            <a href="#img3"><img src="images/pics3.jpg" alt="Like 3"></a>
            <a href="#img4"><img src="images/pics4.jpg" alt="Like 4"></a>
            <a href="#img5"><img src="images/pics5.jpg" alt="Like 5"></a>
            <a href="#img6"><img src="images/pics6.jpg" alt="Like 6"></a>
            <a href="#img7"><img src="images/pics7.jpg" alt="Like 7"></a>
            <a href="#img8"><img src="images/pics8.jpg" alt="Like 8"></a>
            <a href="#img7"><img src="images/pics9.jpg" alt="Like 7"></a>
            <a href="#img8"><img src="images/pics10.jpg" alt="Like 8"></a>
        </div>

        <!-- Lightbox effects -->
        <div id="img1" class="lightbox">
            <a href="#pics"><img src="images/pics1.jpg" alt="Like 1"></a>
        </div>
        <div id="img2" class="lightbox">
            <a href="#pics"><img src="images/pics2.jpg" alt="Like 2"></a>
        </div>
        <div id="img3" class="lightbox">
            <a href="#pics"><img src="images/pics3.jpg" alt="Like 3"></a>
        </div>
        <div id="img4" class="lightbox">
            <a href="#pics"><img src="images/pics4.jpg" alt="Like 4"></a>
        </div>
        <div id="img5" class="lightbox">
            <a href="#pics"><img src="images/pics5.jpg" alt="Like 5"></a>
        </div>
        <div id="img6" class="lightbox">
            <a href="#pics"><img src="images/pics6.jpg" alt="Like 6"></a>
        </div>
        <div id="img7" class="lightbox">
            <a href="#pics"><img src="images/pics7.jpg" alt="Like 7"></a>
        </div>
        <div id="img8" class="lightbox">
            <a href="#pics"><img src="images/pics8.jpg" alt="Like 8"></a>
        </div>
        <div id="img8" class="lightbox">
            <a href="#pics"><img src="images/pics9.jpg" alt="Like 8"></a>
        </div>
        <div id="img8" class="lightbox">
            <a href="#pics"><img src="images/pics10.jpg" alt="Like 8"></a>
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
