<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$statusMessage = null;
$isError = false;
$submittedName = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $rawName = $_POST['name'] ?? null;
    $rawPass = $_POST['pass'] ?? null;

    if (!is_string($rawName) || !is_string($rawPass)) {
        $statusMessage = 'Invalid input format.';
        $isError = true;
    } else {
        $name = trim($rawName);
        $submittedName = $name;

        if ($name === '' || $rawPass === '') {
            $statusMessage = 'Both user name and password are required.';
            $isError = true;
        } elseif (strlen($name) > 100) {
            $statusMessage = 'User name must be 100 characters or fewer.';
            $isError = true;
        } elseif (strlen($rawPass) > 255) {
            $statusMessage = 'Password must be 255 characters or fewer.';
            $isError = true;
        } else {
            try {
                $passwordHash = password_hash($rawPass, PASSWORD_DEFAULT);
                $pdo = get_db_connection();
                $stmt = $pdo->prepare('INSERT INTO `info` (`USER NAME`, `Password`) VALUES (:name, :password)');
                $stmt->execute([
                    ':name' => $name,
                    ':password' => $passwordHash,
                ]);
                $statusMessage = 'Record inserted securely.';
                $submittedName = '';
            } catch (PDOException $e) {
                error_log('Database insert failed: ' . $e->getMessage());
                $statusMessage = 'Unable to save record due to a database error.';
                $isError = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Form</title>
</head>
<body background="a.jpg">
<form name="f" method="post" action="">
	<label for="name">USER NAME:</label>
	<input id="name" type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($submittedName, ENT_QUOTES, 'UTF-8'); ?>" required><br>
	<label for="pass">PASSWORD:</label>
	<input id="pass" type="password" name="pass" maxlength="255" required><br>
	<input type="submit" name="Insert" value="Insert">
	<hr>
</form>

<?php if ($statusMessage !== null): ?>
	<p role="status" style="color: <?php echo $isError ? '#b00020' : '#0b6b2c'; ?>;">
		<?php echo htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8'); ?>
	</p>
<?php endif; ?>

<a href="dis.php">CLICK HERE TO SEE THE CONTENTS OF THE DATA BASE</a>
</body>
</html>
