<?php
require_once __DIR__ . '/../config.php';

// Ensure default users exist (first-run bootstrap)
try {
	$db_boot = get_db_connection();
	$cntRes = $db_boot->query('SELECT COUNT(*) AS c FROM users');
	if ($cntRes) {
		$count = (int)$cntRes->fetch_assoc()['c'];
		if ($count === 0) {
			$adminHash = password_hash('admin123', PASSWORD_BCRYPT);
			$staffHash = password_hash('staff123', PASSWORD_BCRYPT);
			$stmt1 = $db_boot->prepare('INSERT INTO users (email, password_hash, full_name, role) VALUES (?,?,?,?)');
			$email = 'admin@example.com'; $name = 'Administrator'; $role = 'admin';
			$stmt1->bind_param('ssss', $email, $adminHash, $name, $role);
			$stmt1->execute();
			$email2 = 'staff@example.com'; $name2 = 'Staff User'; $role2 = 'staff';
			$stmt2 = $db_boot->prepare('INSERT INTO users (email, password_hash, full_name, role) VALUES (?,?,?,?)');
			$stmt2->bind_param('ssss', $email2, $staffHash, $name2, $role2);
			$stmt2->execute();
		}
	}
} catch (Throwable $e) {
	// ignore bootstrap errors; login flow will still work if users already exist
}

// Optional manual seed/reset via query: ?seed=1
if (($_GET['seed'] ?? '') === '1') {
	try {
		$db_seed = get_db_connection();
		$adminHash = password_hash('admin123', PASSWORD_BCRYPT);
		$staffHash = password_hash('staff123', PASSWORD_BCRYPT);
		$stmt = $db_seed->prepare('INSERT INTO users (email, password_hash, full_name, role) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), full_name=VALUES(full_name), role=VALUES(role)');
		$email = 'admin@example.com'; $name = 'Administrator'; $role = 'admin';
		$stmt->bind_param('ssss', $email, $adminHash, $name, $role);
		$stmt->execute();
		$email2 = 'staff@example.com'; $name2 = 'Staff User'; $role2 = 'staff';
		$stmt->bind_param('ssss', $email2, $staffHash, $name2, $role2);
		$stmt->execute();
		$_SESSION['flash'] = 'Default accounts reset. Use admin@example.com / admin123';
	} catch (Throwable $e) {
		$_SESSION['flash'] = 'Seeding failed: ' . $e->getMessage();
	}
	header('Location: /newmatt/public/index.php');
	exit;
}

$error = '';
if (isset($_SESSION['user'])) {
	$dest = ($_SESSION['user']['role'] ?? '') === 'student' ? '/newmatt/public/student.php' : '/newmatt/public/dashboard.php';
	header('Location: ' . $dest);
	exit;
}

if (is_post()) {
	$email = trim($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';
	$db = get_db_connection();
	$stmt = $db->prepare('SELECT id, email, password_hash, full_name, role FROM users WHERE email = ?');
	$stmt->bind_param('s', $email);
	$stmt->execute();
	$res = $stmt->get_result();
	$user = $res->fetch_assoc();
	if ($user && password_verify($password, $user['password_hash'])) {
		$_SESSION['user'] = [
			'id' => $user['id'],
			'email' => $user['email'],
			'full_name' => $user['full_name'],
			'role' => $user['role'],
		];
		$dest = ($user['role'] === 'student') ? '/newmatt/public/student.php' : '/newmatt/public/dashboard.php';
		header('Location: ' . $dest);
		exit;
	} else {
		$error = 'Invalid credentials';
	}
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container container-narrow">
	<div class="row justify-content-center mt-5">
		<div class="col-md-6">
			<div class="card shadow-sm">
				<div class="card-body p-4">
					<h5 class="mb-3">Sign in</h5>
					<?php if ($error): ?>
						<div class="alert alert-danger py-2"><?php echo h($error); ?></div>
					<?php endif; ?>
					<?php if (!empty($_SESSION['flash'])): ?>
						<div class="alert alert-info py-2"><?php echo h($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
					<?php endif; ?>
					<form method="post" novalidate>
						<div class="mb-3">
							<label class="form-label">Email</label>
							<input type="email" name="email" class="form-control" required>
						</div>
						<div class="mb-3">
							<label class="form-label">Password</label>
							<input type="password" name="password" class="form-control" required>
						</div>
						<button class="btn btn-primary w-100" type="submit">Login</button>
					</form>
					<div class="text-center mt-3">
						<a href="/newmatt/public/index.php?seed=1" class="small">Reset default accounts</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

