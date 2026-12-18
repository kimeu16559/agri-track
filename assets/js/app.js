document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.record-row').forEach((row) => {
        row.addEventListener('click', () => {
            window.location.href = row.dataset.detailUrl;
        });
        row.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                window.location.href = row.dataset.detailUrl;
            }
        });
    });

    const form = document.getElementById('recordForm');
    if (!form) return;

    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const type = document.getElementById('record_type');
    const quantityLabel = document.getElementById('quantityLabel');
    const quantityHint = document.getElementById('quantityHint');
    const quantity = document.getElementById('quantity');
    const date = document.getElementById('activity_date');
    const steps = Array.from(form.querySelectorAll('.form-step'));
    const markers = Array.from(form.querySelectorAll('.step-marker'));
    const back = form.querySelector('.step-back');
    const next = form.querySelector('.step-next');
    const save = form.querySelector('.step-save');
    let currentStep = 1;

    const setError = (id, message) => {
        const error = document.getElementById(`${id}_error`);
        if (error) error.textContent = message;
        const input = document.getElementById(id);
        if (input) input.classList.toggle('invalid', Boolean(message));
    };

    const validateStep = (step) => {
        let valid = true;
        const requirements = {
            1: [
                ['farm_name', 'Enter the farm name.'],
                ['farmer_name', 'Enter the farmer or owner name.'],
                ['farm_location', 'Enter the farm location.']
            ],
            2: [
                ['record_type', 'Choose an activity type.'],
                ['crop_name', 'Enter the crop or produce.'],
                ['activity_date', 'Choose the activity date.']
            ],
            3: []
        };

        requirements[step].forEach(([id, message]) => {
            const field = document.getElementById(id);
            const missing = !field.value.trim();
            setError(id, missing ? message : '');
            if (missing) valid = false;
        });

        if (step === 2) {
            if (date.value && date.value > new Date().toISOString().slice(0, 10)) {
                setError('activity_date', 'The activity date cannot be in the future.');
                valid = false;
            }
            if (quantity.value && (!Number.isFinite(Number(quantity.value)) || Number(quantity.value) < 0)) {
                setError('quantity', 'Enter a valid non-negative quantity.');
                valid = false;
            } else {
                setError('quantity', '');
            }
        }

        if (!valid) {
            const panel = form.querySelector(`.form-step[data-step="${step}"]`);
            const firstInvalid = panel.querySelector('.invalid');
            if (firstInvalid) firstInvalid.focus();
        }
        return valid;
    };

    const showStep = (step) => {
        currentStep = step;
        steps.forEach((panel) => panel.classList.toggle('active', Number(panel.dataset.step) === step));
        markers.forEach((marker) => {
            const markerStep = Number(marker.dataset.stepTarget);
            marker.classList.toggle('active', markerStep === step);
            marker.classList.toggle('complete', markerStep < step);
        });
        back.style.visibility = step === 1 ? 'hidden' : 'visible';
        next.style.display = step === 3 ? 'none' : 'inline-flex';
        save.style.display = step === 3 ? 'inline-flex' : 'none';
    };

    markers.forEach((marker) => {
        marker.addEventListener('click', () => {
            const target = Number(marker.dataset.stepTarget);
            if (target <= currentStep) {
                showStep(target);
            } else if (target === currentStep + 1 && validateStep(currentStep)) {
                showStep(target);
            }
        });
    });

    back.addEventListener('click', () => showStep(Math.max(1, currentStep - 1)));
    next.addEventListener('click', () => {
        if (validateStep(currentStep)) showStep(Math.min(3, currentStep + 1));
    });

    const updateCounter = () => { charCount.textContent = description.value.length; };
    description.addEventListener('input', updateCounter);
    updateCounter();

    const updateQuantityPrompt = () => {
        const prompts = {
            'Planting': ['Seed / planting quantity', 'For example, seed weight or number of seedlings.'],
            'Harvesting': ['Harvest quantity', 'Enter the amount harvested.'],
            'Irrigation': ['Water amount', 'Enter the water amount if measured.'],
            'Fertilizer application': ['Fertilizer amount', 'Enter the amount of fertilizer applied.'],
            'Pest control': ['Treatment amount', 'Enter the amount of treatment used.']
        };
        const prompt = prompts[type.value] || ['Quantity / amount', 'Enter a quantity where applicable.'];
        quantityLabel.textContent = prompt[0];
        quantityHint.textContent = prompt[1];
    };
    type.addEventListener('change', updateQuantityPrompt);
    updateQuantityPrompt();

    form.addEventListener('submit', (event) => {
        let valid = true;
        for (let step = 1; step <= 3; step += 1) {
            if (!validateStep(step)) valid = false;
        }
        if (!valid) {
            event.preventDefault();
            const invalidStep = form.querySelector('.form-step .invalid');
            if (invalidStep) {
                const panel = invalidStep.closest('.form-step');
                showStep(Number(panel.dataset.step));
            }
        }
    });

    form.querySelectorAll('input, select, textarea').forEach((field) => {
        field.addEventListener('input', () => {
            if (field.classList.contains('invalid') && field.value.trim()) {
                field.classList.remove('invalid');
                const error = document.getElementById(`${field.id}_error`);
                if (error) error.textContent = '';
            }
        });
    });

    showStep(1);
});
