<main>
    <section class="banner-geral">
        <picture>
            <source>
            <img src="imagens/lojas/banner.png" alt="">
        </picture>
        <div class="absolute">
            <div class="container d-flex">
                <h1>Encontre a loja mais<br> próxima de <strong>você!</strong></h1>
            </div>
        </div>
    </section>

    <section class="conteudo">
        <div class="container">
            <div class="titulo d-flex" >
                <h2>Nossas <strong>lojas</strong></h2>
                <p>
                    Encontre a loja <span>jacomar</span> mais perto de você e aproveite todas as ofertas especiais da sua região.
                </p>
            </div>
            <div class="filtro-mapa d-flex">
                <select name="" id="">
                    <option>Cidade</option>
                    <option>Cidade</option>
                    <option>Cidade</option>
                    <option>Cidade</option>
                    <option>Cidade</option>
                    <option>Cidade</option>
                </select>
                <select name="" id="">
                    <option>Bairro</option>
                    <option>Bairro</option>
                    <option>Bairro</option>
                    <option>Bairro</option>
                    <option>Bairro</option>
                </select>
                <select name="" id="">
                    <option>Tipo de loja</option>
                    <option>Tipo de loja</option>
                    <option>Tipo de loja</option>
                    <option>Tipo de loja</option>
                </select>
                <button>Filtrar</button>
            </div>
            <div class="mapa-div d-flex">
                <div class="mapa d-flex">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3601.206717184539!2d-49.3049981!3d-25.4981515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94dce3431592a7dd%3A0xff79239ab8270d4c!2sSupermercado%20Jacomar%20-%20Pedro%20Gusso!5e0!3m2!1sen!2sbr!4v1769028224288!5m2!1sen!2sbr&iwloc=near" width="1320" height="718" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="lista-mapas d-flex-w">
                    <?php
                    // Simulando uma lista de lojas que viria do seu Banco de Dados
                    // Repetindo os dados 4 vezes para totalizar 8 boxes
                    for ($i = 0; $i < 4; $i++): 
                    ?>
                        <div class="box">
                            <div class="topo">
                                <h4>Jacomar Ganchinho</h4>
                            </div>
                            <div class="loja-info d-flex">
                                <div class="img">
                                    <img src="imagens/lojas/img1.png" alt="Jacomar Ganchinho">
                                </div>
                                <div class="texto d-flex-c">
                                    <div class="tags">
                                        <span>Espaço Gourmet</span>
                                        <span>Estacionamento Coberto</span>
                                    </div>
                                    <div class="detalhes d-flex-c">
                                        <span class="info-txt"><i class="fa-regular fa-clock"></i> Segunda a sábado, das 08h às 22h</span>
                                        
                                        <a href="tel:4131235450" class="link-mapa">
                                            <i class="fa-solid fa-phone"></i> (41) 3123-5450
                                        </a>
                                        
                                        <a href="https://www.google.com/maps/search/?api=1&query=R.+Eduardo+Pinto+da+Rocha,+3225+-+Ganchinho,+Curitiba" target="_blank" class="link-mapa">
                                            <i class="fa-solid fa-location-dot"></i> R. Eduardo Pinto da Rocha, 3225 - Ganchinho, Curitiba
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box">
                            <div class="topo">
                                <h4>Jacomar Juri Danilenko</h4>
                            </div>
                            <div class="loja-info d-flex">
                                <div class="img">
                                    <img src="imagens/lojas/img2.png" alt="Jacomar Juri Danilenko">
                                </div>
                                <div class="texto d-flex-c">
                                    <div class="tags">
                                        <span>Espaço Gourmet</span>
                                    </div>
                                    <div class="detalhes d-flex-c">
                                        <span class="info-txt">
                                            <i class="fa-regular fa-clock"></i> De segunda à sexta-feira: das 08h às 21h<br>
                                            Aos sábados: das 08h às 21h30
                                        </span>
                                        
                                        <a href="tel:4131235450" class="link-mapa">
                                            <i class="fa-solid fa-phone"></i> (41) 3123-5450 • (41) 3123-5450
                                        </a>
                                        
                                        <a href="https://www.google.com/maps/search/?api=1&query=R.+Juri+Danilenko,+4243+-+Guabirotuba" target="_blank" class="link-mapa">
                                            <i class="fa-solid fa-location-dot"></i> R. Juri Danilenko, 4243 - Guabirotuba
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </section>
</main>