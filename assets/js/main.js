document.addEventListener('DOMContentLoaded', () => {
    

   
    // Initializing AOS scroll engine transitions
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out'
    });

    // Lazy load monitoring and execution for the percentage metric charts bars
    const aboutSection = document.getElementById('about');
    const metricsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                document.querySelectorAll('.metric-fill').forEach(fill => {
                    fill.style.width = fill.getAttribute('data-width');
                });
                metricsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });
    if (aboutSection) metricsObserver.observe(aboutSection);

    // Initializing the master full screen hero dynamic banner slider tracking system
    // REMOVED effect: 'fade' to fix the text-stacking visual bug
    const heroSwiper = new Swiper('.hero-swiper', {
        loop: true,
        grabCursor: true,
        speed: 800,
        autoplay: { 
            delay: 6000, 
            disableOnInteraction: false 
        },
        pagination: { 
            el: '.swiper-pagination', 
            clickable: true 
        }
    });

    // Initializing GLightbox picture popup modal layers
    const lightbox = GLightbox({ selector: '.glightbox' });

    // Dynamic filtering interface configuration logic loops mapping array matrix
    const filterButtons = document.querySelectorAll('.filter-btn');
    const filterTriggers = document.querySelectorAll('.filter-trigger');
    const filterItems = document.querySelectorAll('.filter-item');

    function executeFilterRouting(targetCategory) {
        filterItems.forEach(item => {
            const matchesCategory = targetCategory === 'all' || item.getAttribute('data-category') === targetCategory;
            if (matchesCategory) {
                item.style.display = 'block';
                setTimeout(() => item.style.opacity = '1', 50);
            } else {
                item.style.opacity = '0';
                setTimeout(() => item.style.display = 'none', 300);
            }
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            executeFilterRouting(this.getAttribute('data-filter'));
        });
    });

    filterTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            const targetCategory = this.getAttribute('data-filter');
            const targetButton = document.querySelector(`.filter-btn[data-filter="${targetCategory}"]`);
            if (targetButton) targetButton.click();
        });
    });

    // Form Submissions Intercept with safety element check
    const inquiryForm = document.getElementById('inquiryForm');
    if (inquiryForm) {
        inquiryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Your premium system briefing has been safely compiled. An Elite Account Architect will contact you in under two working hours.');
            this.reset();
        });
    }

    // Numeric counter animations logic processing sequence
    const countObservers = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const finalLimit = parseInt(element.getAttribute('data-target'));
                let currentCount = 0;
                const incrementSpeedValue = Math.ceil(finalLimit / 50);
                
                const countingTimerSequence = setInterval(() => {
                    currentCount += incrementSpeedValue;
                    if (currentCount >= finalLimit) {
                        element.innerText = finalLimit.toLocaleString();
                        clearInterval(countingTimerSequence);
                    } else {
                        element.innerText = currentCount.toLocaleString();
                    }
                }, 25);
                observer.unobserve(element);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.counter').forEach(countNode => countObservers.observe(countNode));
});

const gallerySwiper = new Swiper(".gallerySwiper",{

    slidesPerView:1,
    spaceBetween:25,
    loop:true,
    autoplay:{
        delay:3500,
        disableOnInteraction:false,
    },

    pagination:{
        el:".swiper-pagination",
        clickable:true,
    },

    navigation:{
        nextEl:".swiper-button-next",
        prevEl:".swiper-button-prev",
    },

    breakpoints:{
        576:{
            slidesPerView:2,
        },
        768:{
            slidesPerView:3,
        },
        992:{
            slidesPerView:4,
        },
        1200:{
            slidesPerView:4,
        }
    }

});


const productSwiper = new Swiper(".productSwiper", {
    slidesPerView: 1,
    spaceBetween: 25,
    loop: true,

    autoplay: {
        delay: 3500,
        disableOnInteraction: false,
    },

    pagination: {
        el: ".productSwiper .swiper-pagination",
        clickable: true,
    },

    navigation: {
        nextEl: ".productSwiper .swiper-button-next",
        prevEl: ".productSwiper .swiper-button-prev",
    },

    breakpoints: {
        576: {
            slidesPerView: 2,
        },
        768: {
            slidesPerView: 3,
        },
        992: {
            slidesPerView: 4,
        },
        1200: {
            slidesPerView: 4,
        }
    }
});