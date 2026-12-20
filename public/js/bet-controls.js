document.addEventListener('DOMContentLoaded', () => {
    const betInput = document.getElementById('bet');
    if (!betInput) return;

    document.querySelectorAll('[data-bet-action]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = Math.max(1, parseInt(betInput.value, 10) || 1);
            const action = btn.dataset.betAction;
            betInput.value = action === 'half' ? Math.max(1, Math.floor(current / 2)) : current * 2;
        });
    });

    document.querySelectorAll('[data-bet-add]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = parseInt(betInput.value, 10) || 0;
            betInput.value = current + parseInt(btn.dataset.betAdd, 10);
        });
    });
});
