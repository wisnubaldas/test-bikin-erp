const App = (() => {
    const state = {
        activeModal: null,
    };

    const openModal = (id) => {
        closeModal();
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('active');
            state.activeModal = modal;
        }
    };

    const closeModal = () => {
        if (state.activeModal) {
            state.activeModal.classList.remove('active');
            state.activeModal = null;
        }
    };

    const submitForm = async (form, options = {}) => {
        const submitButton = form.querySelector('button[type="submit"]');
        const defaultText = submitButton ? submitButton.textContent : '';

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Menyimpan...';
        }

        const formData = new FormData(form);
        const response = await fetch(form.action, {
            method: form.method || 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = defaultText;
        }

        let result = null;
        try {
            result = await response.json();
        } catch (error) {
            console.error(error);
        }

        if (!response.ok) {
            if (options.onError) {
                options.onError(result);
            } else {
                alert((result && result.message) || 'Terjadi kesalahan.');
            }
            return;
        }

        if (options.onSuccess) {
            options.onSuccess(result);
        } else {
            window.location.reload();
        }
    };

    const handleActionButtons = () => {
        document.querySelectorAll('[data-modal-target]').forEach((button) => {
            button.addEventListener('click', () => {
                const target = button.getAttribute('data-modal-target');
                openModal(target);
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', closeModal);
        });
    };

    const init = () => {
        handleActionButtons();
        window.addEventListener('keyup', (event) => {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    };

    return {
        openModal,
        closeModal,
        submitForm,
        init,
    };
})();

document.addEventListener('DOMContentLoaded', App.init);
