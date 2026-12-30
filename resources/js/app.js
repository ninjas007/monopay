import './bootstrap';
if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');

const amountInput = document.querySelector('#amount');

if (amountInput) {
    const formatAmount = (value) => {
        const digits = value.replace(/\D/g, '');
        return digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
    };

    amountInput.type = 'text';
    amountInput.inputMode = 'numeric';
    amountInput.addEventListener('input', () => {
        amountInput.value = formatAmount(amountInput.value);
    });

    amountInput.form?.addEventListener('submit', () => {
        amountInput.value = amountInput.value.replace(/\./g, '').replace(/\D/g, '');
    });
}
