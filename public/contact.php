<?php include 'templates/header.php'; ?>

<main>
    <section class="section container">
        <div class="section-header fade-in-up">
            <h1 class="section-title">Contactez CitAd’Elle</h1>
            <p>Une question ? Besoin d'un renseignement ? Nous sommes là pour vous.</p>
        </div>

        <div class="contact-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-top: 3rem;">
            
            <!-- Contact Info -->
            <div class="contact-info fade-in-up">
                <div style="margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">Nos Coordonnées</h3>
                    <p style="margin-bottom: 1rem;"><i class="fas fa-map-marker-alt" style="width: 20px; color: var(--color-primary);"></i> 51 Boulevard Augagneur, Tamatave</p>
                    <p style="margin-bottom: 1rem;"><i class="fas fa-phone" style="width: 20px; color: var(--color-primary);"></i> +261 34 75 146 34</p>
                    <p style="margin-bottom: 1rem;"><i class="fas fa-envelope" style="width: 20px; color: var(--color-primary);"></i> contact@citadelle.mg</p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">Heures d'Ouverture</h3>
                    <ul style="color: var(--color-text-light);">
                        <li style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;"><span>Lundi - Samedi</span> <span>08h00 - 18h00</span></li>
                        <li style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;"><span>Vendredi (Nocturne)</span> <span>08h00 - 20h00</span></li>
                        <li style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;"><span>Dimanche</span> <span>Fermé</span></li>
                    </ul>
                </div>
                
                <a href="https://wa.me/261347514634" target="_blank" class="btn" style="width: 100%; text-align: center; display: block; margin-top: 2rem;">
                    <i class="fab fa-whatsapp"></i> Discuter sur WhatsApp
                </a>
            </div>

            <!-- Map -->
            <div class="map-container fade-in-up" style="min-height: 400px; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-soft);">
                <!-- Embedded Google Map -->
                <!-- Ideally, this should be a real embedded map. Using a generic embedding link for Tamatave for demo purposes -->
                <iframe 
                    id="google-map"
                    width="100%" 
                    height="100%" 
                    frameborder="0" 
                    scrolling="no" 
                    marginheight="0" 
                    marginwidth="0" 
                    src="https://maps.google.com/maps?q=Boulevard%20Augagneur%2C%20Toamasina%2C%20Madagascar&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    style="border:0; filter: grayscale(20%) sepia(10%);">
                </iframe>
            </div>

        </div>
    </section>
</main>

<script src="../assets/js/map.js"></script>
<?php include 'templates/footer.php'; ?>
