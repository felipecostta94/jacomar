// $(document).ready(function() {
//     let currentIndex = 0;
//     const visibleAmount = 7;
//     const $dots = $('.year-dot');
//     const totalItems = $dots.length;
//     const $track = $('.timeline-track');

//     function goToTimeline(index) {
//         if (index < 0 || index >= totalItems) return;
//         currentIndex = index;

//         // 1. Gerencia as classes das bolinhas e textos
//         $dots.removeClass('active filled'); 
        
//         $dots.each(function(i) {
//             if (i <= currentIndex) {
//                 $(this).addClass('filled'); // Bolinha fica vermelha
//             }
//             if (i === currentIndex) {
//                 $(this).addClass('active'); // Texto fica com cor viva
//             }
//         });

//         // 2. Atualiza o conteúdo (Card que sobe)
//         $('.timeline-item').removeClass('active');
//         $(`.timeline-item[data-index="${currentIndex}"]`).addClass('active');

//         // 3. Movimentação do Slider (Janela de 7 itens)
//         let offset = 0;
//         if (totalItems > visibleAmount && currentIndex >= visibleAmount) {
//             // Move a régua para a esquerda conforme avança
//             offset = (currentIndex - (visibleAmount - 1)) * (100 / totalItems);
//         }
//         $track.css('transform', `translateX(-${offset}%)`);

//         // 4. Barra de progresso vermelha
//         const progressPercent = (currentIndex / (totalItems - 1)) * 100;
//         $('.progress-line').css('width', progressPercent + '%');
//     }

//     // Cliques
//     $dots.on('click', function() {
//         goToTimeline($(this).data('index'));
//     });

//     $('#nextBtn').on('click', function() {
//         goToTimeline(currentIndex + 1);
//     });

//     $('#prevBtn').on('click', function() {
//         goToTimeline(currentIndex - 1);
//     });

//     // Inicia apenas com o primeiro (índice 0) destacado
//     goToTimeline(0);
// });

// $(document).ready(function() {
//     let currentIndex = 0;
//     const $window = $('.timeline-window');
//     const $track = $('.timeline-track');
//     const $dots = $('.year-dot');
//     const totalItems = $dots.length;

//     function goToTimeline(index) {
//         if (index < 0 || index >= totalItems) return;
//         currentIndex = index;

//         // 1. Gerencia as classes Visuais
//         $dots.removeClass('active filled');
//         $dots.each(function(i) {
//             if (i <= currentIndex) $(this).addClass('filled');
//             if (i === currentIndex) $(this).addClass('active');
//         });

//         // 2. Atualiza o conteúdo (o card que sobe)
//         $('.timeline-item').removeClass('active');
//         $(`.timeline-item[data-index="${currentIndex}"]`).addClass('active');

//         // 3. Lógica de Scroll Suave (Responsivo)
//         const $activeDot = $dots.eq(currentIndex);
//         // Calcula a posição para centralizar a bolinha na janela
//         const scrollPos = $activeDot.position().left + $window.scrollLeft() - ($window.width() / 2) + ($activeDot.width() / 2);

//         $window.stop().animate({
//             scrollLeft: scrollPos
//         }, 500);

//         // 4. Atualiza a largura da barra vermelha
//         const progressWidth = (currentIndex / (totalItems - 1)) * 100;
//         $('.progress-line').css('width', progressWidth + '%');
//     }

//     // Eventos
//     $dots.on('click', function() {
//         goToTimeline($(this).data('index'));
//     });

//     $('#nextBtn').on('click', function() {
//         if (currentIndex < totalItems - 1) goToTimeline(currentIndex + 1);
//     });

//     $('#prevBtn').on('click', function() {
//         if (currentIndex > 0) goToTimeline(currentIndex - 1);
//     });

//     // Suporte para Touch (Mobile) - Opcional, o scroll nativo já ajuda
//     $window.on('scroll', function() {
//         // Se quiser que a barra vermelha acompanhe o scroll manual, 
//         // adicione uma lógica de detecção de item aqui.
//     });

//     // Inicializa
//     goToTimeline(0);
// });

$(document).ready(function() {
    let currentIndex = 0;
    const visibleAmount = 7;
    const $dots = $('.linha-tempo .year-dot');
    const totalItems = $dots.length;
    const $track = $('.linha-tempo .timeline-track');
    
    // Seletores dos botões
    const $prevBtn = $('#prevBtn');
    const $nextBtn = $('#nextBtn');

    function initTimeline() {
        if (totalItems > visibleAmount) {
            const newWidth = (totalItems / visibleAmount) * 100;
            $track.css('width', newWidth + '%');
        }
    }

    function goToTimeline(index) {
        if (index < 0 || index >= totalItems) return;
        currentIndex = index;

        // --- LÓGICA DAS SETAS (O que você pediu) ---
        $prevBtn.prop('disabled', currentIndex === 0);
        $nextBtn.prop('disabled', currentIndex === totalItems - 1);

        // 2. Atualiza classes das bolinhas
        $dots.removeClass('active filled');
        $dots.each(function(i) {
            if (i <= currentIndex) $(this).addClass('filled');
            if (i === currentIndex) $(this).addClass('active');
        });

        // 3. Troca o Conteúdo
        $('.linha-tempo .timeline-item').removeClass('active');
        $(`.linha-tempo .timeline-item[data-index="${currentIndex}"]`).addClass('active');

        // 4. Lógica do Slider
        let offset = 0;
        if (totalItems > visibleAmount) {
            if (currentIndex >= visibleAmount) {
                offset = (currentIndex - (visibleAmount - 1)) * (100 / totalItems);
            }
        }
        $track.css('transform', `translateX(-${offset}%)`);

        // 5. Barra Vermelha
        const progressPercent = (currentIndex / (totalItems - 1)) * 100;
        $('.linha-tempo .progress-line').css('width', progressPercent + '%');
    }

    $dots.on('click', function() {
        goToTimeline($(this).data('index'));
    });

    $nextBtn.on('click', function() {
        goToTimeline(currentIndex + 1);
    });

    $prevBtn.on('click', function() {
        goToTimeline(currentIndex - 1);
    });

    initTimeline();
    goToTimeline(0);
});