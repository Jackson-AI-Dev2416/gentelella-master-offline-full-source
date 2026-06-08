<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** @var string $pageTitle */
/** @var string $pageDescription */
/** @var string $ogTitle */
/** @var string $bodyAttributes raw attributes inside <body> tag */
/** @var bool $showSidebar */
/** @var string $layout 'admin' | 'standalone' */
/** @var string $fontStylesheet basename under assets/css/ */
/** @var string $extraHead optional page-specific script/link tags */
/** @var string[] $extraStylesheets optional extra CSS files under assets/css/ */

$pageTitle = $pageTitle ?? 'Gentelella | Company ERP';
$pageDescription = $pageDescription ?? 'Company ERP dashboard';
$ogTitle = $ogTitle ?? $pageTitle;
$bodyAttributes = $bodyAttributes ?? '';
$showSidebar = $showSidebar ?? false;
$layout = $layout ?? 'standalone';
$fontStylesheet = $fontStylesheet ?? 'google-fonts-inter-300-700.css';
$extraHead = $extraHead ?? '';
$extraStylesheets = $extraStylesheets ?? [];

$mainCss = 'main-v4-DDS6x4g-.css';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="icon" href="../images/favicon.svg" type="image/svg+xml">
<link href="../assets/css/<?php echo htmlspecialchars($fontStylesheet, ENT_QUOTES, 'UTF-8'); ?>" rel="stylesheet">
<?php foreach ($extraStylesheets as $sheet): ?>
<link rel="stylesheet" href="../assets/css/<?php echo htmlspecialchars($sheet, ENT_QUOTES, 'UTF-8'); ?>">
<?php endforeach; ?>
<link rel="manifest" href="../site.webmanifest">
<meta name="theme-color" content="#1ABB9C" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#1a2332" media="(prefers-color-scheme: dark)">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="apple-touch-icon" href="../images/apple-touch-icon.svg">
<meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image" content="../images/android-chrome-512x512.svg">
<meta property="og:site_name" content="Gentelella v4">
<meta name="twitter:card" content="summary_large_image">
<script>(function(){try{var t=localStorage.getItem('theme');var d=window.matchMedia('(prefers-color-scheme: dark)').matches;var theme=t||(d?'dark':'light');document.documentElement.setAttribute('data-theme',theme);}catch(e){}})();</script>
<?php echo $extraHead; ?>
<link rel="stylesheet" crossorigin href="../assets/css/<?php echo htmlspecialchars($mainCss, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body<?php echo $bodyAttributes ? ' ' . $bodyAttributes : ''; ?>>

<?php if ($layout === 'admin'): ?>
<a class="skip-link" href="#main-content">Skip to main content</a>
<?php endif; ?>
