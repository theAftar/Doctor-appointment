<!DOCTYPE html>
<html>
<head>
<title>Doctor Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f9fc;
}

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

.container {
    display: flex;
}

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
    <h2>Doctor Dashboard</h2>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

    <div class="sidebar">
        <h3>Menu</h3>
        <a href="#">Dashboard</a>
        <a href="#">View Appointments</a>
        <a href="#">Update Status</a>
        <a href="#">Profile</a>
    </div>

    <div class="content">
        <div class="card">
            <h3>Welcome Doctor 👨‍⚕️</h3>
            <p>Manage your appointments and patients here.</p>
        </div>

        <div class="card">
            <h3>Today's Tasks</h3>
            <p>➡ Check Appointments</p>
            <p>➡ Update Status</p>
        </div>
    </div>

</div>

</body>
</html>