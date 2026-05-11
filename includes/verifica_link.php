<?php
// include_once __DIR__ . '/../admin/includes/functions.php';
// include_once __DIR__ . '/../admin/blog_post_class.php';
// include_once __DIR__ . '/../admin/blog_categoria_class.php';
// include_once __DIR__ . '/../admin/blog_tags_class.php';
// include_once __DIR__ . '/../admin/blog_comentarios_class.php';
// include_once __DIR__ . '/../admin/banner_class.php';
// include_once __DIR__ . '/../admin/seo_class.php';
// include_once __DIR__ . '/../admin/integracoes_class.php';

// $integracoes = buscaIntegracoes(array('ordem' => 'idintegracoes', 'dir' => 'asc'));
// if (!empty($integracoes)) {
//     $googleApi = $integracoes[0]['token'];
//     $googleMaps = $integracoes[1]['token'];
// }

// $MODULO = strtolower($MODULO);
// $MODULO = empty($MODULO) ? 'home' : $MODULO;

// $REQUEST_P = empty($_REQUEST['p']) ? 'home' : $_REQUEST['p'];

// switch ($MODULO) {
//     case 'home':
//         # code...
//         break;

//     case 'sobre':
//         # code...
//         break;

//     case 'contato':
//         # code...
//         break;

//     case 'produtos':
//     case 'produto':
//         # code...
//         break;

		// case 'blog':
		//         $pagina = preg_match('/\d/', $_SESSION["idu"]) ? $_SESSION["idu"] : $_SESSION["extra"];
		//         $pagina = !empty($pagina) && is_numeric($pagina) ? $pagina : 1;
		//         $limit = 4;

		//         $verifica_noticia = buscaBlog_post(['status' => 1, 'urlrewrite' => $_SESSION["idu"]]);

		//         $in_categoria = null;
		//         if ($_SESSION["idu"] === 'categoria' && !empty($_SESSION['extra'])) {
		//             $in_categoria = buscaBlog_categoria(array('urlrewrite' => $_SESSION["extra"], 'limit' => 1));
		//         };
		//         $categorias = buscaBlog_categoria(['status' => '1', 'ordem' => 'nome', 'dir' => 'asc']);
		//         $destaques = buscaBlog_post(['status' => 1, 'ordem' => 'data_hora', 'dir' => 'desc', 'limit' => 4]);
		//         $noticias = buscaBlog_post(array("pagina" => !empty($pagina) ? ($pagina - 1) : null, 'search' => $_GET['search'] ?? '',  'idblog_categoria' => (!empty($in_categoria) ? $in_categoria[0]['idblog_categoria'] : null), 'status' => '1', 'ordem' => 'data_hora', 'dir' => 'desc', 'limit' => $limit));

		//         $totais = buscaBlog_post(array("totalRecords" => true, "limit" => $limit, "pagina" => !empty($pagina) ? ($pagina - 1) : null, 'search' => $_GET['search'] ?? '',  'idblog_categoria' => (!empty($in_categoria) ? $in_categoria[0]['idblog_categoria'] : null), 'status' => '1', 'ordem' => 'data_hora', 'dir' => 'desc'))[0];

		//         if (!empty($verifica_noticia) && !empty($_SESSION['idu']) && empty($in_categoria)) {
		//             $MODULO = 'blog-interna';
		//             $interna = true;
		//             $destaques = buscaBlog_post(['status' => 1, 'ordem' => 'data_hora', 'dir' => 'desc', 'limit' => 3]);
		//             $noticia = buscaBlog_post(array('urlrewrite' => $_SESSION['idu']));
		//             $n = $noticia[0];

		//             UpdateContador(array('idblog_post' => $n['idblog_post']));
		//             $relacionados = buscaBlog_post(array('limit' => 4, 'not_idblog_post' => $n['idblog_post'], 'status' => '1', 'idblog_categoria' => $n['idblog_categoria']));

		//             $idcat = $n['idblog_categoria'];
		//             $cate = buscaBlog_categoria(array('idblog_categoria' => $idcat));

		//             $seotitle = $n['title'];
		//             $seodescription = $n['description'];
		//             $seokeywords = $n['keywords'];
		//         }
		//         break;

//     default:
//         // $MODULO = '404';
//         // $REQUEST_P = '404';
//         break;
// }


// ================SEO================= 
// $seo = buscaSeo(array('urlrewrite'=>$REQUEST_P));
// if(!empty($seo)){
//     $seo = $seo[0];
// }else{
//     switch ($MODULO) {
//         case 'home':
//             $seo['title'] = '';
//             $seo['description'] = '';
//             $seo['keywords'] = '';
//             break;

//         default:
//             $seo['title'] = '';
//             $seo['description'] = '';
//             $seo['keywords'] = '';
//             break;
//     }
// }