<?php
require_once '../includes/config.php';
requireRole('admin');

$conn = getDBConnection();

// Stats
$totalPatients  = $conn->query("SELECT COUNT(*) c FROM users WHERE role='patient'")->fetch_assoc()['c'];
$totalDoctors   = $conn->query("SELECT COUNT(*) c FROM users WHERE role='doctor'")->fetch_assoc()['c'];
$totalAppts     = $conn->query("SELECT COUNT(*) c FROM appointments")->fetch_assoc()['c'];
$todayAppts     = $conn->query("SELECT COUNT(*) c FROM appointments WHERE appointment_date = CURDATE()")->fetch_assoc()['c'];

// Recent appointments
$recentAppts = $conn->query("
    SELECT a.*, u.name AS patient_name, du.name AS doctor_name, d.specialization
    FROM appointments a
    JOIN users u  ON a.patient_id = u.id
    JOIN doctors d ON a.doctor_id = d.id
    JOIN users du ON d.user_id = du.id
    ORDER BY a.created_at DESC LIMIT 8
");

$flash = getFlash();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — <?= SITE_NAME ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="page-wrapper">
<?php include '../includes/navbar.php'; ?>
<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="doctors.php"><span class="icon">🩺</span> Doctors</a></li>
            <li><a href="appointments.php"><span class="icon">📅</span> Appointments</a></li>
            <li><a href="patients.php"><span class="icon">👥</span> Patients</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
        <?php endif; ?>

        <div class="page-header">
            <h1>Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
        </div>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon teal">🩺</div>
                <div class="stat-info">
                    <div class="value"><?= $totalDoctors ?></div>
                    <div class="label">Total Doctors</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">👥</div>
                <div class="stat-info">
                    <div class="value"><?= $totalPatients ?></div>
                    <div class="label">Total Patients</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber">📅</div>
                <div class="stat-info">
                    <div class="value"><?= $totalAppts ?></div>
                    <div class="label">Total Appointments</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">✅</div>
                <div class="stat-info">
                    <div class="value"><?= $todayAppts ?></div>
                    <div class="label">Today's Appointments</div>
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="card">
            <div class="card-header">
                <h2>Recent Appointments</h2>
                <a href="appointments.php" class="btn btn-secondary btn-sm">View All</a>
            </div>
            <?php if ($recentAppts->num_rows > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($a = $recentAppts->fetch_assoc()): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= htmlspecialchars($a['patient_name']) ?></td>
                            <td><?= htmlspecialchars($a['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($a['specialization']) ?></td>
                            <td><?= date('d M Y', strtotime($a['appointment_date'])) ?> &nbsp; <?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
                            <td><span class="badge badge-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>No appointments yet</h3>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
