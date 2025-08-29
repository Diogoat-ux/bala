//repris de : https://youtu.be/MBaw_6cPmAw?si=fDSr1rg0mYy80Y1c
//Persistent Modal
let openModalButtons;
let closeModalButtons;
let overlay;
function setModalFunction(){
    openModalButtons = document.querySelectorAll('[data-modal-target]');
    closeModalButtons = document.querySelectorAll('[data-close-modal]');
    overlay = document.getElementById('overlay');

    openModalButtons.forEach(button => {
        const time = button.getAttribute('data-modal-time');
        if (time) {
            button.addEventListener('click', () => {
                const modal = document.querySelector(button.dataset.modalTarget);
                openTmpModal(modal, time);
            })
        } else {
            button.addEventListener('click', () => {
                const modal = document.querySelector(button.dataset.modalTarget);
                openModal(modal);
            })
        }
    });

    overlay.addEventListener('click', () => {
        const modals = document.querySelectorAll('.modal.active');
        modals.forEach(modal => {
            closeModal(modal);
        });
    });

    closeModalButtons.forEach(button => {
        button.addEventListener('click', () => {
            const modal = button.closest('.modal');
            closeModal(modal);
        })
    });
}

function openModal(modal) {
    if (modal == null) return;
    modal.classList.add('active');
    if (overlay) overlay.classList.add('active');
    const time = modal.getAttribute('data-modal-time');
    if (time) {
        setTimeout(() => {
            closeModal(modal);
        }, time);
    }
}

function openTmpModal(modal, time) {
    if (modal == null) return;
    modal.classList.add('active');
    if (overlay) overlay.classList.add('active');
    setTimeout(() => {
        closeModal(modal);
    }, time);

}

function closeModal(modal) {
    if (modal == null) return;
    modal.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
}
