<main>
    <!-- Coloquei duas classes .txt-left e .txt-right para usar no
    .banner-mid .texto 
    .banner-ofertas .box .texto
    elas servem para posicionar o texto -->

    <section class="precos">
        <div class="container d-flex-c">
            <div class="titulo d-flex">
                <h2>Preços <strong>imperdíveis</strong></h2>
                <p>
                    Selecionamos os produtos queridinhos com os preços mais baixos. <strong>Aproveite!</strong>
                </p>
                <span class="data">
                    Até 12/12
                </span>
            </div>
            <?php
                // Array com os dados dos produtos
                $produtos = [
                    ["img" => "img1.png", "cat" => "Refrigerante", "nome" => "Coca-cola 2l", "velho" => "13,00", "novo" => "10", "unid" => ""],
                    ["img" => "img2.png", "cat" => "Frutas", "nome" => "Banana", "velho" => "13,00KG", "novo" => "10", "unid" => "/kg"],
                    // Adicione mais 6 itens aqui para totalizar 8...
                ];

                // Se quiser testar com 8 itens idênticos aos acima rapidamente:
                $vitrine = array_merge($produtos, $produtos, $produtos, $produtos);
            ?>
            <div class="precos-div d-flex">
                <div class="precos-slider">
                    <?php foreach ($vitrine as $item): ?>
                        <div>
                            <div class="box d-flex-c">
                                <div class="img d-flex">
                                    <img src="imagens/ofertas/<?php echo $item['img']; ?>" alt="<?php echo $item['nome']; ?>">
                                    <span class="oferta">Oferta</span>
                                </div>
                                <div class="texto">
                                    <span class="categoria"><?php echo $item['cat']; ?></span>
                                    <h4><?php echo $item['nome']; ?></h4>
                                </div>
                                <div class="valor">
                                    <span class="v-1">R$<?php echo $item['velho']; ?></span>
                                    <p class="v-2"> 
                                        R$<span class="span-1"><?php echo $item['novo']; ?></span>,00
                                        <span class="span-2"><?php echo $item['unid']; ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="precos-prev desktop arrow">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
                <button class="precos-next desktop arrow">
                    <i class="fa-solid fa-angle-right"></i>
                </button>
            </div>
            <div class="mobile arrow">
                <button class="precos-prev">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
                <button class="precos-next">
                    <i class="fa-solid fa-angle-right"></i>
                </button>
            </div>
        </div>
    </section>

    <section class="banner-mid">
        <div class="container">
            <img src="imagens/ofertas/bn1.png" alt="">
            <div class="absolute">
                <div class="texto d-flex-c txt-left">
                    <h2>Tabloides <strong>online</strong></h2>
                    <p>
                        Ofertas fresquinhas, direto das nossas lojas pra você economizar todos os dias.
                    </p>
                    <a href="javascript:void(0)" 
                        class="link btn-tabloide js-open-modal" 
                        data-link="https://issuu.com/jacomarsupermercados/docs/tabloide_semanal_-_15.10_a_21.10.2025?fr=sY2RiODgzNDQ3MzI" 
                        data-target="#modalTabloide">
                        Ver tabloide
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="videos">
        <img class="bg" src="imagens/ofertas/bg.png" alt="">
        <div class="content d-flex">
            <div class="videos-div d-flex-c">
                <div class="videos-slider">
                    <div>
                        <a class="box js-open-modal" data-link="https://www.youtube.com/embed/woA3ZqWhqLw?si=2Dtlt575mhO5-jm0?autoplay=1" data-target="#modalVideo">
                            <div class="video-overlay">
                                <i class="fa-solid fa-play"></i>
                            </div>
                            <img src="https://img.youtube.com/vi/xbJyjKMBUc8/maxresdefault.jpg" alt="Thumbnail do Vídeo">
                        </a>
                    </div>
                    <div>
                        <a class="box js-open-modal" data-link="https://www.youtube.com/embed/woA3ZqWhqLw?si=2Dtlt575mhO5-jm0?autoplay=1" data-target="#modalVideo">
                            <div class="video-overlay">
                                <i class="fa-solid fa-play"></i>
                            </div>
                            <img src="https://img.youtube.com/vi/woA3ZqWhqLw/maxresdefault.jpg" alt="Thumbnail do Vídeo">
                        </a>
                    </div>
                    <div>
                        <a class="box js-open-modal" data-link="https://www.youtube.com/embed/woA3ZqWhqLw?si=2Dtlt575mhO5-jm0?autoplay=1" data-target="#modalVideo">
                            <div class="video-overlay">
                                <i class="fa-solid fa-play"></i>
                            </div>
                            <img src="https://img.youtube.com/vi/GESF6n7wydQ/maxresdefault.jpg" alt="Thumbnail do Vídeo">
                        </a>
                    </div>
                </div>
                
                <div class="mobile arrow">
                    <button class="videos-prev">
                        <img src="imagens/ofertas/seta1.png" alt="">
                    </button>
                    <button class="videos-next">
                        <img src="imagens/ofertas/seta2.png" alt="">
                    </button>
                </div>
            </div>
            <div class="texto">
                <h2>Ofertas da <strong>TV</strong></h2>
                <p>
                    Perdeu aquele comercial que passou tão rápido? Não se preocupe! Aqui você pode relembrar todas as promoções incríveis que foram exibidas na telinha. Fique por dentro das ofertas imperdíveis que podem ter passado despercebidas!
                </p>
            </div>
        </div>
    </section>

    <section class="banner-bottom">
        <div class="container d-flex-c">
            <div class="titulo d-flex">
                <h2>Você escolhe como quer <strong>economizar</strong></h2>
                <p>
                    No tabloide, no WhatsApp ou no nosso Clube: tem vantagem esperando por você em todos os canais.
                </p>
            </div>
            <div class="banner-div d-flex">
                <div class="banner-ofertas">
                    <div>
                        <div class="box d-flex">
                            <img src="imagens/ofertas/bn2.png" alt="">
                            <div class="absolute">
                                <div class="texto d-flex-c txt-right">
                                    <h2>Ofertas no <strong>WhatsApp</strong></h2>
                                    <p>
                                        Cadastre-se no canal oficial e receba promoções direto no seu celular, sem spam.
                                    </p>
                                    <a href="" class="link">Quero receber</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="box d-flex">
                            <img src="imagens/ofertas/bn3.png" alt="">
                            <div class="absolute">
                                <div class="texto d-flex-c txt-left">
                                    <h2>Ofertas no <strong>WhatsApp</strong></h2>
                                    <p>
                                        Cadastre-se no canal oficial e receba promoções direto no seu celular, sem spam.
                                    </p>
                                    <a href="" class="link">Quero receber</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="ofertas-prev desktop arrow">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
                <button class="ofertas-next desktop arrow">
                    <i class="fa-solid fa-angle-right"></i>
                </button>
            </div>
            <div class="mobile arrow">
                <button class="ofertas-prev">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
                <button class="ofertas-next">
                    <i class="fa-solid fa-angle-right"></i>
                </button>
            </div>
        </div>
    </section>

    <div id="modalTabloide" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="modal-close">&times;</span>
            <div class="modal-wrapper-iframe">

            </div>
        </div>
    </div>

    <div id="modalVideo" class="modal-overlay" style="display: none;">
        <div class="modal-content modal-video-size">
            <span class="modal-close-video">&times;</span>
            <div class="modal-wrapper-video"></div>
        </div>
    </div>
</main>