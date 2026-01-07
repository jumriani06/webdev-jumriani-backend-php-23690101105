// script.js
// Client-side validation untuk User Experience

document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const nameInput = document.getElementById('name');
    const messageInput = document.getElementById('message');

    if (form) {
        form.addEventListener('submit', function (e) {
            const name = nameInput.value.trim();
            const message = messageInput.value.trim();

            // Validasi nama
            if (name.length < 3) {
                alert('Nama minimal harus 3 karakter!');
                e.preventDefault();
                nameInput.focus();
                return false;
            }

            // Validasi pesan
            if (message.length < 10) {
                alert('Pesan minimal harus 10 karakter!');
                e.preventDefault();
                messageInput.focus();
                return false;
            }
        });
    }
});