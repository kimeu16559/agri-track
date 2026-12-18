<?php
require_once __DIR__ . '/functions.php';
$notice = get_flash();
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Record and organize farm activities, crop production and agricultural inputs.">
    <title>AgriTrack | New farm record</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="index.php"><span class="brand-mark">A</span><span>Agri<span class="brand-light">Track</span><small>FARM RECORDS</small></span></a>
        <div class="side-label">WORKSPACE</div>
        <a class="nav-link active" href="index.php"><span class="nav-icon">＋</span> New record</a>
        <a class="nav-link" href="records.php"><span class="nav-icon">▤</span> Farm records</a>
        <div class="sidebar-photo">
            <img src="assets/images/farm-cattle.jpg" alt="Cattle grazing on a green farm">
            <div class="sidebar-photo-copy">
                <span>FARM LIFE</span>
                <strong>Every season matters.</strong>
            </div>
        </div>
        <div class="sidebar-footer"><span class="status-dot"></span> Local farm workspace</div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div><div class="eyebrow">FARM MANAGEMENT / RECORDS</div><h1>Capture farm activity</h1></div>
            <a class="top-link" href="records.php">View all records</a>
        </header>

        <section class="welcome-strip">
            <div><span class="welcome-kicker">AGRICULTURAL RECORDS</span><h2>Every detail helps your farm grow.</h2><p>Log planting, harvesting, farm inputs and other important activities.</p></div>
            <div class="welcome-art" aria-hidden="true"><span class="sun"></span><span class="hill hill-one"></span><span class="hill hill-two"></span><span class="plant">♧</span></div>
        </section>

        <?php if ($notice): ?>
            <div class="alert <?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div>
        <?php endif; ?>

        <section class="form-card">
            <div class="section-heading">
                <div><span class="step-label">NEW ENTRY <b>01 / 01</b></span><h2>Farm activity details</h2><p>Fields marked with <span class="required">*</span> are required.</p></div>
                <span class="secure-label">● Secure entry</span>
            </div>

            <form action="submit.php" method="POST" id="recordForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="stepper" aria-label="Record entry progress">
                    <button type="button" class="step-marker active" data-step-target="1"><span>1</span>New entry</button>
                    <button type="button" class="step-marker" data-step-target="2"><span>2</span>Activity details</button>
                    <button type="button" class="step-marker" data-step-target="3"><span>3</span>Notes</button>
                </div>

                <section class="form-step active" data-step="1">
                    <div class="step-background entry-bg"></div>
                    <div class="step-content">
                        <div class="form-section-title"><span>01</span> NEW ENTRY</div>
                        <div class="form-grid">
                    <div class="field">
                        <label for="farm_name">Farm name <span class="required">*</span></label>
                        <input id="farm_name" name="farm_name" type="text" maxlength="100" placeholder="e.g. Green Valley Farm" required value="<?= e($old['farm_name'] ?? '') ?>">
                        <small class="field-error" id="farm_name_error"></small>
                    </div>
                    <div class="field">
                        <label for="farmer_name">Farmer / owner name <span class="required">*</span></label>
                        <input id="farmer_name" name="farmer_name" type="text" maxlength="100" placeholder="Full name" required value="<?= e($old['farmer_name'] ?? '') ?>">
                        <small class="field-error" id="farmer_name_error"></small>
                    </div>
                    <div class="field">
                        <label for="farm_location">Farm location <span class="required">*</span></label>
                        <input id="farm_location" name="farm_location" type="text" maxlength="150" placeholder="County, sub-county or village" required value="<?= e($old['farm_location'] ?? '') ?>">
                        <small class="field-error" id="farm_location_error"></small>
                    </div>
                    <div class="field">
                        <label for="plot_name">Field / plot reference</label>
                        <input id="plot_name" name="plot_name" type="text" maxlength="60" placeholder="e.g. North field / Plot A" value="<?= e($old['plot_name'] ?? '') ?>">
                    </div>
                        </div>
                    </div>
                </section>

                <section class="form-step" data-step="2">
                    <div class="step-background activity-bg"></div>
                    <div class="step-content">
                        <div class="form-section-title"><span>02</span> ACTIVITY DETAILS</div>
                        <div class="form-grid">
                    <div class="field">
                        <label for="record_type">Record type <span class="required">*</span></label>
                        <select id="record_type" name="record_type" required>
                            <option value="">Choose activity</option>
                            <?php foreach (['Planting','Harvesting','Irrigation','Fertilizer application','Pest control','Land preparation','Other'] as $type): ?>
                                <option value="<?= e($type) ?>" <?= (($old['record_type'] ?? '') === $type) ? 'selected' : '' ?>><?= e($type) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="field-error" id="record_type_error"></small>
                    </div>
                    <div class="field">
                        <label for="crop_name">Crop / produce <span class="required">*</span></label>
                        <input id="crop_name" name="crop_name" type="text" maxlength="100" placeholder="e.g. Maize, tomatoes, beans" required value="<?= e($old['crop_name'] ?? '') ?>">
                        <small class="field-error" id="crop_name_error"></small>
                    </div>
                    <div class="field">
                        <label for="activity_date">Activity date <span class="required">*</span></label>
                        <input id="activity_date" name="activity_date" type="date" required max="<?= date('Y-m-d') ?>" value="<?= e($old['activity_date'] ?? date('Y-m-d')) ?>">
                        <small class="field-error" id="activity_date_error"></small>
                    </div>
                    <div class="field">
                        <label for="quantity" id="quantityLabel">Quantity / amount</label>
                        <div class="input-with-unit"><input id="quantity" name="quantity" type="number" min="0" step="0.01" placeholder="0.00" value="<?= e($old['quantity'] ?? '') ?>"><select name="unit" id="unit" aria-label="Quantity unit"><option value="kg">kg</option><option value="tonnes">tonnes</option><option value="litres">litres</option><option value="bags">bags</option><option value="acres">acres</option><option value="units">units</option></select></div>
                        <small class="hint" id="quantityHint">Enter a quantity where applicable.</small>
                        <small class="field-error" id="quantity_error"></small>
                    </div>
                        </div>
                    </div>
                </section>

                <section class="form-step" data-step="3">
                    <div class="step-background notes-bg"></div>
                    <div class="step-content">
                        <div class="form-section-title"><span>03</span> NOTES</div>
                        <div class="form-grid">
                    <div class="field full-width">
                        <label for="description">Notes / description</label>
                        <textarea id="description" name="description" rows="4" maxlength="1000" placeholder="Add useful details such as seed variety, input brand, observations or harvest quality..."><?= e($old['description'] ?? '') ?></textarea>
                        <div class="textarea-meta"><small>Optional · Maximum 1,000 characters</small><small><span id="charCount">0</span>/1000</small></div>
                    </div>
                        </div>
                    </div>
                </section>
                <div class="form-actions">
                    <p><span class="required">*</span> Required information</p>
                    <div class="step-actions">
                        <button class="secondary-button step-back" type="button">Back</button>
                        <button class="primary-button step-next" type="button">Continue</button>
                        <button class="primary-button step-save" type="submit">Save farm record</button>
                    </div>
                </div>
            </form>
        </section>
        <footer class="page-footer"><span>AgriTrack · Agricultural Records Management</span><span>Simple records for smarter farming.</span></footer>
    </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
