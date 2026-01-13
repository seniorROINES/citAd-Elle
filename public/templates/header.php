<?php
// Determine path context
$is_public_folder = (basename(getcwd()) == 'public');
$assets_path = $is_public_folder ? 'assets/' : 'public/assets/';
$pages_path = $is_public_folder ? '' : 'public/';
$home_link = $is_public_folder ? '../index.php' : 'index.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CitAd’Elle - Salon de Beauté & Bien-être</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo $assets_path; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo $assets_path; ?>css/responsive.css">
    <link rel="stylesheet" href="<?php echo $assets_path; ?>css/animations.css">
    <link rel="stylesheet" href="<?php echo $assets_path; ?>css/3d.css">
</head>
<body>

<header id="main-header">
    <div class="container nav-container">
        <a href="<?php echo $home_link; ?>" class="logo">CitAd’Elle</a>
        
        <nav>
            <ul class="nav-links" id="nav-links">
                <li><a href="<?php echo $home_link; ?>">Accueil</a></li>
                <li><a href="<?php echo $pages_path; ?>services.php">Services</a></li>
                <li><a href="<?php echo $pages_path; ?>about.php">À propos</a></li>
                <li><a href="<?php echo $pages_path; ?>journal.php">Journal</a></li>
                <li><a href="<?php echo $pages_path; ?>reservations.php">Réservations</a></li>
                <li><a href="<?php echo $pages_path; ?>contact.php" class="btn btn-outline" style="padding: 8px 20px;">Contact</a></li>
            </ul>
        </nav>
        
        <div class="mobile-toggle" id="mobile-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header>
