/**
 * Sistema de Gerenciamento de Cookies - 101 Notícias
 * Conformidade com LGPD (Brasil) e GDPR (Europa)
 */

const CookieConsent = {
    // Configurações
    config: {
        cookieName: 'noticiasvale_cookie_consent',
        cookieExpiry: 365, // dias
        categories: {
            necessary: {
                name: 'Necessários',
                description: 'Cookies essenciais para o funcionamento do site. Não podem ser desativados.',
                required: true,
                enabled: true
            },
            analytics: {
                name: 'Análise e Performance',
                description: 'Cookies que nos ajudam a entender como os visitantes interagem com o site, coletando informações de forma anônima.',
                required: false,
                enabled: false
            },
            preferences: {
                name: 'Preferências',
                description: 'Cookies que permitem que o site lembre suas escolhas (como tema escuro/claro).',
                required: false,
                enabled: false
            }
        }
    },

    // Verificar se já existe consentimento
    hasConsent() {
        return localStorage.getItem(this.config.cookieName) !== null;
    },

    // Obter preferências salvas
    getPreferences() {
        const saved = localStorage.getItem(this.config.cookieName);
        if (!saved) return null;

        try {
            return JSON.parse(saved);
        } catch (e) {
            return null;
        }
    },

    // Salvar preferências
    savePreferences(preferences) {
        const data = {
            timestamp: new Date().toISOString(),
            preferences: preferences,
            version: '1.0'
        };

        localStorage.setItem(this.config.cookieName, JSON.stringify(data));

        // Aplicar preferências
        this.applyPreferences(preferences);
    },

    // Aplicar preferências de cookies
    applyPreferences(preferences) {
        // Necessários (sempre ativo)
        this.enableNecessaryCookies();

        // Analytics
        if (preferences.analytics) {
            this.enableAnalytics();
        } else {
            this.disableAnalytics();
        }

        // Preferências
        if (preferences.preferences) {
            this.enablePreferences();
        }
    },

    // Habilitar cookies necessários (tema, sessão admin, etc)
    enableNecessaryCookies() {
        // Cookies necessários já estão sendo usados:
        // - theme (localStorage)
        // - admin session (PHP session)
        console.log('✓ Cookies necessários habilitados');
    },

    // Habilitar analytics
    enableAnalytics() {
        console.log('✓ Analytics habilitado');

        // Aqui você pode adicionar Google Analytics, Matomo, etc
        // Exemplo Google Analytics:
        /*
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
        */
    },

    // Desabilitar analytics
    disableAnalytics() {
        console.log('✗ Analytics desabilitado');

        // Remover scripts de analytics se existirem
        if (window.gtag) {
            window['ga-disable-GA_MEASUREMENT_ID'] = true;
        }
    },

    // Habilitar preferências (tema dark/light)
    enablePreferences() {
        console.log('✓ Cookies de preferências habilitados');
        // Tema já está implementado com localStorage
    },

    // Aceitar todos os cookies
    acceptAll() {
        const preferences = {
            necessary: true,
            analytics: true,
            preferences: true
        };

        this.savePreferences(preferences);
        this.hideBanner();
        this.showNotification('Preferências salvas com sucesso!');
    },

    // Rejeitar cookies opcionais
    rejectOptional() {
        const preferences = {
            necessary: true,
            analytics: false,
            preferences: false
        };

        this.savePreferences(preferences);
        this.hideBanner();
        this.showNotification('Apenas cookies necessários serão usados.');
    },

    // Salvar preferências personalizadas
    saveCustomPreferences() {
        const preferences = {
            necessary: true, // Sempre true
            analytics: document.getElementById('cookie-analytics')?.checked || false,
            preferences: document.getElementById('cookie-preferences')?.checked || false
        };

        this.savePreferences(preferences);
        this.hideModal();
        this.hideBanner();
        this.showNotification('Suas preferências foram salvas!');
    },

    // Mostrar banner
    showBanner() {
        if (this.hasConsent()) return;

        const banner = document.getElementById('cookie-banner');
        if (banner) {
            banner.style.display = 'block';
            setTimeout(() => {
                banner.classList.add('show');
            }, 100);
        }
    },

    // Esconder banner
    hideBanner() {
        const banner = document.getElementById('cookie-banner');
        if (banner) {
            banner.classList.remove('show');
            setTimeout(() => {
                banner.style.display = 'none';
            }, 300);
        }
    },

    // Mostrar modal de configurações
    showModal() {
        const modal = document.getElementById('cookie-modal');
        if (modal) {
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.classList.add('show');
            }, 10);

            // Carregar preferências atuais
            const current = this.getPreferences();
            if (current) {
                document.getElementById('cookie-analytics').checked = current.preferences.analytics;
                document.getElementById('cookie-preferences').checked = current.preferences.preferences;
            }
        }
    },

    // Esconder modal
    hideModal() {
        const modal = document.getElementById('cookie-modal');
        if (modal) {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }
    },

    // Mostrar notificação
    showNotification(message) {
        // Remover notificação existente
        const existing = document.querySelector('.cookie-notification');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.className = 'cookie-notification';
        notification.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 10);

        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    },

    // Revogar consentimento
    revokeConsent() {
        if (confirm('Tem certeza que deseja revogar seu consentimento? Você precisará fazer novas escolhas sobre cookies.')) {
            localStorage.removeItem(this.config.cookieName);
            this.disableAnalytics();
            window.location.reload();
        }
    },

    // Criar elementos HTML
    createElements() {
        // Banner de cookies
        const banner = document.createElement('div');
        banner.id = 'cookie-banner';
        banner.className = 'cookie-banner';
        banner.innerHTML = `
            <div class="cookie-banner-content">
                <div class="cookie-banner-text">
                    <i class="fas fa-cookie-bite cookie-icon"></i>
                    <div>
                        <h3>Este site usa cookies</h3>
                        <p>Usamos cookies para melhorar sua experiência, analisar o tráfego do site e personalizar conteúdo. Você pode escolher quais cookies aceitar.</p>
                    </div>
                </div>
                <div class="cookie-banner-actions">
                    <button class="cookie-btn cookie-btn-secondary" onclick="CookieConsent.showModal()">
                        <i class="fas fa-cog"></i> Configurar
                    </button>
                    <button class="cookie-btn cookie-btn-secondary" onclick="CookieConsent.rejectOptional()">
                        Apenas Necessários
                    </button>
                    <button class="cookie-btn cookie-btn-primary" onclick="CookieConsent.acceptAll()">
                        <i class="fas fa-check"></i> Aceitar Todos
                    </button>
                </div>
            </div>
        `;

        // Modal de configurações
        const modal = document.createElement('div');
        modal.id = 'cookie-modal';
        modal.className = 'cookie-modal';
        modal.innerHTML = `
            <div class="cookie-modal-content">
                <div class="cookie-modal-header">
                    <h2><i class="fas fa-shield-alt"></i> Configurações de Privacidade</h2>
                    <button class="cookie-modal-close" onclick="CookieConsent.hideModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="cookie-modal-body">
                    <p class="cookie-intro">
                        Respeitamos sua privacidade e estamos comprometidos com a transparência.
                        Escolha quais tipos de cookies você deseja aceitar.
                    </p>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <div class="cookie-category-title">
                                <i class="fas fa-lock"></i>
                                <h3>Cookies Necessários</h3>
                                <span class="cookie-badge required">Obrigatório</span>
                            </div>
                            <label class="cookie-switch">
                                <input type="checkbox" checked disabled>
                                <span class="cookie-slider"></span>
                            </label>
                        </div>
                        <p class="cookie-category-desc">
                            Estes cookies são essenciais para o funcionamento do site. Incluem cookies de sessão,
                            autenticação do painel administrativo e preferências básicas de navegação.
                        </p>
                    </div>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <div class="cookie-category-title">
                                <i class="fas fa-chart-line"></i>
                                <h3>Análise e Performance</h3>
                            </div>
                            <label class="cookie-switch">
                                <input type="checkbox" id="cookie-analytics">
                                <span class="cookie-slider"></span>
                            </label>
                        </div>
                        <p class="cookie-category-desc">
                            Estes cookies nos ajudam a entender como os visitantes interagem com nosso site,
                            coletando informações de forma anônima sobre páginas visitadas e tempo de permanência.
                        </p>
                    </div>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <div class="cookie-category-title">
                                <i class="fas fa-sliders-h"></i>
                                <h3>Preferências</h3>
                            </div>
                            <label class="cookie-switch">
                                <input type="checkbox" id="cookie-preferences">
                                <span class="cookie-slider"></span>
                            </label>
                        </div>
                        <p class="cookie-category-desc">
                            Cookies que permitem que o site lembre suas escolhas, como tema escuro/claro,
                            preferências de visualização e outras personalizações.
                        </p>
                    </div>

                    <div class="cookie-policy-link">
                        <i class="fas fa-info-circle"></i>
                        <p>Para mais informações, consulte nossa <a href="politica-privacidade.php" target="_blank">Política de Privacidade</a> e <a href="termos-uso.php" target="_blank">Termos de Uso</a>.</p>
                    </div>
                </div>

                <div class="cookie-modal-footer">
                    <button class="cookie-btn cookie-btn-secondary" onclick="CookieConsent.rejectOptional()">
                        Apenas Necessários
                    </button>
                    <button class="cookie-btn cookie-btn-primary" onclick="CookieConsent.saveCustomPreferences()">
                        <i class="fas fa-save"></i> Salvar Preferências
                    </button>
                </div>
            </div>
        `;

        // Botão de gerenciar cookies (sempre visível no footer)
        const manageButton = document.createElement('button');
        manageButton.id = 'cookie-manage-btn';
        manageButton.className = 'cookie-manage-btn';
        manageButton.innerHTML = '<i class="fas fa-cookie-bite"></i>';
        manageButton.title = 'Gerenciar Cookies';
        manageButton.onclick = () => this.showModal();

        // Adicionar ao DOM
        document.body.appendChild(banner);
        document.body.appendChild(modal);
        document.body.appendChild(manageButton);
    },

    // Inicializar
    init() {
        // Criar elementos HTML
        this.createElements();

        // Verificar se já tem consentimento
        const preferences = this.getPreferences();

        if (preferences) {
            // Aplicar preferências existentes
            this.applyPreferences(preferences.preferences);
        } else {
            // Mostrar banner após 1 segundo
            setTimeout(() => {
                this.showBanner();
            }, 1000);
        }
    }
};

// Inicializar quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => CookieConsent.init());
} else {
    CookieConsent.init();
}

// Expor globalmente para acesso fácil
window.CookieConsent = CookieConsent;
