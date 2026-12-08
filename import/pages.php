<?php
/**
 * Page text copied from the live site and cleaned up. Run with:
 *   wp eval-file import/pages.php
 */

if (! defined('ABSPATH')) {
    exit;
}

$U = 'https://www.deaparamentos.com.br/wp-content/uploads/';
$img = fn (string $path, string $alt = '') => '<figure><img src="'.$U.$path.'" alt="'.esc_attr($alt).'" loading="lazy"></figure>';
$fold = fn (string $title, string $body, bool $open = false) => '<details'.($open ? ' open' : '').'><summary>'.$title.'</summary><div>'.$body.'</div></details>';

$pages = [];

/* ---------- Quem Somos ---------- */
$pages['quem-somos'] = '
<p class="lead">A D&amp;A – Decorações e Artesanato Litúrgico – oferece uma linha completa de produtos e serviços desenvolvidos especialmente para atender as necessidades do culto católico.</p>
'.$img('2017/10/QUEM-SOMOS-1000X300.jpg', 'Ateliê D&A').'
<h2>Personalização de paramentos</h2>
<blockquote><p>Nossos clientes podem optar por tecidos de sua preferência e escolher os símbolos litúrgicos mais significativos para a composição da peça.</p></blockquote>
<p>Além da grande variedade de vestes encontradas em nosso site, podemos personalizar seu produto de acordo com o seu gosto ou necessidade, ou para uma data festiva, desenvolvendo desenhos e bordados exclusivos.</p>

https://youtu.be/TLO_Ot5QYTE

<h2>Diferenciais</h2>
<ul>
<li>Especialidade em paramentos personalizados para bispos.</li>
<li>Serviços e preços especiais para seminaristas, ordenações sacerdotais e concelebrações.</li>
<li>Bordados personalizados para estandartes, palas e mitras.</li>
<li>Restauração de paramentos antigos.</li>
<li>Preços acessíveis.</li>
</ul>
<h2>Produtos</h2>
<p><strong>Paramentos:</strong> casulas, estolas, batinas, capas de asperge, estandartes, véu umeral, mitras, jogos de altar, dalmáticas, galões, etc.</p>
<p>Além de quadros em estampas italianas e em arte cuzquenha, imagens de resina, gesso e madeira, objetos de decoração, etc.</p>
<div class="dea-gallery cols-2">'.$img('2017/10/QUEM-SOMOS-PRODUTOS-1.jpg', 'Produtos D&A').$img('2017/10/QUEM-SOMOS-LOJAS.jpg', 'Lojas D&A').'</div>
<h2>Nossa loja matriz e filiais</h2>
<p>A D&amp;A possui sua loja matriz na capital de São Paulo e expandiu para mais 3 lojas situadas em <strong>Belo Horizonte</strong>, <strong>Rio de Janeiro</strong> e <strong>Brasília</strong>.</p>
<p><a href="/contato/">Veja endereços e horários de todas as lojas</a>.</p>
';

/* ---------- Perguntas Frequentes ---------- */
$pages['perguntas-frequentes'] = '<div class="dea-faq">'
.$fold('Modo de lavar', '
<p>Nossas peças são feitas com tecidos exclusivos e de alta qualidade, porém, deve-se ter cuidado na lavagem para garantir a durabilidade e conservação dessas peças que normalmente são compostas de rendas, bordados, veludos e aplicações de pedras.</p>
<p>Sugerimos buscar lavanderias especializadas e de preferência usar a <strong>lavagem a seco nas casulas, capas, dalmáticas, estolas, mitras e batinas</strong>.</p>
<p>As peças em <strong>algodão e gabardine branco podem ser lavadas com sabão neutro</strong> e passadas com temperatura adequada ao tecido.</p>
<p>Se essas peças possuírem <strong>renda</strong> e <strong>forro</strong>, recomendamos a lavagem em lavanderias especializadas, pois uma lavagem indevida pode transpassar a cor do forro para o resto da peça. Além disso, não recomendamos o uso de máquina de secar, pois as rendas sofrem o risco de serem danificadas no processo.</p>
<p><strong>Instruções para lavagem e conservação:</strong></p>
<ul>
<li>Não lavar com água. Fazer higienização a seco em lavanderias especializadas;</li>
<li>Após o uso, deixar o paramento descansar por uma hora ao ar livre pendurado em cabides;</li>
<li>Passar com o ferro pelo lado avesso do tecido em temperaturas moderadas;</li>
<li>Não passar o ferro em temperaturas muito elevadas, principalmente nos fios de bordado;</li>
<li>Não passar o ferro com vapor em cima de imagens com transfer;</li>
<li>Não guardar o paramento por muito tempo envolvido em plástico.</li>
</ul>
<p><strong>Batinas – como conservar a lã fria:</strong> <a href="'.$U.'2017/10/lavagem-la-fria.jpg">veja as instruções</a>.</p>
<p>Caso tenha alguma dúvida sobre o modo de lavar, entre em contato com um de nossos vendedores.</p>', true)
.$fold('Personalização dos paramentos litúrgicos', '
<p><strong>É possível escolher a simbologia e tecidos das casulas e dalmáticas?</strong></p>
<p>Sim, a D&amp;A tem como diferencial a personalização de seus paramentos litúrgicos. Desenvolvemos conforme a escolha do cliente programas de bordados e fazemos adaptações de nossos paramentos, de acordo com a necessidade, datas litúrgicas, etc.</p>')
.$fold('Forma de pagamento', '
<p><strong>Há diferença de preço no pagamento à vista ou em grandes quantidades?</strong></p>
<p>No momento do orçamento apresentamos sempre duas formas de pagamento: à vista (com desconto de acordo com a peça escolhida) ou em parcelas (boleto bancário ou cartão), variando conforme a quantidade de peças.</p>
<p>O primeiro pagamento ou valor à vista deverá ser feito antes do envio da encomenda e no total será acrescentada a taxa de Sedex.</p>
<p>Nossos preços são os mesmos em todas as lojas (matriz e filiais).</p>')
.$fold('Forma de envio', '
<p>As peças seguem em nossas embalagens e normalmente são enviadas por Sedex ou PAC (à escolha do cliente).</p>
<p>Usamos serviços de transportadora para grandes quantidades ou caso seja necessário. O pagamento é incluído no valor total da compra e fica a cargo do cliente.</p>')
.$fold('Prazo da confecção e envio', '
<p>Como nossas peças são feitas sob medida, normalmente não temos em estoque para vendas por internet.</p>
<p>Quando o produto não é personalizado, o prazo de nossa confecção varia entre 7 a 20 dias, dependendo da peça. No momento do orçamento será informado o prazo de entrega.</p>
<p>Não nos responsabilizamos pelo atraso decorrente da transportadora que utilizarmos para envio das peças.</p>
<p>Para sua tranquilidade, faça sua encomenda com tempo suficiente, contando com o tempo de confecção e envio para sua região, a fim de garantir que sejam entregues antes da data do evento.</p>')
.$fold('As estolas acompanham as peças ou são vendidas à parte?', '
<p>Para dalmáticas, casulas e capas pluviais, as estolas fazem jogo com as peças e têm tamanho e modelo próprio. Não são cobradas à parte, pois já estão incluídas no preço dos paramentos.</p>')
.$fold('Desconto para grupos de seminaristas ou diáconos', '
<p>Para que sua ordenação fique mais harmônica, elegante e todos recebam as peças no mesmo prazo, sugerimos que reúna o grupo de ordenandos e escolham ou desenvolvam um projeto de sua dalmática ou casula. Além de facilitar a confecção, os preços podem ser reduzidos por se tratar de uma compra única em um valor maior.</p>')
.$fold('Paramentos litúrgicos para revenda', '
<p>Além de nossa loja na web com uma ampla variedade de sugestões, temos nossa <strong>matriz em São Paulo</strong> e mais 2 filiais nas capitais <strong>Rio de Janeiro</strong> e <strong>Brasília</strong>, além de contar com nossas vendas on-line com suporte para <strong>Belo Horizonte</strong>. Por isso ainda não dispomos de uma linha para revenda, pois damos preferência a que nossos clientes sejam atendidos pessoalmente, com o diferencial de escolher e definir suas peças.</p>')
.$fold('Venda para o exterior', '
<p>Pagamento somente via PayPal, sujeito a verificação da viabilidade da entrega no país que solicita a encomenda. Não nos responsabilizamos por taxas extras alfandegárias.</p>
<p>Para mais informações, consulte <a href="/vendas-para-exportacao/">Vendas para Exportação (Export Sales)</a>.</p>')
.$fold('Políticas de trocas e devoluções', '
<p>Veja nossa página de <a href="/politicas-de-devolucao/">Políticas de Devolução</a>.</p>')
.'</div>
<p>Ainda tem alguma dúvida? <a href="/contato/">Entre em contato</a>.</p>';

/* ---------- Políticas ---------- */
$pages['politicas-de-devolucao'] = '
<p>De acordo com o <strong>Código de Defesa do Consumidor</strong>, o direito de exigir a troca, devolução ou cancelamento de compra está previsto em apenas algumas situações, descritas nos artigos:</p>
<ul>
<li><strong>Art. 49</strong> – Desistência em <strong>sete dias</strong> se a compra (ou contratação) tiver sido realizada fora do estabelecimento comercial.</li>
<li><strong>Art. 18</strong> – Quando for constatado, em <strong>90 dias</strong>, que o produto adquirido apresentou defeito e após <strong>30 dias</strong> o fornecedor não conseguiu saná-lo.</li>
<li><strong>Art. 35</strong> – Quando não houver o cumprimento à oferta (ex.: não cumprimento do prazo de entrega). O consumidor poderá escolher entre exigir o cumprimento forçado da obrigação, aceitar outro produto equivalente ou cancelar a compra.</li>
</ul>';

$pages['politica-de-privacidade'] = '
<p>O site <strong>deaparamentos.com.br</strong> leva em consideração a importância da privacidade de nossos visitantes, indicando como são utilizadas todas as informações e dados eventualmente recebidos.</p>
<p>Ao realizar cadastro em nosso site para solicitação de orçamentos ou dúvidas, coletamos as informações pessoais que você nos fornece, tais como nome, e-mail e endereço. Após o preenchimento dos formulários, entendemos que você está de acordo com a coleta de dados para serem armazenados pela nossa empresa.</p>
<p>Quando você acessa nosso site, também recebemos automaticamente o protocolo de internet do seu computador (endereço de IP), a fim de obter informações que nos ajudam a aprender sobre seu navegador e sistema operacional.</p>
<p>Nós reconhecemos e garantimos que em hipótese alguma serão divulgados quaisquer dados enviados a nós, seja por formulário, e-mail ou qualquer outro meio.</p>
<p>Reservamos o direito de modificar esta política de privacidade a qualquer momento. Alterações e esclarecimentos vão surtir efeito imediatamente após sua publicação no site. Se fizermos alterações nesta política, iremos notificá-lo aqui.</p>';

/* ---------- Tabela de Medidas ---------- */
$romanas = [
    ['casula-romana-crxp13', 'Casula Romana CRP13'], ['casula-romana-crp18', 'Casula Romana CRP18'],
    ['casula-romana-cr34', 'CR34'], ['cr21-casula-romana', 'CR21'], ['casula-romana-crp21', 'Casula Romana CRP21'],
    ['casula-romana-crp17', 'Casula Romana CRP17'], ['casula-romana-crp20', 'Casula Romana CRP20'],
];
$pages['tabela-de-medidas'] = '<p>Escolha a peça para ver a tabela de medidas. Em caso de dúvida, nossos vendedores ajudam a escolher o tamanho certo.</p><div class="dea-faq">'
.$fold('Alva e túnica', $img('2022/09/MEDIDAS-ALVA-E-TUNICA.jpg', 'Medidas de alva e túnica'), true)
.$fold('Batinas', '<p>Faça o download da ficha para preencher suas medidas para a batina.</p><p><a href="'.$U.'2017/10/medidas-Ficha-de-Batina.pdf">Baixar ficha de medidas (PDF)</a></p>')
.$fold('Camisas', $img('2023/10/Tabela-de-camisa-1024x607.jpg', 'Tabela de camisas'))
.$fold('Capa romana', $img('2025/04/MEDIDAS-CAPA-ROMANA-MODELO-1-1.jpg', 'Medidas de capa romana'))
.$fold('Capa gótica', $img('2022/09/MEDIDAS-CAPA-MODELO-2.jpg', 'Medidas de capa gótica'))
.$fold('Casula romana', '<p><strong>Tamanho único "M" para as casulas romanas:</strong> '.implode(' / ', array_map(fn ($r) => '<a href="/produto/'.$r[0].'/">'.$r[1].'</a>', $romanas)).'.</p><p>Para os demais modelos da coleção, siga a tabela abaixo:</p>'.$img('2023/05/MEDIDAS-CASULA-ROMANA.jpg', 'Medidas de casula romana'))
.$fold('Casulas góticas', $img('2023/03/MEDIDAS-CASULA.jpg', 'Medidas de casula gótica'))
.$fold('Casulas semigóticas', $img('2025/04/MEDIDAS-SEMIGOTICA.jpg', 'Medidas de casula semigótica'))
.$fold('Dalmáticas', $img('2023/08/MEDIDAS-DALMATICA.jpg', 'Medidas de dalmática'))
.$fold('Estolas', $img('2025/05/ESTOLA-RETA.jpg', 'Estola reta').$img('2025/05/ESTOLA-BOCA-DE-SINO.jpg', 'Estola boca de sino'))
.$fold('Mitras e barretes', $img('2025/06/MEDIDAS-CABECA-1.jpg', 'Medida da cabeça'))
.$fold('Sobrepeliz', $img('2022/09/MEDIDAS-SOBREPELIZ.jpg', 'Medidas de sobrepeliz'))
.'</div>';

/* ---------- Modo de Lavar (the live menu points to the FAQ; give it real content) ---------- */
$pages['modo-de-lavar'] = '
<p>Nossas peças são feitas com tecidos exclusivos e de alta qualidade. Para garantir a durabilidade, siga as orientações abaixo.</p>
<ul>
<li>Casulas, capas, dalmáticas, estolas, mitras e batinas: <strong>lavagem a seco</strong> em lavanderias especializadas.</li>
<li>Peças em algodão e gabardine branco: podem ser lavadas com <strong>sabão neutro</strong>.</li>
<li>Peças com renda e forro: lavanderia especializada, para a cor do forro não passar para a peça. Não use máquina de secar.</li>
<li>Após o uso, deixe o paramento descansar por uma hora ao ar livre, pendurado em cabide.</li>
<li>Passe pelo avesso, em temperatura moderada, principalmente sobre bordados. Não use vapor sobre imagens com transfer.</li>
<li>Não guarde o paramento por muito tempo envolvido em plástico.</li>
</ul>
<p><a href="/perguntas-frequentes/">Veja mais perguntas frequentes</a>.</p>';

/* ---------- Vendas para Exportação ---------- */
$pages['vendas-para-exportacao'] = '<div class="dea-faq">'
.$fold('Pague com PayPal (Pay with PayPal)', '
<p>Para pagamentos internacionais trabalhamos com o PayPal, a forma mais segura e prática para fazer pagamentos entre moedas diferentes.</p>
<p lang="en">For international payments we work with PayPal, the safest and most practical way to make payments between different currencies.</p>
<p lang="es">Para pagos internacionales trabajamos con PayPal, la forma más segura y práctica de realizar pagos entre diferentes monedas.</p>', true)
.$fold('Encomendas (Orders)', '
<p>Trabalhamos com diversos países, no entanto, faremos uma verificação da viabilidade da entrega para evitar maiores problemas com os envios no país de destino.</p>
<p lang="en">We work with several countries, however, we will check the delivery feasibility to avoid major problems with shipments in the destination country.</p>
<p lang="es">Trabajamos con diversos países; sin embargo, realizaremos una verificación de la viabilidad de la entrega para evitar mayores inconvenientes con los envíos en el país de destino.</p>')
.$fold('Taxas e fretes (Taxes and Freights)', '
<p>Haverá um custo adicional de 20% devido a taxas e despesas administrativas e financeiras. Frete cobrado separadamente.</p>
<p><strong>Alfândega:</strong> outras taxas e custos com procedimentos alfandegários são de responsabilidade do cliente.</p>
<p lang="en">There will be an additional charge of 20% due to administrative and financial fees and expenses. Freight charged separately. <strong>Customs:</strong> other fees and costs with customs procedures are the customer\'s responsibility.</p>
<p lang="es">Habrá un costo adicional del 20% debido a tasas y gastos administrativos y financieros. El flete se cobrará por separado. <strong>Aduanas:</strong> otros cargos y costos relacionados con los trámites aduaneros son responsabilidad del cliente.</p>')
.'</div>
<p>E-commerce / international sales: <a href="https://api.whatsapp.com/send?l=pt_BR&amp;phone=5511911742841">WhatsApp (11) 91174-2841</a></p>';

/* ---------- Orçamento personalizado ---------- */
$pages['orcamento-produto-personalizado'] = '
<p>Conte para nós o que você precisa: tipo de peça, tecido, cor litúrgica, bordado e data do evento. Respondemos com o orçamento e o prazo.</p>
<p>Telefones: <strong>(11) 2537-8166</strong> ou <strong>(11) 2693-3684</strong></p>
<p><a href="https://api.whatsapp.com/send?l=pt_BR&amp;phone=5511994128100">Fale pelo WhatsApp (11) 99412-8100</a></p>';

/* ---------- Depoimentos ---------- */
$quotes = [
    ['Expresso a minha gratidão a toda equipe D&amp;A Paramentos, que possibilitou que a noite da nossa ordenação diaconal fosse ainda mais bela. Muito obrigado pelo atendimento atencioso e eficaz e, sobretudo, pelos paramentos de qualidade incontestável. O conjunto ficou simples, harmonioso e bonito – tudo o que Deus deseja expressar à humanidade. Deus os abençoe para que continuem a vestir dignamente os ministros de Cristo e da Igreja.', 'Diác. Alexandre Canella Sanches', 'São Paulo / SP', '2017/09/Diác-Alexandre-Canella-Sanches-300x225.jpg'],
    ['Quero parabenizar o trabalho da D&amp;A pela qualidade, responsabilidade, atenção, dedicação e agilidade. Estou muito satisfeito com a veste litúrgica e, mais uma vez, muito obrigado! Deus abençoe!', 'Arthur Macena', 'Belém / PA', null],
    ['Fiquei muito feliz tanto com a casula como com a alva, tudo perfeito como sempre, e de alta qualidade. Muito obrigado. Grande abraço a toda equipe e estarei rezando por todos.', 'Pe. Rivadávio', 'Recife / PE', '2017/09/Pe-Rivadavio-300x200.jpg'],
    ['A Ordenação foi belíssima e muito abençoada. Recebi uma chuva de elogios pela beleza dos paramentos. A Deus toda honra e toda a glória!', 'Pe. Daniel Cruz Melo', 'Santarém / PA', '2017/09/daniel-cruz-melo-PA-300x199.jpg'],
    ['Venho parabenizar pela excelência dos paramentos. A D&amp;A faz jus à reputação que tem no mercado sacro.', 'Pe. Francismário de Araújo Soares', 'Feira de Santana / BA', '2017/09/Pe-Francismário-de-Araújo-Soares-–-Feira-de-Santana-BA-300x293.jpg'],
    ['Venho agradecer pela entrega honrosa e de qualidade das casulas D&amp;A para a Ordenação e a minha Primeira Missa. Sem dúvida, o trabalho é belíssimo; cada detalhe dos bordados e dos tecidos me fez aproximar do dia tão sonhado. Muito obrigado pela atenção e gentileza de sempre! Deus vos abençoe abundantemente! Meus votos, em nome dos seis diáconos da Igreja de Nazaré-PE.', 'Diácono Cleydson da Silva Ferreira', 'Diocese de Nazaré / PE', null],
];
$pages['depoimentos'] = '<div class="dea-quotes">'.implode('', array_map(fn ($q) => '<blockquote>'.($q[3] ? '<img src="'.$U.$q[3].'" alt="'.esc_attr($q[1]).'" loading="lazy">' : '').'<p>'.$q[0].'</p><cite><strong>'.$q[1].'</strong><br>'.$q[2].'</cite></blockquote>', $quotes)).'</div>';

/* ---------- Galeria de clientes ---------- */
$gallery = array_map(fn ($l) => explode('|', $l, 2), array_filter(explode("\n", file_get_contents(__DIR__.'/gallery.txt'))));
$pages['galeria-clientes-da'] = '<p>Fotos enviadas por padres, bispos, diáconos e paróquias que usam paramentos D&amp;A.</p><div class="dea-gallery">'
.implode('', array_map(fn ($g) => '<figure><a href="'.$U.$g[0].'"><img src="'.$U.$g[0].'" alt="'.esc_attr($g[1]).'" loading="lazy"></a><figcaption>'.esc_html($g[1]).'</figcaption></figure>', $gallery)).'</div>';

/* ---------- Lojas ---------- */
$storeText = fn ($date, $intro, $photos, $parking) => '<p>Inaugurada em <strong>'.$date.'</strong>.</p>'
    .$img($photos[0]).'<blockquote><p>'.$intro.'</p></blockquote>'
    .'<h2>Paramentos</h2>'.$img($photos[1]).'<p>Nosso setor de paramentos foi planejado para atender nossos clientes com maior comodidade, além de oferecer diversos modelos à disposição.</p>'
    .'<h2>Decoração e arte</h2>'.$img($photos[2]).'<ul><li>Imagens litúrgicas de diversos materiais</li><li>Terços, dezenas, escapulários e adornos</li><li>Quadros</li></ul>'
    .'<h2>Livros</h2>'.$img($photos[3]).'<ul><li>Biografias e testemunhos</li><li>Espiritualidade, teologia e história</li></ul>'
    .'<p>'.$parking.'</p>';

$pages['da-sao-paulo-2'] = $storeText('2005', 'Produtos e serviços desenvolvidos especialmente para atender as necessidades do culto católico. A loja de São Paulo tem se aprimorado cada vez mais para atender com maior conforto nossos clientes.',
    ['2017/10/nossa-lojas-SP.jpg', '2017/10/LOJA-SP-PARAMENTOS.jpg', '2017/10/LOJA-SPDECORAÇÃO.jpg', '2017/10/LOJA-SP-LIVROS-1.jpg'],
    '<strong>Estacionamento:</strong> convênio com o estacionamento ao lado – 1 hora de cortesia.');
$pages['dea-rio-de-janeiro'] = $storeText('10 de novembro de 2014', 'Estamos orgulhosos em apresentar mais uma filial D&amp;A disponível aos nossos clientes do Rio de Janeiro e arredores.',
    ['2017/10/nossa-lojas-RJ.jpg', '2017/10/LOJA-RJ-PARAMENTOS.jpg', '2017/10/LOJA-RJ-DECORAÇÃO.jpg', '2017/10/LOJA-RJ-LIVROS.jpg'],
    '<strong>Estacionamento:</strong> parceria de desconto com a GE Park, a 150 m da loja – Largo do Machado nº 54, ao lado do edifício FLEXCenter, ou Rua Gago Coutinho nº 5.');
$pages['dea-brasilia'] = $storeText('9 de novembro de 2015', 'Estamos orgulhosos em apresentar mais uma filial D&amp;A disponível aos nossos clientes do Distrito Federal e arredores.',
    ['2017/10/IMG_20151025_155358176.jpg', '2017/08/DSC0018.jpg', '2017/10/Nossa-lojas-DF.jpg', '2017/10/LOJA-DF-LIVROS2.jpg'],
    '<strong>Estacionamento:</strong> no local, em uma ampla área comercial.');
$pages['dea-belo-horizonte'] = '
<h2>Vendas on-line</h2>
<p>Estamos com novos horizontes! Nossos clientes da região continuam com o mesmo atendimento da nossa equipe de Belo Horizonte.</p>
<p>Estamos com uma nova modalidade, mas com a mesma qualidade de sempre. Para maior comodidade no atendimento da região, atendemos através das vendas on-line.</p>
<p>Não deixe de pedir seu orçamento: conte com nossa equipe de BH para realizar seu pedido e personalização!</p>';

$pages['contato'] = '<p>Para nos enviar sua mensagem, preencha os campos abaixo ou fale pelo WhatsApp.</p>';
$pages['mapa-de-navegacao'] = '';
$pages['personalizacao-casula'] = '';

foreach ($pages as $slug => $content) {
    $page = get_page_by_path($slug);
    if (! $page) {
        WP_CLI::warning("Missing page: $slug");
        continue;
    }
    wp_update_post(['ID' => $page->ID, 'post_content' => trim($content)]);
}
update_post_meta(get_page_by_path('mapa-de-navegacao')->ID, '_wp_page_template', 'template-sitemap.blade.php');

// Drop the empty "Notícias" page: the live one has no content.
if ($n = get_page_by_path('noticias')) {
    wp_trash_post($n->ID);
}

// Cart block: use the theme's empty state and a Portuguese cross-sells heading.
$cartId = (int) get_option('woocommerce_cart_page_id');
$cart = get_post_field('post_content', $cartId);
$cart = preg_replace('#(<div class="wp-block-woocommerce-empty-cart-block">).*?(</div>\s*<!-- /wp:woocommerce/empty-cart-block -->)#s', "$1<!-- wp:shortcode -->\n[dea_cart_empty]\n<!-- /wp:shortcode -->$2", $cart, 1);
$cart = str_replace('<!-- wp:pattern {"slug":"woocommerce/cart-cross-sells-message"} /-->', "<!-- wp:heading {\"className\":\"dea-cross-title\"} -->\n<h2 class=\"wp-block-heading dea-cross-title\">Você também pode gostar</h2>\n<!-- /wp:heading -->", $cart);
wp_update_post(['ID' => $cartId, 'post_content' => $cart]);

WP_CLI::success('Updated '.count($pages).' pages.');
