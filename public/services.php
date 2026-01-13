<?php include 'templates/header.php'; ?>

<main>
    <section class="section container">
        <div class="section-header fade-in-up">
            <span class="section-subtitle">Notre Carte</span>
            <h1 class="section-title">Nos Prestations</h1>
            <p>Cliquez sur un service pour en savoir plus.</p>
        </div>

        <div class="services-grid" style="
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 2rem;">
            
            <!-- Service 1: Onglerie -->
            <div class="service-card fade-in-up" data-id="1" 
                data-desc="Nos experts subliment vos mains et pieds. Pose de vernis semi-permanent, gel, nail art ou soin complet spa pour une douceur incomparable."
                data-img="https://placehold.co/600x400?text=Onglerie+Luxury">
                <div class="card-img" style="height: 200px; overflow: hidden; border-radius: 10px 10px 0 0;">
                    <img src="https://placehold.co/400x300?text=Onglerie" alt="Onglerie" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                </div>
                <div class="card-body" style="padding: 1.5rem; background: white; border: 1px solid #eee; border-top: none; border-radius: 0 0 10px 10px;">
                    <h3>Onglerie</h3>
                    <p class="price" style="color: var(--color-primary); font-weight: bold; margin: 0.5rem 0;">À partir de 20 000 Ar</p>
                    <span class="btn-link" style="font-size: 0.9rem; text-decoration: underline; cursor: pointer;">Voir détails</span>
                </div>
            </div>

            <!-- Service 2: Coiffure -->
            <div class="service-card fade-in-up" data-id="2" 
                data-desc="De la coupe tendance au soin profond (botox capillaire, lissage), nous prenons soin de votre chevelure avec des produits de haute qualité."
                data-img="https://placehold.co/600x400?text=Coiffure+Salon">
                <div class="card-img" style="height: 200px; overflow: hidden; border-radius: 10px 10px 0 0;">
                    <img src="https://placehold.co/400x300?text=Coiffure" alt="Coiffure" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="card-body" style="padding: 1.5rem; background: white; border: 1px solid #eee; border-top: none; border-radius: 0 0 10px 10px;">
                    <h3>Coiffure</h3>
                    <p class="price" style="color: var(--color-primary); font-weight: bold; margin: 0.5rem 0;">Sur devis</p>
                    <span class="btn-link" style="font-size: 0.9rem; text-decoration: underline; cursor: pointer;">Voir détails</span>
                </div>
            </div>

            <!-- Service 3: Massage -->
            <div class="service-card fade-in-up" data-id="3" 
                data-desc="Évadez-vous avec nos massages relaxants, toniques ou aux pierres chaudes. Une ambiance feutrée pour une déconnexion totale."
                data-img="https://placehold.co/600x400?text=Massage+Zen">
                <div class="card-img" style="height: 200px; overflow: hidden; border-radius: 10px 10px 0 0;">
                    <img src="https://placehold.co/400x300?text=Massage" alt="Massage" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="card-body" style="padding: 1.5rem; background: white; border: 1px solid #eee; border-top: none; border-radius: 0 0 10px 10px;">
                    <h3>Massage</h3>
                    <p class="price" style="color: var(--color-primary); font-weight: bold; margin: 0.5rem 0;">60 min / 60 000 Ar</p>
                    <span class="btn-link" style="font-size: 0.9rem; text-decoration: underline; cursor: pointer;">Voir détails</span>
                </div>
            </div>

            <!-- Service 4: Épilation -->
            <div class="service-card fade-in-up" data-id="4" 
                data-desc="Épilation à la cire douce pour une peau nette et soyeuse. Visage et corps entier disponible."
                data-img="https://placehold.co/600x400?text=Epilation+Soins">
                <div class="card-img" style="height: 200px; overflow: hidden; border-radius: 10px 10px 0 0;">
                    <img src="https://placehold.co/400x300?text=Epilation" alt="Epilation" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="card-body" style="padding: 1.5rem; background: white; border: 1px solid #eee; border-top: none; border-radius: 0 0 10px 10px;">
                    <h3>Épilation</h3>
                    <p class="price" style="color: var(--color-primary); font-weight: bold; margin: 0.5rem 0;">À partir de 10 000 Ar</p>
                    <span class="btn-link" style="font-size: 0.9rem; text-decoration: underline; cursor: pointer;">Voir détails</span>
                </div>
            </div>

        </div>
    </section>
</main>

<!-- Hidden Modal Structure -->
<div class="service-modal" style="
    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
    background: rgba(0,0,0,0.6); z-index: 2000; 
    display: none; justify-content: center; align-items: center; 
    backdrop-filter: blur(5px);">
    
    <div class="modal-content" style="
        background: white; width: 90%; max-width: 600px; 
        border-radius: 15px; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        position: relative;">
        
        <button class="close-modal" style="
            position: absolute; top: 15px; right: 15px; 
            background: white; border: none; width: 30px; height: 30px; 
            border-radius: 50%; cursor: pointer; font-weight: bold; z-index: 10;">✕</button>
        
        <img id="modal-img" src="" alt="" style="width: 100%; height: 250px; object-fit: cover;">
        
        <div style="padding: 2rem;">
            <h2 id="modal-title" style="margin-bottom: 1rem; color: var(--color-primary-dark);">Titre Service</h2>
            <p id="modal-desc" style="margin-bottom: 2rem; color: var(--color-text);">Description ici...</p>
            <a href="reservations.php" id="modal-book-btn" class="btn" style="width: 100%; text-align: center;">Réserver ce service</a>
        </div>
    </div>
</div>

<style>
/* CSS specific to services page behavior */
.service-card {
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.service-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-hover);
}
.service-modal.active {
    display: flex !important;
}
</style>

<?php include 'templates/footer.php'; ?>
