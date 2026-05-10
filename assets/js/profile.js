document.addEventListener('DOMContentLoaded', function () {

    var pictureInput   = document.getElementById('pictureInput');
    var avatarPreview  = document.getElementById('avatarPreview');
    var uploadForm     = document.getElementById('uploadForm');

    if (pictureInput) {
        pictureInput.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;

            var reader = new FileReader();
            reader.onload = function (ev) {
                if (avatarPreview) avatarPreview.src = ev.target.result;
            };
            reader.readAsDataURL(file);

            // Auto-submit after short delay so preview renders
            setTimeout(function () {
                if (uploadForm) uploadForm.submit();
            }, 300);
        });
    }

    // Password strength indicator
    var newPw = document.getElementById('new_password');
    var strengthBar = document.getElementById('passwordStrength');
    if (newPw && strengthBar) {
        newPw.addEventListener('input', function () {
            var val = newPw.value;
            var score = 0;
            if (val.length >= 8)           score++;
            if (/[A-Z]/.test(val))         score++;
            if (/[0-9]/.test(val))         score++;
            if (/[^A-Za-z0-9]/.test(val))  score++;

            var colors = ['bg-red-500', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'];
            var widths  = ['w-1/4', 'w-2/4', 'w-3/4', 'w-full'];

            strengthBar.className = 'h-1 rounded transition-all duration-300 ' +
                (colors[score - 1] || 'bg-gray-300') + ' ' +
                (widths[score - 1] || 'w-0');
        });
    }
});
