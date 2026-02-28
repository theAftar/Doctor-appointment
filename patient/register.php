<!DOCTYPE html>
<html>
<head>
    <title>Quick Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #e6f2f5;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            margin: 0;
            color: #0099cc;
        }

        .nav-links a {
            text-decoration: none;
            margin-left: 20px;
            color: #333;
            font-weight: 500;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            border: 1px solid #0099cc;
        }

        .register-btn {
            background: #0099cc;
            color: white;
        }

        /* Form Container */
        .container {
            width: 450px;
            background: #f7f7f7;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .checkbox {
            margin-top: 15px;
            font-size: 14px;
        }

        .checkbox input {
            width: auto;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #0099cc;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #0077aa;
        }
    </style>

</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>MediBook</h2>
    <div class="nav-links">
        <a href="#">Home</a>
        <a href="#">Find Doctor</a>
        <a href="#">Services</a>
        <a href="#">About Us</a>
        <a href="#">Contact</a>
        <a href="#" class="btn">Login</a>
        <a href="#" class="btn register-btn">Register</a>
    </div>
</div>

<!-- Registration Form -->
<div class="container">
    <h2>Quick Registration</h2>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" placeholder="Enter Your Full Name" required>

        <label>Age</label>
        <input type="number" placeholder="Enter Your Age" required>

        <label>Email Address</label>
        <input type="email" placeholder="Enter Your Email Address" required>

        <label>Contact Number</label>
        <input type="text" placeholder="Enter Your Contact Number" required>

        <div class="checkbox">
            <input type="checkbox" required>
            I agree to the Terms of Service and Privacy Policy
        </div>

        <div class="checkbox">
            <input type="checkbox">
            I wish to receive appointment reminders and newsletters.
        </div>

        <button type="submit" class="submit-btn">
            REGISTER & CREATE ACCOUNT
        </button>
    </form>
</div>

</body>
</html>