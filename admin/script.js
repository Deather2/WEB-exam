document.addEventListener('DOMContentLoaded', () => {

    const burger = document.querySelector('.burger');
    const navLinks = document.querySelector('.nav-links');
    const userIcon = document.querySelector('.user-icon');
    const userModalOverlay = document.querySelector('.user-modal-overlay');
    const modalCloseBtn = document.querySelector('.modal-close-btn');
    const form = document.getElementById('user-edit-form');
    const deleteBtn = document.getElementById('delete-account-btn');

    if (burger && navLinks) {
        burger.addEventListener('click', () => navLinks.classList.toggle('show'));
    }

    function showNotification(message, type = 'success', duration = 3000) {
        const container = document.querySelector('.pazinojumi'); 
        if (!container) return;

        const item = document.createElement('div');
        item.className = `pazinojums-item ${type === 'error' ? 'error' : ''} hidden`;
        item.textContent = message;
        container.appendChild(item);

        setTimeout(() => {
            item.classList.remove('hidden');
            item.classList.add('show');
        }, 10);

        setTimeout(() => {
            item.classList.remove('show');
            item.classList.add('hidden');
            setTimeout(() => container.removeChild(item), 400);
        }, duration);
    }

    if (userIcon && userModalOverlay) {
        userIcon.addEventListener('click', async () => {
            userModalOverlay.classList.add('active');

            try {
                const res = await fetch('api/get_user.php');
                const data = await res.json();
                if (!data.error) {
                    document.getElementById('user-username-input').value = data.lietotajvards || '';
                    document.getElementById('user-name-input').value = data.vards || '';
                    document.getElementById('user-lastname-input').value = data.uzvards || '';
                    document.getElementById('user-date').textContent = data.registracijas_datums || '';

                    document.querySelector('input[name="old_password"]').value = '';
                    document.querySelector('input[name="new_password"]').value = '';
                    document.querySelector('input[name="confirm_password"]').value = '';
                }
            } catch (err) {
                console.error('Ошибка при загрузке пользователя:', err);
                showNotification('Ошибка при загрузке пользователя', 'error');
            }
        });
    }

    if (modalCloseBtn && userModalOverlay) {
        modalCloseBtn.addEventListener('click', () => userModalOverlay.classList.remove('active'));
    }
    if (userModalOverlay) {
        userModalOverlay.addEventListener('click', (e) => {
            if (e.target === userModalOverlay) userModalOverlay.classList.remove('active');
        });
    }

    if (form) {
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const formData = new FormData(form);
            try {
                const res = await fetch('api/update_user.php', { method: 'POST', body: formData });
                const data = await res.json();
                showNotification(data.message, data.success ? 'success' : 'error');

                if (data.success) {
                    userModalOverlay.classList.remove('active'); 
                }
            } catch (err) {
                console.error(err);
                showNotification('Ошибка при обновлении данных', 'error');
            }
        });
    }

    if (deleteBtn) {
        deleteBtn.addEventListener('click', async () => {
            if (!confirm('Vai tiešām vēlies dzēst kontu?')) return;
            try {
                const res = await fetch('api/delete_user.php', { method: 'POST' });
                const data = await res.json();
                showNotification(data.message, data.success ? 'success' : 'error');
                if (data.success) setTimeout(() => location.href = 'logout.php', 1500);
            } catch (err) {
                console.error(err);
                showNotification('Ошибка при удалении аккаунта', 'error');
            }
        });
    }

    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if ((currentPage === '' && href === './') || (currentPage === 'index.php' && href === './') || currentPage === href) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

});
