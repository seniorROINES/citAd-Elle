<?php include 'templates/header.php'; ?>

<main>
    <section class="section container">
        <div class="section-header fade-in-up">
            <span class="section-subtitle">Actualités & Conseils</span>
            <h1 class="section-title">Le Journal de CitAd’Elle</h1>
        </div>

        <div class="journal-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2.5rem;">
            
            <!-- Article 1 -->
            <article class="journal-card fade-in-up" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow-soft); transition: transform 0.3s;">
                <div class="journal-img" style="height: 200px; overflow: hidden;">
                    <img src="https://placehold.co/600x400?text=Soins+Hiver" alt="Soins Hiver" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="journal-body" style="padding: 2rem;">
                    <span class="date" style="font-size: 0.8rem; color: var(--color-primary); text-transform: uppercase;">12 Janvier 2026</span>
                    <h3 style="margin: 0.8rem 0;">Comment protéger sa peau en saison chaude ?</h3>
                    <p style="color: var(--color-text-light); font-size: 0.95rem; margin-bottom: 1.5rem;">
                        Tamatave est magnifique mais le soleil peut être intense. Découvrez nos conseils pour une hydratation optimale...
                    </p>
                    <a href="#" style="color: var(--color-primary-dark); font-weight: bold; font-size: 0.9rem;">Lire la suite →</a>
                </div>
            </article>

            <!-- Article 2 -->
            <article class="journal-card fade-in-up" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow-soft); transition: transform 0.3s;">
                <div class="journal-img" style="height: 200px; overflow: hidden;">
                    <img src="https://placehold.co/600x400?text=Nails+Trend" alt="Ongles Tendances" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="journal-body" style="padding: 2rem;">
                    <span class="date" style="font-size: 0.8rem; color: var(--color-primary); text-transform: uppercase;">05 Janvier 2026</span>
                    <h3 style="margin: 0.8rem 0;">Les tendances Nail Art de 2026</h3>
                    <p style="color: var(--color-text-light); font-size: 0.95rem; margin-bottom: 1.5rem;">
                        Le minimalisme et les teintes café sont à l'honneur cette année. Voici ce que vous devez demander à votre prothésiste...
                    </p>
                    <a href="#" style="color: var(--color-primary-dark); font-weight: bold; font-size: 0.9rem;">Lire la suite →</a>
                </div>
            </article>

            <!-- Article 3 -->
            <article class="journal-card fade-in-up" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow-soft); transition: transform 0.3s;">
                <div class="journal-img" style="height: 200px; overflow: hidden;">
                    <img src="https://placehold.co/600x400?text=Offre+Speciale" alt="Promo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="journal-body" style="padding: 2rem;">
                    <span class="date" style="font-size: 0.8rem; color: var(--color-primary); text-transform: uppercase;">01 Janvier 2026</span>
                    <h3 style="margin: 0.8rem 0;">Offre Spéciale : -20% sur les Massages</h3>
                    <p style="color: var(--color-text-light); font-size: 0.95rem; margin-bottom: 1.5rem;">
                        Pour bien commencer l'année, profitez d'une réduction exclusive sur tous nos massages relaxants durant le mois de janvier.
                    </p>
                    <a href="#" style="color: var(--color-primary-dark); font-weight: bold; font-size: 0.9rem;">Lire la suite →</a>
                </div>
            </article>

        </div>
    </section>
</main>

<style>
    .journal-card:hover {
        transform: translateY(-5px);
    }
</style>

<?php include 'templates/footer.php'; ?>
