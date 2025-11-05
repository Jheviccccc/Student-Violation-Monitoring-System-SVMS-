<?php $user = $_SESSION['user'] ?? null; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
	<div class="container-fluid">
        <a class="navbar-brand" href="<?php echo ($user && $user['role']==='student') ? '/newmatt/public/student.php' : '/newmatt/public/dashboard.php'; ?>">SVMS</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarsExample">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if ($user && $user['role'] === 'student'): ?>
                    <li class="nav-item"><a class="nav-link" href="/newmatt/public/student.php">My Violations</a></li>
                <?php elseif ($user && $user['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="/newmatt/public/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/newmatt/public/students.php">Students</a></li>
                    <li class="nav-item"><a class="nav-link" href="/newmatt/public/violations.php">Violations</a></li>
                    <li class="nav-item"><a class="nav-link" href="/newmatt/public/records.php">Records</a></li>
                    <li class="nav-item"><a class="nav-link" href="/newmatt/public/reports.php">Reports</a></li>
                <?php endif; ?>
            </ul>
			<div class="d-flex align-items-center text-white">
				<?php if ($user): ?>
					<span class="me-3 small"><?php echo h($user['full_name']); ?> (<?php echo h($user['role']); ?>)</span>
					<a href="/newmatt/public/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</nav>

