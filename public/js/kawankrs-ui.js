(function () {
    'use strict';

    /* =====================================================
       1. MODERN CUSTOM SELECT (.kw-select)
       ===================================================== */
    function buildCustomSelect(select) {
        if (!select || select.dataset.kwEnhanced === '1' || select.multiple) {
            return;
        }
        select.dataset.kwEnhanced = '1';

        var wrap = document.createElement('div');
        wrap.className = 'kw-select-wrap';

        if (select.style.display === 'none') {
            wrap.style.display = 'none';
        }
        if (select.style.width && select.style.width !== 'auto') {
            wrap.style.width = select.style.width;
        }

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'kw-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var labelSpan = document.createElement('span');
        labelSpan.className = 'kw-select-value';
        labelSpan.style.overflow = 'hidden';
        labelSpan.style.textOverflow = 'ellipsis';
        labelSpan.style.whiteSpace = 'nowrap';

        var arrow = document.createElement('i');
        arrow.className = 'fa-solid fa-chevron-down kw-select-arrow';

        trigger.appendChild(labelSpan);
        trigger.appendChild(arrow);

        var menu = document.createElement('div');
        menu.className = 'kw-select-menu';
        menu.setAttribute('role', 'listbox');

        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(trigger);
        wrap.appendChild(menu);
        wrap.appendChild(select);

        select.style.position = 'absolute';
        select.style.opacity = '0';
        select.style.pointerEvents = 'none';
        select.style.width = '1px';
        select.style.height = '1px';
        select.tabIndex = -1;

        function syncOptions() {
            menu.innerHTML = '';
            var opts = Array.prototype.slice.call(select.options);
            var selectedOpt = select.options[select.selectedIndex];
            labelSpan.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

            opts.forEach(function (opt) {
                if (opt.hidden || opt.disabled) {
                    return;
                }
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'kw-select-option' + (opt.value === select.value ? ' selected' : '');
                btn.setAttribute('role', 'option');
                btn.setAttribute('aria-selected', opt.value === select.value ? 'true' : 'false');

                var txt = document.createElement('span');
                txt.textContent = opt.textContent.trim();

                var chk = document.createElement('i');
                chk.className = 'fa-solid fa-check kw-check';

                btn.appendChild(txt);
                btn.appendChild(chk);

                btn.addEventListener('click', function () {
                    var changed = select.value !== opt.value;
                    select.value = opt.value;
                    wrap.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                    syncOptions();
                    if (changed) {
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                menu.appendChild(btn);
            });
        }

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.classList.contains('open');
            document.querySelectorAll('.kw-select-wrap.open').forEach(function (el) {
                el.classList.remove('open');
                var t = el.querySelector('.kw-select-trigger');
                if (t) { t.setAttribute('aria-expanded', 'false'); }
            });
            if (!isOpen) {
                syncOptions();
                wrap.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });

        select.addEventListener('change', syncOptions);

        /* Watch visibility/option changes made by dynamic JS (e.g. faculty->major or role->cohort) */
        var observer = new MutationObserver(function () {
            wrap.style.display = select.style.display === 'none' ? 'none' : '';
            syncOptions();
        });
        observer.observe(select, { attributes: true, childList: true, subtree: true });

        syncOptions();
    }

    function initModernSelects() {
        document.querySelectorAll('select.form-control, .field select').forEach(buildCustomSelect);
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.kw-select-wrap')) {
            document.querySelectorAll('.kw-select-wrap.open').forEach(function (el) {
                el.classList.remove('open');
                var t = el.querySelector('.kw-select-trigger');
                if (t) { t.setAttribute('aria-expanded', 'false'); }
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.kw-select-wrap.open').forEach(function (el) {
                el.classList.remove('open');
            });
        }
    });

    /* =====================================================
       2. MODERN SWEETALERT2 CONFIRMATION FOR FORMS
       ===================================================== */
    window.kwConfirm = function (opts) {
        var title = opts.title || 'Konfirmasi Tindakan';
        var text = opts.text || 'Apakah Anda yakin ingin melanjutkan?';
        var confirmText = opts.confirmText || 'Ya, Lanjutkan';
        var cancelText = opts.cancelText || 'Batal';
        var icon = opts.icon || 'warning';

        if (window.Swal) {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                iconColor: icon === 'question' ? '#7A1B28' : '#D97706',
                showCancelButton: true,
                reverseButtons: true,
                buttonsStyling: false,
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                customClass: {
                    popup: 'kw-swal-popup',
                    title: 'kw-swal-title',
                    htmlContainer: 'kw-swal-html',
                    actions: 'kw-swal-actions',
                    confirmButton: 'kw-swal-confirm',
                    cancelButton: 'kw-swal-cancel'
                }
            }).then(function (result) {
                if (result.isConfirmed && typeof opts.onConfirm === 'function') {
                    opts.onConfirm();
                }
            });
        } else if (window.confirm(text)) {
            if (typeof opts.onConfirm === 'function') {
                opts.onConfirm();
            }
        }
    };

    function initConfirmForms() {
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.dataset || !form.dataset.confirm || form.dataset.confirmed === '1') {
                return;
            }
            e.preventDefault();
            window.kwConfirm({
                title: form.dataset.confirmTitle || 'Konfirmasi Tindakan',
                text: form.dataset.confirm,
                confirmText: form.dataset.confirmOk || 'Ya, Lanjutkan',
                icon: 'warning',
                onConfirm: function () {
                    form.dataset.confirmed = '1';
                    form.submit();
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initModernSelects();
            initConfirmForms();
        });
    } else {
        initModernSelects();
        initConfirmForms();
    }
})();
