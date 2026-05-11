$(document).ready(function(){
  
  // Função para verificar a rolagem e aplicar a classe .fixed
	function toggleFixedClass() {
	  if ($(window).scrollTop() > 0) {
	      $('.header').addClass('fixed');
	  } else {
	      $('.header').removeClass('fixed');
	  }
	}
	// Verificação inicial
	toggleFixedClass();

	// Atualização durante o scroll
	$(window).on('scroll', toggleFixedClass);


  //Abrir menu mobile
  $('.open-mobile').on('click', function() {
    $('.header-mobile').addClass('opened');
    });

  $('.close-mobile').on('click', function() {
    $('.header-mobile').removeClass('opened');
  });

  $('.header-mobile .hover-btn').on('click', function() {
    $(this).find('.hover1').toggleClass('open');
  });

  // Sempre que clicar em uma detail(FAQ) as outras vão fechar, ajustar colocando a classe da div
  // $(".faq-content details").on("click", function () {
  //     // Fecha todos os <details> exceto o atual
  //     $(".faq-content details").not(this).removeAttr("open");
  // });

  AOS.init();

  $('.duvidas .faq-content details summary').click(function (e) {
    e.preventDefault();
    
    const $details = $(this).parent();
    const $content = $(this).next('.content');
    
    // Se o item clicado já estiver aberto, fecha ele com animação
    if ($details.prop('open')) {
        $content.slideUp(300, function () {
            $details.prop('open', false);
        });
    } else {
        // 1. Fecha os outros que estiverem abertos PRIMEIRO
        // Selecionamos apenas os que já estão com o atributo [open]
        $('.duvidas .faq-content details[open]').each(function() {
            const $other = $(this);
            $other.find('.content').slideUp(300, function() {
                $other.prop('open', false);
            });
        });

        // 2. Abre o item atual (com um mini delay opcional para não encavalar as animações)
        $details.prop('open', true);
        $content.hide().slideDown(300);
    }
  });
    
   // FUNÇÃO ÚNICA DE ABERTURA
    $('.js-open-modal').on('click', function(e) {
        e.preventDefault();

        var linkDinamico = $(this).attr('data-link'); // Pega o link do PHP
        var targetModal = $(this).attr('data-target'); // Define qual modal abrir

        if (linkDinamico) {
            // Se o alvo for o modal de vídeo, usamos a div de vídeo, se não, a de tabloide
            var container = (targetModal === '#modalVideo') ? '.modal-wrapper-video' : '.modal-wrapper-iframe';
            
            var iframeHtml = '<iframe src="' + linkDinamico + '" allowfullscreen allow="autoplay; clipboard-write; encrypted-media"></iframe>';
            
            $(container).html(iframeHtml);
            $(targetModal).fadeIn(300);
            $('body').css('overflow', 'hidden');
        }
    });

    // FUNÇÃO ÚNICA DE FECHAMENTO
    function fecharModais() {
        $('.modal-overlay').fadeOut(300, function() {
            $('.modal-wrapper-iframe, .modal-wrapper-video').empty();
            $('body').css('overflow', 'auto');
        });
    }

    // Fechar ao clicar no X ou no fundo escuro
    $('.modal-close, .modal-close-video, .modal-overlay').on('click', function(e) {
        if (e.target !== this && !$(e.target).hasClass('modal-close') && !$(e.target).hasClass('modal-close-video')) return;
        fecharModais();
    });

    // Fechar com a tecla ESC
    $(document).keyup(function(e) {
        if (e.key === "Escape") fecharModais();
    });

});


  