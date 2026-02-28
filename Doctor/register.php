<!DOCTYPE html>
<html>
<head>
    <title>Doctor Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #e6f2f5;
        }

        .navbar {
            background: white;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            margin: 0;
            color: #0099cc;
        }

        .container {
            width: 450px;
            background: #f7f7f7;
            margin: 40px auto;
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

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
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

        button:hover {
            background: #0077aa;
        }

        p {
            text-align: center;
            margin-top: 15px;
        }

        a {
            text-decoration: none;
            color: #0099cc;
        }
    </style>

</head>
<body>

<div class="navbar">
    <h2>MediBook - Doctor Appointment System</h2>
</div>

<div class="container">
    <h2>Doctor Registration</h2>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Specialization</label>
        <input type="text" name="specialization" required>

        <label>Available From (Day)</label>
        <select name="available_from" required>
            <option value="">Select Day</option>
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
            <option>Sunday</option>
        </select>

        <label>Available To (Day)</label>
        <select name="available_to" required>
            <option value="">Select Day</option>
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
            <option>Sunday</option>
        </select>

        <label>Available Time</label>
        <input type="text" name="available_time" placeholder="10AM - 4PM" required>

        <button type="submit">Register as Doctor</button>

    </form>

    <p>Already registered? <a href="login.php">Login Here</a></p>
</div>

</body>
</html>