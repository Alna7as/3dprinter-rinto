/**
 * Printova Live Pricing & Configuration Calculator
 */
document.addEventListener('DOMContentLoaded', () => {
    const configForm = document.getElementById('print-config-form');
    if (!configForm) return;

    const materialSelect = document.getElementById('material-select');
    const qualitySelect = document.getElementById('quality-select');
    const infillInput = document.getElementById('infill-input');
    const infillValueDisplay = document.getElementById('infill-val-display');
    const quantityInput = document.getElementById('quantity-input');

    const weightDisplay = document.getElementById('stat-weight');
    const hoursDisplay = document.getElementById('stat-hours');
    const unitPriceDisplay = document.getElementById('price-unit');
    const totalPriceDisplay = document.getElementById('price-total');
    const discountDisplay = document.getElementById('price-discount');

    let debounceTimer = null;

    function recalculate() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const materialId = materialSelect ? materialSelect.value : 1;
            const quality = qualitySelect ? qualitySelect.value : 'standard';
            const infill = infillInput ? parseInt(infillInput.value) : 20;
            const quantity = quantityInput ? parseInt(quantityInput.value) : 1;

            const volumeCm3 = parseFloat(document.getElementById('hidden-volume')?.value || 0);
            const initialWeight = parseFloat(document.getElementById('hidden-weight')?.value || 0);
            const initialHours = parseFloat(document.getElementById('hidden-hours')?.value || 1);

            // Update viewer model color if material option has data-color
            if (materialSelect && window.active3DViewer) {
                const selectedOpt = materialSelect.options[materialSelect.selectedIndex];
                const colorHex = selectedOpt.getAttribute('data-color-hex');
                if (colorHex) {
                    window.active3DViewer.setModelColor(colorHex);
                }
            }

            if (infillValueDisplay) {
                infillValueDisplay.innerText = `${infill}%`;
            }

            // Fetch dynamic pricing from backend
            fetch('/customer/calculate-price', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    material_id: materialId,
                    quality: quality,
                    infill: infill,
                    quantity: quantity,
                    volume_cm3: volumeCm3,
                    weight_grams: initialWeight,
                    print_hours: initialHours,
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.pricing) {
                    const p = data.pricing;
                    if (weightDisplay && p.recalculated_weight) {
                        weightDisplay.innerText = `${p.recalculated_weight} جم`;
                    }
                    if (hoursDisplay && p.recalculated_hours) {
                        const h = Math.floor(p.recalculated_hours);
                        const m = Math.round((p.recalculated_hours - h) * 60);
                        hoursDisplay.innerText = h > 0 ? `${h} س و ${m} د` : `${m} دقيقة`;
                    }
                    if (unitPriceDisplay) {
                        unitPriceDisplay.innerText = `${p.unit_price.toFixed(2)} ج.م`;
                    }
                    if (totalPriceDisplay) {
                        totalPriceDisplay.innerText = `${p.total_price.toFixed(2)} ج.م`;
                    }
                    if (discountDisplay) {
                        if (p.discount_percent > 0) {
                            discountDisplay.innerText = `خصم الكمية: ${p.discount_percent}% (-${p.discount_amount.toFixed(2)} ج.م)`;
                            discountDisplay.classList.remove('hidden');
                        } else {
                            discountDisplay.classList.add('hidden');
                        }
                    }
                }
            })
            .catch(err => console.error('Price recalculation error:', err));
        }, 120);
    }

    if (materialSelect) materialSelect.addEventListener('change', recalculate);
    if (qualitySelect) qualitySelect.addEventListener('change', recalculate);
    if (infillInput) infillInput.addEventListener('input', recalculate);
    if (quantityInput) quantityInput.addEventListener('input', recalculate);

    // Expose globally
    window.PricingEngine = { recalculate };
});
