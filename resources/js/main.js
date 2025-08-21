
// navbar
let buttonEvent = document.querySelector('#button_event');
let setting = document.querySelector('#setting');
let close = document.querySelector('#close');

buttonEvent.addEventListener('click', () => {

    if (setting && close) {
        setting.classList.toggle('d-none')
        close.classList.toggle('d-none')
    }

});

// dark mode
document.addEventListener('DOMContentLoaded', () => {

    const darkBtn = document.querySelector('#darkMode');

    const h1 = document.querySelector('h1');

    const revisorDark = document.querySelector('#revisorDark');

    darkBtn.addEventListener('click', () => {

        document.body.classList.toggle('dark-mode');

        if(document.body.classList.contains('dark-mode')){

            darkBtn.innerHTML = '<i class="bi bi-brightness-high-fill fs-4"></i>'
            h1.style.color = 'white'
            revisorDark.style.color = 'white'

        }else{

            darkBtn.innerHTML = '<i class="bi bi-moon-fill fs-4" id="moon"></i>'
            h1.style.color = '#203E31'
            revisorDark.style.color = 'black'

        }

    })

});

// swiper
// var swiper = new Swiper(".mySwiper", {
//     slidesPerView: 3,
//     spaceBetween: 30,
//     freeMode: true,
//     pagination: {
//         el: ".swiper-pagination",
//         clickable: true,
//     },
// });