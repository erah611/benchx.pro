<?php
$currentPage = $currentPage ?? 'home';
$activeBanner = $heroBanners[$currentPage] ?? $heroBanners['home'];

$localBannerPath = __DIR__ . '/../' . ($activeBanner['local'] ?? '');
$bannerSrc = (!empty($activeBanner['local']) && file_exists($localBannerPath))
    ? $activeBanner['local']
    : $activeBanner['url'];
$fallbackSrc = $activeBanner['fallback'] ?? '';
?>
<!-- Full HD Page-Specific Hero Banner Image & Soft Glassmorphic Overlay -->
<div class="hero-banner-layer" aria-hidden="true">
    <img src="<?= htmlspecialchars($bannerSrc) ?>" <?php if (!empty($fallbackSrc)): ?>
        onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallbackSrc) ?>';" <?php endif; ?>
        alt="<?= htmlspecialchars($activeBanner['alt']) ?>" class="hero-banner-img" width="1920" height="1080"
        fetchpriority="high" decoding="async">
    <div class="hero-banner-overlay"></div>
</div>