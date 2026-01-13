<?php include 'templates/header.php'; ?>

<main>
    <section class="section container">
        <div class="about-wrapper" style="display: flex; gap: 4rem; align-items: center; flex-wrap: wrap;">
            
            <div class="about-image interactive-visual fade-in-up" style="flex: 1; min-width: 300px; position: relative;">
                <div class="scene-3d" style="position: relative;">
                    <img src="https://placehold.co/500x600?text=CitAd'Elle+Salon" alt="Notre Salon" style="border-radius: 20px; box-shadow: var(--shadow-hover); position: relative; z-index: 5;">
                    <!-- Decorative Elements / Shapes for 3D Effect -->
                    <div class="shape float-element" style="position: absolute; top: -30px; left: -30px; width: 120px; height: 120px; background: var(--color-accent); border-radius: 50%; z-index: 1;"></div>
                    <div class="shape float-delayed" style="position: absolute; bottom: 40px; right: -40px; width: 150px; height: 150px; border: 5px solid var(--color-primary); border-radius: 50%; opacity: 0.1; z-index: 10;"></div>
                    <div class="shape float-reverse" style="position: absolute; top: 50%; left: -50px; width: 80px; height: 80px; background: #D7CCC8; border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; opacity: 0.5; z-index: 2;"></div>
                </div>
            </div>

            <div class="about-text fade-in-up" style="flex: 1; min-width: 300px;">
                <span class="section-subtitle">Notre Histoire</span>
                <h1 class="section-title">L'Excellence au service de votre beauté</h1>
                
                <p style="margin-bottom: 1.5rem; color: var(--color-text-light);">
                    CitAd’Elle est née d'une passion : celle de révéler la beauté unique de chaque femme et de chaque homme. Situé au cœur de Tamatave, notre établissement n'est pas simplement un salon de beauté, c'est un refuge urbain où le temps s'arrête.
                </p>
                
                <p style="margin-bottom: 2rem; color: var(--color-text-light);">
                    Depuis notre ouverture au 51 Boulevard Augagneur, nous avons à cœur de proposer des prestations haut de gamme, alliant techniques modernes et savoir-faire traditionnel. Que ce soit pour une manucure soignée, une nouvelle coupe ou un moment de relaxation profonde, notre équipe d'experts vous écoute et vous conseille.
                </p>

                <div class="about-stats" style="display: flex; gap: 3rem; border-top: 1px solid #eee; padding-top: 2rem;">
                    <div>
                        <h3 style="color: var(--color-primary); font-size: 2rem; margin-bottom: 0.5rem;">5+</h3>
                        <p style="font-size: 0.9rem;">Années d'expérience</p>
                    </div>
                    <div>
                        <h3 style="color: var(--color-primary); font-size: 2rem; margin-bottom: 0.5rem;">1000+</h3>
                        <p style="font-size: 0.9rem;">Clients satisfaits</p>
                    </div>
                    <div>
                        <h3 style="color: var(--color-primary); font-size: 2rem; margin-bottom: 0.5rem;">15</h3>
                        <p style="font-size: 0.9rem;">Experts</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Carousel Section -->
    <section class="section" style="background-color: var(--color-bg);">
        <div class="container">
            <div class="section-header fade-in-up">
                <span class="section-subtitle">Témoignages</span>
                <h2 class="section-title">Elles nous font confiance</h2>
            </div>

            <div class="carousel-container fade-in-up" style="overflow: hidden; max-width: 800px; margin: 0 auto; position: relative;">
                <div class="carousel-track" style="display: flex; transition: transform 0.5s ease-in-out;">
                    <!-- Slide 1 -->
                    <div class="carousel-slide" style="min-width: 100%; padding: 2rem; text-align: center;">
                        <p style="font-size: 1.2rem; font-style: italic; margin-bottom: 1.5rem;">"Un moment de détente incroyable. Le massage aux pierres chaudes est divin !"</p>
                        <h4 style="color: var(--color-primary);">Sarah R.</h4>
                    </div>
                    <!-- Slide 2 -->
                    <div class="carousel-slide" style="min-width: 100%; padding: 2rem; text-align: center;">
                        <p style="font-size: 1.2rem; font-style: italic; margin-bottom: 1.5rem;">"Mes ongles n'ont jamais été aussi beaux. Nail art précis et élégant."</p>
                        <h4 style="color: var(--color-primary);">Miora A.</h4>
                    </div>
                    <!-- Slide 3 -->
                    <div class="carousel-slide" style="min-width: 100%; padding: 2rem; text-align: center;">
                        <p style="font-size: 1.2rem; font-style: italic; margin-bottom: 1.5rem;">"L'équipe est adorable et le salon est magnifique. Je recommande à 100%."</p>
                        <h4 style="color: var(--color-primary);">Julie T.</h4>
                    </div>
                </div>
                
                <!-- Controls -->
                <button class="carousel-prev" style="position: absolute; top: 50%; left: 0; transform: translateY(-50%); background: transparent; border: none; font-size: 2rem; color: var(--color-primary); cursor: pointer;"><i class="fas fa-chevron-left"></i></button>
                <button class="carousel-next" style="position: absolute; top: 50%; right: 0; transform: translateY(-50%); background: transparent; border: none; font-size: 2rem; color: var(--color-primary); cursor: pointer;"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Team / Values Section -->
    <section class="section" style="background-color: white;">
        <div class="container">
            <div class="section-header fade-in-up">
                <span class="section-subtitle">Nos engagements</span>
                <h2 class="section-title">Pourquoi nous choisir ?</h2>
            </div>
            
            <div class="grid-preview" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div class="value-card fade-in-up" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-heart" style="font-size: 2.5rem; color: var(--color-accent); margin-bottom: 1rem;"></i>
                    <h3>Passion & Expertise</h3>
                    <p>Une équipe formée aux dernières tendances et techniques.</p>
                </div>
                <div class="value-card fade-in-up" style="text-align: center; padding: 2rem; transition-delay: 0.1s;">
                    <i class="fas fa-leaf" style="font-size: 2.5rem; color: var(--color-accent); margin-bottom: 1rem;"></i>
                    <h3>Produits de Qualité</h3>
                    <p>Nous utilisons des produits respectueux de votre peau et de l'environnement.</p>
                </div>
                <div class="value-card fade-in-up" style="text-align: center; padding: 2rem; transition-delay: 0.2s;">
                    <i class="fas fa-smile-beam" style="font-size: 2.5rem; color: var(--color-accent); margin-bottom: 1rem;"></i>
                    <h3>Ambiance Chaleureuse</h3>
                    <p>Un cadre soigné, blanc et beige, pour une relaxation immédiate.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'templates/footer.php'; ?>
