<?php
/**
 * Componente de Banner Horizontal Reutilizável
 *
 * Parâmetros:
 * @param int $position - Posição do banner (0 = topo, 1 = após mega-sena, 2 = antes grupo master)
 * @param array $allHorizontalBanners - Array com todos os banners horizontais ativos
 */

// Incluir config.php se ainda não foi incluído
if (!function_exists('getAssetUrl')) {
    require_once __DIR__ . '/config.php';
}

// Se não foi definido posição, assumir 0
if (!isset($position)) {
    $position = 0;
}

// Se não foram passados os banners, carregar
if (!isset($allHorizontalBanners)) {
    $bannerFile = __DIR__ . '/../data/banners.json';
    if (file_exists($bannerFile)) {
        $content = file_get_contents($bannerFile);
        $banners = json_decode($content, true) ?: [];
        $allHorizontalBanners = array_filter($banners, function($banner) {
            return $banner['active'] == 1
                   && (!isset($banner['type']) || $banner['type'] === 'horizontal');
        });
        // Reindexar array
        $allHorizontalBanners = array_values($allHorizontalBanners);
    } else {
        $allHorizontalBanners = [];
    }
}

// Gerar ID único para este carrossel
$carouselId = 'horizontalBanner' . $position;
?>

<?php if (!empty($allHorizontalBanners)): ?>
<section class="horizontal-banner-section" data-position="<?php echo $position; ?>">
    <div class="horizontal-banner-container">
        <div class="horizontal-banner-carousel" id="<?php echo $carouselId; ?>">
            <?php foreach ($allHorizontalBanners as $index => $banner): ?>
                <div class="horizontal-banner-slide" data-banner-index="<?php echo $index; ?>" data-position="<?php echo $position; ?>">
                    <?php if (!empty($banner['link'])): ?>
                        <a href="<?php echo htmlspecialchars($banner['link']); ?>"
                           target="<?php echo htmlspecialchars($banner['target'] ?? '_self'); ?>"
                           <?php if (($banner['target'] ?? '_self') === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
                           class="horizontal-banner-link">
                            <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                 alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                 class="horizontal-banner-image">
                        </a>
                    <?php else: ?>
                        <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                             alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                             class="horizontal-banner-image no-link">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
/* Horizontal Banner Carousel Styles */
.horizontal-banner-section {
    background: transparent;
    padding: 1rem 0;
}

.horizontal-banner-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    overflow: hidden;
    background: transparent;
}

.horizontal-banner-carousel {
    position: relative;
    width: 100%;
    height: 200px;
}

.horizontal-banner-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
    pointer-events: none;
    z-index: 1;
}

.horizontal-banner-slide.active {
    opacity: 1;
    pointer-events: auto;
    z-index: 2;
}

.horizontal-banner-link {
    display: block;
    width: 100%;
    height: 100%;
    position: relative;
    z-index: 5;
    cursor: pointer;
}

.horizontal-banner-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    background: #f8f9fa;
}

.horizontal-banner-image.no-link {
    cursor: default;
}

/* Dark theme support */
.dark-theme .horizontal-banner-image {
    background: #1f2937;
}

/* Responsive */
@media (max-width: 768px) {
    .horizontal-banner-carousel {
        height: 80px;
    }
}

@media (max-width: 480px) {
    .horizontal-banner-carousel {
        height: 60px;
    }
}
</style>

<script>
// Horizontal Banner Carousel JavaScript
(function() {
    const carouselId = '<?php echo $carouselId; ?>';
    const carousel = document.getElementById(carouselId);

    if (!carousel) return;

    const slides = carousel.querySelectorAll('.horizontal-banner-slide');
    const totalSlides = slides.length;

    if (totalSlides === 0) return;

    let currentSlide = 0;

    // Set first slide as active
    if (slides[0]) {
        slides[0].classList.add('active');
    }

    function showSlide(index) {
        // Remove active class from all slides
        slides.forEach(slide => slide.classList.remove('active'));

        // Add active class to current slide
        if (slides[index]) {
            slides[index].classList.add('active');
        }

        currentSlide = index;
    }

    function nextSlide() {
        currentSlide++;
        if (currentSlide >= totalSlides) {
            currentSlide = 0;
        }
        showSlide(currentSlide);
    }

    // Auto-play carousel if there are multiple slides
    if (totalSlides > 1) {
        setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }
})();
</script>
<?php endif; ?>
