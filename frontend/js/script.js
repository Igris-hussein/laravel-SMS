document.addEventListener('DOMContentLoaded', () => {
    // 1. Form Validation Logic
    const forms = document.querySelectorAll('.validate-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            let isValid = true;
            const inputs = form.querySelectorAll('.form-control[required]');
            
            inputs.forEach(input => {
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

            if (!isValid) {
                e.preventDefault(); // Stop submission if invalid
            } else {
                e.preventDefault(); // Stop default form submit
                
                // Simulate routing based on email role for the prototype presentation
                const emailInput = form.querySelector('input[type="email"]');
                if (emailInput && emailInput.value.toLowerCase().includes('admin')) {
                    window.location.href = 'dashboard.html';
                } else {
                    window.location.href = 'profile.html';
                }
            }
        });
    });

    // Clear validation styling on input
    const allInputs = document.querySelectorAll('.form-control');
    allInputs.forEach(input => {
        input.addEventListener('input', () => {
            input.style.borderColor = 'var(--border)';
            const errorMsg = input.nextElementSibling;
            if (errorMsg && errorMsg.classList.contains('error-msg')) {
                errorMsg.style.display = 'none';
            }
        });
    });

    // 2. Modal Logic (for Dashboard)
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

        openModalBtns.forEach(btn => btn.addEventListener('click', openModal));
        
        if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        
        // Close on outside click
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });
    }

    // 3. Delete Confirmation Logic
    const deleteBtns = document.querySelectorAll('.btn-delete');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const confirmed = confirm("Are you sure you want to delete this record?");
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });

    // 4. Tabs Logic
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            // Add active class to clicked
            btn.classList.add('active');
            const targetId = btn.getAttribute('data-target');
            document.getElementById(targetId).classList.add('active');
        });
    });

    // 5. Dark Mode Toggle
    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        // Check for saved theme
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
