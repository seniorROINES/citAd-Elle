<?php include 'templates/header.php'; ?>

<main>
    <section class="section container">
        <div class="reservation-wrapper" style="
            display: flex; 
            flex-wrap: wrap; 
            box-shadow: var(--shadow-soft); 
            border-radius: 20px; 
            overflow: hidden; 
            margin-top: 2rem; 
            background: white;">
            
            <!-- Info Side -->
            <div class="reservation-info" style="
                flex: 1; 
                min-width: 300px; 
                background-color: var(--color-primary); 
                color: white; 
                padding: 3rem; 
                display: flex; 
                flex-direction: column; 
                justify-content: center;">
                
                <h2>Prendre Rendez-vous</h2>
                <p style="margin: 1rem 0 2rem; color: rgba(255,255,255,0.9);">
                    Remplissez le formulaire et nous vous confirmerons la disponibilité rapidement par WhatsApp.
                </p>
                
                <div class="info-item" style="margin-bottom: 1.5rem;">
                    <i class="fab fa-whatsapp" style="font-size: 1.5rem; margin-right: 10px;"></i>
                    <span>+261 34 75 146 34</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt" style="font-size: 1.5rem; margin-right: 10px;"></i>
                    <span>51 Boulevard Augagneur, Tamatave</span>
                </div>
                
                <!-- Decorative Circle -->
                <div style="
                    margin-top: auto; 
                    width: 100px; 
                    height: 100px; 
                    background: rgba(255,255,255,0.1); 
                    border-radius: 50%;"></div>
            </div>

            <!-- Form Side -->
            <div class="reservation-form-container" style="
                flex: 1.5; 
                min-width: 300px; 
                padding: 3rem; 
                background-color: white;">
                
                <form id="reservation-form">
                    <div style="margin-bottom: 1.5rem;">
                        <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nom complet</label>
                        <input type="text" id="name" name="name" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Numéro de téléphone</label>
                        <input type="tel" id="phone" name="phone" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="service-select" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Service souhaité</label>
                        <select id="service-select" name="service" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; background: white;">
                            <option value="Onglerie">Onglerie (Manucure/Pédicure)</option>
                            <option value="Coiffure">Coiffure</option>
                            <option value="Massage">Massage</option>
                            <option value="Epilation">Épilation</option>
                            <option value="Autre">Autre soin esthétique</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <div style="flex: 1; margin-bottom: 1.5rem;">
                            <label for="date" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Date</label>
                            <input type="date" id="date" name="date" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        <div style="flex: 1; margin-bottom: 1.5rem;">
                            <label for="time" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Heure</label>
                            <input type="time" id="time" name="time" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; border: none;">Confirmer la demande</button>
                </form>
            </div>
        </div>
    </section>
</main>

<script src="../assets/js/reservations.js"></script>
<?php include 'templates/footer.php'; ?>
