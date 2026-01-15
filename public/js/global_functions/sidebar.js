$(document).ready(function () {
    //jquery for toggle sub menus
    $('.sub-btn').click(function () {
        // Cierra todos los submenús excepto el que se está abriendo
        $('.sub-menu').not($(this).next('.sub-menu')).slideUp();

        $(this).next('.sub-menu').slideToggle();

        $(this).find('.dropdown').toggleClass('rotate');
    });

    $('#imgbl').click(function () {
        // Cierra todos los submenús excepto el que se está abriendo
        $('.sub-menu').not($(this).next('.sub-menu')).slideUp();
        $('.side-bar').removeClass('active');
        $('.menu-btn').css("visibility", "visible");
    });
});

const imgbl = document.getElementById("imgbl");
const barraLateral = document.querySelector(".barra-lateral");
const spans = document.querySelectorAll("span");
const circulo = document.querySelector(".circulo");
const contenido = document.querySelector(".contenido");
const main = document.querySelector("main");

contenido.addEventListener("click", () => {
    barraLateral.classList.toggle("max-barra-lateral");
    if (barraLateral.classList.contains("max-barra-lateral")) {
        contenido.children[0].style.display = "none";
        contenido.children[1].style.display = "block";
    }
    else {
        contenido.children[0].style.display = "block";
        contenido.children[1].style.display = "none";
    }
    if (window.innerWidth <= 320) {
        barraLateral.classList.add("mini-barra-lateral");
        main.classList.add("min-main");
        spans.forEach((span) => {
            span.classList.add("oculto");
        })
    }
});

imgbl.addEventListener("click", () => {
    barraLateral.classList.toggle("mini-barra-lateral");
    main.classList.toggle("min-main");
    spans.forEach((span) => {
        span.classList.toggle("oculto");
    });
});




