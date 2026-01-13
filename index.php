<?php include 'public/templates/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero container">
        <div class="hero-content fade-in-up">
            <h1 class="reveal-text">Révélez votre beauté <br>naturelle.</h1>
            <p>Découvrez l'élégance et la sérénité chez CitAd’Elle. Onglerie, Coiffure, Massages et bien plus au cœur de Tamatave.</p>
            <div class="cta-group">
                <a href="public/reservations.php" class="btn">Réserver maintenant</a>
                <a href="public/services.php" class="btn btn-outline" style="margin-left: 10px;">Nos Services</a>
            </div>
        </div>
        
        <div class="hero-visual">
            <!-- Simulated 3D Shapes composed with CSS/GSAP -->
            <div class="abstract-composition">
                <!-- Large Backdrop Blob -->
                <div class="shape shape-1" style="
                    background: #EFEBE9; 
                    width: 350px; 
                    height: 350px; 
                    border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
                    position: absolute;
                    z-index: 1;
                    box-shadow: 20px 20px 60px #d1d1d1, -20px -20px 60px #ffffff;"></div>
                
                <!-- Floating Card / Image Representation -->
                <div class="shape shape-2" style="
                    background: url('https://placehold.co/200x300?text=Soins'); 
                    background-size: cover;
                    width: 200px; 
                    height: 280px; 
                    border-radius: 20px;
                    position: absolute;
                    top: 50px;
                    right: 40px;
                    z-index: 2;
                    box-shadow: 0 15px 35px rgba(141,110,99,0.3);"></div>

                <!-- Floating Sphere/Bubble -->
                <div class="shape shape-3" style="
                    background: linear-gradient(135deg, #8D6E63 0%, #5D4037 100%);
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    position: absolute;
                    bottom: -20px;
                    left: 20px;
                    z-index: 3;
                    box-shadow: 0 10px 20px rgba(93,64,55,0.4);"></div>
            </div>
        </div>
    </section>

    <!-- Short Intro -->
    <section class="section container" style="text-align: center;">
        <div class="fade-in-up">
            <span class="section-subtitle">Bienvenue</span>
            <h2 class="section-title">L'Art de prendre soin de soi</h2>
            <p style="max-width: 700px; margin: 2rem auto; color: var(--color-text-light);">
                Situé sur le Boulevard Augagneur, CitAd’Elle est plus qu'un salon de beauté. C'est une expérience immersive où chaque détail, de notre palette de couleurs apaisantes à notre expertise professionnelle, est conçu pour votre bien-être.
            </p>
        </div>
        
        <!-- Quick Services Grid (Preview) -->
        <div class="grid-preview" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 3rem;">
            <div class="preview-card fade-in-up">
                <i class="fas fa-hand-sparkles" style="font-size: 2rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                <h3>Onglerie</h3>
                <p>Manucure, pédicure et soins des ongles.</p>
            </div>
            <div class="preview-card fade-in-up" style="transition-delay: 0.1s;">
                <i class="fas fa-cut" style="font-size: 2rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                <h3>Coiffure</h3>
                <p>Coupes, brushings et traitements capillaires.</p>
            </div>
            <div class="preview-card fade-in-up" style="transition-delay: 0.2s;">
                <i class="fas fa-spa" style="font-size: 2rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                <h3>Massages</h3>
                <p>Détente absolue pour le corps et l'esprit.</p>
            </div>
            <div class="preview-card fade-in-up" style="transition-delay: 0.3s;">
                <i class="fas fa-feather-alt" style="font-size: 2rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                <h3>Esthétique</h3>
                <p>Épilation et soins du visage.</p>
            </div>
        </div>
    </section>

    <!-- Parallax Separator -->
    <section class="parallax-section" style="
        background-color: var(--color-primary); 
        padding: 5rem 0; 
        color: white; 
        text-align: center;
        background-image: linear-gradient(rgba(141, 110, 99, 0.9), rgba(141, 110, 99, 0.9)), url('https://placehold.co/1200x400');
        background-attachment: fixed;
        background-size: cover;">
        <div class="container fade-in-up">
            <h2 style="color: white; margin-bottom: 1rem;">Une parenthèse de douceur</h2>
            <p style="font-size: 1.1rem; max-width: 600px; margin: 0 auto 2rem;">Retrouvez-nous au 51 Boulevard Augagneur pour un moment unique.</p>
            <a href="public/contact.php" class="btn" style="background: white; color: var(--color-primary); border-color: white;">Nous trouver</a>
        </div>
    </section>

</main>

<?php include 'public/templates/footer.php'; ?>
