// DOM Elements
const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');
const searchBtn = document.querySelector('.search-btn');
const filterTabs = document.querySelectorAll('.filter-tab');
const newsCards = document.querySelectorAll('.news-card');
const loadMoreBtn = document.querySelector('.load-more-btn');
const newsletterForm = document.querySelector('.newsletter-form');

// Mobile Menu Toggle
menuToggle?.addEventListener('click', () => {
    navLinks.classList.toggle('mobile-active');
    menuToggle.classList.toggle('active');
    
    // Toggle icon
    const icon = menuToggle.querySelector('i');
    if (menuToggle.classList.contains('active')) {
        icon.className = 'fas fa-times';
    } else {
        icon.className = 'fas fa-bars';
    }
});

// Search functionality
searchBtn?.addEventListener('click', () => {
    // Create search overlay
    const searchOverlay = document.createElement('div');
    searchOverlay.className = 'search-overlay';
    searchOverlay.innerHTML = `
        <div class="search-container">
            <div class="search-header">
                <input type="text" class="search-input" placeholder="Digite sua busca..." autofocus>
                <button class="search-close"><i class="fas fa-times"></i></button>
            </div>
            <div class="search-results">
                <p class="search-placeholder">Digite para começar a buscar...</p>
            </div>
        </div>
    `;
    
    document.body.appendChild(searchOverlay);
    document.body.style.overflow = 'hidden';
    
    // Search close functionality
    const searchClose = searchOverlay.querySelector('.search-close');
    searchClose.addEventListener('click', () => {
        document.body.removeChild(searchOverlay);
        document.body.style.overflow = 'auto';
    });
    
    // Close on overlay click
    searchOverlay.addEventListener('click', (e) => {
        if (e.target === searchOverlay) {
            document.body.removeChild(searchOverlay);
            document.body.style.overflow = 'auto';
        }
    });
    
    // Escape key to close
    document.addEventListener('keydown', function escapeHandler(e) {
        if (e.key === 'Escape') {
            if (document.body.contains(searchOverlay)) {
                document.body.removeChild(searchOverlay);
                document.body.style.overflow = 'auto';
            }
            document.removeEventListener('keydown', escapeHandler);
        }
    });
    
    // Search input functionality with real search
    const searchInput = searchOverlay.querySelector('.search-input');
    const searchResults = searchOverlay.querySelector('.search-results');
    let searchTimeout;
    
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.trim();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        if (query.length === 0) {
            searchResults.innerHTML = '<p class="search-placeholder">Digite para começar a buscar...</p>';
            return;
        }
        
        if (query.length < 2) {
            searchResults.innerHTML = '<p class="search-placeholder">Digite pelo menos 2 caracteres...</p>';
            return;
        }
        
        // Show loading
        searchResults.innerHTML = `
            <div class="search-loading">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Buscando...</p>
            </div>
        `;
        
        // Debounce search (wait 500ms after user stops typing)
        searchTimeout = setTimeout(() => {
            performSearch(query, searchResults);
        }, 500);
    });
    
    // Handle Enter key for immediate search
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                clearTimeout(searchTimeout);
                performSearch(query, searchResults);
            }
        }
    });
});

// Function to perform actual search
async function performSearch(query, resultsContainer) {
    try {
        const response = await fetch(`search.php?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.results && data.results.length > 0) {
            let resultsHTML = `
                <div class="search-summary">
                    <p><strong>${data.total}</strong> resultado(s) encontrado(s) para "<em>${data.query}</em>"</p>
                </div>
            `;
            
            data.results.forEach(article => {
                const imageHtml = article.images && article.images.length > 0 
                    ? `<img src="uploads/${article.images[0].filename}" alt="${article.title}" class="search-result-image">`
                    : '<div class="search-result-no-image"><i class="fas fa-newspaper"></i></div>';
                
                const date = new Date(article.created_at).toLocaleDateString('pt-BR');
                
                resultsHTML += `
                    <div class="search-result-item" onclick="window.open('news.php?slug=${article.slug}', '_blank')">
                        <div class="search-result-content">
                            <div class="search-result-meta">
                                <span class="search-category">${article.category}</span>
                                <span class="search-date">${date}</span>
                                <span class="search-views">${article.views} visualizações</span>
                            </div>
                            <h4 class="search-result-title">${article.highlighted_title}</h4>
                            <p class="search-result-excerpt">${article.highlighted_excerpt}</p>
                            <div class="search-result-footer">
                                <span class="search-author">Por ${article.author}</span>
                                <div class="search-highlights">
                                    ${article.highlights.map(h => `<span class="highlight-tag">${getHighlightLabel(h)}</span>`).join('')}
                                </div>
                            </div>
                        </div>
                        ${imageHtml}
                    </div>
                `;
            });
            
            resultsContainer.innerHTML = resultsHTML;
        } else {
            resultsContainer.innerHTML = `
                <div class="search-no-results">
                    <i class="fas fa-search"></i>
                    <h3>Nenhum resultado encontrado</h3>
                    <p>Não encontramos notícias para "<em>${query}</em>"</p>
                    <p class="search-suggestions">Tente:</p>
                    <ul class="search-suggestions-list">
                        <li>Verificar a ortografia</li>
                        <li>Usar palavras-chave diferentes</li>
                        <li>Termos mais gerais</li>
                    </ul>
                </div>
            `;
        }
    } catch (error) {
        console.error('Search error:', error);
        resultsContainer.innerHTML = `
            <div class="search-error">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Erro ao realizar a busca. Tente novamente.</p>
            </div>
        `;
    }
}

// Helper function to get highlight labels
function getHighlightLabel(highlight) {
    const labels = {
        'title': 'Título',
        'excerpt': 'Resumo',
        'content': 'Conteúdo',
        'category': 'Categoria',
        'author': 'Autor'
    };
    return labels[highlight] || highlight;
}

// Função para formatar data
function timeAgo(datetime) {
    const now = new Date();
    const past = new Date(datetime);
    const diff = Math.floor((now - past) / 1000);

    if (diff < 60) return 'Agora';
    if (diff < 3600) return Math.floor(diff / 60) + 'min';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h';
    if (diff < 2592000) return Math.floor(diff / 86400) + 'd';
    return Math.floor(diff / 2592000) + ' meses atrás';
}

// Função para carregar notícias de uma categoria específica
async function loadCategoryNews(category) {
    const newsGrid = document.querySelector('.news-grid');
    const loadMoreBtn = document.querySelector('.load-more-btn');

    if (!newsGrid) return;

    // Adicionar classe de carregamento
    newsGrid.classList.add('filtering');
    newsGrid.style.opacity = '0.5';

    try {
        // Construir URL da API
        let apiUrl = 'api/news.php?limit=8&offset=0';
        if (category && category !== 'Todas') {
            apiUrl += `&category=${encodeURIComponent(category)}`;
        }

        const response = await fetch(apiUrl);
        const data = await response.json();

        if (data.status === 'success' && data.data.news) {
            const news = data.data.news;

            // Limpar grid
            newsGrid.innerHTML = '';

            if (news.length > 0) {
                // Adicionar notícias ao grid
                news.forEach((article, index) => {
                    const newCard = document.createElement('article');
                    newCard.className = 'news-card';
                    newCard.setAttribute('data-category', article.category);
                    newCard.setAttribute('onclick', `location.href='news.php?id=${article.id}'`);
                    newCard.style.cursor = 'pointer';
                    // Animation removed for better mobile performance

                    const imageHtml = article.images && article.images.length > 0
                        ? `<img src="uploads/${article.images[0].filename}" alt="${article.title}">`
                        : `<div class="image-placeholder"><i class="fas fa-image"></i></div>`;

                    newCard.innerHTML = `
                        <div class="card-image">
                            ${imageHtml}
                        </div>
                        <div class="card-content">
                            <span class="category">${article.category}</span>
                            <h3 class="card-title">${article.title}</h3>
                            <p class="card-excerpt">${article.excerpt}</p>
                            <div class="card-meta">
                                <span class="author">${article.author}</span>
                                <span class="date">${timeAgo(article.created_at)}</span>
                            </div>
                        </div>
                    `;

                    newsGrid.appendChild(newCard);
                });

                // Mostrar ou esconder botão "Carregar mais"
                if (loadMoreBtn) {
                    if (data.data.pagination.current_page < data.data.pagination.total_pages) {
                        loadMoreBtn.style.display = 'block';
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                }

                // Esconder mensagem de "sem resultados"
                showNoResultsMessage(false, category);
            } else {
                // Nenhuma notícia encontrada
                showNoResultsMessage(true, category);
                if (loadMoreBtn) {
                    loadMoreBtn.style.display = 'none';
                }
            }
        } else {
            // Erro na resposta
            showNoResultsMessage(true, category);
            if (loadMoreBtn) {
                loadMoreBtn.style.display = 'none';
            }
        }
    } catch (error) {
        console.error('Erro ao carregar notícias da categoria:', error);
        // Mostrar mensagem de erro
        newsGrid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #ef4444;">
                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3>Erro ao carregar notícias</h3>
                <p>Não foi possível carregar as notícias. Tente novamente.</p>
            </div>
        `;
        if (loadMoreBtn) {
            loadMoreBtn.style.display = 'none';
        }
    } finally {
        // Remover classe de carregamento
        setTimeout(() => {
            newsGrid.classList.remove('filtering');
            newsGrid.style.opacity = '1';
        }, 500);
    }
}

// Filter tabs functionality
filterTabs.forEach(tab => {
    tab.addEventListener('click', async (e) => {
        e.preventDefault(); // Prevent any default behavior

        // Remove active class from all tabs
        filterTabs.forEach(t => t.classList.remove('active'));

        // Add active class to clicked tab
        tab.classList.add('active');

        // Reset offset when changing category filter
        currentOffset = 8;

        // Get category from data attribute or text content
        const category = tab.getAttribute('data-category') || tab.textContent.trim();

        // Fetch and display news for the selected category
        await loadCategoryNews(category);
    });
});

// Function to show/hide no results message
function showNoResultsMessage(show, category) {
    const newsGrid = document.querySelector('.news-grid');
    let noResultsDiv = document.querySelector('.no-results-message');
    
    if (show) {
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.className = 'no-results-message';
            noResultsDiv.style.cssText = `
                grid-column: 1 / -1;
                text-align: center;
                padding: 3rem;
                color: #6b7280;
            `;
            newsGrid.appendChild(noResultsDiv);
        }
        
        noResultsDiv.innerHTML = `
            <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; color: #d1d5db;"></i>
            <h3>Nenhuma notícia encontrada</h3>
            <p>Não há notícias na categoria "${category}" no momento.</p>
        `;
        noResultsDiv.style.display = 'block';
    } else {
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }
}

// Load more functionality
let currentOffset = 8; // Já temos 8 notícias carregadas inicialmente

// Função para obter IDs das notícias já exibidas
function getDisplayedNewsIds() {
    const newsCards = document.querySelectorAll('.news-card[onclick]');
    const ids = [];
    newsCards.forEach(card => {
        const onclick = card.getAttribute('onclick');
        const match = onclick.match(/id=([^']+)/);
        if (match) {
            ids.push(match[1]);
        }
    });
    return ids;
}

loadMoreBtn?.addEventListener('click', async () => {
    loadMoreBtn.textContent = 'Carregando...';
    loadMoreBtn.disabled = true;

    try {
        // Obter categoria ativa atual
        const activeFilter = document.querySelector('.filter-tab.active');
        const activeCategory = activeFilter ? (activeFilter.dataset.category || activeFilter.textContent.trim()) : 'Todas';

        // Construir URL da API
        let apiUrl = `api/news.php?limit=8&offset=${currentOffset}`;
        if (activeCategory && activeCategory !== 'Todas') {
            apiUrl += `&category=${encodeURIComponent(activeCategory)}`;
        }

        const response = await fetch(apiUrl);
        const data = await response.json();

        if (data.status === 'success' && data.data.news.length > 0) {
            const newsGrid = document.querySelector('.news-grid');
            const displayedIds = getDisplayedNewsIds();

            // Filtrar apenas notícias que não estão sendo exibidas
            const newNews = data.data.news.filter(news => !displayedIds.includes(news.id));

            if (newNews.length > 0) {
                newNews.forEach(news => {
                    const newCard = document.createElement('article');
                    newCard.className = 'news-card';
                    // Animation removed for better mobile performance
                    newCard.setAttribute('data-category', news.category);
                    newCard.setAttribute('onclick', `location.href='news.php?id=${news.id}'`);
                    newCard.style.cursor = 'pointer';

                    const imageHtml = news.images && news.images.length > 0
                        ? `<img src="uploads/${news.images[0].filename}" alt="${news.title}">`
                        : `<div class="image-placeholder"><i class="fas fa-image"></i></div>`;

                    newCard.innerHTML = `
                        <div class="card-image">
                            ${imageHtml}
                        </div>
                        <div class="card-content">
                            <span class="category">${news.category}</span>
                            <h3 class="card-title">${news.title}</h3>
                            <p class="card-excerpt">${news.excerpt}</p>
                            <div class="card-meta">
                                <span class="author">${news.author}</span>
                                <span class="date">${timeAgo(news.created_at)}</span>
                            </div>
                        </div>
                    `;

                    newsGrid.appendChild(newCard);
                });

                currentOffset += newNews.length;

                // Verificar se há mais notícias para carregar
                if (data.data.pagination.current_page >= data.data.pagination.total_pages) {
                    loadMoreBtn.style.display = 'none';
                }
            } else {
                // Todas as notícias já foram carregadas
                loadMoreBtn.style.display = 'none';
            }
        } else {
            // Não há mais notícias
            loadMoreBtn.style.display = 'none';
        }

    } catch (error) {
        console.error('Erro ao carregar mais notícias:', error);
        loadMoreBtn.textContent = 'Erro ao carregar';
        setTimeout(() => {
            loadMoreBtn.textContent = 'Carregar mais notícias';
            loadMoreBtn.disabled = false;
        }, 2000);
        return;
    }

    loadMoreBtn.textContent = 'Carregar mais notícias';
    loadMoreBtn.disabled = false;
});

// Newsletter form
newsletterForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const emailInput = newsletterForm.querySelector('input[type="email"]');
    const submitBtn = newsletterForm.querySelector('button[type="submit"]');
    const email = emailInput.value.trim();
    
    if (email) {
        submitBtn.textContent = 'Cadastrando...';
        submitBtn.disabled = true;
        
        // Simulate newsletter subscription
        setTimeout(() => {
            // Show success message
            const successMessage = document.createElement('div');
            successMessage.className = 'newsletter-success';
            successMessage.innerHTML = `
                <i class="fas fa-check-circle"></i>
                <p>Obrigado! Você foi cadastrado com sucesso.</p>
            `;
            
            newsletterForm.replaceWith(successMessage);
            
            // Reset after 3 seconds (for demo purposes)
            setTimeout(() => {
                successMessage.replaceWith(newsletterForm);
                emailInput.value = '';
                submitBtn.textContent = 'Assinar';
                submitBtn.disabled = false;
            }, 3000);
        }, 1000);
    }
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add click handlers to news cards and trending items
document.querySelectorAll('.news-card, .trending-item, .popular-item').forEach(item => {
    item.addEventListener('click', () => {
        // In a real application, this would navigate to the full article
        console.log('Navigate to article:', item.querySelector('h3, h4').textContent);
        
        // Add a subtle feedback animation
        item.style.transform = 'scale(0.98)';
        setTimeout(() => {
            item.style.transform = '';
        }, 150);
    });
});

// Header scroll effect
let lastScrollTop = 0;
const header = document.querySelector('.header');

window.addEventListener('scroll', () => {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    if (scrollTop > lastScrollTop && scrollTop > 100) {
        // Scrolling down
        header.style.transform = 'translateY(-100%)';
    } else {
        // Scrolling up
        header.style.transform = 'translateY(0)';
    }
    
    lastScrollTop = scrollTop;
});

// Fade-in animation disabled for better mobile performance
// Cards will appear immediately without scroll animations
/*
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all cards and widgets
document.querySelectorAll('.news-card, .widget, .trending-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});
*/

// Theme toggle (bonus feature)
const createThemeToggle = () => {
    const themeToggle = document.createElement('button');
    themeToggle.className = 'theme-toggle';
    themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    themeToggle.setAttribute('aria-label', 'Alternar tema');
    
    document.querySelector('.header-actions').insertBefore(themeToggle, searchBtn);
    
    themeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-theme');
        const isDark = document.body.classList.contains('dark-theme');
        
        themeToggle.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        
        // Save preference
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
    
    // Load saved theme
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }
};

// Initialize theme toggle
createThemeToggle();

// Add CSS for additional functionality
const additionalStyles = `
<style>
.search-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    z-index: 1000;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding-top: 10vh;
}

.search-container {
    background: white;
    width: 90%;
    max-width: 600px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.search-header {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #e5e7eb;
}

.search-input {
    flex: 1;
    border: none;
    font-size: 1.25rem;
    padding: 0.5rem;
    outline: none;
}

.search-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #6b7280;
    padding: 0.5rem;
}

.search-results {
    max-height: 400px;
    overflow-y: auto;
    padding: 1rem;
}

.search-placeholder {
    text-align: center;
    color: #9ca3af;
    font-style: italic;
}

.search-result-item {
    padding: 1rem;
    border-bottom: 1px solid #f3f4f6;
    cursor: pointer;
    transition: background 0.3s ease;
}

.search-result-item:hover {
    background: #f8fafc;
}

.newsletter-success {
    text-align: center;
    padding: 2rem;
    color: #059669;
}

.newsletter-success i {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.nav-links.mobile-active {
    display: flex;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    flex-direction: column;
    padding: 1rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.theme-toggle {
    background: none;
    border: none;
    font-size: 1.2rem;
    color: #4b5563;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.theme-toggle:hover {
    background: #f3f4f6;
    color: #2563eb;
}

.header {
    transition: transform 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}


@media (max-width: 768px) {
    .search-container {
        width: 95%;
    }
    
    .nav-links.mobile-active {
        display: flex;
    }
}
</style>
`;

document.head.insertAdjacentHTML('beforeend', additionalStyles);

// Weather functionality
const WeatherAPI = {
    // Using Open-Meteo API - completely free, no API key required
    BASE_URL: 'https://api.open-meteo.com/v1/forecast',
    
    // Cities in the Cândido de Abreu region
    cities: [
        { name: 'Cândido de Abreu', coords: { lat: -24.5633, lon: -51.3439 } },
        { name: 'Ivaiporã', coords: { lat: -24.2349, lon: -51.6783 } },
        { name: 'São João do Ivaí', coords: { lat: -24.0825, lon: -51.4542 } }
    ],
    
    // Weather icon mapping for Open-Meteo weather codes
    getWeatherIconFromCode(weatherCode) {
        // Open-Meteo weather code mapping
        const iconMap = {
            0: 'fas fa-sun',                // Clear sky
            1: 'fas fa-cloud-sun',          // Mainly clear
            2: 'fas fa-cloud-sun',          // Partly cloudy
            3: 'fas fa-cloud',              // Overcast
            45: 'fas fa-smog',              // Fog
            48: 'fas fa-smog',              // Depositing rime fog
            51: 'fas fa-cloud-drizzle',     // Light drizzle
            53: 'fas fa-cloud-drizzle',     // Moderate drizzle
            55: 'fas fa-cloud-drizzle',     // Dense drizzle
            56: 'fas fa-cloud-drizzle',     // Light freezing drizzle
            57: 'fas fa-cloud-drizzle',     // Dense freezing drizzle
            61: 'fas fa-cloud-rain',        // Slight rain
            63: 'fas fa-cloud-rain',        // Moderate rain
            65: 'fas fa-cloud-rain',        // Heavy rain
            66: 'fas fa-cloud-rain',        // Light freezing rain
            67: 'fas fa-cloud-rain',        // Heavy freezing rain
            71: 'fas fa-snowflake',         // Slight snow fall
            73: 'fas fa-snowflake',         // Moderate snow fall
            75: 'fas fa-snowflake',         // Heavy snow fall
            77: 'fas fa-snowflake',         // Snow grains
            80: 'fas fa-cloud-showers-heavy', // Slight rain showers
            81: 'fas fa-cloud-showers-heavy', // Moderate rain showers
            82: 'fas fa-cloud-showers-heavy', // Violent rain showers
            85: 'fas fa-snowflake',         // Slight snow showers
            86: 'fas fa-snowflake',         // Heavy snow showers
            95: 'fas fa-bolt',              // Thunderstorm
            96: 'fas fa-bolt',              // Thunderstorm with slight hail
            99: 'fas fa-bolt',              // Thunderstorm with heavy hail
        };
        
        return iconMap[weatherCode] || 'fas fa-cloud';
    },
    
    // Get weather description from code
    getWeatherDescription(weatherCode) {
        const descriptions = {
            0: 'Céu limpo',
            1: 'Principalmente limpo',
            2: 'Parcialmente nublado', 
            3: 'Nublado',
            45: 'Neblina',
            48: 'Neblina com geada',
            51: 'Garoa leve',
            53: 'Garoa moderada',
            55: 'Garoa intensa',
            56: 'Garoa gelada leve',
            57: 'Garoa gelada intensa',
            61: 'Chuva leve',
            63: 'Chuva moderada',
            65: 'Chuva forte',
            66: 'Chuva gelada leve',
            67: 'Chuva gelada forte',
            71: 'Neve leve',
            73: 'Neve moderada',
            75: 'Neve forte',
            77: 'Granizo de neve',
            80: 'Pancadas de chuva leves',
            81: 'Pancadas de chuva moderadas',
            82: 'Pancadas de chuva fortes',
            85: 'Pancadas de neve leves',
            86: 'Pancadas de neve fortes',
            95: 'Tempestade',
            96: 'Tempestade com granizo leve',
            99: 'Tempestade com granizo forte'
        };
        
        return descriptions[weatherCode] || 'Tempo indefinido';
    },
    
    // Fetch weather data for a city using Open-Meteo API (free)
    async fetchWeatherData(city) {
        try {
            // Open-Meteo API - no key required, completely free
            const url = `${this.BASE_URL}?latitude=${city.coords.lat}&longitude=${city.coords.lon}&current=temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code&timezone=America/Sao_Paulo`;
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                },
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            return this.processOpenMeteoData(data);
            
        } catch (error) {
            console.error(`Error fetching weather for ${city.name}:`, error);
            throw error;
        }
    },
    
    
    // Process Open-Meteo weather data
    processOpenMeteoData(data) {
        const current = data.current;
        
        return {
            temperature: Math.round(current.temperature_2m),
            description: this.getWeatherDescription(current.weather_code),
            humidity: current.relative_humidity_2m,
            windSpeed: Math.round(current.wind_speed_10m),
            icon: this.getWeatherIconFromCode(current.weather_code)
        };
    },
    
    // Update weather card UI
    updateWeatherCard(card, weatherData) {
        const temperatureEl = card.querySelector('.temperature');
        const descriptionEl = card.querySelector('.weather-desc');
        const humidityEl = card.querySelector('.humidity');
        const windEl = card.querySelector('.wind');
        const iconEl = card.querySelector('.weather-icon i');
        
        // Add loading animation before updating
        card.style.opacity = '0.7';
        
        setTimeout(() => {
            temperatureEl.textContent = `${weatherData.temperature}°C`;
            descriptionEl.textContent = weatherData.description;
            humidityEl.textContent = `${weatherData.humidity}%`;
            windEl.textContent = `${weatherData.windSpeed} km/h`;
            iconEl.className = weatherData.icon;
            
            card.style.opacity = '1';
            card.style.transform = 'scale(1.02)';
            setTimeout(() => {
                card.style.transform = 'scale(1)';
            }, 200);
        }, 300);
    },
    
    // Update weather card with error state
    updateWeatherCardError(card, cityName) {
        const temperatureEl = card.querySelector('.temperature');
        const descriptionEl = card.querySelector('.weather-desc');
        const humidityEl = card.querySelector('.humidity');
        const windEl = card.querySelector('.wind');
        const iconEl = card.querySelector('.weather-icon i');
        
        // Add loading animation before updating
        card.style.opacity = '0.7';
        
        setTimeout(() => {
            temperatureEl.textContent = '--°C';
            descriptionEl.textContent = 'Indisponível';
            humidityEl.textContent = '--%';
            windEl.textContent = '-- km/h';
            iconEl.className = 'fas fa-exclamation-triangle';
            
            card.style.opacity = '1';
        }, 300);
    },
    
    // Initialize weather data for all cities
    async init() {
        const weatherCards = document.querySelectorAll('.weather-card');
        
        for (let i = 0; i < weatherCards.length && i < this.cities.length; i++) {
            const card = weatherCards[i];
            const city = this.cities[i];
            
            try {
                const weatherData = await this.fetchWeatherData(city);
                this.updateWeatherCard(card, weatherData);
            } catch (error) {
                console.error(`Failed to update weather for ${city.name}:`, error);
                // Show error state instead of keeping loading
                this.updateWeatherCardError(card, city.name);
            }
            
            // Small delay between requests to avoid rate limiting
            await new Promise(resolve => setTimeout(resolve, 100));
        }
    },
    
    // Auto-refresh weather data
    startAutoRefresh(intervalMinutes = 10) {
        // Initial load
        this.init();
        
        // Set up periodic refresh
        setInterval(() => {
            this.init();
        }, intervalMinutes * 60 * 1000);
    }
};

// Initialize weather when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Check if we're on a page with weather section
    if (document.querySelector('.weather-section')) {
        WeatherAPI.startAutoRefresh(10); // Refresh every 10 minutes
    }
});

// Manual refresh functionality
const addWeatherRefreshButton = () => {
    const weatherFooter = document.querySelector('.weather-footer');
    if (weatherFooter) {
        const refreshButton = document.createElement('button');
        refreshButton.innerHTML = '<i class="fas fa-sync-alt"></i> Atualizar';
        refreshButton.className = 'weather-refresh-btn';
        refreshButton.style.cssText = `
            background: linear-gradient(135deg, #6C43E7 0%, #8B5CF6 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        `;

        refreshButton.addEventListener('click', async () => {
            const icon = refreshButton.querySelector('i');
            icon.classList.add('fa-spin');
            refreshButton.disabled = true;

            await WeatherAPI.init();

            setTimeout(() => {
                icon.classList.remove('fa-spin');
                refreshButton.disabled = false;
            }, 1000);
        });

        weatherFooter.appendChild(refreshButton);
    }
};

// Add refresh button when page loads
if (document.querySelector('.weather-section')) {
    addWeatherRefreshButton();
}

// Mega-Sena API functionality
const MegaSenaAPI = {
    // API endpoints - multiple fallbacks for reliability
    endpoints: [
        'https://servicebus2.caixa.gov.br/portaldeloterias/api/megasena/',
        'https://loteriascaixa-api.herokuapp.com/api/megasena/latest',
        'https://api.loterias.com.br/megasena/latest'
    ],
    
    // Format currency in Brazilian Real
    formatCurrency(value) {
        if (!value || isNaN(value)) return 'R$ 0,00';
        
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    },
    
    // Format date to Brazilian format
    formatDate(dateString) {
        if (!dateString) return '--/--/----';
        
        try {
            let date;
            
            // Handle different date formats
            if (dateString.includes('/')) {
                // Already in Brazilian format (dd/mm/yyyy)
                const parts = dateString.split('/');
                if (parts.length === 3) {
                    date = new Date(parts[2], parts[1] - 1, parts[0]);
                }
            } else if (dateString.includes('-')) {
                // ISO format (yyyy-mm-dd)
                date = new Date(dateString + 'T00:00:00-03:00'); // Add timezone for Brazil
            } else {
                date = new Date(dateString);
            }
            
            if (isNaN(date.getTime())) {
                return '--/--/----';
            }
            
            return date.toLocaleDateString('pt-BR');
        } catch (error) {
            return '--/--/----';
        }
    },
    
    
    // Fetch real data from API
    async fetchRealData() {
        for (const endpoint of this.endpoints) {
            try {
                const response = await fetch(endpoint, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    },
                    timeout: 10000
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                // Normalize data structure (different APIs have different formats)
                return this.normalizeData(data);
                
            } catch (error) {
                console.warn(`Failed to fetch from ${endpoint}:`, error);
                continue;
            }
        }
        
        throw new Error('All API endpoints failed');
    },
    
    // Normalize data from different API formats
    normalizeData(data) {
        // Handle different API response formats
        if (data.concurso || data.numero) {
            // Normalize premiacoes/listaRateioPremio
            let premiacoes = [];
            if (data.premiacoes) {
                premiacoes = data.premiacoes;
            } else if (data.listaRateioPremio) {
                premiacoes = data.listaRateioPremio.map(item => ({
                    acertos: item.faixa === 1 ? 6 : item.faixa === 2 ? 5 : 4,
                    ganhadores: item.numeroDeGanhadores,
                    valorPremio: item.valorPremio
                }));
            } else {
                premiacoes = [
                    {
                        acertos: 6,
                        ganhadores: data.ganhadores_sena || 0,
                        valorPremio: data.valor_premio_sena || 0
                    },
                    {
                        acertos: 5,
                        ganhadores: data.ganhadores_quina || 0,
                        valorPremio: data.valor_premio_quina || 0
                    },
                    {
                        acertos: 4,
                        ganhadores: data.ganhadores_quadra || 0,
                        valorPremio: data.valor_premio_quadra || 0
                    }
                ];
            }

            return {
                concurso: data.concurso || data.numero,
                data: data.data || data.dataApuracao,
                dezenas: data.dezenas || data.listaDezenas,
                premiacoes: premiacoes,
                valorAcumulado: data.valorAcumuladoProximoConcurso || data.valorAcumulado || data.valor_acumulado || 0,
                proximoConcurso: {
                    data: data.dataProximoConcurso || null,
                    valorEstimado: data.valorEstimadoProximoConcurso || data.valor_estimado || 0
                },
                acumulou: data.acumulado !== undefined ? data.acumulado : (data.acumulou !== undefined ? data.acumulou : false)
            };
        }

        return data;
    },
    
    // Cache management
    getCachedData() {
        try {
            const cached = localStorage.getItem('megasena_cache');
            if (!cached) return null;

            const data = JSON.parse(cached);
            const now = Date.now();

            // Cache expires after 1 hour
            if (data.timestamp && (now - data.timestamp) < 3600000) {
                return data.result;
            }

            // Clear expired cache
            localStorage.removeItem('megasena_cache');
            return null;
        } catch (error) {
            return null;
        }
    },

    setCachedData(data) {
        try {
            const cacheData = {
                result: data,
                timestamp: Date.now()
            };
            localStorage.setItem('megasena_cache', JSON.stringify(cacheData));
        } catch (error) {
            console.warn('Failed to cache Mega-Sena data:', error);
        }
    },

    // Fetch Mega-Sena data with cache
    async fetchData() {
        try {
            // Try cache first
            const cachedData = this.getCachedData();
            if (cachedData) {
                console.log('Using cached Mega-Sena data');
                return cachedData;
            }

            // Fetch fresh data
            console.log('Fetching fresh Mega-Sena data...');
            const data = await this.fetchRealData();

            // Cache the result
            this.setCachedData(data);

            return data;
        } catch (error) {
            console.warn('Failed to fetch real Mega-Sena data:', error);
            throw error; // Don't use mock data, let it fail
        }
    },
    
    // Update the UI with fetched data
    updateUI(data) {
        try {
            // Hide loading
            const loading = document.getElementById('megasena-loading');
            if (loading) loading.style.display = 'none';
            
            // Update contest info
            const concursoNum = document.getElementById('concurso-num');
            const concursoDate = document.getElementById('concurso-date');
            
            if (concursoNum) concursoNum.textContent = data.concurso || '--';
            if (concursoDate) concursoDate.textContent = this.formatDate(data.data);
            
            // Update numbers
            const numberBalls = document.querySelectorAll('.number-ball');
            if (data.dezenas && data.dezenas.length === 6) {
                data.dezenas.forEach((number, index) => {
                    if (numberBalls[index]) {
                        numberBalls[index].textContent = number;
                        numberBalls[index].style.animation = `numberReveal 0.5s ease-out ${index * 0.1}s forwards`;
                    }
                });
            }
            
            // Update prizes
            if (data.premiacoes && data.premiacoes.length >= 3) {
                // Sena (6 acertos)
                const senaPrize = document.getElementById('sena-prize');
                const senaWinners = document.getElementById('sena-winners');
                if (senaPrize && senaWinners) {
                    const senaData = data.premiacoes.find(p => p.acertos === 6) || data.premiacoes[0];
                    senaPrize.textContent = this.formatCurrency(senaData.valorPremio);
                    senaWinners.textContent = `${senaData.ganhadores || 0} ganhador${(senaData.ganhadores !== 1) ? 'es' : ''}`;
                }
                
                // Quina (5 acertos)
                const quinaPrize = document.getElementById('quina-prize');
                const quinaWinners = document.getElementById('quina-winners');
                if (quinaPrize && quinaWinners) {
                    const quinaData = data.premiacoes.find(p => p.acertos === 5) || data.premiacoes[1];
                    quinaPrize.textContent = this.formatCurrency(quinaData.valorPremio);
                    quinaWinners.textContent = `${quinaData.ganhadores || 0} ganhador${(quinaData.ganhadores !== 1) ? 'es' : ''}`;
                }
                
                // Quadra (4 acertos)
                const quadraPrize = document.getElementById('quadra-prize');
                const quadraWinners = document.getElementById('quadra-winners');
                if (quadraPrize && quadraWinners) {
                    const quadraData = data.premiacoes.find(p => p.acertos === 4) || data.premiacoes[2];
                    quadraPrize.textContent = this.formatCurrency(quadraData.valorPremio);
                    quadraWinners.textContent = `${quadraData.ganhadores || 0} ganhador${(quadraData.ganhadores !== 1) ? 'es' : ''}`;
                }
            }
            
            // Update next draw
            const nextPrize = document.getElementById('next-prize');
            const nextDate = document.getElementById('next-date');
            
            if (nextPrize) {
                const nextValue = data.proximoConcurso?.valorEstimado || data.valorAcumulado || 0;
                nextPrize.textContent = this.formatCurrency(nextValue);
            }
            
            if (nextDate) {
                if (data.proximoConcurso?.data) {
                    nextDate.textContent = this.formatDate(data.proximoConcurso.data);
                } else {
                    // Estimate next draw date (usually Saturday)
                    const today = new Date();
                    const daysUntilSaturday = (6 - today.getDay() + 7) % 7;
                    if (daysUntilSaturday === 0) daysUntilSaturday = 7; // If today is Saturday, next Saturday
                    
                    const nextSaturday = new Date(today);
                    nextSaturday.setDate(today.getDate() + daysUntilSaturday);
                    nextDate.textContent = nextSaturday.toLocaleDateString('pt-BR');
                }
            }
            
        } catch (error) {
            console.error('Error updating Mega-Sena UI:', error);
            this.showError();
        }
    },
    
    // Show error state
    showError() {
        const loading = document.getElementById('megasena-loading');
        if (loading) {
            loading.innerHTML = `
                <i class="fas fa-info-circle"></i>
                <span>Informação Indisponível</span>
                <small style="margin-top: 0.5rem; font-size: 0.85rem; opacity: 0.8;">Não foi possível conectar às APIs da Mega-Sena</small>
            `;
            loading.style.display = 'flex';
        }
        
        // Also update all individual elements to show "Indisponível"
        this.setUnavailableState();
    },
    
    // Set all elements to unavailable state
    setUnavailableState() {
        // Contest info
        const concursoNum = document.getElementById('concurso-num');
        const concursoDate = document.getElementById('concurso-date');
        if (concursoNum) concursoNum.textContent = '--';
        if (concursoDate) concursoDate.textContent = 'Indisponível';
        
        // Numbers
        const numberBalls = document.querySelectorAll('.number-ball');
        numberBalls.forEach(ball => {
            ball.textContent = '--';
            ball.style.animation = 'none';
        });
        
        // Prizes
        const prizeElements = [
            { prize: 'sena-prize', winners: 'sena-winners' },
            { prize: 'quina-prize', winners: 'quina-winners' },
            { prize: 'quadra-prize', winners: 'quadra-winners' }
        ];
        
        prizeElements.forEach(element => {
            const prizeEl = document.getElementById(element.prize);
            const winnersEl = document.getElementById(element.winners);
            if (prizeEl) prizeEl.textContent = 'Indisponível';
            if (winnersEl) winnersEl.textContent = 'Indisponível';
        });
        
        // Next draw
        const nextPrize = document.getElementById('next-prize');
        const nextDate = document.getElementById('next-date');
        if (nextPrize) nextPrize.textContent = 'Indisponível';
        if (nextDate) nextDate.textContent = 'Indisponível';
    },

    // Force refresh - clear cache and fetch new data
    async forceRefresh() {
        try {
            // Clear cache
            localStorage.removeItem('megasena_cache');

            // Update button state
            const refreshBtn = document.getElementById('refresh-megasena');
            if (refreshBtn) {
                const originalContent = refreshBtn.innerHTML;
                refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Atualizando...';
                refreshBtn.disabled = true;

                // Show loading state
                const loading = document.getElementById('megasena-loading');
                if (loading) {
                    loading.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Carregando resultados...</span>';
                    loading.style.display = 'flex';
                }

                // Fetch fresh data
                const data = await this.fetchRealData();
                this.updateUI(data);

                // Restore button state
                setTimeout(() => {
                    refreshBtn.innerHTML = originalContent;
                    refreshBtn.disabled = false;
                }, 1000);

                console.log('Mega-Sena data refreshed successfully');
            }
        } catch (error) {
            console.error('Failed to refresh Mega-Sena data:', error);

            // Restore button state
            const refreshBtn = document.getElementById('refresh-megasena');
            if (refreshBtn) {
                refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Atualizar';
                refreshBtn.disabled = false;
            }

            // Show error
            this.showError();
        }
    },
    
    // Initialize Mega-Sena data
    async init() {
        try {
            const data = await this.fetchData();
            this.updateUI(data);
        } catch (error) {
            console.error('Failed to initialize Mega-Sena data:', error);
            this.showError();
        }
    }
};

// CSS animation for number reveal
const numberRevealCSS = `
<style>
@keyframes numberReveal {
    0% { 
        opacity: 0; 
        transform: scale(0.8) rotateY(-90deg); 
    }
    50% { 
        opacity: 0.7; 
        transform: scale(1.1) rotateY(-45deg); 
    }
    100% { 
        opacity: 1; 
        transform: scale(1) rotateY(0deg); 
    }
}

.number-ball {
    opacity: 0;
}
</style>
`;

document.head.insertAdjacentHTML('beforeend', numberRevealCSS);

// Initialize Mega-Sena when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Check if we're on a page with mega-sena section
    if (document.querySelector('.megasena-section')) {
        MegaSenaAPI.init();
        
        // Set up periodic refresh (every 10 minutes)
        setInterval(() => {
            MegaSenaAPI.init();
        }, 10 * 60 * 1000);
    }
});

// Mega-Sena refresh button is now handled directly in HTML (index.php)
// No need for dynamic button creation

