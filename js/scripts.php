        <!-- SCRIPTS FIXOS -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
        
        <!-- SCRIPTS FIXO -->
        <script src="<?=ENDERECO?>js/libs/jquery-3.6.0.min.js"></script>
        <script src="<?=ENDERECO?>js/libs/jquery-migrate-1.2.1.min.js"></script>
        <script src="<?=ENDERECO?>js/libs/jquery-ui.min.js"></script>
        <script src="<?=ENDERECO?>js/libs/jnotify/jquery/jNotify.jquery.js" defer></script>
        <script src="<?=ENDERECO?>js/libs/jquery.mask.js"></script>
        <script src="<?=ENDERECO?>js/libs/jquery.mask.min.js"></script>
        <script src="<?=ENDERECO?>js/slick-1.8.1/slick.min.js"></script>
        <script src="<?=ENDERECO?>js/libs/aos.js"></script>
        <script src="<?=ENDERECO?>js/libs/fancybox.umd.js"></script>
        <script src="<?=ENDERECO?>js/libs/fancybox.js"></script>
        <script src="<?=ENDERECO?>js/libs/font.js"></script>
        <script src="<?=ENDERECO?>js/libs/sweetalert.js"></script>

        <!-- SCRIPTS -->
        <script src="<?=ENDERECO?>js/scripts.js"></script>
        <script src="<?=ENDERECO?>js/functions.js"></script>
        <script src="<?=ENDERECO?>js/contadores.js"></script>
        <script src="<?=ENDERECO?>js/sliders.js"></script>
        <script src="<?=ENDERECO?>js/linha-tempo.js"></script>
        <script src="<?=ENDERECO?>js/scrollAnimator.js"></script>

        <?php if(!empty($googleApi)):?>
            <script async src="https://cse.google.com/cse.js?cx=<?=$googleApi?>"></script>
        <?php endif;?>
    </body>
</html>