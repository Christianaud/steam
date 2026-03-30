 document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.getElementById('gameCarousel');
    const thumbnails = document.querySelectorAll('.thumbnail');
    const bsCarousel = new bootstrap.Carousel(carousel);
    
    // Mettre à jour l'état actif des vignettes
    carousel.addEventListener('slid.bs.carousel', function() {
        const activeIndex = document.querySelector('#gameCarousel .carousel-item.active').dataset.bsSlideTo;
        
        thumbnails.forEach((thumb, index) => {
            if (index === activeIndex) {
                thumb.classList.add('active');
            } else {
                thumb.classList.remove('active');
            }
        });
    });
    
    // Gérer le clic sur les vignettes
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            const slideTo = thumbnail.getAttribute('data-bs-slide-to');
            bsCarousel.to(parseInt(slideTo));
        });
    });
});