<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
}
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

$fields = ['farm_name','farmer_name','farm_location','plot_name','record_type','crop_name','activity_date','quantity','unit','description'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [];
    foreach ($fields as $field) {
        $input[$field] = trim((string)($_POST[$field] ?? ''));
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session could not be verified. Refresh the form and try again.';
    }
    foreach (['farm_name' => 'Farm name', 'farmer_name' => 'Farmer name', 'farm_location' => 'Farm location', 'record_type' => 'Record type', 'crop_name' => 'Crop / produce', 'activity_date' => 'Activity date'] as $key => $label) {
        if ($input[$key] === '') $errors[] = $label . ' is required.';
    }
    $allowedTypes = ['Planting','Harvesting','Irrigation','Fertilizer application','Pest control','Land preparation','Other'];
    if ($input['record_type'] !== '' && !in_array($input['record_type'], $allowedTypes, true)) {
        $errors[] = 'Please select a valid record type.';
    }
    if ($input['activity_date'] !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $input['activity_date']);
        if (!$date || $date->format('Y-m-d') !== $input['activity_date'] || $input['activity_date'] > date('Y-m-d')) {
            $errors[] = 'Activity date must be a valid date that is not in the future.';
        }
    }
    if ($input['quantity'] !== '' && (!is_numeric($input['quantity']) || (float)$input['quantity'] < 0 || (float)$input['quantity'] > 999999999)) {
        $errors[] = 'Quantity must be a valid non-negative number.';
    }
    $allowedUnits = ['kg','tonnes','litres','bags','acres','units'];
    if (!in_array($input['unit'], $allowedUnits, true)) {
        $errors[] = 'Please select a valid quantity unit.';
    }
    foreach (['farm_name'=>100,'farmer_name'=>100,'farm_location'=>150,'plot_name'=>60,'crop_name'=>100,'description'=>1000] as $key=>$max) {
        if (mb_strlen($input[$key]) > $max) $errors[] = ucfirst(str_replace('_',' ',$key)) . " must be {$max} characters or fewer.";
    }

    if (!$errors) {
        try {
            $update = $pdo->prepare('UPDATE farm_records SET
                farm_name = :farm_name, farmer_name = :farmer_name, farm_location = :farm_location,
                plot_name = :plot_name, record_type = :record_type, crop_name = :crop_name,
                activity_date = :activity_date, quantity = :quantity, unit = :unit, description = :description
                WHERE id = :id');
            $update->execute([
                ':farm_name' => $input['farm_name'],
                ':farmer_name' => $input['farmer_name'],
                ':farm_location' => $input['farm_location'],
                ':plot_name' => $input['plot_name'] !== '' ? $input['plot_name'] : null,
                ':record_type' => $input['record_type'],
                ':crop_name' => $input['crop_name'],
                ':activity_date' => $input['activity_date'],
                ':quantity' => $input['quantity'] !== '' ? $input['quantity'] : null,
                ':unit' => $input['unit'],
                ':description' => $input['description'] !== '' ? $input['description'] : null,
                ':id' => $id,
            ]);
            flash('success', 'Your farm activity record has been updated.');
            header('Location: record.php?id=' . $id);
            exit;
        } catch (Throwable $exception) {
            error_log('Farm record update failed: ' . $exception->getMessage());
            $errors[] = 'The record could not be updated. Please check the database setup and try again.';
        }
    }
    $record = array_merge($record, $input);
}

$notice = get_flash();
$allowedTypes = ['Planting','Harvesting','Irrigation','Fertilizer application','Pest control','Land preparation','Other'];
$allowedUnits = ['kg','tonnes','litres','bags','acres','units'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit farm record | AgriTrack</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="detail-page">
<main class="edit-shell">
    <header class="detail-header">
        <a class="detail-back" href="record.php?id=<?= (int)$id ?>">Cancel and return to record</a>
        <a class="brand detail-brand" href="index.php"><span class="brand-mark">A</span><span>Agri<span class="brand-light">Track</span><small>FARM RECORDS</small></span></a>
    </header>
    <section class="form-card edit-card">
        <div class="section-heading"><div><span class="step-label">RECORD #<?= (int)$id ?></span><h1>Edit farm record</h1><p>Update the saved activity details below.</p></div></div>
        <?php if ($notice): ?><div class="alert <?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div><?php endif; ?>
        <?php if ($errors): ?><div class="alert error" role="alert"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
        <form method="POST" action="edit.php?id=<?= (int)$id ?>">
            <input type="hidden" name="id" value="<?= (int)$id ?>">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-grid">
                <div class="field"><label for="farm_name">Farm name <span class="required">*</span></label><input id="farm_name" name="farm_name" maxlength="100" required value="<?= e($record['farm_name']) ?>"></div>
                <div class="field"><label for="farmer_name">Farmer / owner name <span class="required">*</span></label><input id="farmer_name" name="farmer_name" maxlength="100" required value="<?= e($record['farmer_name']) ?>"></div>
                <div class="field"><label for="farm_location">Farm location <span class="required">*</span></label><input id="farm_location" name="farm_location" maxlength="150" required value="<?= e($record['farm_location']) ?>"></div>
                <div class="field"><label for="plot_name">Field / plot reference</label><input id="plot_name" name="plot_name" maxlength="60" value="<?= e($record['plot_name']) ?>"></div>
                <div class="field"><label for="record_type">Record type <span class="required">*</span></label><select id="record_type" name="record_type" required><?php foreach ($allowedTypes as $type): ?><option value="<?= e($type) ?>" <?= $record['record_type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label for="crop_name">Crop / produce <span class="required">*</span></label><input id="crop_name" name="crop_name" maxlength="100" required value="<?= e($record['crop_name']) ?>"></div>
                <div class="field"><label for="activity_date">Activity date <span class="required">*</span></label><input id="activity_date" name="activity_date" type="date" max="<?= date('Y-m-d') ?>" required value="<?= e($record['activity_date']) ?>"></div>
                <div class="field"><label for="quantity">Quantity / amount</label><div class="input-with-unit"><input id="quantity" name="quantity" type="number" min="0" max="999999999" step="0.01" value="<?= e($record['quantity'] !== null ? (string)$record['quantity'] : '') ?>"><select name="unit" id="unit" aria-label="Quantity unit"><?php foreach ($allowedUnits as $unit): ?><option value="<?= e($unit) ?>" <?= $record['unit'] === $unit ? 'selected' : '' ?>><?= e($unit) ?></option><?php endforeach; ?></select></div></div>
                <div class="field full-width"><label for="description">Notes / description</label><textarea id="description" name="description" rows="5" maxlength="1000"><?= e($record['description']) ?></textarea></div>
            </div>
            <div class="edit-actions"><a class="secondary-button edit-cancel" href="record.php?id=<?= (int)$id ?>">Cancel</a><button class="primary-button" type="submit">Save changes</button></div>
        </form>
    </section>
</main>
</body>
</html>
