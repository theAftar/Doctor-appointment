<!DOCTYPE html>
<html>
<head>
    <title>Online Doctor Appointment System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            text-align: center;
        }

        .navbar {
            background: white;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            margin: 0;
            color: #0099cc;
        }

        .container {
            margin-top: 120px;
            color: white;
        }

        h1 {
            font-size: 36px;
        }

        p {
            font-size: 18px;
        }

        .buttons {
            margin-top: 40px;
        }

        .btn {
            display: inline-block;
            padding: 15px 25px;
            margin: 10px;
            font-size: 18px;
            text-decoration: none;
            border-radius: 8px;
            background: white;
            color: #0099cc;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0099cc;
            color: white;
        }
    </style>

</head>
<body>

<div class="navbar">
    <h2>MediBook - Doctor Appointment System</h2>
</div>

<div class="container">
    <h1>Welcome</h1>
    <p>Please select your role to continue</p>
    <p>new commit</p>

    <div class="buttons">
        <a href="patient/register.php" class="btn">Register as Patient</a>
        <a href="doctor/register.php" class="btn">Register as Doctor</a>
    </div>
</div>

</body>
</html>