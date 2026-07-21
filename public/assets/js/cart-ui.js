document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-quantity-action]');
    if (!button) return;
    const control = button.closest('.quantity-control');
    const input = control ? control.querySelector('.quantity-control__input') : null;
    if (!input) return;
    const min = Number(input.min || 1);
    const max = input.max ? Number(input.max) : Infinity;
    const current = Number(input.value || min);
    const change = button.dataset.quantityAction === 'increase' ? 1 : -1;
    input.value = Math.min(max, Math.max(min, current + change));
    input.dispatchEvent(new Event('change', { bubbles: true }));
});
