<main>
    <section class="banner-geral">
        <picture>
            <source>
            <img src="imagens/blog/banner.png" alt="">
        </picture>
        <div class="absolute">
            <div class="container">
                <h1>Acontede no <strong>Jacomar</strong></h1>
            </div>
        </div>
    </section>

    <section class="destaque">
        <div class="container d-flex">
            <div class="box-maior d-flex">
                <div class="box d-flex-c">
                    <a href="blog-interna" class="img">
                        <img src="imagens/blog/blog1.png" alt="">
                    </a>
                    <div class="texto d-flex-c">
                        <span>09 de Julho 2025</span>
                        <h4>Cerveja: curiosidades e dicas de harmonização</h4>
                        <p>
                            A bebida surgiu há cerca de 10 mil anos e os primeiros registros dela constam no Egito. Desde então, a cerveja vem conquistando o paladar do mundo inteiro e ocupa o primeiro lugar entre as bebidas mais consumidas pelos brasileiros.
                        </p>
                    </div>
                </div>
            </div>
            <div class="box-menor d-flex-c">
                <div class="box d-flex">
                    <a href="blog-interna" class="img">
                        <img src="imagens/blog/blog2.png" alt="">
                    </a>
                    <div class="texto d-flex-c">
                        <span>09 de Julho 2025</span>
                        <h4>Drinks para aquecer no inverno: receitas e dicas</h4>
                        <a href="blog-interna">Leia mais</a>
                    </div>
                </div>
                <div class="box d-flex">
                    <a href="blog-interna" class="img">
                        <img src="imagens/blog/blog3.png" alt="">
                    </a>
                    <div class="texto d-flex-c">
                        <span>09 de Julho 2025</span>
                        <h4>Como montar uma tábua de frios e harmonizá-la com vinhos</h4>
                        <a href="blog-interna">Leia mais</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="conteudo">
        <div class="container d-flex-c">
            <div class="topo d-flex">
                <h2>Novidades <strong>Jacomar</strong></h2>
                <div class="categorias d-flex">
                    <a href="" class="ativo">Todos</a>
                    <a href="">Tendências</a>
                    <a href="">Alimentação</a>
                    <a href="">Sustentabilidade</a>
                    <a href="">Saúde</a>
                    <a href="">Mercado</a>
                    <a href="">Tecnologia</a>
                </div>
            </div>
            <div class="box-div">
                <?php 
                $imagensBase = ['11', '12', '13'];

                for ($i = 0; $i < 9; $i++): 
                    $idImg = $imagensBase[$i % 3]; 
                ?>
                    <div class="box d-flex-c">
                        <a href="blog-interna" class="img">
                            <span>Categoria</span>
                            <img src="imagens/blog/blog<?= $idImg ?>.png" alt="Blog <?= $idImg ?>">
                        </a>
                        <div class="texto">
                            <span>09 de Julho 2025</span>
                            <h4>Drinks para aquecer no inverno: receitas e dicas</h4>
                        </div>
                        <div class="link">
                            <a href="blog-interna">Leia mais</a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <?php include 'includes/paginacao.php'; ?>
        </div>
    </section>
</main>