document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('cb_p6_setup_modal');

    if (!modal) {
        return;
    }

    var close_button = modal.querySelector('.cb_p6_setup_modal_close');

    if (close_button) {
        close_button.addEventListener('click', function () {
            if (typeof modal.close === 'function') {
                modal.close();
            } else {
                modal.removeAttribute('open');
            }
        });
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            if (typeof modal.close === 'function') {
                modal.close();
            } else {
                modal.removeAttribute('open');
            }
        }
    });

    if (typeof modal.showModal === 'function') {
        modal.showModal();
    } else {
        modal.setAttribute('open', 'open');
    }
});
