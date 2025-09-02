/****** Site - Home ******/
window.addEventListener('DOMContentLoaded', (event) => {
   /*Swiper - start-swiper*/
   Swiper.use([SwiperPluginNavigation,SwiperPluginAutoPlay]);
    var startSwiper = new Swiper('#start-swiper', {
        navigation: {
            nextEl: '.nextEl',
            prevEl: '.prevEl'
        },
        loop: true,
        speed: 600,
        spaceBetween:50,
        passiveListeners: true,
        autoplay: {
            delay: 5000
        }
    });
    window.addEventListener('resize', () => {
        startSwiper.updateSize();
    });
    
    /*Swiper - feedback-swiper*/
    var feedbackSwiper = new Swiper('#feedback-swiper', {
        navigation: {
            nextEl: '.nextEl2',
            prevEl: '.prevEl2'
        },
        loop: true,
        spaceBetween:50,
        speed: 600,
        autoplay: {
            delay: 10000
        }
    });
    window.addEventListener('resize', () => {
        feedbackSwiper.updateSize();
    });
    
    /*accordion*/
    if(document.getElementById("con-1-arrow")){
        const con1 = document.getElementById("con-1-arrow");
        con1.addEventListener("click", (event) => {
            accordion('con-1');
        });
    }
    if(document.getElementById("con-2-arrow")){
        const con1 = document.getElementById("con-2-arrow");
        con1.addEventListener("click", (event) => {
            accordion('con-2');
        });
    }
    if(document.getElementById("con-3-arrow")){
        const con1 = document.getElementById("con-3-arrow");
        con1.addEventListener("click", (event) => {
            accordion('con-3');
        });
    }
    if(document.getElementById("con-4-arrow")){
        const con1 = document.getElementById("con-4-arrow");
        con1.addEventListener("click", (event) => {
            accordion('con-4');
        });
    }
    if(document.getElementById("con-5-arrow")){
        const con1 = document.getElementById("con-5-arrow");
        con1.addEventListener("click", (event) => {
            accordion('con-5');
        });
    }
    if(document.getElementById("con-6-arrow")){
        const con1 = document.getElementById("con-6-arrow");
        con1.addEventListener("click", (event) => {
            accordion('con-6');
        });
    }
});