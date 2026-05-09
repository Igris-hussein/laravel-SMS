document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('.validate-form');

    forms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            let isValid = true;
            const inputs = form.querySelectorAll('.form-control[required]');

            inputs.forEach((input) => {
                const errorMsg = input.nextElementSibling;
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = 'var(--danger)';
                    if (errorMsg && errorMsg.classList.contains('error-msg')) {
                        errorMsg.style.display = 'block';
                    }
                } else {
                    input.style.borderColor = 'var(--border)';
                    if (errorMsg && errorMsg.classList.contains('error-msg')) {
                        errorMsg.style.display = 'none';
                    }
                }
            });

            const password = form.querySelector('input[name="password"]');
            const confirm = form.querySelector('input[name="password_confirmation"]');
            if (password && confirm && confirm.hasAttribute('required')) {
                if (password.value !== confirm.value) {
                    isValid = false;
                    confirm.style.borderColor = 'var(--danger)';
                    const confirmErr = confirm.nextElementSibling;
                    if (confirmErr && confirmErr.classList.contains('error-msg')) {
                        confirmErr.textContent = 'Passwords must match.';
                        confirmErr.style.display = 'block';
                    }
                }
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    });

    const allInputs = document.querySelectorAll('.form-control');
    allInputs.forEach((input) => {
        input.addEventListener('input', () => {
            input.style.borderColor = 'var(--border)';
            const errorMsg = input.nextElementSibling;
            if (errorMsg && errorMsg.classList.contains('error-msg')) {
                errorMsg.style.display = 'none';
            }
        });
    });

    const modalOverlay = document.getElementById('studentModal');
    const openModalBtns = document.querySelectorAll('.open-modal');
    const closeModalBtn = document.querySelector('.close-btn');
    const cancelBtn = document.querySelector('.btn-cancel');

    if (modalOverlay) {
        const openModal = () => {
            modalOverlay.classList.add('active');
        };

        const closeModal = () => {
            modalOverlay.classList.remove('active');
        };

        openModalBtns.forEach((btn) => btn.addEventListener('click', openModal));

        if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });
    }

    const profileModal = document.getElementById('profileEditModal');
    if (profileModal) {
        const openProfileBtns = document.querySelectorAll('.open-profile-modal');
        const closeProfileBtn = profileModal.querySelector('.close-btn-profile');
        const cancelProfileBtn = profileModal.querySelector('.btn-cancel-profile');

        const openPm = () => profileModal.classList.add('active');
        const closePm = () => profileModal.classList.remove('active');

        openProfileBtns.forEach((btn) => btn.addEventListener('click', openPm));
        if (closeProfileBtn) closeProfileBtn.addEventListener('click', closePm);
        if (cancelProfileBtn) cancelProfileBtn.addEventListener('click', closePm);

        profileModal.addEventListener('click', (e) => {
            if (e.target === profileModal) {
                closePm();
            }
        });
    }

    const deleteBtns = document.querySelectorAll('.btn-delete');
    deleteBtns.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const confirmed = confirm('Are you sure you want to delete this record?');
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });

    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            tabBtns.forEach((b) => b.classList.remove('active'));
            tabPanes.forEach((p) => p.classList.remove('active'));

            btn.classList.add('active');
            const targetId = btn.getAttribute('data-target');
            const pane = document.getElementById(targetId);
            if (pane) {
                pane.classList.add('active');
            }
        });
    });

    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'dark') {
            document.body.classList.add('dark-mode');
            themeToggleBtn.textContent = '☀️';
        }

        themeToggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            let theme = 'light';
            if (document.body.classList.contains('dark-mode')) {
                theme = 'dark';
                themeToggleBtn.textContent = '☀️';
            } else {
                themeToggleBtn.textContent = '🌙';
            }
            localStorage.setItem('theme', theme);
        });
    }
});
