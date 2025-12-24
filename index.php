<?php
// --- CONFIGURATION ---
$servername = "localhost";
$username = "root"; 
$password = "futureprogrammer";     
$dbname = "portfolio_db";

$toastClass = "";
$toastMessage = "";
$showToast = false;

// --- FORM SUBMISSION LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    // Prepare & Execute
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        // SUCCESS: Set success variables
        $showToast = true;
        $toastClass = "success";
        $toastMessage = "<i class='fa-solid fa-check-circle'></i> Message sent successfully!";
    } else {
        // ERROR: Set error variables
        $showToast = true;
        $toastClass = "error";
        $toastMessage = "<i class='fa-solid fa-circle-exclamation'></i> Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Der's Portfolio</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>💻</text></svg>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php if ($showToast): ?>
        <div id="toast" class="toast-notification <?php echo $toastClass; ?>">
            <?php echo $toastMessage; ?>
        </div>

        <script src="toast.js"></script>
        
    <?php endif; ?>

    <div class="container">

        <header class="header">
            <div class="brand">
                <i class="fa-solid fa-code"></i> Der's Dev
            </div>
        </header>

        <nav class="navigation">
            <ul id="nav-menu">
                <li><a href="#home"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="#about"><i class="fa-solid fa-user"></i> About</a></li>
                <li><a href="#projects"><i class="fa-solid fa-briefcase"></i> Projects</a></li>
                <li><a href="#contact"><i class="fa-solid fa-envelope"></i> Contact</a></li>
            </ul>

            <div class="nav-controls">
                <button id="theme-toggle" class="theme-btn" aria-label="Toggle Theme">
                    <i class="fa-solid fa-moon"></i>
                </button>

                <button id="menu-toggle" class="menu-btn" aria-label="Toggle Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </nav>

        <main class="main-content">
            
            <section id="home" class="section-padding">
                <div class="hero-content hidden">
                    <span class="tagline">Welcome to my world</span>
                    <h1>I Build <span class="highlight">Digital Experiences</span></h1>
                    <p>Creative Developer & UI/UX Enthusiast transforming ideas into reality.</p>
                    <div class="hero-btns">
                        <a href="#projects" class="btn btn-primary">View Work</a>
                        <a href="#contact" class="btn btn-outline">Let's Talk</a>
                    </div>
                </div>
            </section>

            <section id="about" class="section-padding">
                <div class="section-header hidden">
                    <h2>About Me</h2>
                </div>
                <div class="about-grid">
                    <div class="about-text hidden">
                        <p>I am a passionate developer with a knack for solving complex problems. I specialize in building responsive web applications that are not only functional but also aesthetically pleasing.</p>
                        
                        <div class="skills-container">
                            <h3>Technical Skills</h3>
                            <div class="skill-category">
                                <h4>Frontend</h4>
                                <div class="skill-tags">
                                    <span><i class="fa-brands fa-html5"></i> HTML5</span>
                                    <span><i class="fa-brands fa-css3-alt"></i> CSS3</span>
                                    <span><i class="fa-brands fa-js"></i> JavaScript</span>
                                    <span><i class="fa-brands fa-php"></i> PHP</span>
                                    <span><i class="fa-brands fa-flutter"></i> Flutter</span>
                                </div>
                            </div>
                            <div class="skill-category">
                                <h4>Backend & Tools</h4>
                                <div class="skill-tags">
                                    <span><i class="fa-brands fa-node"></i> Node.js</span>
                                    <span><i class="fa-brands fa-java"></i> Java</span>
                                    <span><i class="fa-brands fa-c"></i> C#</span>
                                    <span><i class="fa-solid fa-database"></i> SQL</span>
                                </div>
                            </div>
                        </div>

                        <ul class="stats-list">
                            <li><strong>School</strong> Pamantasan ng Cabuyao</li>
                            <li><strong>Year Level</strong> 3rd</li>
                            <li><strong>Projects</strong> 50+</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="projects" class="section-padding">
                <div class="section-header hidden">
                    <h2>Recent Projects</h2>
                </div>
                <div class="projects-grid">
                    <div class="project-card hidden">
                        <div class="card-image id-scan"></div>
                        <div class="card-info">
                            <h3>Student ID Scanning System</h3>
                            <p>A system for scanning and managing student IDs.</p>
                            <div class="tags">
                                <span>C#</span>
                                <span>MySQL</span>
                            </div>
                        </div>
                    </div>
                    <div class="project-card hidden">
                        <div class="card-image career-fit"></div>
                        <div class="card-info">
                            <h3>Career Fit System</h3>
                            <p>A system for matching students with career paths based on their interests and skills.</p>
                            <div class="tags">
                                <span>PHP</span>
                                <span>CCS</span>
                                <span>JavaScript</span>
                                <span>MySQL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="contact" class="section-padding">
                <div class="section-header hidden">
                    <h2>Get In Touch</h2>
                </div>
                
                <form class="contact-form hidden" action="index.php" method="POST">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="How can I help you?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </section>
        </main>

        <aside class="aside">
            <div class="profile-card hidden">
                <div class="profile-img"></div>
                <h3>Der's Dev</h3>
                <span class="role">Web Developer</span>
                <p class="bio">Coding with passion and creativity. Based in the Philippines.</p>
                
                <div class="profile-socials">
                    <a href="#"><i class="fa-brands fa-github"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                </div>
                
                <a href="#contact" class="btn btn-primary btn-small">Hire Me</a>
            </div>

            <div class="sidebar-widget">
                <h3>Availability</h3>
                <p><i class="fa-solid fa-circle" style="color: var(--accent);"></i> Open to work</p>
                <p style="font-size: 0.85rem; margin-top:0.5rem; color: #666;">Responding within 24 hours.</p>
            </div>
        </aside>

        <footer class="footer">
            <p>&copy; 2025 Der's Portfolio. All Rights Reserved.</p>
        </footer>

    </div>
    
    <script src="script.js"></script>

</body>
</html>