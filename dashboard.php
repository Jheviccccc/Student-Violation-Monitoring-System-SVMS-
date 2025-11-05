<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$db = get_db_connection();

// Counts
$students_count = (int)$db->query('SELECT COUNT(*) AS c FROM students')->fetch_assoc()['c'] ?? 0;
$violations_count = (int)$db->query('SELECT COUNT(*) AS c FROM violations')->fetch_assoc()['c'] ?? 0;
$records_count = (int)$db->query('SELECT COUNT(*) AS c FROM violation_records')->fetch_assoc()['c'] ?? 0;

// Recent 5 records
$recent = $db->query('SELECT vr.id, vr.occurred_at, s.student_no, s.first_name, s.last_name, v.title, v.severity
  FROM violation_records vr
  JOIN students s ON s.id = vr.student_id
  JOIN violations v ON v.id = vr.violation_id
  ORDER BY vr.created_at DESC
  LIMIT 5');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/nav.php'; ?>
<div class="container">
	<div class="row g-3">
		<div class="col-md-4">
			<div class="card text-bg-primary">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<div class="fw-bold">Students</div>
							<div class="display-6"><?php echo $students_count; ?></div>
						</div>
						<a href="/newmatt/public/students.php" class="btn btn-light btn-sm">Manage</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card text-bg-success">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<div class="fw-bold">Violations</div>
							<div class="display-6"><?php echo $violations_count; ?></div>
						</div>
						<a href="/newmatt/public/violations.php" class="btn btn-light btn-sm">Manage</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card text-bg-warning">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<div class="fw-bold">Records</div>
							<div class="display-6"><?php echo $records_count; ?></div>
						</div>
						<a href="/newmatt/public/records.php" class="btn btn-light btn-sm">Manage</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card mt-4">
		<div class="card-header">Recent Violation Records</div>
		<div class="table-responsive">
			<table class="table table-sm mb-0">
				<thead>
					<tr>
						<th>Date</th>
						<th>Student</th>
						<th>Violation</th>
						<th>Severity</th>
					</tr>
				</thead>
				<tbody>
					<?php while ($row = $recent->fetch_assoc()): ?>
						<tr>
							<td><?php echo h($row['occurred_at']); ?></td>
							<td><?php echo h($row['student_no'] . ' - ' . $row['last_name'] . ', ' . $row['first_name']); ?></td>
							<td><?php echo h($row['title']); ?></td>
							<td><span class="badge text-bg-<?php echo $row['severity']==='high'?'danger':($row['severity']==='medium'?'warning':'secondary'); ?>"><?php echo h($row['severity']); ?></span></td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

