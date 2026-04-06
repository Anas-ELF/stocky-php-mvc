// public/js/app.js
// Scripts globaux — chargé sur toutes les pages

// Auto-masquer les alertes après 5 secondes
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s';
            alert.style.opacity    = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});
