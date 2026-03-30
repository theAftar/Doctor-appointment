<!DOCTYPE html>
<html>
<head>
<title>MediBook</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f9fc;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    background: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #0099cc;
}

.nav-links a {
    margin-left: 25px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
}

.nav-links a:hover {
    color: #0099cc;
}

/* Hero */
.hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 60px;
}

.hero-text {
    width: 55%;   
    padding: 60px;  
    border-radius: 15px;

    background: 
        linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
        url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3');

    background-size: cover;
    background-position: center;

    color: white;
}

.hero-text h1,
.hero-text p {
    color: white;
}

/* Buttons */
.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
}

.btn-primary {
    background: #0099cc;
    color: white;
}

.btn-secondary {
    border: 2px solid #0099cc;
    color: #0099cc;
    margin-left: 10px;
}

/* Image */
.hero img {
    width: 400px;
}

/* Features */
.features {
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 60px;
}

.feature-box {
    width: 220px;
    padding: 25px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.feature-box:hover {
    transform: translateY(-10px);
}

.feature-box h3 {
    color: #0099cc;
}

/* Footer */
.footer {
    background: #eef3f5;
    padding: 50px 60px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-column {
    width: 22%;
}

.footer h3 {
    color: #e76f51;
    margin-bottom: 15px;
}

.footer p {
    color: #555;
    font-size: 14px;
    line-height: 1.6;
}

.footer a {
    display: block;
    text-decoration: none;
    color: #333;
    margin-bottom: 8px;
    font-size: 14px;
}

.footer a:hover {
    color: #0099cc;
}
</style>

</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">MediBook</div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact Us</a>
        <a href="patient/login.php">Login</a>
    </div>
</div>

<!-- Hero -->
<div class="hero">

    <div class="hero-text">
        <h1>Smart Healthcare Starts Here</h1>
        <p>Book appointments with trusted doctors anytime, anywhere.</p>

        <a href="patient/register.php" class="btn btn-primary">Patient Register</a>
        <a href="doctor/register.php" class="btn btn-secondary">Doctor Join</a>
    </div>

    <div>
        <img src="https://cdn-icons-png.flaticon.com/512/387/387569.png">
    </div>

</div>

<!-- Features -->
<div class="features">

    <div class="feature-box">
        <h3>📅 Easy Booking</h3>
        <p>Book appointments quickly and easily</p>
    </div>

    <div class="feature-box">
        <h3>👨‍⚕️ Verified Doctors</h3>
        <p>Consult trusted and experienced doctors</p>
    </div>

    <div class="feature-box">
        <h3>⏰ 24/7 Support</h3>
        <p>Get help anytime, anywhere</p>
    </div>

</div>

<!-- Footer -->
<div class="footer">

    <div class="footer-column">
        <h3>MediBook</h3>
        <p>
            We are honored to be a part of your healthcare journey and committed 
            to delivering compassionate and personalized care.
        </p>
        <p>
            Trust us with your health and achieve the best outcomes.
        </p>
    </div>

    <div class="footer-column">
        <h3>About Us</h3>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="#">Work With Us</a>
        <a href="#">Terms & Conditions</a>
    </div>

    <div class="footer-column">
        <h3>Services</h3>
        <a href="#">Search Doctors</a>
        <a href="#">Book Appointment</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Support</a>
    </div>

    <div class="footer-column">
        <h3>Contact Us</h3>
        <p>110/B South Street, India</p>
        <p>medibook@gmail.com</p>
        <p>+91 9876543210</p>
    </div>

</div>

</body>
</html>