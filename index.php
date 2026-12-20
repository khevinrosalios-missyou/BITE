<!-- Public BITE landing page with sections linking visitors to the login screen. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/style.css">

    <title>BITE | Craft and Create</title>
</head>

<body>
    <header class="landing-header">
        <div class="logo">
            <img src="img/landingpages/logo.png" alt="BITE Logo">
        </div>

        <nav class="landing-nav">
            <ul>
                <li><a href="#home">HOME</a></li>
                <li><a href="#about">ABOUT</a></li>
                <li><a href="#features">FEATURES</a></li>
                <li><a href="#contact">CONTACT</a></li>
                <li><a href="./account/login.php">GET STARTED</a></li>
            </ul>
        </nav>
    </header>
    <section class="hero-section" id="home">

        <div class="intro">
            <h1>Manage. Track. <span>Borrow.</span></h1>

            <p>
                A smarter and more organized way to manage
                school kitchen tools and equipment.
                Easily check equipment availability, submit
                borrowing requests, and keep track of
                borrowed items in one convenient platform.
            </p>

            <a href="#features" class="hero-btn">
                Explore Features
            </a>
        </div>

        <div class="intro-img">
            <img src="img/landingpages/tool.jpg" alt="Kitchen Equipment">
        </div>

    </section>
    <section class="about" id="about">

        <div class="about-content">
            <h2>ABOUT <span>BITE</span></h2>

            <p>
                BITE (Borrowing and Inventory Tracking Equipment)
                is a web-based School Equipment Inventory and
                Borrowing Management System designed to improve
                the way school kitchen tools and equipment
                are managed.
            </p>

            <p>
                The platform provides students with an accessible
                way to check equipment availability and submit
                borrowing requests, while custodians can organize
                inventory records, monitor borrowed items, and
                manage equipment returns.
            </p>
        </div>

        <div class="about-img">
            <img src="img/landingpages/logo.png" alt="About BITE">
        </div>

    </section>
    <section class="features" id="features">

        <h2>OUR <span>FEATURES</span></h2>

        <div class="features-container">

            <div class="feature-card">
                <img src="images/inventory.png" alt="Inventory">
                <div>
                    <h3>Inventory Management</h3>
                    <p>
                        View and monitor available
                        kitchen tools and equipment.
                    </p>
                </div>
            </div>

            <div class="feature-card">
                <img src="images/monitoring.png" alt="Monitoring">
                <div>
                    <h3>Equipment Monitoring</h3>
                    <p>
                        Check equipment conditions
                        and availability status.
                    </p>
                </div>
            </div>

            <div class="feature-card">
                <img src="images/returns.png" alt="Returns">
                <div>
                    <h3>Return Tracking</h3>
                    <p>
                        Monitor borrowed equipment
                        and return records.
                    </p>
                </div>
            </div>

            <div class="feature-card">
                <img src="images/borrowing.png" alt="Borrowing">
                <div>
                    <h3>Borrowing Requests</h3>
                    <p>
                        Submit and track requests
                        for borrowing equipment.
                    </p>
                </div>
            </div>

        </div>

    </section>

    <section class="contact" id="contact">

        <div class="contact-info">
            <h2>GET IN TOUCH</h2>

            <p>
                Have questions or concerns about BITE?
                Feel free to contact our team.
            </p>
        </div>

        <div class="contact-form">
            <h3>Send Us a Message</h3>

            <form>
                <input type="text" placeholder="Full Name" required>

                <input type="email" placeholder="Email Address" required>

                <textarea placeholder="Your Message" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>

    </section>

    <footer class="landing-footer">

        <h3>BITE</h3>
        <p>Craft and Create.</p>

        <p>
            &copy; 2026 BITE. All Rights Reserved.
        </p>

    </footer>
<script>

const sections = document.querySelectorAll(
    ".hero-section, .about, .features, .contact"
);

const navLinks = document.querySelectorAll(".landing-nav a");

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            navLinks.forEach((link) => {
                link.classList.remove("active");

                if (link.getAttribute("href") === `#${entry.target.id}`) {
                    link.classList.add("active");
                }
            });
        }
    });
}, {
    rootMargin: "-75px 0px -45% 0px",
    threshold: 0
});

sections.forEach((section) => {
    observer.observe(section);
});
</script>
</body>
</html>
