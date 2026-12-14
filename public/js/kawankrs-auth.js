(function () {
    'use strict';

    /* Rotating feature captions */
    var slides = document.querySelectorAll('.feature-rotator .slide');
    var dots = document.querySelectorAll('.rotator-dots button');
    if (slides.length) {
        var idx = 0, timer;
        var show = function (i) {
            idx = (i + slides.length) % slides.length;
            slides.forEach(function (s, n) { s.classList.toggle('active', n === idx); });
            dots.forEach(function (d, n) { d.classList.toggle('active', n === idx); });
        };
        var start = function () { timer = setInterval(function () { show(idx + 1); }, 4800); };
        dots.forEach(function (d, n) {
            d.addEventListener('click', function () { clearInterval(timer); show(n); start(); });
        });
        show(0);
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) { start(); }
    }

    /* Show / hide password */
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle-password'));
            var icon = btn.querySelector('i');
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            icon.className = hidden ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            btn.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    /* Caps Lock warning */
    document.querySelectorAll('input[type="password"]').forEach(function (input) {
        var warn = document.getElementById('capsWarning');
        if (!warn) { return; }
        ['keyup', 'keydown'].forEach(function (ev) {
            input.addEventListener(ev, function (e) {
                if (e.getModifierState) { warn.classList.toggle('show', e.getModifierState('CapsLock')); }
            });
        });
        input.addEventListener('blur', function () { warn.classList.remove('show'); });
    });

    /* Loading state on submit */
    document.querySelectorAll('form[data-auth-form]').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('.btn-auth[type="submit"]');
            if (btn && form.checkValidity()) { btn.classList.add('loading'); }
        });
    });

    /* Quick fill (local dev) */
    window.fillAccount = function (email, password) {
        var e = document.getElementById('emailField');
        var p = document.getElementById('passwordField');
        if (e) { e.value = email; e.dispatchEvent(new Event('input')); }
        if (p) { p.value = password; p.dispatchEvent(new Event('input')); }
    };

    /* Password strength + match (register) */
    var pass = document.getElementById('regPassword');
    var confirm = document.getElementById('regPasswordConfirm');
    var meter = document.getElementById('strengthMeter');
    var meterText = document.getElementById('strengthText');
    var matchHint = document.getElementById('matchHint');
    var labels = ['Terlalu pendek', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];

    function score(v) {
        var s = 0;
        if (v.length >= 8) { s++; }
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) { s++; }
        if (/\d/.test(v)) { s++; }
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) { s++; }
        return v.length === 0 ? 0 : Math.max(1, s);
    }
    function checkMatch() {
        if (!confirm || !matchHint) { return; }
        if (!confirm.value) { matchHint.textContent = ''; matchHint.className = 'match-hint'; return; }
        var ok = confirm.value === pass.value;
        matchHint.textContent = ok ? 'Kata sandi sama.' : 'Kata sandi belum sama. Ketik ulang kata sandi yang sama.';
        matchHint.className = 'match-hint ' + (ok ? 'ok' : 'bad');
    }
    if (pass && meter) {
        pass.addEventListener('input', function () {
            var s = score(pass.value);
            meter.setAttribute('data-level', s);
            meterText.textContent = pass.value ? 'Kekuatan kata sandi: ' + labels[s] : '';
            checkMatch();
        });
        confirm.addEventListener('input', checkMatch);
    }

    /* Two-step wizard (register) */
    var wizard = document.getElementById('registerWizard');
    if (wizard) {
        var steps = wizard.querySelectorAll('.wizard-step');
        var bars = document.querySelectorAll('.wizard-bar i');
        var label = document.getElementById('wizardLabel');
        var go = function (n) {
            steps.forEach(function (s, i) { s.classList.toggle('active', i === n); });
            bars.forEach(function (b, i) { b.classList.toggle('done', i <= n); });
            if (label) { label.innerHTML = 'Langkah <b>' + (n + 1) + '</b> dari ' + steps.length; }
            var first = steps[n].querySelector('input');
            if (first) { first.focus({ preventScroll: true }); }
        };
        wizard.querySelectorAll('[data-next]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var current = steps[parseInt(btn.getAttribute('data-next'), 10) - 1];
                var inputs = current.querySelectorAll('input');
                for (var i = 0; i < inputs.length; i++) {
                    if (!inputs[i].checkValidity()) { inputs[i].reportValidity(); return; }
                }
                go(parseInt(btn.getAttribute('data-next'), 10));
            });
        });
        wizard.querySelectorAll('[data-prev]').forEach(function (btn) {
            btn.addEventListener('click', function () { go(parseInt(btn.getAttribute('data-prev'), 10)); });
        });
        go(parseInt(wizard.getAttribute('data-start-step') || '0', 10));
    }
})();


/* Faculty -> Major dynamic filtering on Register form */
(function () {
    var facultySelect = document.getElementById('facultyField');
    var majorSelect = document.getElementById('majorField');
    if (!facultySelect || !majorSelect) { return; }

    var allOptions = Array.prototype.slice.call(majorSelect.querySelectorAll('option[data-faculty-id]'));
    function filterMajors() {
        var selectedFaculty = facultySelect.value;
        var firstVisible = null;
        allOptions.forEach(function (opt) {
            var match = !selectedFaculty || opt.getAttribute('data-faculty-id') === selectedFaculty;
            opt.hidden = !match;
            opt.disabled = !match;
            if (match && !firstVisible) { firstVisible = opt; }
        });
        var currentOpt = majorSelect.options[majorSelect.selectedIndex];
        if (currentOpt && currentOpt.disabled && firstVisible) {
            majorSelect.value = firstVisible.value;
        }
    }
    facultySelect.addEventListener('change', filterMajors);
    filterMajors();
})();

/* Disable register submit button until terms toggle is checked */
(function () {
    var agreeTerms = document.getElementById('agreeTerms');
    var submitBtn = document.getElementById('registerSubmitBtn');
    if (!agreeTerms || !submitBtn) { return; }

    function syncTermsState() {
        submitBtn.disabled = !agreeTerms.checked;
    }
    agreeTerms.addEventListener('change', syncTermsState);
    syncTermsState();
})();
