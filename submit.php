<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = ['farm_name','farmer_name','farm_location','plot_name','record_type','crop_name','activity_date','quantity','unit','description'];
$input = [];
foreach ($fields as $field) {
    $input[$field] = trim((string)($_POST[$field] ?? ''));
}
$_SESSION['old'] = $input;

$errors = [];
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
if (!in_array($input['unit'], $allowedUnits, true)) $input['unit'] = 'kg';

foreach (['farm_name'=>100,'farmer_name'=>100,'farm_location'=>150,'plot_name'=>60,'crop_name'=>100,'description'=>1000] as $key=>$max) {
    if (mb_strlen($input[$key]) > $max) $errors[] = ucfirst(str_replace('_',' ',$key)) . " must be {$max} characters or fewer.";
}

if ($errors) {
    flash('error', implode(' ', $errors));
    header('Location: index.php');
    exit;
}

try {
    require_once __DIR__ . '/database.php';
    $sql = "INSERT INTO farm_records
        (farm_name, farmer_name, farm_location, plot_name, record_type, crop_name, activity_date, quantity, unit, description)
        VALUES
        (:farm_name, :farmer_name, :farm_location, :plot_name, :record_type, :crop_name, :activity_date, :quantity, :unit, :description)";
    $statement = $pdo->prepare($sql);
    $statement->execute([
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
    ]);
    unset($_SESSION['old']);
    flash('success', 'Your farm activity record has been saved successfully.');
    header('Location: records.php');
    exit;
} catch (Throwable $exception) {
    error_log('Farm record submission failed: ' . $exception->getMessage());
    flash('error', 'The record could not be saved. Please check the database setup and try again.');
    header('Location: index.php');
    exit;
}
