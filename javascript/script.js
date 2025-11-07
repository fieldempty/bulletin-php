// Автоматическое скрытие flash сообщений через 5 секунд
document.addEventListener('DOMContentLoaded', function() {
    const flashMessage = document.querySelector('.flash-message');
    if (flashMessage) {
        setTimeout(() => {
            flashMessage.style.animation = 'slideIn 0.3s ease-out reverse';
            setTimeout(() => flashMessage.remove(), 300);
        }, 5000);
    }
});
