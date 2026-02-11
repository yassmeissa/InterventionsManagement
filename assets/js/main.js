/**
 * Fichier JavaScript principal
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialisation globale de l'application
    console.log('Application chargée');
});

/**
 * Fonction pour afficher une notification
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    document.body.insertBefore(notification, document.body.firstChild);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

/**
 * Fonction de confirmation avant suppression
 */
function confirmDelete(message = 'Êtes-vous sûr de vouloir supprimer cet élément ?') {
    return confirm(message);
}
