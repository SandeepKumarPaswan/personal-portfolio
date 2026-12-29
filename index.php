
<?php

session_start();

// Success and error messages
$successMessage = $_SESSION['success_message'] ?? '';
$errorMessage = $_SESSION['error_message'] ?? '';

// Validation errors
$formErrors = $_SESSION['form_errors'] ?? [];

// Previously entered values
$oldInput = $_SESSION['old_input'] ?? [];

// Clear flash messages
unset(
    $_SESSION['success_message'],
    $_SESSION['error_message'],
    $_SESSION['form_errors'],
    $_SESSION['old_input']
);

// Database connection
require_once __DIR__ . "/config/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <title><?php echo $page_title; ?></title> -->
     <title>My Portfolio | PHP Web Developer</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-circle"></div>
    <p>Loading Portfolio...</p>
</div>


    <!-- Navbar -->
    <header class="header">

        <nav class="navbar container">

            <a href="index.php" class="logo">
                Sandeep<span>.</span>
            </a>

            <ul class="nav-links" id="navLinks">

                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <div class="nav-actions">

                <button id="themeToggle" class="theme-toggle"
                aria-label="Toggle theme">
                    <i class="fa-solid fa-sun"></i>
                </button>

                <a href="#contact" class="nav-btn">
                    Let's Talk
                </a>

                <button class="menu-toggle" id="menuToggle"
                aria-label="Open navigation menu"
                aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>

            </div>

        </nav>

    </header>


    <!-- Hero Section -->
    <section class="hero" id="home">

        <div class="container hero-container">

            <div class="hero-content">

                <span class="hero-label">
                    <span class="status-dot"></span>
                    AVAILABLE FOR NEW OPPORTUNITIES
                </span>

                <h1>
                    Hi, I'm <span>Sandeep Kumar</span>
                    <br>
                    PHP Web Developer.
                </h1>

                <h2>
                    I build <span id="typingText">modern websites</span>
                </h2>

                <p>
                    I am a passionate PHP Web Developer who loves
                    creating modern, responsive and user-friendly
                    websites with clean and efficient code.
                </p>

                <div class="hero-buttons">

                    <a href="#projects" class="btn btn-primary">
                        Explore My Work
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="assets/files/resume.pdf"
                    class="btn btn-outline" download>
                        Download CV
                        <i class="fa-solid fa-download"></i>
                    </a>

                </div>

                <div class="social-links">

                    <a href="https://github.com/SandeepKumarPaswan"
                    target="_blank" rel="noopener noreferrer"
                    aria-label="GitHub">
                        <i class="fa-brands fa-github"></i>
                    </a>

                    <a href="https://www.linkedin.com/in/sandeep-kumar-paswan/"
                    target="_blank" rel="noopener noreferrer"
                    aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>

                    <a href="mailto:sandeeprvckanke@gmail.com"
                    aria-label="Email">
                        <i class="fa-solid fa-envelope"></i>
                    </a>

                </div>

            </div>


            <div class="hero-image">

                <div class="image-glow"></div>

                <div class="profile-card">

                    <div class="profile-placeholder">
                        <img src="assets/images/profile.png" alt="Sandeep Kumar">
                    </div>

                    <div class="profile-caption">
                        <span>DEVELOPER</span>
                        <h3>Sandeep Kumar</h3>
                        <p>Turning ideas into reality.</p>
                    </div>

                </div>

                <div class="floating-card card-one">
                    <i class="fa-brands fa-php"></i>
                    PHP
                </div>

                <div class="floating-card card-two">
                    <i class="fa-solid fa-code"></i>
                    Clean Code
                </div>

            </div>

        </div>

        <div class="hero-bottom">
            <span>SCROLL TO EXPLORE</span>
            <i class="fa-solid fa-arrow-down"></i>
        </div>

    </section>


<!-- ABOUT SECTION -->
<section class="about section" id="about">

    <div class="container">

        <div class="section-heading">
            <span class="section-subtitle">GET TO KNOW ME</span>
            <h2>About <span>Me</span></h2>
            <p>A little introduction about my journey and passion.</p>
        </div>

        <div class="about-container">

            <div class="about-image">

                <div class="about-image-box">
                    <div class="about-icon">
                        <i class="fa-solid fa-code"></i>
                    </div>

                    <span class="about-tag">PHP WEB DEVELOPER</span>
                </div>

                <div class="experience-badge">
                    <h3>02+</h3>
                    <p>Year of<br>Experience</p>
                </div>

            </div>

            <div class="about-content">

                <span class="about-small-title">
                    WHO I AM
                </span>

                <h3>
                    Building Digital Experiences
                    With <span>Passion & Code.</span>
                </h3>

                <p>
                    Hello! I'm Sandeep Kumar, a passionate PHP
                    Web Developer focused on building modern,
                    responsive and user-friendly web applications.
                </p>

                <p>
                    I enjoy working with frontend and backend
                    technologies, developing dynamic websites,
                    integrating databases and solving real-world
                    development problems.
                </p>

                <p>
                    My goal is to continuously improve my skills
                    and create meaningful digital experiences
                    through clean and efficient code.
                </p>

                <div class="about-details">

                    <div>
                        <span>Name:</span>
                        <strong>Sandeep Kumar</strong>
                    </div>

                    <div>
                        <span>Profession:</span>
                        <strong>PHP Web Developer</strong>
                    </div>

                    <div>
                        <span>Experience:</span>
                        <strong>2+ Year</strong>
                    </div>

                    <div>
                        <span>Location:</span>
                        <strong>Ranchi, Jharkhand, India</strong>
                    </div>

                </div>

                <a href="#contact" class="btn btn-primary">
                    Let's Work Together
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</section>


<!-- SKILLS SECTION -->
<section class="skills section" id="skills">

    <div class="container">

        <div class="section-heading">

            <span class="section-subtitle">
                MY TECHNICAL EXPERTISE
            </span>

            <h2>My <span>Skills</span></h2>

            <p>
                Technologies and tools I use to build
                modern web applications.
            </p>

        </div>


        <div class="skills-grid">

            <!-- HTML -->
            <div class="skill-card">
                <div class="skill-icon html">
                    <i class="fa-brands fa-html5"></i>
                </div>
                <h3>HTML5</h3>
                <p>Web Structure</p>
            </div>


            <!-- CSS -->
            <div class="skill-card">
                <div class="skill-icon css">
                    <i class="fa-brands fa-css3-alt"></i>
                </div>
                <h3>CSS3</h3>
                <p>Responsive Design</p>
            </div>


            <!-- JavaScript -->
            <div class="skill-card">
                <div class="skill-icon javascript">
                    <i class="fa-brands fa-js"></i>
                </div>
                <h3>JavaScript</h3>
                <p>Dynamic Interfaces</p>
            </div>


            <!-- PHP -->
            <div class="skill-card">
                <div class="skill-icon php">
                    <i class="fa-brands fa-php"></i>
                </div>
                <h3>PHP</h3>
                <p>Backend Development</p>
            </div>


            <!-- MySQL -->
            <div class="skill-card">
                <div class="skill-icon mysql">
                    <i class="fa-solid fa-database"></i>
                </div>
                <h3>MySQL</h3>
                <p>Relational Database</p>
            </div>

        <!-- SQL -->
        <div class="skill-card">
            <div class="skill-icon sql">
                <i class="fa-solid fa-code"></i>
            </div>
            <h3>SQL</h3>
            <p>Database Query Language</p>
        </div>


            <!-- jQuery -->
            <div class="skill-card">
                <div class="skill-icon jquery">
                    <i class="fa-solid fa-code"></i>
                </div>
                <h3>jQuery</h3>
                <p>DOM Manipulation</p>
            </div>


            <!-- Ajax -->
            <div class="skill-card">
                <div class="skill-icon ajax">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </div>
                <h3>Ajax</h3>
                <p>Asynchronous Requests</p>
            </div>

        </div>


        <!-- Additional Skills -->
        <div class="tools-box">

            <h3>Development Tools</h3>

            <div class="tools-list">

                <span><i class="fa-solid fa-code"></i> VS Code</span>

                <span><i class="fa-solid fa-server"></i> XAMPP</span>

                <span><i class="fa-brands fa-github"></i> GitHub</span>

                <span><i class="fa-solid fa-paper-plane"></i> Postman</span>

                <span><i class="fa-solid fa-database"></i> phpMyAdmin</span>

            </div>

        </div>

    </div>

</section>

<!-- EXPERIENCE SECTION -->
<section class="experience section" id="experience">

    <div class="container">

        <div class="section-heading">

            <span class="section-subtitle">
                MY PROFESSIONAL JOURNEY
            </span>

            <h2>Work <span>Experience</span></h2>

            <p>
                My professional journey and development experience.
            </p>

        </div>

        <div class="timeline">

           
<!-- =====================================
     EXPERIENCE 1 - FULL TIME
===================================== -->

<div class="timeline-item">

    <div class="timeline-dot">
        <i class="fa-solid fa-briefcase"></i>
    </div>

    <div class="timeline-card">

        <div class="timeline-top">

            <div>
                <span class="timeline-date">
                    01 NOV 2024 – 10 SEP 2026
                </span>

                <h3>Junior Web Developer</h3>

                <h4>Webpulse Solution Pvt. Ltd.</h4>
            </div>

            <span class="job-type">
                Full Time
            </span>

        </div>

        <p>
            Worked on web development projects, building
            responsive websites and dynamic web applications
            using PHP, MySQL, JavaScript, HTML, and CSS.
        </p>

        <ul class="experience-list">

            <li>
                <i class="fa-solid fa-check"></i>
                Developed and maintained responsive website
                interfaces using HTML, CSS, JavaScript, and Bootstrap.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Developed dynamic web applications and
                backend functionality using Core PHP and MySQL.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Implemented contact forms, form validations,
                database connectivity, and CRUD operations.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Worked on admin panel development,
                database integration, and backend management.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Identified and fixed website bugs and
                improved functionality and responsiveness.
            </li>

        </ul>

        <div class="experience-tags">
            <span>PHP</span>
            <span>MySQL</span>
            <span>JavaScript</span>
            <span>SQL</span>
            <span>jQuery</span>
            <span>Ajax</span>
            <span>HTML</span>
            <span>CSS</span>
            
        </div>

    </div>

</div>


<!-- =====================================
     EXPERIENCE 2 - INTERNSHIP
===================================== -->

<div class="timeline-item">

    <div class="timeline-dot">
        <i class="fa-solid fa-graduation-cap"></i>
    </div>

    <div class="timeline-card">

        <div class="timeline-top">

            <div>
                <span class="timeline-date">
                    01 AUG 2024 – 31 OCT 2024
                </span>

                <h3>Web Development Intern</h3>

                <h4>Webpulse Solution Pvt. Ltd.</h4>
            </div>

            <span class="job-type">
                Internship
            </span>

        </div>

        <p>
            Completed a 3-month internship focused on practical
            web development, Core PHP programming, code optimization,
            MySQL database management, responsive website design,
            and programming fundamentals. Gained hands-on experience
            in admin panel development, backend operations,
            and website functionality.
        </p>

        <ul class="experience-list">

            <li>
                <i class="fa-solid fa-check"></i>
                Developed responsive web pages using HTML,
                CSS, and Bootstrap.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Learned Core PHP programming and
                server-side development fundamentals.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Practiced MySQL database management,
                queries, and database integration.
            </li>

            <li>
                <i class="fa-solid fa-check"></i>
                Gained practical experience in admin panel
                development and backend operations.
            </li>

        </ul>

        <div class="experience-tags">
            <span>Core PHP</span>
            <span>MySQL</span>
            <span>HTML</span>
            <span>CSS</span>
            <span>JavaScript</span>
            <span>Bootstrap</span>
        </div>

    </div>

</div>


        </div>

    </div>

</section>



<!-- EDUCATION SECTION -->
<section class="education section" id="education">

    <div class="container">

        <div class="section-heading">

            <span class="section-subtitle">
                MY ACADEMIC BACKGROUND
            </span>

            <h2>Education <span>& Learning</span></h2>

            <p>
                My educational journey and continuous learning.
            </p>

        </div>


        <div class="education-grid">

            <!-- EDUCATION CARD 1 -->
            <div class="education-card">

                <div class="education-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <span class="education-date">
                    2021 - 2023
                </span>

                <h3>Master of Computer Applications (MCA)</h3>

                <h4>Dr. Shyama Prasad Mukherjee University (DSPMU)</h4>

                <p>
                    Postgraduate degree in Computer Applications,
                    focusing on programming, web development,
                    database management and software technologies.
                </p>

                <div class="education-footer">
                    <i class="fa-solid fa-location-dot"></i>
                    Ranchi, Jharkhand, India
                </div>

            </div>

            <!-- EDUCATION CARD 2 -->
            <div class="education-card">

                <div class="education-icon">
                    <i class="fa-solid fa-school"></i>
                </div>

                <span class="education-date">
                    2018 - 2021
                </span>

                <h3>Bachelor of Computer Applications (BCA)</h3>

                <h4>Marwari College, Ranchi</h4>

                <p>
                    Undergraduate degree in Computer Applications,
                    focusing on programming, web development,
                    database management and computer science.
                </p>

                <div class="education-footer">
                    <i class="fa-solid fa-location-dot"></i>
                    Ranchi, Jharkhand, India
                </div>

            </div>


            <!-- EDUCATION CARD 3 -->
            <!-- <div class="education-card">

                <div class="education-icon">
                    <i class="fa-solid fa-school"></i>
                </div>

                <span class="education-date">
                    2015 - 2018
                </span>

                <h3>Intermediate (I.Sc. – Science)</h3>

                <h4>Marwari College, Ranchi</h4>

                <p>
                    Completed Intermediate education in the Science stream,
                    with a focus on Physics, Chemistry and Mathematics.
                </p>

                <div class="education-footer">
                    <i class="fa-solid fa-location-dot"></i>
                    Ranchi, Jharkhand, India
                </div>

            </div> -->

        </div>

    </div>

</section>


<!-- Projects Section -->
<section class="section projects-section" id="projects">
    <div class="container">

        <div class="section-heading">
            <span class="section-subtitle">MY WORK</span>
            <h2>Recent <span>Projects</span></h2>
            <p>Some projects I have worked on using modern web technologies.</p>
        </div>

        <div class="projects-grid">

            <!-- Project 1 -->
             <div class="project-card">
                <div class="project-image">
                    <img src="assets/images/projects/play-tool.png"
                         alt="Jharkhand Aviation Website"
                         loading="lazy">
                    <span class="project-category">Website Development</span>
                </div>

                <div class="project-content">
                    <h3>Play Tool Website</h3>

                    <p>
                        Developed dynamic web applications, implemented responsive designs, integrated PHP forms with MySQL databases, and enhanced user interfaces for a better user experience.
                    </p>

                    <div class="project-tags">
                        <span>PHP</span>
                        <span>JavaScript</span>
                        <span>SQL</span>
                        <span>HTML</span>
                        <span>CSS</span>
                    </div>

                    <div class="project-links">
                        <a href="https://www.playtoolindia.com/"
                           target="_blank"
                           rel="noopener noreferrer">
                            Live Website <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- <div class="project-card">
                <div class="project-image">
                    <img src="assets/images/projects/aviation.jpg"
                         alt="Jharkhand Aviation Website"
                         loading="lazy">
                    <span class="project-category">Website Development</span>
                </div>

                <div class="project-content">
                    <h3>Jharkhand Aviation Website</h3>

                    <p>
                        Worked on website updates, responsive layouts,
                        PHP forms, database integration and UI improvements.
                    </p>

                    <div class="project-tags">
                        <span>PHP</span>
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                    </div>

                    <div class="project-links">
                        <a href="https://www.jharkhandaviation.in/index.html"
                           target="_blank"
                           rel="noopener noreferrer">
                            Live Website <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div> -->

            <!-- Project 2 -->
            <div class="project-card">
                <div class="project-image">
                    <img src="assets/images/projects/strawberry-stop.png"
                         alt="Jharkhand Aviation Website"
                         loading="lazy">
                    <span class="project-category">Website Development</span>
                </div>

                <div class="project-content">
                    <h3>Strawberry Stop Website</h3>

                    <p>
                        Developed the Strawberry Stop website with a responsive layout, dynamic PHP functionality, database integration, interactive forms, and user-friendly UI improvements.
                    </p>

                    <div class="project-tags">
                        <span>PHP</span>
                        <span>JavaScript</span>
                        <span>SQL</span>
                        <span>HTML</span>
                        <span>CSS</span>
                    </div>

                    <div class="project-links">
                        <a href="https://www.strawberryschoolfurniture.com/"
                           target="_blank"
                           rel="noopener noreferrer">
                            Live Website <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="project-card">
                <div class="project-image">
                    <img src="assets/images/projects/news-cms.jpg"
                         alt="News Management System"
                         loading="lazy">
                    <span class="project-category">CMS Project</span>
                </div>

                <div class="project-content">
                    <h3>News Management System</h3>

                    <p>
                        Practised building a news CMS with user login,
                        category management, post management and CRUD operations.
                    </p>

                    <div class="project-tags">
                        <span>PHP</span>
                        <span>MySQL</span>
                        <span>Bootstrap</span>
                        <span>JavaScript</span>
                    </div>

                    <div class="project-links">
                        <a href="#contact">
                            Contact Me <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="project-card">
                <div class="project-image">
                    <img src="assets/images/projects/food-ordering.jpg"
                         alt="Food Ordering Website"
                         loading="lazy">
                    <span class="project-category">Frontend Project</span>
                </div>

                <div class="project-content">
                    <h3>Food Ordering Website</h3>

                    <p>
                        Created a responsive food website interface
                        with menu sections and modern styling.
                    </p>

                    <div class="project-tags">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                        <span>Bootstrap</span>
                    </div>

                    <div class="project-links">
                        <a href="#contact">
                            Contact Me <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Services Section -->
<section class="section services-section" id="services">
    <div class="container">

        <div class="section-heading">
            <span class="section-subtitle">WHAT I DO</span>
            <h2>My <span>Services</span></h2>
            <p>Technologies and solutions I work with.</p>
        </div>

        <div class="services-grid">

            <!-- Service 1 -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h3>Web Development</h3>
                <p>
                    Building responsive and user-friendly websites
                    using HTML, CSS, JavaScript and PHP.
                </p>
                <span class="service-number">01</span>
            </div>

            <!-- Service 2 -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-server"></i>
                </div>
                <h3>Dynamic Website Development</h3>
                <p>
                    Developing dynamic website functionality,
                    server-side logic, admin panels and reusable PHP components.
                </p>
                <span class="service-number">02</span>
            </div>

            <!-- Service 3 -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h3>Database Management</h3>
                <p>
                    Working with MySQL databases, database
                    connections and CRUD operations.
                </p>
                <span class="service-number">03</span>
            </div>

            <!-- Service 4 -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Responsive Design</h3>
                <p>
                    Creating layouts that adapt to desktop,
                    tablet and mobile screen sizes.
                </p>
                <span class="service-number">04</span>
            </div>

            <!-- Service 5 -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h3>Website Maintenance</h3>
                <p>
                    Updating website content, improving layouts
                    and fixing frontend and backend issues.
                </p>
                <span class="service-number">05</span>
            </div>

            <!-- Service 6 -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-plug"></i>
                </div>
                <h3>AJAX Integration</h3>
                <p>
                    Using JavaScript, jQuery and AJAX for
                    interactive website functionality.
                </p>
                <span class="service-number">06</span>
            </div>

        </div>
    </div>
</section>



<!-- Contact Section -->
<section class="section contact-section" id="contact">
    <div class="container">

        <div class="section-heading">
            <span class="section-subtitle">GET IN TOUCH</span>
            <h2>Contact <span>Me</span></h2>
            <p>Have a project or opportunity in mind? Let's connect.</p>
        </div>

        <div class="contact-wrapper">

            <!-- Contact Information -->
            <div class="contact-info">

                <h3>Let's Talk</h3>
                <p class="contact-description">
                    Feel free to contact me for web development
                    opportunities, project discussions or professional enquiries.
                </p>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p>sandeeprvckanke@gmail.com</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h4>Phone</h4>
                        <p>7903482891</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h4>Location</h4>
                        <p>Ranchi, Jharkhand</p>
                    </div>
                </div>

                <h4 class="social-heading">Connect With Me</h4>

                <div class="contact-social-links">
                    <a href="https://github.com/SandeepKumarPaswan" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                        <i class="fab fa-github"></i>
                    </a>

                    <a href="https://www.linkedin.com/in/sandeep-kumar-paswan/" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>

                    <a href="https://www.instagram.com/lost__soul___9/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>

            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper">

                <!-- SUCCESS MESSAGE -->
                <?php if (!empty($successMessage)): ?>
                    <div class="form-alert success-alert" role="status">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($successMessage); ?></span>
                    </div>
                <?php endif; ?>

                <!-- ERROR MESSAGE -->
                <?php if (!empty($errorMessage)): ?>
                    <div class="form-alert error-alert" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($errorMessage); ?></span>
                    </div>
                <?php endif; ?>

                <form class="contact-form" id="contactForm" method="POST" action="process_contact.php" novalidate>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contactName">Full Name</label>
                            <input type="text"
                                   id="contactName"
                                   name="name"
                                   placeholder="Enter your name"
                                   required value="<?php echo htmlspecialchars($oldInput['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                   
                                   <?php if (!empty($formErrors['name'])): ?>
    <span class="field-error">
        <?php echo htmlspecialchars($formErrors['name']); ?>
    </span>
<?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="contactEmail">Email Address</label>
                            <input type="email"
                                   id="contactEmail"
                                   name="email"
                                   placeholder="Enter your email"
                                   required value="<?php echo htmlspecialchars($oldInput['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                   <?php if (!empty($formErrors['email'])): ?>
    <span class="field-error">
        <?php echo htmlspecialchars($formErrors['email']); ?>
    </span>
<?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contactSubject">Subject</label>
                        <input type="text"
                               id="contactSubject"
                               name="subject"
                               placeholder="Enter subject"
                               required value="<?php echo htmlspecialchars($oldInput['subject'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                               <?php if (!empty($formErrors['subject'])): ?>
    <span class="field-error">
        <?php echo htmlspecialchars($formErrors['subject']); ?>
    </span>
<?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="contactMessage">Message</label>
                        <textarea id="contactMessage"
                                  name="message"
                                  rows="6"
                                  placeholder="Write your message..."
                                  required><?php echo htmlspecialchars($oldInput['message'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                  <?php if (!empty($formErrors['message'])): ?>
    <span class="field-error">
        <?php echo htmlspecialchars($formErrors['message']); ?>
    </span>
<?php endif; ?>
                    </div>

                    <button type="submit" name="submit" class="contact-submit-btn">
                        Send Message
                        <i class="fas fa-paper-plane"></i>
                    </button>

                    <!-- <p class="form-note">
                       
                    </p> -->

                </form>

            </div>

        </div>
    </div>
</section>


<!-- Footer Section -->
<footer class="main-footer">

    <div class="container">

        <div class="footer-content">

            <!-- About -->
            <div class="footer-column footer-about">
                <a href="#home" class="footer-logo">
                    Sandeep<span>.</span>
                </a>

                <p>
                    PHP Developer passionate about building
                    responsive websites and dynamic web applications
                    using modern web technologies.
                </p>

                <div class="footer-social">
                    <a href="https://github.com/SandeepKumarPaswan" aria-label="GitHub">
                        <i class="fab fa-github"></i>
                    </a>

                    <a href="https://www.linkedin.com/in/sandeep-kumar-paswan/" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>

                    <a href="https://www.instagram.com/lost__soul___9/" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-column">
                <h3>Quick Links</h3>

                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#experience">Experience</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="footer-column">
                <h3>My Services</h3>

                <ul class="footer-links">
                    <li><a href="#services">Web Development</a></li>
                    <li><a href="#services">Dynamic Website Development</a></li>
                    <li><a href="#services">E-commerce Website</a></li>
                    <li><a href="#services">Responsive Web Design</a></li>
                    <li><a href="#services">Admin Panel Development</a></li>
                    <li><a href="#services">Website Maintenance</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-column">
                <h3>Contact Info</h3>

                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>sandeeprvckanke@gmail.com</span>
                    </li>

                    <li>
                        <i class="fas fa-phone"></i>
                        <span>7903482891</span>
                    </li>

                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Ranchi, Jharkhand</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                &copy; <span id="currentYear">2026</span>
                Sandeep Kumar. All Rights Reserved.
            </p>

            <a href="#home" class="back-to-top">
                Back to Top <i class="fas fa-arrow-up"></i>
            </a>
        </div>

    </div>
</footer>
<!-- Floating Back To Top -->
<button id="scrollTopBtn"
        class="scroll-top-btn"
        aria-label="Scroll to top"
        title="Back to top">

    <i class="fas fa-arrow-up"></i>

</button>

    <script src="assets/js/script.js"></script>

</body>
</html>
