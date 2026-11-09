<?php
// Page shell for the PHP pages in house-land/. The body chrome is the same markup as the static pages.

// Changes whenever the file does, so browsers and host caches never serve an old copy
function asset_version($file) {
  return @filemtime(dirname(__DIR__) . '/assets/' . $file) ?: 1;
}

function site_top($title, $desc, $path, $image = 'https://hillsandharbour.com.au/assets/img/hh-logo-black.png') {
  $url = 'https://hillsandharbour.com.au' . $path;
  ?><!doctype html>
<html lang="en-AU" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="keywords" content="best builders Adelaide, trusted builders Adelaide, land to handover Adelaide, custom home builders Adelaide, custom house building Adelaide, custom homes Adelaide, custom built homes Adelaide, bespoke home builders Adelaide, luxury home builders Adelaide, new home builders Adelaide, residential builders Adelaide, builders Adelaide, Adelaide builders, home builders South Australia, house builders Adelaide, knockdown rebuild Adelaide, double storey home builders Adelaide, single storey homes Adelaide, townhouse builders Adelaide, duplex builders Adelaide, granny flat builders Adelaide, project management Adelaide, construction project management Adelaide, residential project management Adelaide, project manager for house build Adelaide, building project manager Adelaide, owner builder project management Adelaide, residential construction management South Australia, land management Adelaide, land subdivision Adelaide, land division Adelaide, subdivide my block Adelaide, development site feasibility Adelaide, land development Adelaide, house and land packages Adelaide, house and land Adelaide, property development Adelaide, property developers Adelaide, residential development Adelaide, townhouse developments Adelaide, real estate development South Australia, real estate Adelaide, property investment Adelaide, infill development Adelaide, development approval Adelaide, planning consent SA, building rules consent SA, PlanSA approvals, Planning and Design Code SA, 7 star energy homes Adelaide, northern suburbs builders Adelaide, Salisbury builders, Elizabeth builders, Parafield Gardens builders, Ingle Farm builders, Davoren Park builders, Enfield builders, Northfield builders, Holden Hill builders, Rostrevor builders, Payneham builders, Glenunga builders, Marion builders, Hills &amp; Harbour, Hills and Harbour Adelaide, Khush Patel, Khush Patel Adelaide, Khush Patel project manager, Khush Patel Hills &amp; Harbour, Vivek Virani, house and land for sale Adelaide, land for sale Adelaide, new house and land packages SA">
<meta name="author" content="Khush Patel, Hills &amp; Harbour">
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Hills &amp; Harbour">
<meta property="og:locale" content="en_AU">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#141414">
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "Person", "@id": "https://hillsandharbour.com.au/about#khush-patel", "name": "Khush Patel", "jobTitle": "Co-founder and Project Manager", "telephone": "+61415386318", "email": "admin@hillsandharbour.com.au", "url": "https://hillsandharbour.com.au/about", "worksFor": {"@type": "Organization", "name": "Hills & Harbour", "url": "https://hillsandharbour.com.au/"}, "address": {"@type": "PostalAddress", "addressLocality": "Adelaide", "addressRegion": "SA", "addressCountry": "AU"}, "description": "Khush Patel is co-founder of Hills & Harbour in Adelaide, with substantial experience in project management, administration and planning for custom homes, land division and residential developments.", "knowsAbout": ["Custom house building", "Residential project management", "Construction project management", "Land management", "Land subdivision", "Property development", "Real estate development", "Development approvals", "Planning and Design Code SA"]}</script>
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<link rel="icon" href="../assets/img/favicon-32.png" sizes="32x32" type="image/png">
<link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="../assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@500;600;700&family=Geist+Mono:wght@400;600;700&display=swap">
<link rel="stylesheet" href="../assets/css/style.css?v=<?= asset_version('css/style.css') ?>">
<script>
  (function (r) {
    try {
      var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!sessionStorage.getItem('hh-loaded') && !calm) r.classList.add('is-loading');
      if (sessionStorage.getItem('hh-pt')) { r.classList.add('pt-in'); sessionStorage.removeItem('hh-pt'); }
    } catch (e) {}
    setTimeout(function () { r.classList.remove('is-loading', 'pt-in'); }, 6000);
  })(document.documentElement);
</script>
</head>
<?php
  readfile(__DIR__ . '/chrome-top.html');
}

function site_bottom() {
  echo str_replace('assets/js/main.js', 'assets/js/main.js?v=' . asset_version('js/main.js'), file_get_contents(__DIR__ . '/chrome-bottom.html'));
}
