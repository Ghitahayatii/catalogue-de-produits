document.addEventListener('DOMContentLoaded', function() {
    // Animation d'entrée pour les éléments principaux
    animateOnScroll();
    
    // Gestion de l'aperçu d'image (pour les pages avec upload d'images)
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    
    if(imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    imagePreview.classList.add('preview-animation');
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
    
    // Validation des formulaires Bootstrap
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Effet de survol pour la navbar
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.classList.add('nav-hover');
        });
        link.addEventListener('mouseleave', function() {
            this.classList.remove('nav-hover');
        });
    });
    
    // ======== NOUVEAU CODE POUR MODALS ET DÉTAILS ========
    
    // Animation des modals
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            // Animation pour le contenu du modal
            const modalContent = this.querySelector('.modal-content');
            modalContent.style.opacity = '0';
            modalContent.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                modalContent.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                modalContent.style.opacity = '1';
                modalContent.style.transform = 'translateY(0)';
            }, 150);
        });
        
        // Réinitialiser les styles lors de la fermeture
        modal.addEventListener('hidden.bs.modal', function() {
            const modalContent = this.querySelector('.modal-content');
            modalContent.style.transition = '';
            modalContent.style.opacity = '';
            modalContent.style.transform = '';
        });
    });
    
    // Effet de survol sur les boutons de détail
    const detailsButtons = document.querySelectorAll('.btn-details');
    detailsButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary');
        });
        
        button.addEventListener('mouseleave', function() {
            this.classList.remove('btn-primary');
            this.classList.add('btn-outline-primary');
        });
    });
});

// Fonction pour animer les éléments au défilement
function animateOnScroll() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    
    elements.forEach(element => {
        const elementPosition = element.getBoundingClientRect().top;
        const screenPosition = window.innerHeight - 100;
        
        if(elementPosition < screenPosition) {
            element.classList.add('animated');
        }
    });
}

// Écouter l'événement de défilement
window.addEventListener('scroll', animateOnScroll);