<!-- <div class="paginacao">
    <?php
    $paginas  = ceil((int)$totais["totalRecords"] / $limit);
    $limit_buttons = 4;

    $pag_init_butttons = $paginas > $limit_buttons && $pagina > ceil($limit_buttons / 2) ? ($pagina -  ceil($limit_buttons / 2) + 1)  : 1;

    $pag_limit_butttons = ($pag_init_butttons + $limit_buttons) > $paginas ? $paginas : ($pag_init_butttons + $limit_buttons);

    $search = !empty($_REQUEST["search"]) ? "?search=" . $_REQUEST["search"] : "";
    $ordem = "";
    
    $urlpag = './blog' . (!empty($_SESSION["idu"]) && !preg_match('/\d/', $_SESSION["idu"]) ? '/' . $_SESSION["idu"] : '');

    if ($pag_limit_butttons > 1) {  ?>
        <ul class='lista-paginacao d-flex'>
            <?php
            if ($pag_init_butttons > 1) {
                echo "<span class='nav prev'><a href='" . $urlpag . "/" . ($pag_init_butttons - 1) . $search . $ordem . "#blog'>❮</a></span>";
            };
            for ($pag = $pag_init_butttons; $pag <= $pag_limit_butttons; $pag++) {
                if ($pagina == $pag) {
                    echo  "<li><a href='javascript:;' class='active'>" . $pag . "</a></li>";
                } else {
                    echo  "<li><a href='" . $urlpag . (($pag > 1) ? "/" . $pag : "") . $search . $ordem . "#blog'>" . $pag . "</a></li>";
                };
            };
            if ($pag_limit_butttons < $paginas) {
                echo  "<span class='nav next'><a href='" . $urlpag . (($pag > 1) ? "/" . $pag : "") . $search . $ordem . "#blog'>❯</a></span>";
            };
            ?>
        </ul>
    <?php };
    ?>

</div>  -->

<div class="paginacao">
    <ul class='lista-paginacao d-flex'>
        <span class="nav prev"><a href=''>❮</a></span>
        <li><a href='javascript:;' class='active'>1</a></li>
        <li><a href='javascript:;' class=''>2</a></li>
        <li><a href='javascript:;' class=''>3</a></li>
        <span class="nav next"><a href=''>></a></span>
    </ul>
</div> 
