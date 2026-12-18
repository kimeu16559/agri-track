<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Record not found.');
}

$statement = $pdo->prepare('SELECT * FROM farm_records WHERE id = :id');
$statement->execute([':id' => $id]);
$record = $statement->fetch();
if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}

$quantity = $record['quantity'] !== null
    ? rtrim(rtrim((string)$record['quantity'], '0'), '.') . ' ' . $record['unit']
    : 'Not recorded';
$activityDate = date('d F Y', strtotime($record['activity_date']));
$createdAt = date('d M Y, g:i A', strtotime($record['created_at']));
$notice = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($record['farm_name']) ?> | Farm record</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="detail-page">
<main class="detail-shell">
    <header class="detail-header">
        <a class="detail-back" href="records.php">Back to records</a>
        <a class="brand detail-brand" href="index.php"><span class="brand-mark">A</span><span>Agri<span class="brand-light">Track</span><small>FARM RECORDS</small></span></a>
    </header>
    <?php if ($notice): ?><div class="alert <?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div><?php endif; ?>

    <article class="record-detail">
        <div class="detail-hero">
            <div class="detail-hero-image" aria-hidden="true"></div>
            <div class="detail-hero-overlay"></div>
            <div class="detail-hero-copy">
                <span class="detail-type"><?= e($record['record_type']) ?></span>
                <h1><?= e($record['crop_name']) ?></h1>
                <p><?= e($record['farm_name']) ?></p>
            </div>
        </div>

        <div class="detail-body">
            <div class="detail-summary">
                <div><span>ACTIVITY DATE</span><strong><?= e($activityDate) ?></strong></div>
                <div><span>QUANTITY</span><strong><?= e($quantity) ?></strong></div>
                <div><span>FIELD / PLOT</span><strong><?= e($record['plot_name'] ?: 'Not specified') ?></strong></div>
            </div>

            <div class="detail-grid">
                <section class="detail-section">
                    <span class="detail-section-label">FARM INFORMATION</span>
                    <dl>
                        <div><dt>Farm name</dt><dd><?= e($record['farm_name']) ?></dd></div>
                        <div><dt>Farmer / owner</dt><dd><?= e($record['farmer_name']) ?></dd></div>
                        <div><dt>Farm location</dt><dd><?= e($record['farm_location']) ?></dd></div>
                    </dl>
                </section>

                <section class="detail-section">
                    <span class="detail-section-label">ACTIVITY DETAILS</span>
                    <dl>
                        <div><dt>Record type</dt><dd><?= e($record['record_type']) ?></dd></div>
                        <div><dt>Crop / produce</dt><dd><?= e($record['crop_name']) ?></dd></div>
                        <div><dt>Quantity / amount</dt><dd><?= e($quantity) ?></dd></div>
                    </dl>
                </section>

                <section class="detail-section detail-notes">
                    <span class="detail-section-label">NOTES</span>
                    <p><?= $record['description'] !== null && trim((string)$record['description']) !== '' ? nl2br(e($record['description'])) : 'No additional notes were recorded.' ?></p>
                </section>
            </div>

            <footer class="detail-footer">
                <span>Record #<?= (int)$record['id'] ?></span>
                <span>Saved <?= e($createdAt) ?></span>
            </footer>
            <div class="detail-actions">
                <a class="primary-button compact" href="edit.php?id=<?= (int)$record['id'] ?>">Edit record</a>
                <form action="delete.php" method="POST" onsubmit="return confirm('Delete this farm record? This action cannot be undone.');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
                    <button class="danger-button" type="submit">Delete record</button>
                </form>
            </div>
        </div>
    </article>
</main>
</body>
</html>
