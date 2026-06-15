<script>
    (() => {
        const storageKey = 'agenda-salao-theme';

        function updateButtons(theme) {
            document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                const isDark = theme === 'dark';
                const icon = button.querySelector('[data-theme-icon]');
                const label = button.querySelector('[data-theme-label]');

                if (icon) {
                    icon.textContent = isDark ? '☾' : '☀';
                }

                if (label) {
                    label.textContent = isDark ? 'Escuro' : 'Claro';
                }

                button.setAttribute('aria-label', isDark ? 'Ativar modo claro' : 'Ativar modo escuro');
                button.setAttribute('aria-pressed', String(!isDark));
            });
        }

        function applyTheme(theme, persist = false) {
            const selectedTheme = theme === 'light' ? 'light' : 'dark';

            document.documentElement.dataset.theme = selectedTheme;
            document.documentElement.style.colorScheme = selectedTheme;
            updateButtons(selectedTheme);

            if (persist) {
                try {
                    localStorage.setItem(storageKey, selectedTheme);
                } catch {
                    // O tema segue ativo mesmo quando o navegador bloqueia o armazenamento.
                }
            }
        }

        let savedTheme = 'dark';

        try {
            savedTheme = localStorage.getItem(storageKey) || 'dark';
        } catch {
            savedTheme = 'dark';
        }

        applyTheme(savedTheme);

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-theme-toggle]');

            if (! button) {
                return;
            }

            const nextTheme = document.documentElement.dataset.theme === 'dark'
                ? 'light'
                : 'dark';

            applyTheme(nextTheme, true);
        });

        const refreshButtons = () => {
            updateButtons(document.documentElement.dataset.theme || 'dark');
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', refreshButtons, { once: true });
        } else {
            refreshButtons();
        }

        window.AgendaTheme = {
            apply: (theme) => applyTheme(theme, true),
            toggle: () => {
                const nextTheme = document.documentElement.dataset.theme === 'dark'
                    ? 'light'
                    : 'dark';

                applyTheme(nextTheme, true);
            },
        };
    })();
</script>
