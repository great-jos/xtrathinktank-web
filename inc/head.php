<?php
/* Document head. Page sets before including:
     $title        (required) e.g. 'Gallery'  -> "Gallery | XtraThinkTank Solutions Limited"
     $description  meta description
     $path         clean path for canonical/og:url, e.g. 'gallery' ('' for home)
     $home         true on the homepage: title is used as-is
     $noindex      true to add robots noindex (e.g. 404)
     $headExtra    extra HTML for <head> (scripts etc.)
   The page then prints its own <style> (if any), then </head>. */
require_once __DIR__ . '/site.php';
$home       = $home ?? false;
$noindex    = $noindex ?? false;
$headExtra  = $headExtra ?? '';
$fullTitle  = $home ? $title : $title . ' | ' . XTT_SITE_NAME;
$canonical  = XTT_SITE_URL . '/' . ($path ?? '');
$ogImage    = XTT_SITE_URL . '/assets/img/og-image.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $fullTitle ?></title>
<?php if ($noindex): ?>
<base href="/">
<meta name="robots" content="noindex">
<link rel="icon" href="favicon.ico" sizes="32x32">
<?php else: ?>
<meta name="description" content="<?= xtt_attr($description) ?>">
<link rel="canonical" href="<?= $canonical ?>">
<meta name="theme-color" content="#9B2D30">
<link rel="icon" href="favicon.ico" sizes="32x32">
<link rel="icon" type="image/png" href="assets/img/favicon-32.png" sizes="32x32">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= XTT_SITE_NAME ?>">
<meta property="og:locale" content="en_NG">
<meta property="og:title" content="<?= xtt_attr($fullTitle) ?>">
<meta property="og:description" content="<?= xtt_attr($description) ?>">
<meta property="og:url" content="<?= $canonical ?>">
<meta property="og:image" content="<?= $ogImage ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= xtt_attr($fullTitle) ?>">
<meta name="twitter:description" content="<?= xtt_attr($description) ?>">
<meta name="twitter:image" content="<?= $ogImage ?>">
<?php endif; ?>
<link rel="stylesheet" href="assets/css/styles.css">
<?= $headExtra ?>
<script src="assets/js/style-hooks.js" defer></script>
