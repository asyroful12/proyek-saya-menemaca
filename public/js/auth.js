// MENEMACA — interaksi halaman login & daftar
(function () {
    // Tampilkan / sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('[data-eye-open]').classList.toggle('hidden', show);
            btn.querySelector('[data-eye-closed]').classList.toggle('hidden', !show);
        });
    });

    // Peringatan Caps Lock
    var pw = document.getElementById('password');
    var caps = document.getElementById('caps-warning');
    if (pw && caps) {
        var check = function (e) {
            if (e.getModifierState) caps.classList.toggle('hidden', !e.getModifierState('CapsLock'));
        };
        pw.addEventListener('keydown', check);
        pw.addEventListener('keyup', check);
        pw.addEventListener('blur', function () { caps.classList.add('hidden'); });
    }

    // Kekuatan kata sandi (daftar)
    var src = document.querySelector('[data-strength-source]');
    if (src) {
        var bars = document.querySelectorAll('[data-bar]');
        var label = document.getElementById('strength-label');
        var rules = {
            len: function (v) { return v.length >= 8; },
            letter: function (v) { return /[A-Za-z]/.test(v); },
            digit: function (v) { return /\d/.test(v); },
            mix: function (v) { return (/[a-z]/.test(v) && /[A-Z]/.test(v)) || /[^A-Za-z0-9]/.test(v); }
        };
        var colors = ['#e11d48', '#f59e0b', '#84a98c', '#234638'];
        var names = ['Sangat lemah', 'Cukup', 'Kuat', 'Sangat kuat'];
        var confirm = document.getElementById('password_confirmation');
        var match = document.getElementById('match-label');

        var updateMatch = function () {
            if (!confirm.value) { match.textContent = ''; return; }
            var ok = confirm.value === src.value;
            match.textContent = ok ? '✓ Kata sandi cocok' : '✕ Kata sandi belum cocok';
            match.style.color = ok ? '#234638' : '#e11d48';
        };
        src.addEventListener('input', function () {
            var v = src.value, score = 0;
            Object.keys(rules).forEach(function (k) {
                var ok = rules[k](v);
                if (ok) score++;
                var li = document.querySelector('[data-rule="' + k + '"]');
                li.textContent = (ok ? '✓ ' : '○ ') + li.textContent.slice(2);
                li.style.color = ok ? '#234638' : '';
            });
            if (v.length >= 12 && score >= 3) score = 4;
            if (!v) score = 0;
            bars.forEach(function (b, i) { b.style.background = i < score ? colors[Math.max(score - 1, 0)] : ''; });
            label.textContent = v ? 'Kekuatan: ' + names[Math.max(score - 1, 0)] : 'Gunakan huruf besar/kecil, angka, dan simbol.';
            updateMatch();
        });
        confirm.addEventListener('input', updateMatch);
    }

    // Cegah klik ganda + indikator memuat
    document.querySelectorAll('#login-form, #register-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var btn = document.getElementById('submit-btn');
            if (btn.disabled) { e.preventDefault(); return; }
            if (!form.checkValidity()) { return; } // biarkan browser menampilkan pesan bawaan
            btn.disabled = true;
            btn.querySelector('[data-spinner]').classList.remove('hidden');
            btn.querySelector('[data-label]').textContent = 'Memproses…';
        });
    });
})();
