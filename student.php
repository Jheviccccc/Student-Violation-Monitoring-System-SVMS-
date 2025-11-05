<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
$user = $_SESSION['user'];
if ($user['role'] !== 'student') {
	header('Location: /newmatt/public/dashboard.php');
	exit;
}
$db = get_db_connection();

// Find the student linked to this user
$stmt = $db->prepare('SELECT * FROM students WHERE user_id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) {
	$noLink = true;
}

// Load records for this student if linked
if (empty($noLink)) {
	$rec = $db->prepare('SELECT vr.occurred_at, v.title, v.category, v.severity, vr.notes, vr.disposition
		FROM violation_records vr
		JOIN violations v ON v.id = vr.violation_id
		WHERE vr.student_id = ?
		ORDER BY vr.occurred_at DESC');
	$rec->bind_param('i', $student['id']);
	$rec->execute();
	$records = $rec->get_result();
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/nav.php'; ?>
<div class="container">
	<h4 class="mb-3">My Violations</h4>
	<?php if (!empty($noLink)): ?>
		<div class="alert alert-warning">Your account is not yet linked to a student record. Please contact the school office.</div>
	<?php else: ?>
		<div class="card mb-3">
			<div class="card-body">
				<div class="row">
					<div class="col-md-6"><strong>Student No:</strong> <?php echo h($student['student_no']); ?></div>
					<div class="col-md-6"><strong>Name:</strong> <?php echo h($student['last_name'] . ', ' . $student['first_name']); ?></div>
				</div>
				<div class="row mt-2">
					<div class="col-md-6"><strong>Class:</strong> <?php echo h($student['class']); ?></div>
					<div class="col-md-6"><strong>Section:</strong> <?php echo h($student['section']); ?></div>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="table-responsive">
				<table class="table table-sm mb-0">
					<thead><tr><th>Date</th><th>Violation</th><th>Category</th><th>Severity</th><th>Disposition</th></tr></thead>
					<tbody>
						<?php while ($row = $records->fetch_assoc()): ?>
							<tr>
								<td><?php echo h($row['occurred_at']); ?></td>
								<td><?php echo h($row['title']); ?></td>
								<td><?php echo h($row['category']); ?></td>
								<td><span class="badge text-bg-<?php echo $row['severity']==='high'?'danger':($row['severity']==='medium'?'warning':'secondary'); ?>"><?php echo h($row['severity']); ?></span></td>
								<td><?php echo h($row['disposition']); ?></td>
							</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

