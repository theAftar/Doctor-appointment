<!DOCTYPE html>
<html>
<head>
<title>Patient Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f9fc;
}

/* Navbar */
.navbar {
    background: #0099cc;
    color: white;
    padding: 15px;
    display: flex;
    justify-content: space-between;
}

.navbar a {
    color: white;
    text-decoration: none;
}

/* Layout */
.container {
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #fff;
    height: 100vh;
    padding: 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar a {
    display: block;
    margin: 15px 0;
    text-decoration: none;
    color: #333;
}

/* Content */
.content {
    flex: 1;
    padding: 30px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}
</style>

</head>

<body>

<div class="navbar">
    <h2>Patient Dashboard</h2>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

    <div class="sidebar">
        <h3>Menu</h3>
        <a href="#">Dashboard</a>
        <a href="#">Book Appointment</a>
        <a href="#">My Appointments</a>
        <a href="#">Profile</a>
    </div>

    <div class="content">
        <div class="card">
            <h3>Welcome Patient 👤</h3>
            <p>You can book and manage your appointments here.</p>
        </div>

        <div class="card">
            <h3>Quick Actions</h3>
            <p>➡ Book Appointment</p>
            <p>➡ View Appointments</p>
        </div>
    </div>

</div>

</body>
</html>