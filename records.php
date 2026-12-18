<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';

$search = trim((string)($_GET['q'] ?? ''));
$type = trim((string)($_GET['type'] ?? ''));
$allowedTypes = ['Planting','Harvesting','Irrigation','Fertilizer application','Pest control','Land preparation','Other'];
if (!in_array($type, $allowedTypes, true)) $type = '';

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(farm_name LIKE :q OR farmer_name LIKE :q OR crop_name LIKE :q OR farm_location LIKE :q)';
    $params[':q'] = '%' . $search . '%';
}
if ($type !== '') {
    $where[] = 'record_type = :type';
    $params[':type'] = $type;
}
$sql = 'SELECT * FROM farm_records' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY activity_date DESC, id DESC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();

$total = (int)$pdo->query('SELECT COUNT(*) FROM farm_records')->fetchColumn();
$harvests = (int)$pdo->query("SELECT COUNT(*) FROM farm_records WHERE record_type = 'Harvesting'")->fetchColumn();
$farms = (int)$pdo->query('SELECT COUNT(DISTINCT farm_name) FROM farm_records')->fetchColumn();
$notice = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Farm records | AgriTrack</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
<a class="brand" href="index.php"><span class="brand-mark">A</span><span>Agri<span class="brand-light">Track</span><small>FARM RECORDS</small></span></a>
<div class="side-label">WORKSPACE</div>
<a class="nav-link" href="index.php"><span class="nav-icon">＋</span> New record</a>
<a class="nav-link active" href="records.php"><span class="nav-icon">▤</span> Farm records</a>
<div class="sidebar-photo">
<img src="assets/images/farm-cattle.jpg" alt="Cattle grazing on a green farm">
<div class="sidebar-photo-copy"><span>FARM LIFE</span><strong>Every season matters.</strong></div>
</div>
<div class="sidebar-footer"><span class="status-dot"></span> Local farm workspace</div>
</aside>
<main class="main-content">
<header class="topbar"><div><div class="eyebrow">FARM MANAGEMENT / OVERVIEW</div><h1>Farm records</h1></div><a class="primary-button compact" href="index.php">Add new record</a></header>
<?php if ($notice): ?><div class="alert <?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div><?php endif; ?>
<section class="stats-grid">
<div class="stat-card"><span class="stat-icon green">▤</span><span class="stat-label">TOTAL RECORDS</span><strong><?= number_format($total) ?></strong><small>All saved activities</small></div>
<div class="stat-card"><span class="stat-icon gold">⌂</span><span class="stat-label">FARMS TRACKED</span><strong><?= number_format($farms) ?></strong><small>Distinct farm names</small></div>
<div class="stat-card"><span class="stat-icon blue">✳</span><span class="stat-label">HARVEST RECORDS</span><strong><?= number_format($harvests) ?></strong><small>Activities marked harvesting</small></div>
</section>
<section class="form-card records-card">
<div class="section-heading records-heading"><div><span class="step-label">YOUR DATA</span><h2>Activity register</h2><p>Search and review the latest 200 matching records.</p></div></div>
<form class="filter-bar" method="GET" action="records.php">
<div class="search-field"><span>⌕</span><input type="search" name="q" placeholder="Search farm, farmer, crop or location" value="<?= e($search) ?>"></div>
<select name="type" aria-label="Filter by record type"><option value="">All activity types</option><?php foreach ($allowedTypes as $option): ?><option value="<?= e($option) ?>" <?= $type === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select>
<button class="secondary-button" type="submit">Apply filters</button>
<?php if ($search !== '' || $type !== ''): ?><a class="clear-link" href="records.php">Clear</a><?php endif; ?>
</form>
<div class="table-wrap">
<table>
<thead><tr><th>ACTIVITY</th><th>FARM / FARMER</th><th>LOCATION</th><th>DATE</th><th>QUANTITY</th></tr></thead>
<tbody>
<?php if (!$records): ?><tr><td colspan="5" class="empty-state"><div class="empty-icon">▤</div><strong>No records found</strong><p>Try changing your search or add your first farm record.</p><a href="index.php">Create a record</a></td></tr>
<?php else: foreach ($records as $record): ?>
<tr class="record-row" data-detail-url="record.php?id=<?= (int)$record['id'] ?>" tabindex="0" role="link" aria-label="Open <?= e($record['farm_name']) ?> record">
<td><span class="activity-badge"><?= e($record['record_type']) ?></span><strong class="crop-name"><?= e($record['crop_name']) ?></strong><?php if ($record['plot_name']): ?><small class="sub-cell"><?= e($record['plot_name']) ?></small><?php endif; ?></td>
<td><strong><?= e($record['farm_name']) ?></strong><small class="sub-cell"><?= e($record['farmer_name']) ?></small></td>
<td><?= e($record['farm_location']) ?></td>
<td><?= e(date('d M Y', strtotime($record['activity_date']))) ?></td>
<td><?= $record['quantity'] !== null ? e(rtrim(rtrim((string)$record['quantity'], '0'), '.')) . ' ' . e($record['unit']) : '—' ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table>
</div>
<div class="table-foot">Showing <?= count($records) ?> record(s) · Maximum 200 displayed per search.</div>
</section>
<footer class="page-footer"><span>AgriTrack · Agricultural Records Management</span><span>Simple records for smarter farming.</span></footer>
</main></div>
<script src="assets/js/app.js"></script>
</body></html>
