<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$db = get_db_connection();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$student_q = trim($_GET['student'] ?? '');
$violation_q = trim($_GET['violation'] ?? '');
$export = ($_GET['export'] ?? '') === 'csv';

$conditions = ["vr.occurred_at BETWEEN ? AND ?"];
$params = [$from, $to];
$types = 'ss';

if ($student_q !== '') { $conditions[] = "(s.student_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ?)"; $params[] = "%$student_q%"; $params[] = "%$student_q%"; $params[] = "%$student_q%"; $types .= 'sss'; }
if ($violation_q !== '') { $conditions[] = "(v.title LIKE ? OR v.category LIKE ?)"; $params[] = "%$violation_q%"; $params[] = "%$violation_q%"; $types .= 'ss'; }

$sql = 'SELECT vr.occurred_at, s.student_no, s.first_name, s.last_name, v.title, v.category, v.severity, vr.disposition
  FROM violation_records vr
  JOIN students s ON s.id = vr.student_id
  JOIN violations v ON v.id = vr.violation_id
  WHERE ' . implode(' AND ', $conditions) . ' ORDER BY vr.occurred_at DESC';

$stmt = $db->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($export) {
	header('Content-Type: text/csv');
	header('Content-Disposition: attachment; filename="svms_report.csv"');
	$out = fopen('php://output', 'w');
	fputcsv($out, ['Date','Student No','First Name','Last Name','Violation','Category','Severity','Disposition']);
	while ($row = $result->fetch_assoc()) {
		fputcsv($out, [$row['occurred_at'],$row['student_no'],$row['first_name'],$row['last_name'],$row['title'],$row['category'],$row['severity'],$row['disposition']]);
	}
	fclose($out);
	exit;
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/nav.php'; ?>
<div class="container">
	<h4 class="mb-3">Reports</h4>
	<form class="row g-2 align-items-end mb-3" method="get">
		<div class="col-auto">
			<label class="form-label">From</label>
			<input type="date" class="form-control form-control-sm" name="from" value="<?php echo h($from); ?>">
		</div>
		<div class="col-auto">
			<label class="form-label">To</label>
			<input type="date" class="form-control form-control-sm" name="to" value="<?php echo h($to); ?>">
		</div>
		<div class="col-auto">
			<label class="form-label">Student</label>
			<input class="form-control form-control-sm" name="student" placeholder="No, name" value="<?php echo h($student_q); ?>">
		</div>
		<div class="col-auto">
			<label class="form-label">Violation</label>
			<input class="form-control form-control-sm" name="violation" placeholder="Title, category" value="<?php echo h($violation_q); ?>">
		</div>
		<div class="col-auto">
			<button class="btn btn-sm btn-primary" type="submit">Filter</button>
			<a class="btn btn-sm btn-outline-secondary" href="?from=<?php echo h($from); ?>&to=<?php echo h($to); ?>&student=<?php echo h(urlencode($student_q)); ?>&violation=<?php echo h(urlencode($violation_q)); ?>&export=csv">Export CSV</a>
		</div>
	</form>
	<div class="card">
		<div class="table-responsive">
			<table class="table table-sm mb-0">
				<thead><tr><th>Date</th><th>Student</th><th>Violation</th><th>Category</th><th>Severity</th><th>Disposition</th></tr></thead>
				<tbody>
					<?php while ($row = $result->fetch_assoc()): ?>
						<tr>
							<td><?php echo h($row['occurred_at']); ?></td>
							<td><?php echo h($row['student_no'] . ' - ' . $row['last_name'] . ', ' . $row['first_name']); ?></td>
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
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

