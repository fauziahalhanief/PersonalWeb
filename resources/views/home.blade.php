<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fauziah's Personal Web</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }
        /* Warna muda untuk header, about me, interest, dan contact */
        header, #about, #likes, #contact {
            background-color: #ffffff; /* Warna lebih muda */
            color: #434531;
            transition: background-color 0.5s ease-in-out; /* Transisi lembut */
            border-bottom: 2px solid #f0f0eb; /* Menambahkan garis bawah halus */
        }

        /* Warna #f8f6f0 untuk hero, cv, dan life in pics */
        #hero, #cv, #life-in-pics {
            background-color: #f8f6f0;
            color: #434531;
            transition: background-color 0.5s ease-in-out; /* Transisi lembut */
            border-bottom: 2px solid #f0f0eb; /* Menambahkan garis bawah halus */
        }

        /* Style hero */
        #hero {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            background: #f8f6f0; /* Background untuk hero tetap sama */
            color: #434531;
            height: 100vh;
            overflow: hidden;
            font-family: bookman Old Style;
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

        .intro-text {
            position: relative;
            z-index: 2;
            max-width: 50%;
            text-align: center;
        }

        .intro-text h2 {
            font-family: bookman Old Style;
            font-size: 64px; 
            margin-bottom: 20px;
            color: #434531;
        }

        .intro-text p {
            font-family: bookman Old Style;
            font-size:40px; /* Membuat paragraf lebih besar */
            margin-bottom: 30px;
            color:#434531;
        }

        .intro-text button {
            font-family: bookman Old Style;
            padding: 15px 30px;
            font-size: 20px;
            background-color: #fff;
            color: #333;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .intro-text button:hover {
            background-color: #ddd;
        }

        .hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
            background-size: cover; /* Ensure the image covers the entire area */
            background-position: center; /* Center the image */
            background-repeat: no-repeat; /* Prevent image repeat */
            transition: background-image 1s ease-in-out; /* Smooth transition for background image */
            opacity: 0.7; /* Adjust opacity as needed */
        }


        .hero-image img {
            display:none;
        }

        .hide {
            opacity: 0;
        }

        .show {
            opacity: 1;
        }

        section {
            padding: 50px 20px;
            text-align: center;
            background-color: #f8f6f0;
            transition: background-color 0.5s ease, opacity 0.5s ease; /* Tambahkan transisi background dan opacity */
            opacity: 0.9; /* Atur opacity awal */
        }

        section.visible {
            opacity: 1; /* Section terlihat penuh saat aktif */
        }

        /* Mengatur gaya default untuk link di dalam h2 */
        #about h2 a, #cv h2 a, #likes h2 a, #life-in-pics h2 a, #contact h2 a {
            text-decoration: none; /* Menghilangkan underline */
            color: #434531; /* Warna tetap sama */
            font-family: bookman Old Style;
            transition: color 0.3s ease;
            font-size: 36px;
        }

        /* Gaya saat link di-hover */
        #about h2 a:hover, #cv h2 a:hover, #likes h2 a:hover, #life-in-pics h2 a:hover, #contact h2 a:hover {
            color: #8c8b7d; /* Warna berubah saat di-hover */
            text-decoration: none; /* Tetap tidak ada underline */
        }


        #about p, #cv p, #likes p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            font-family : bookman old style;
            color : #434531;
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

        /* Style for "My Life in Pics" section */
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

    <section id="hero">
        <div class="hero-image">
            <img src="images/layout2.jpg" class="show" alt="Layout 1">
            <img src="images/layout1.jpg" class="hide" alt="Layout 2">
        </div>
        <div class="intro-text">
            <h2>Hello, I'm Fauziah</h2>
            <p>Web Developer & Designer</p>
            <button onclick="scrollToSection()">Explore My Profile</button>
        </div>
    </section>

    <section id="about">
        <h2><a href="/about">About Me</a></h2>
        <p>The author is the third child of four siblings, born under the sign of Aries on April 7, 2004. As an INFJ personality type, she often finds herself feeling drained and uncomfortable in crowded or overly social settings. This page delves into her personal journey, offering a glimpse into her world, her thoughts, and the experiences that have shaped her. With a passion for self-discovery and a reflective nature, she navigates life with quiet determination, embracing both her strengths and vulnerabilities as she pursues her unique path.</p>
    </section>

    <section id="cv">
        <h2><a href="/cv">Curriculum Vitae</a></h2>
        <p>Here is a brief overview of my academic journey, skills, and professional experience. Beyond studying data science, I have actively participated in various organizations and projects that have shaped my skills in data analysis, web development, and machine learning. My involvement in these organizations has not only enhanced my technical expertise but also developed my leadership, teamwork, and problem-solving skills, allowing me to grow both personally and professionally.</p>
    </section>

    <section id="likes">
        <h2><a href="/likes-dislikes">Interest</a></h2>
        <p>I love exploring new technologies, analyzing data, and designing clean user interfaces. Beyond my passion for data and active involvement in organizations, I enjoy a variety of other interests, including reading books, watching thriller and crime films or series, and photography. I'm a cat lover, a coffee enthusiast, and have a deep appreciation for flowers. However, I dislike inefficient processes and poorly structured data that make analysis more challenging. These diverse interests keep me inspired and fuel my creativity in both my professional and personal life.</p>
    </section>

    <section id="life-in-pics">
        <h2><a href="/pics">My Life in Pictures</a></h2>
        <div class="gallery">
            <img src="images/pics1.jpg" alt="Life Pic 1">
            <img src="images/pics2.jpg" alt="Life Pic 2">
            <img src="images/pics3.jpg" alt="Life Pic 3">
            <img src="images/pics10.jpg" alt="Life Pic 4">
        </div>
    </section>

    <footer>
        <p>&copy; 2026 Fauziah. All rights reserved.</p>
        <div class="social-links">
            <a href="https://www.linkedin.com/in/fauziahalhanief74/">LinkedIn</a>
            <a href="https://www.instagram.com/fauziahalhanief/">Instagram</a>
        </div>
    </footer>

    <script>
            // JavaScript function to scroll to the "About Me" section
    function scrollToSection() {
        const aboutSection = document.getElementById('about');
        aboutSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // JavaScript code for background image transitions
    let currentIndex = 0;
    const imagePaths = ['images/layout2.jpg', 'images/layout1.jpg']; // Ensure these paths are correct

    function showNextImage() {
        const heroImage = document.querySelector('.hero-image');
        heroImage.style.backgroundImage = `url(${imagePaths[currentIndex]})`; // Set background image
        currentIndex = (currentIndex + 1) % imagePaths.length; // Change image
    }

    // Change image every 3 seconds
    setInterval(showNextImage, 3000);

    // Intersection Observer for section transitions
    const sections = document.querySelectorAll('section');

    const observerOptions = {
        threshold: 0.1
    };

    const sectionObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible'); // Add class visible when section is in view
            } else {
                entry.target.classList.remove('visible');
            }
        });
    }, observerOptions);

    sections.forEach(section => {
        sectionObserver.observe(section);
    });

    </script>
</body>
</html>
