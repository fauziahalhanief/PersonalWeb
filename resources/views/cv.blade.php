<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fauziah Hamidah Al Hanief - CV</title>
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

        .cv-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .cv-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .cv-header h2 {
            font-size: 36px;
            color: #434531;
        }

        .cv-header p {
            font-size: 18px;
            color: #666;
        }

        .cv-section {
            margin-bottom: 30px;
        }

        .cv-section h3 {
            font-size: 28px;
            color: #434531;
            border-bottom: 2px solid #434531;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .cv-section ul {
            list-style: none;
            padding: 0;
        }

        .cv-section ul li {
            margin-bottom: 10px;
        }

        .cv-section ul li strong {
            color: #434531;
        }

        .cv-skills ul {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .cv-skills ul li {
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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

<div class="cv-container">
    <div class="cv-header">
        <h2>Curriculum Vitae</h2>
        <p>
            Data Science enthusiast specializing in integrated system development and data analysis.
            Experienced in developing various technical projects, ranging from deepfake detection
            using Random Forest to Supply Chain Management integration via RESTful APIs.
            Former Head of the Supervisory Bureau at Himatesda with strong leadership,
            time management, and technical development skills.
        </p>
    </div>

    <div class="cv-section">
        <h3>Skills & Tools</h3>
        <div class="cv-skills">
            <ul>
                <li><strong>Data Analytics:</strong> RStudio, RShiny, Python (Flask), SPSS, EViews, SQL (MySQL), Microsoft Excel</li>
                <li><strong>Web Development:</strong> Laravel, Streamlit, Odoo, RESTful API, Flask</li>
                <li><strong>Soft Skills:</strong> Integrity, Diligence, High Learning Motivation, Interpersonal Respect, Time Management</li>
                <li><strong>Languages:</strong> Indonesian, English</li>
            </ul>
        </div>
    </div>

    <div class="cv-section">
        <h3>Education</h3>
        <ul>
            <li>
                <strong>Natural Science</strong> | MAN Insan Cendekia Siak, Riau (2019 - 2022)
            </li>
            <li>
                <strong>Data Science Technology</strong> | Universitas Airlangga, Surabaya (2022 - Present)
                <br>GPA: 3.46
            </li>
        </ul>
    </div>

    <div class="cv-section">
        <h3>Work Experience</h3>
        <ul>
            <li>
                <strong>Data Scientist Intern</strong> | CESGS Universitas Airlangga (Jan 2025 - Feb 2025)
                <ul>
                    <li>Visualized ESG (Environmental, Social, and Governance) data.</li>
                    <li>Performed web scraping from multiple data sources.</li>
                    <li>Completed HR Analytics Dashboard training using Tableau.</li>
                    <li>Developed a web-based attendance management system.</li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="cv-section">
        <h3>Awards</h3>
        <ul>
            <li>1st Place in Mathematics – National Science Competition 2021 (Siak Regency)</li>
            <li>3rd Place in Integrated Mathematics – Madrasah Science Competition 2021 (Siak Regency)</li>
            <li>6th Place in Integrated Mathematics – Madrasah Science Competition 2021 (Riau Province)</li>
        </ul>
    </div>

    <div class="cv-section">
        <h3>Projects</h3>
        <ul>
            <li><strong>Social Media Usage Analysis using RShiny</strong> (2023)</li>
            <li><strong>Personal Portfolio Website using Laravel</strong> (2024)</li>
            <li><strong>Museum-an Information System with Data Warehouse Integration</strong> (2024)</li>
            <li><strong>Deepfake Audio Detection using Random Forest</strong> (2024)</li>
            <li><strong>Indonesian-Javanese Machine Translation using XLMR, NLLB & Google Translate</strong> (2024)</li>
            <li><strong>NASA Turbofan Survival Analysis using Cox Proportional Hazard Model</strong> (2024)</li>
            <li><strong>CESGS Attendance Management Web Application</strong> (2025)</li>
            <li><strong>Retail Supply Chain Management using RESTful API</strong> (2025)</li>
            <li><strong>Housing Construction Company Web using Odoo HRM Module</strong> (2025)</li>
        </ul>
    </div>

    <div class="cv-section">
        <h3>Organizational Experience</h3>
        <ul>
            <li><strong>Staff of Social and Community Service Department</strong> | Himatesda (2023)</li>
            <li><strong>Head of Supervisory Bureau</strong> | Himatesda (2024)</li>
        </ul>
    </div>

    <div class="cv-section">
        <h3>Committee Experience</h3>
        <ul>
            <li><strong>Event Coordinator</strong> | HIMATESDA Takjil Distribution (2023)</li>
            <li><strong>Event Leader</strong> | TSD Mengajar Batch 1 (2023)</li>
            <li><strong>Co-Event Leader</strong> | TSD Mengajar Batch 2 (2023)</li>
        </ul>
    </div>
</div>

<footer>
    <p>&copy; 2026 Fauziah. All rights reserved.</p>
    <div class="social-links">
        <a href="https://www.linkedin.com/in/fauziahalhanief74/">LinkedIn</a>
        <a href="https://www.instagram.com/fauziahalhanief/">Instagram</a>
    </div>
</footer>

</body>
</html>
