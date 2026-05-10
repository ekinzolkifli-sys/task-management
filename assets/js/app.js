document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss flash messages
    var flash = document.getElementById('flashMessage');
    if (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity 0.5s ease';
            flash.style.opacity = '0';
            setTimeout(function () { flash.remove(); }, 500);
        }, 4000);
    }

    // Mobile nav toggle
    var navToggle = document.getElementById('navToggle');
    var navMenu   = document.getElementById('navMobileMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            navMenu.classList.toggle('hidden');
        });
    }

    // Delete confirmation buttons
    document.querySelectorAll('[data-confirm]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var msg    = btn.getAttribute('data-confirm') || 'Are you sure?';
            var formId = btn.getAttribute('data-form');
            if (!confirm(msg)) {
                e.preventDefault();
                return;
            }
            if (formId) {
                e.preventDefault();
                var form = document.getElementById(formId);
                if (form) form.submit();
            }
        });
    });

    // Password toggle visibility
    document.querySelectorAll('[data-pw-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-pw-toggle');
            var input    = document.getElementById(targetId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁';
            }
        });
    });

});
