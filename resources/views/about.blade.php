<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me - Fauziah's Personal Web</title>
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

        #about {
            background-color: #434531;
            padding: 50px 20px;
            text-align: center;
        }

        .about-container {
            font-family: Bookman Old Style;
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .profile-image {
            flex: 1;
            margin-right: 20px;
        }
        .profile-image img {
            width: 250px;  /* Increased width */
            height: 250px; /* Increased height */
            object-fit: cover;
            border-radius: 50%; /* Keep the circular frame */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .profile-info {
            flex: 2;
            text-align: left;
            margin-left: 20px;
        }

        .profile-info h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #434531;
        }

        .profile-details p {
            font-size: 18px;
            margin: 20px 0;
            color: #333;
            text-align: left;
            padding-left: 10px; 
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

    <section id="about">
        <div class="about-container">
            <!-- Circular Profile Image -->
            <div class="profile-image">
                <img src="images/profile.jpg" alt="Profile Picture">
            </div>

            <!-- Profile Info with Left Alignment -->
            <div class="profile-info">
                <h2>About Me</h2>
                <div class="profile-details">
                    <p><strong>Name:</strong> Fauziah Hamidah Al Hanief</p>
                    <p><strong>Nickname:</strong> Fauziah or Papau</p>
                    <p><strong>Birthplace & Date:</strong> Jakarta, 7 April 2004</p>
                    <p><strong>Personality Type:</strong> INFJ</p>
                </div>
            </div>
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
