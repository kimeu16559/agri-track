<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: records.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1 || !verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('The delete request could not be verified.');
}

try {
    $statement = $pdo->prepare('DELETE FROM farm_records WHERE id = :id');
    $statement->execute([':id' => $id]);
    if ($statement->rowCount() === 0) {
        http_response_code(404);
        exit('Record not found.');
    }
    flash('success', 'The farm record has been deleted.');
    header('Location: records.php');
    exit;
} catch (Throwable $exception) {
    error_log('Farm record deletion failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('The record could not be deleted. Please try again.');
}
