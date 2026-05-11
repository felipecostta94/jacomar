$(document).ready(function(){

    // Deixa os slides do mesmo tamanho, pegando sempre o tamanho maior
    function setSlideHeight(sliderClass) {
        var maxHeight = 0;

        // Resetar a altura dos slides
        $(sliderClass + ' .slick-slide').css('height', 'auto');

        // Iterar sobre os slides para encontrar a maior altura
        $(sliderClass + ' .slick-slide').each(function(){
        var slideHeight = $(this).outerHeight(true);
        maxHeight = Math.max(maxHeight, slideHeight);
        });

        // Definir a altura de todos os slides com a altura máxima encontrada
        $(sliderClass + ' .slick-slide').css('height', (maxHeight + 10) + 'px');
    }
    
    function setTextoHeight(sliderClass) {
        var maxTextoHeight = 0;
        var maxTxtHeight = 0;

        // Resetar altura de .texto e .txt
        $(sliderClass + ' .box .texto').css('height', 'auto');
        $(sliderClass + ' .box .texto .txt').css('height', 'auto');

        // Encontrar maior altura de .texto
        $(sliderClass + ' .box .texto').each(function () {
            var h = $(this).outerHeight(true);
            if (h > maxTextoHeight) maxTextoHeight = h;
        });

        // Encontrar maior altura de .txt (dentro de .texto)
        $(sliderClass + ' .box .texto .txt').each(function () {
            var h = $(this).outerHeight(true);
            if (h > maxTxtHeight) maxTxtHeight = h;
        });

        // Aplicar altura máxima
        $(sliderClass + ' .box .texto').css('height', maxTextoHeight + 'px');
        $(sliderClass + ' .box .texto .txt').css('height', maxTxtHeight + 'px');
    }
    
    // Chamar a função quando o slider é inicializado
    $('.depoimentos-slider').on('init', function() {
        setSlideHeight('.depoimentos-slider');
        setTextoHeight('.-slider');
    });
    
    $(window).on('resize', function() {
        setSlideHeight('.depoimentos-slider');
        setTextoHeight('.-slider');
    });

    $('.banner-slider').slick({
        infinite: true,
        autoplay: false,
        dots: false,
        arrows: true,
        centerMode: true,
        speed: 1000,
        autoplaySpeed: 3000,
        prevArrow: $(".bn-prev"),
        nextArrow: $(".bn-next"),
        slidesToShow: 1,
        slidesToScroll: 1,
        responsive: [
            {
            breakpoint: 2000,
            settings: {
                centerPadding: '8%',
            }
            },
            {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
            }
            }
        ]
    });

    $('.galeria-slider').slick({
        infinite: false,
        autoplay: false,
        dots: false,
        arrows: true,
        speed: 1000,
        prevArrow: $(".gal-prev"),
        nextArrow: $(".gal-next"),
        slidesToShow: 2,
        slidesToScroll: 1,
    });

    $('.depoimentos-slider').slick({
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        dots: false,
        arrows: true,
        speed: 1000,
        prevArrow: $(".depo-prev"),
        nextArrow: $(".depo-next"),
        slidesToShow: 3,
        slidesToScroll: 1,
        responsive: [
        {
        breakpoint: 1000,
        settings: {
            slidesToShow: 2,
        }
        },
        {
        breakpoint: 600,
        settings: {
            slidesToShow: 1,
        }
        }
    ]
    });

    $('.precos-slider').slick({
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        dots: false,
        arrows: true,
        speed: 1000,
        prevArrow: $(".precos-prev"),
        nextArrow: $(".precos-next"),
        slidesToShow: 4,
        slidesToScroll: 1,
        responsive: [
        {
        breakpoint: 1000,
        settings: {
            slidesToShow: 3,
        }
        },
        {
        breakpoint: 800,
        settings: {
            slidesToShow: 2,
        }
        },
        {
        breakpoint: 600,
        settings: {
            slidesToShow: 1,
        }
        }
    ]
    });

    $('.videos-slider').slick({
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        dots: false,
        arrows: true,
        speed: 600,
        prevArrow: $(".videos-prev"),
        nextArrow: $(".videos-next"),
        slidesToShow: 1,
        centerMode: false,
    });

    $('.banner-ofertas').slick({
        infinite: true,
        autoplay: true,
        dots: false,
        arrows: true,
        speed: 1000,
        prevArrow: $(".ofertas-prev"),
        nextArrow: $(".ofertas-next"),
        slidesToShow: 1,
        slidesToScroll: 1,
    });

    $('.linha-conteudo').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.linha-dots'
    });
    $('.linha-dots').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        asNavFor: '.linha-conteudo',
        prevArrow: $(".linha-prev"),
        nextArrow: $(".linha-next"),
        centerMode: false,
        focusOnSelect: true,
        arrows: true,
        infinite: false,
        dots: false
    });

    $('.anuncio-slider').each(function() {
        var $thisSlider = $(this);

        $thisSlider.slick({
            infinite: true,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: false,
            arrows: true,
            speed: 1000,
            prevArrow: $thisSlider.parent().find(".anuncio-prev"),
            nextArrow: $thisSlider.parent().find(".anuncio-next"),
            slidesToShow: 1,
            slidesToScroll: 1,
        });
    });

    $('.fornecedores-slider').slick({
        slidesToShow: 4, 
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 0, 
        speed: 7000, 
        cssEase: 'linear',
        infinite: true,
        arrows: false,
        dots: false,
        pauseOnHover: false,
        pauseOnFocus: false,
        responsive: [
            {
            breakpoint: 800,
            settings: {
                slidesToShow: 3,
            }
            },
            {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
            }
            }
        ]
    });

});


  