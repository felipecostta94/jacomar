<?php include 'includes/topo.php';?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title><?php echo !empty($seotitle) ? $seotitle : $seo['title'];?></title>
        <meta name="author" content="<?php print $head['author']; ?>" />
        <meta name="description" content="<?php echo !empty($seodescription) ? $seodescription : $seo['description'];?>" />
        <meta name="keywords" content="<?php echo !empty($seokeywords) ? $seokeywords : $seo['keywords'];?>" />
        <meta name="copyright" content="<?php print $head['copyright']; ?>" />
        <meta name="title" content="<?php echo !empty($seotitle) ? $seotitle : $seo['title'];?>" />
        <meta name="robots" content="index,follow" />
        
        <base href="<?php print ENDERECO; ?>" property="og:title" />
        <meta property="og:type" content="article">
        <?php $request_p = filter_input(INPUT_GET, 'p', FILTER_SANITIZE_URL);?>
        <meta property="og:url" content="<?php echo ENDERECO.$request_p; ?>"/>
        <meta property="og:title" content="<?php echo !empty($seotitle) ? $seotitle : $seo['title'];?>"/>
        <meta property="og:image" content="<?php print ENDERECO; ?><?php echo !empty($seo['imagem']) ? $seo['imagem'] : "images/  assets/ bg-logo.png"?>"/>
        <meta property="og:description" content="<?php echo !empty($seodescription) ? $seodescription : $seo['description'];?>" />
        
        <!-- Favicon -->
        <link rel="shortcut icon" href="./imagens/header/favicon.png" type="image/x-icon">
                
        <!-- CSS -->
        <link rel="stylesheet" href="<?=ENDERECO?>css/base.css">
        <link rel="stylesheet" href="<?=ENDERECO?>css/style.css">
        <link rel="stylesheet" href="<?=ENDERECO?>css/header-footer.css">
        <?php $filename = $endereco.".css";
            if(file_exists("css/".$filename)) { ?>
                <link rel="stylesheet" href="<?=ENDERECO?>css/<?php echo $endereco ?>.css">
        <?php } ?>

        <!-- IMPORTS -->
        <link rel="stylesheet" href="<?=ENDERECO?>css/libs/slick.css">
        <link rel="stylesheet" href="<?=ENDERECO?>css/libs/slick-theme.css">
        <link rel="stylesheet" href="<?=ENDERECO?>css/libs/jquery-ui.css">
        <link rel="stylesheet" href="<?=ENDERECO?>js/libs/jnotify/jquery/jNotify.jquery.css" property="stylesheet" media="screen"  />
        <link rel="stylesheet" href="<?=ENDERECO?>css/libs/aos.css">
        <link rel="stylesheet" href="<?=ENDERECO?>css/libs/fancybox.css">
        <link rel="stylesheet" href="<?=ENDERECO?>css/libs/font.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

        <?php include 'seo/analytics.php'; ?>
    </head>
    <body>
        <div class="loader">
            <div class="loader__content"></div>
        </div>