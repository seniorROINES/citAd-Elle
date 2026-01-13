document.addEventListener('DOMContentLoaded', () => {
    // Check URL params for service pre-selection
    const urlParams = new URLSearchParams(window.location.search);
    const serviceParam = urlParams.get('service');
    
    if (serviceParam) {
        const selectElement = document.getElementById('service-select');
        if (selectElement) {
            // Try to find the option with the text or value
            for (let i = 0; i < selectElement.options.length; i++) {
                if (selectElement.options[i].text.includes(serviceParam) || selectElement.options[i].value === serviceParam) {
                    selectElement.selectedIndex = i;
                    break;
                }
            }
        }
    }

    // Simple visual feedback on form submit (Simulation)
    const form = document.getElementById('reservation-form');
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            
            btn.innerText = 'Envoi en cours...';
            btn.disabled = true;

            setTimeout(() => {
                btn.innerText = 'Demande envoyée !';
                btn.style.backgroundColor = '#4CAF50'; // Green
                btn.style.borderColor = '#4CAF50';
                
                // Simulate WhatsApp redirection with form data
                const formData = new FormData(form);
                const name = formData.get('name');
                const service = formData.get('service');
                const date = formData.get('date');
                const time = formData.get('time');
                
                const message = `Bonjour CitAd'Elle, je souhaite réserver : %0ANom: ${name} %0AService: ${service} %0ADate: ${date} à ${time}`;
                
                setTimeout(() => {
                    window.open(`https://wa.me/261347514634?text=${message}`, '_blank');
                    // Reset
                    form.reset();
                    btn.innerText = originalText;
                    btn.disabled = false;
                    btn.style.backgroundColor = ''; 
                    btn.style.borderColor = '';
                }, 1500);

            }, 1000);
        });
    }
});
