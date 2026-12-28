document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('cb_p6_setup_modal');

    if (modal) {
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
    }

    var mode_inputs = document.querySelectorAll('input[name="setup_mode"]');
    var patreon_fields = document.getElementById('cb_p6_setup_patreon_fields');
    var provider_fields = document.getElementById('cb_p6_setup_provider_fields');

    function update_setup_mode_fields() {
        var mode = 'patreon';
        for (var i = 0; i < mode_inputs.length; i++) {
            if (mode_inputs[i].checked) {
                mode = mode_inputs[i].value;
            }
        }
        if (patreon_fields) {
            patreon_fields.style.display = (mode === 'patreon') ? 'block' : 'none';
        }
        if (provider_fields) {
            provider_fields.style.display = (mode === 'providers') ? 'block' : 'none';
        }
    }

    for (var i = 0; i < mode_inputs.length; i++) {
        mode_inputs[i].addEventListener('change', update_setup_mode_fields);
    }

    if (mode_inputs.length) {
        update_setup_mode_fields();
    }
});
