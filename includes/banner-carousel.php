<?php
// Incluir config.php se ainda não foi incluído
if (!function_exists('getAssetUrl')) {
    require_once __DIR__ . '/config.php';
}

// Função para carregar banners ativos (apenas horizontais)
function loadActiveBanners() {
    $bannerFile = __DIR__ . '/../data/banners.json';
    if (file_exists($bannerFile)) {
        $content = file_get_contents($bannerFile);
        $banners = json_decode($content, true) ?: [];
        // Retornar apenas banners ativos e horizontais
        return array_filter($banners, function($banner) {
            return $banner['active'] == 1
                   && (!isset($banner['type']) || $banner['type'] === 'horizontal');
        });
    }
    return [];
}

$activeBanners = loadActiveBanners();
?>

<?php if (!empty($activeBanners)): ?>
<section class="banner-carousel-section">
    <div class="banner-carousel-container">
        <div class="banner-carousel" id="bannerCarousel">
            <?php foreach ($activeBanners as $index => $banner): ?>
                <div class="banner-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <?php if (!empty($banner['link'])): ?>
                        <a href="<?php echo htmlspecialchars($banner['link']); ?>"
                           target="<?php echo htmlspecialchars($banner['target'] ?? '_self'); ?>"
                           <?php if (($banner['target'] ?? '_self') === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
                           class="banner-link">
                            <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                 alt="<?php echo htmlspecialchars($banner['title']); ?>"
                                 class="banner-image">
                        </a>
                    <?php else: ?>
                        <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                             alt="<?php echo htmlspecialchars($banner['title']); ?>"
                             class="banner-image no-link">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<style>
/* Banner Carousel Styles */
.banner-carousel-section {
    background: transparent;
    padding: 1rem 0;
}

.banner-carousel-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    overflow: hidden;
    background: transparent;
}

.banner-carousel {
    position: relative;
    width: 100%;
    height: 200px;
}

.banner-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
    pointer-events: none; /* Desabilitar cliques em slides inativos */
    z-index: 1;
}

.banner-slide.active {
    opacity: 1;
    pointer-events: auto; /* Habilitar cliques apenas no slide ativo */
    z-index: 2;
}

.banner-link {
    display: block;
    width: 100%;
    height: 100%;
    position: relative;
    z-index: 5;
    cursor: pointer;
}

.banner-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    background: #f8f9fa;
}

.banner-image.no-link {
    cursor: default;
}


/* Responsive */
@media (max-width: 768px) {
    .banner-carousel {
        height: 80px;
    }
}

@media (max-width: 480px) {
    .banner-carousel {
        height: 60px;
    }
}
</style>

<script>
// Banner Carousel JavaScript - Auto-play only
let currentBannerSlide = 0;
const bannerSlides = document.querySelectorAll('.banner-slide');
const totalBannerSlides = bannerSlides.length;

function showBannerSlide(index) {
    // Remove active class from all slides
    bannerSlides.forEach(slide => slide.classList.remove('active'));

    // Add active class to current slide
    if (bannerSlides[index]) {
        bannerSlides[index].classList.add('active');
    }

    currentBannerSlide = index;
}

function nextBannerSlide() {
    currentBannerSlide++;
    if (currentBannerSlide >= totalBannerSlides) {
        currentBannerSlide = 0;
    }
    showBannerSlide(currentBannerSlide);
}

// Auto-play carousel
if (totalBannerSlides > 1) {
    setInterval(() => {
        nextBannerSlide();
    }, 5000); // Change slide every 5 seconds
}
</script>
<?php endif; ?>