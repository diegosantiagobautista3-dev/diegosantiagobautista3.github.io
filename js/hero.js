javascript
// HERO PREMIUM EFFECTS

document.addEventListener(
'DOMContentLoaded',
() => {

    // Efecto navbar scroll

    const navbar =
    document.querySelector('.hero-navbar');

    window.addEventListener(
    'scroll',
    () => {

        if(window.scrollY > 50){

            navbar.style.background =
            'rgba(0,0,0,.55)';

        }

        else{

            navbar.style.background =
            'rgba(0,0,0,.25)';

        }

    });

    // Reveal animation

    const cards =
    document.querySelectorAll(
    '.stat-card,.service-box'
    );

    const observer =
    new IntersectionObserver(
    entries => {

        entries.forEach(entry => {

            if(entry.isIntersecting){

                entry.target.style.opacity = '1';

                entry.target.style.transform =
                'translateY(0)';

            }

        });

    },
    {
        threshold:.2
    });

    cards.forEach(card => {

        card.style.opacity = '0';

        card.style.transform =
        'translateY(40px)';

        card.style.transition =
        '.7s ease';

        observer.observe(card);

    });

});