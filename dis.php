<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$rows = [];
$errorMessage = null;

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('SELECT `ID`, `USER NAME` FROM `info` ORDER BY `ID` ASC');
    $stmt->execute();
    $rows = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Database query failed: ' . $e->getMessage());
    $errorMessage = 'Unable to load records due to a database error.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Display</title>
	<style>
		body { font-family: sans-serif; margin: 2rem; }
		table { border-collapse: collapse; margin-top: 1rem; min-width: 320px; }
		th, td { border: 1px solid #ccc; padding: 0.5rem 0.75rem; text-align: left; }
		th { background-color: #f4f4f4; }
	</style>
</head>
<body>
<h1>Registered Users</h1>

<?php if ($errorMessage !== null): ?>
	<p role="alert" style="color: #b00020;">
		<?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
	</p>
<?php elseif (count($rows) === 0): ?>
	<p>No records found.</p>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>#</th>
				<th>ID</th>
				<th>User Name</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($rows as $index => $row): ?>
				<tr>
					<td><?php echo htmlspecialchars((string) ($index + 1), ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars((string) ($row['ID'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars((string) ($row['USER NAME'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>

<p><a href="index.php">Back to Form</a></p>
</body>
</html>
