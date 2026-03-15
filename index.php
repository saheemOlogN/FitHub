<?php
session_start();

$loggedIn = false;
$username = "";

if(isset($_SESSION["user_id"])){
$loggedIn = true;
$username = $_SESSION["user_name"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FitHub</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

    <canvas id="dotCanvas"></canvas>

    <header>

        <nav>

            <div class="logo">FitHub</div>

            <ul class="nav-links">

                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>

            </ul>

            <div class="nav-actions">

                <?php if(!$loggedIn){ ?>

                <a href="signin.php">
                    <button class="btn ghost">Sign In</button>
                </a>

                <a href="signup.php">
                    <button class="btn primary">Join Now</button>
                </a>

                <?php } else { ?>

                <span style="margin-right:15px;">Hello,
                    <?php echo htmlspecialchars($username); ?>
                </span>

                <a href="logout.php">
                    <button class="btn primary">Logout</button>
                </a>

                <?php } ?>

            </div>

        </nav>

    </header>


    <section id="home" class="hero">

        <p class="tagline">Become</p>

        <h1>
            <span id="typewriter"></span>
        </h1>

        <p class="hero-desc">

            Train smarter. Track your progress and unlock your strongest version with FitHub's modern fitness platform.

        </p>

        <div class="hero-buttons">

            <?php if(!$loggedIn){ ?>

            <a href="signin.php">
                <button class="btn primary">Get Started</button>
            </a>

            <?php } else { ?>

            <a href="dashboard.php">
                <button class="btn primary">Go To Dashboard</button>
            </a>

            <?php } ?>

            <button class="btn ghost" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">
                View Plans
            </button>

        </div>

    </section>


    <section id="about" class="section">

        <h2>About FitHub</h2>

        <p>

            FitHub is a modern fitness ecosystem designed to help you build strength, push limits and achieve peak
            performance through structured programs and expert guidance.

        </p>


        <div class="about-banner">

            <img id="bannerImage" src="./assets/gym1.jpg">

        </div>


        <div class="cards">

            <div class="card">

                <h3>Strength Training</h3>

                <p>

                    Structured progressive workouts designed to help you build muscle mass and increase overall
                    strength.

                </p>

            </div>


            <div class="card">

                <h3>Cardio Programs</h3>

                <p>

                    Improve stamina and endurance with our scientifically designed cardio and HIIT routines.

                </p>

            </div>


            <div class="card">

                <h3>Personal Coaching</h3>

                <p>

                    Get personalized guidance from professional trainers to maximize your results.

                </p>

            </div>

        </div>

        <h3 class="our-clients">What our clients Say?</h3>

    </section>



    <section id="contact" class="section">

        <h2>Contact Us</h2>

        <p>

            Have questions about memberships, programs or coaching? Our team will get back to you quickly.

        </p>

        <form class="contact-form" action="contact.php" method="POST">

            <input type="text" name="name" placeholder="Your Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <textarea name="message" placeholder="Your Message" required></textarea>

            <button class="btn primary">Send Message</button>

        </form>

    </section>

    <script src="script.js"></script>

</body>

</html>