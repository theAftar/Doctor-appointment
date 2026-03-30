<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #e6f2f5;
        }

        .navbar {
            background: white;
            padding: 15px 50px;
            text-align: center;   /* center kore dilam */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            margin: 0;
            color: #0099cc;
        }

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

        p {
            text-align: center;
            margin-top: 15px;
        }

        a {
            color: #0099cc;
            text-decoration: none;
        }
    </style>

</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>MediBook</h2>
</div>

<!-- Registration Form -->
<div class="container">
    <h2>Patient Registration</h2>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="checkbox">
            <input type="checkbox" required>
            I agree to the Terms & Conditions
        </div>

        <button type="submit" class="submit-btn">
            Register
        </button>

    </form>

    <!-- Login only here -->
    <p>Already have an account? 
        <a href="login.php">Login Here</a>
    </p>
</div>

</body>
</html>