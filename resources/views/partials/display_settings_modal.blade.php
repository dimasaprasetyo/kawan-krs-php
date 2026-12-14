<!-- MODAL PENGATURAN TAMPILAN & AKSESIBILITAS -->
<div class="modal-backdrop" id="modalDisplaySettings" role="dialog" aria-labelledby="displaySettingsTitle" aria-modal="true">
    <div class="modal-dialog" style="max-width: 480px;">
        <div class="modal-header">
            <div>
                <h3 id="displaySettingsTitle" style="font-size: 1.125rem; font-weight: 800; color: var(--slate-900);">
                    Pengaturan Tampilan
                </h3>
                <p style="font-size: 0.85rem; color: var(--slate-600); margin-top: 2px;">
                    Sesuaikan ukuran teks dan kontras agar nyaman dibaca.
                </p>
            </div>
            <button type="button" style="background: none; border: none; font-size: 22px; cursor: pointer; color: var(--slate-600); padding: 4px 8px;" onclick="closeDisplaySettings()" aria-label="Tutup">&times;</button>
        </div>

        <div class="modal-body" style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Ukuran Teks -->
            <div>
                <label class="form-label" style="font-size: 0.9rem; font-weight: 700; color: var(--slate-900); margin-bottom: 8px; display: block;">
                    Ukuran Teks
                </label>
                <div class="pref-option-grid">
                    <button type="button" class="pref-option-btn" data-pref-group="fontSize" data-pref-value="normal" onclick="setDisplayPref('fontSize', 'normal')">
                        <span style="font-size: 14px; font-weight: 700;">Aa</span>
                        <span>Normal</span>
                    </button>
                    <button type="button" class="pref-option-btn" data-pref-group="fontSize" data-pref-value="large" onclick="setDisplayPref('fontSize', 'large')">
                        <span style="font-size: 17px; font-weight: 700;">Aa</span>
                        <span>Besar</span>
                    </button>
                    <button type="button" class="pref-option-btn" data-pref-group="fontSize" data-pref-value="xlarge" onclick="setDisplayPref('fontSize', 'xlarge')">
                        <span style="font-size: 20px; font-weight: 700;">Aa</span>
                        <span>Sangat Besar</span>
                    </button>
                </div>
            </div>

            <!-- Kontras Warna -->
            <div>
                <label class="form-label" style="font-size: 0.9rem; font-weight: 700; color: var(--slate-900); margin-bottom: 8px; display: block;">
                    Kontras Warna Teks
                </label>
                <div class="pref-option-grid" style="grid-template-columns: 1fr 1fr;">
                    <button type="button" class="pref-option-btn" data-pref-group="contrast" data-pref-value="standard" onclick="setDisplayPref('contrast', 'standard')">
                        <strong>Standar</strong>
                        <span style="font-size: 0.78rem;">Nyaman untuk harian</span>
                    </button>
                    <button type="button" class="pref-option-btn" data-pref-group="contrast" data-pref-value="high" onclick="setDisplayPref('contrast', 'high')">
                        <strong>Kontras Tinggi</strong>
                        <span style="font-size: 0.78rem;">Teks lebih gelap & tegas</span>
                    </button>
                </div>
            </div>

            <!-- Kepadatan Tata Letak -->
            <div>
                <label class="form-label" style="font-size: 0.9rem; font-weight: 700; color: var(--slate-900); margin-bottom: 8px; display: block;">
                    Kepadatan Tata Letak
                </label>
                <div class="pref-option-grid" style="grid-template-columns: 1fr 1fr;">
                    <button type="button" class="pref-option-btn" data-pref-group="density" data-pref-value="comfortable" onclick="setDisplayPref('density', 'comfortable')">
                        <strong>Nyaman (Lega)</strong>
                        <span style="font-size: 0.78rem;">Jarak antar elemen lebar</span>
                    </button>
                    <button type="button" class="pref-option-btn" data-pref-group="density" data-pref-value="compact" onclick="setDisplayPref('density', 'compact')">
                        <strong>Ringkas</strong>
                        <span style="font-size: 0.78rem;">Lebih banyak data di layar</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="modal-footer" style="justify-content: space-between;">
            <button type="button" class="btn btn-outline" onclick="resetDisplayPrefs()">
                Reset Default
            </button>
            <button type="button" class="btn btn-primary" onclick="closeDisplaySettings()">
                Selesai
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const STORAGE_KEY = 'kawankrs_display_prefs';
        const DEFAULTS = { fontSize: 'normal', contrast: 'standard', density: 'comfortable' };

        function loadPrefs() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                return raw ? Object.assign({}, DEFAULTS, JSON.parse(raw)) : Object.assign({}, DEFAULTS);
            } catch (e) {
                return Object.assign({}, DEFAULTS);
            }
        }

        function applyPrefs(prefs) {
            const root = document.documentElement;
            root.setAttribute('data-font-size', prefs.fontSize);
            root.setAttribute('data-contrast', prefs.contrast);
            root.setAttribute('data-density', prefs.density);

            document.querySelectorAll('.pref-option-btn').forEach(function (btn) {
                const group = btn.getAttribute('data-pref-group');
                const val = btn.getAttribute('data-pref-value');
                if (prefs[group] === val) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        window.openDisplaySettings = function () {
            applyPrefs(loadPrefs());
            const modal = document.getElementById('modalDisplaySettings');
            if (modal) modal.classList.add('show');
        };

        window.closeDisplaySettings = function () {
            const modal = document.getElementById('modalDisplaySettings');
            if (modal) modal.classList.remove('show');
        };

        window.setDisplayPref = function (key, value) {
            const prefs = loadPrefs();
            prefs[key] = value;
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
            } catch (e) {}
            applyPrefs(prefs);
        };

        window.resetDisplayPrefs = function () {
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch (e) {}
            applyPrefs(Object.assign({}, DEFAULTS));
        };

        document.addEventListener('DOMContentLoaded', function () {
            applyPrefs(loadPrefs());
        });
    })();
</script>
