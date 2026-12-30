<?php if (!defined('ABSPATH')) exit;
$link = get_option('um_hotmart') ?: UM_HOTMART_DEFAULT; $href = esc_url($link);
$video = get_option('um_video'); $dias = absint(get_option('um_garantia'));
$img = function ($n, $alt, $w, $h, $lazy = true) {
    return '<img src="' . esc_url(plugins_url("assets/img/$n.webp", __FILE__)) . '" alt="' . esc_attr($alt) . '" width="' . $w . '" height="' . $h . '"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . ' decoding="async">';
};
$btn = function ($t) use ($href) { return '<a class="um-btn" href="' . $href . '">' . esc_html($t) . '</a>'; };
$castle = '<svg class="um-castle" viewBox="0 0 400 130" aria-hidden="true"><path fill="currentColor" d="M0 130V105q40-22 80 0V70h-8l23-40 23 40h-8v30h25V60h12V48h12v12h14V48h-6l24-44 24 44h-6v12h14V48h12v12h12v40h25V70h-8l23-40 23 40h-8v35q40-22 80 0v25z"/></svg>';
?>
<div class="um-landing">
<nav class="um-nav" aria-label="Secciones"><a href="#um-dentro">Por dentro</a><a href="#um-video">Video</a><a href="#um-preguntas">Preguntas</a><a class="um-navbuy" href="<?php echo $href; ?>">Comprar</a></nav>

<header class="um-sec um-hero"><div class="um-wrap um-two">
 <div>
  <p class="um-eyebrow">Cartilla digital para colorear · 5 a 8 años</p>
  <h1>Abre la puerta a un <em>mundo mágico de unicornios</em></h1>
  <p class="um-lead">30 dibujos para colorear, cada uno con su versión a color para inspirarse. Imaginación y diversión, página tras página.</p>
  <?php echo $btn('¡Quiero descubrir este mundo mágico!'); ?>
  <p class="um-small">Producto digital · Compra a través de Hotmart</p>
 </div>
 <div class="um-book um-float"><?php echo $img('portada', 'Portada de la cartilla Mundo Mágico de Unicornios: Colorea y Aprende', 1200, 920, false); ?></div>
</div><?php echo $castle; ?></header>

<section class="um-sec"><div class="um-wrap um-two">
 <div><?php echo $img('mockup-tablet', 'La cartilla de unicornios vista en una tablet', 900, 900); ?></div>
 <div><h2>Mundo Mágico de Unicornios: Colorea y Aprende</h2>
  <p>Una cartilla digital creada por Johny García para pequeños artistas.</p>
  <ul class="um-checks"><li><b>30 dibujos de unicornios</b> para colorear.</li><li><b>Un modelo a color</b> junto a cada dibujo.</li><li>Escenas con <b>flores, mariposas, árboles y estrellas</b>.</li><li>Líneas negras y bien marcadas.</li></ul>
  <p>Mira, elige tus colores y crea. Puedes copiar el modelo o inventar un unicornio completamente tuyo.</p>
  <?php echo $btn('Quiero la cartilla'); ?></div>
</div></section>

<section class="um-sec um-tint"><div class="um-wrap">
 <h2>Mientras colorean, practican jugando</h2>
 <p class="um-center">Actividades creativas como esta pueden apoyar:</p>
 <div class="um-grid um-g3">
 <?php foreach ([['🌈','Creatividad e imaginación','¿Un unicornio lila? ¿Una crin de arcoíris? Cada quien decide.'],['✏️','Motricidad fina','Colorear detalles invita a practicar el control del lápiz.'],['🎨','Colores y formas','Comparar con el modelo ayuda a observar tonos y figuras.'],['🔎','Concentración y atención','Una página a la vez, con un objetivo claro y bonito.'],['🖌️','Expresión artística','No hay una sola forma correcta de pintar.'],['⭐','Entretenimiento educativo','Un rato divertido lejos de los videos, con sus propias manos.']] as $b) echo '<article class="um-card"><span aria-hidden="true">'.$b[0].'</span><h3>'.$b[1].'</h3><p>'.$b[2].'</p></article>'; ?>
 </div>
 <p class="um-small um-center">Cada niño avanza a su ritmo. Esta cartilla es un recurso recreativo y no garantiza resultados educativos ni terapéuticos.</p>
</div></section>

<section class="um-sec" id="um-dentro"><div class="um-wrap">
 <h2>Asómate a lo que encontrará</h2>
 <p class="um-center">Páginas reales de la cartilla: a la izquierda el modelo, a la derecha su turno.</p>
 <div class="um-grid um-g3">
 <?php foreach ([1=>'Unicornio rosa con una estrella',2=>'Unicornio comiendo frutos rojos',3=>'Unicornio dormido en una canasta de flores',7=>'Unicornio saltando entre mariposas',8=>'Unicornio con corona de flores',19=>'Unicornio con alas y estrellas'] as $n=>$a)
   echo '<figure class="um-pair"><div>'.$img("color-$n","$a, modelo a color",520,669).$img("linea-$n","$a, para colorear",520,669).'</div><figcaption>'.$a.'</figcaption></figure>'; ?>
 </div>
 <ol class="um-steps"><li>Elige un dibujo</li><li>Imprime la página</li><li>Mira el modelo</li><li>Colorea a tu manera</li></ol>
 <div class="um-center"><?php echo $btn('Quiero los 30 unicornios'); ?></div>
</div></section>

<section class="um-sec um-night"><div class="um-wrap um-two">
 <div><h2>Una mesa, unos colores y su sonrisa</h2>
  <p>A veces la magia es sentarse a su lado.</p>
  <p>Pregúntale cómo se llama su unicornio. Elijan juntos el color de la crin. Peguen su obra en la nevera y celébrenla como se merece.</p>
  <p><b>Ideal para una tarde de lluvia, el fin de semana o como detalle para quien ama los unicornios.</b></p>
  <?php echo $btn('Quiero compartir este momento'); ?></div>
 <div><?php echo $img('escena-colorear', 'Página modelo y página a medio colorear con crayones', 900, 900); ?></div>
</div></section>

<section class="um-sec"><div class="um-wrap">
 <h2>Galería mágica</h2>
 <div class="um-grid um-g3">
 <?php foreach (['mockup-libro'=>'Cartilla presentada como libro digital','paginas-interiores'=>'Páginas interiores con unicornios a color','frase-antes-despues'=>'Dibujo para colorear junto a su modelo','frase-regalo'=>'Regala una tarde llena de magia'] as $n=>$a) echo '<div class="um-shot">'.$img($n,$a,900,900).'</div>'; ?>
 <div class="um-shot"><?php echo $img('color-27','Retrato de unicornio con flores',520,669); ?></div>
 <div class="um-shot"><?php echo $img('color-28','Unicornio bajo la luna',520,669); ?></div>
 </div>
</div></section>

<?php if ($video) : ?>
<section class="um-sec um-tint" id="um-video"><div class="um-wrap um-center"><h2>Mira la magia en 36 segundos</h2>
 <video class="um-video" controls playsinline preload="none" poster="<?php echo esc_url(plugins_url('assets/img/mockup-libro.webp', __FILE__)); ?>" src="<?php echo esc_url($video); ?>"></video></div></section>
<?php else : ?><span id="um-video"></span><?php endif; ?>

<section class="um-sec"><div class="um-wrap">
 <h2>Así de fácil es comprar</h2>
 <div class="um-grid um-g4">
 <?php foreach ([['Compra en Hotmart','Toca el botón y completa el pago.'],['Recibe tu acceso','Hotmart te envía las instrucciones. El plazo depende del medio de pago.'],['Descarga','Guarda la cartilla según las indicaciones de entrega.'],['Imprime y disfruta','Saca los crayones y empiecen por su favorito.']] as $i=>$s) echo '<article class="um-card"><span class="um-num">'.($i+1).'</span><h3>'.$s[0].'</h3><p>'.$s[1].'</p></article>'; ?>
 </div>
</div></section>

<section class="um-sec um-tint" id="um-oferta"><div class="um-wrap um-offer">
 <div><?php echo $img('mockup-libro', 'Cartilla digital Mundo Mágico de Unicornios', 900, 900); ?></div>
 <div><h2>Llévate su mundo de unicornios</h2>
  <ul class="um-checks"><li>Cartilla digital Mundo Mágico de Unicornios</li><li>30 dibujos, cada uno con su modelo a color</li><li>Pensada para niños y niñas de 5 a 8 años</li><li>Para imprimir en casa</li></ul>
  <?php echo $btn('¡Sí, quiero mi cartilla!'); ?>
  <p class="um-small">🔒 El pago se procesa en Hotmart. Allí verás el precio antes de pagar.<?php if ($dias) echo ' Garantía de ' . $dias . ' días según las condiciones de Hotmart.'; ?></p>
 </div>
</div></section>

<section class="um-sec" id="um-preguntas"><div class="um-wrap um-faq">
 <h2>Preguntas frecuentes</h2>
 <?php foreach ([
 '¿Qué edad es recomendable?'=>'Está pensada para pequeños artistas de 5 a 8 años. Los más pequeños pueden necesitar ayuda.',
 '¿Es un producto digital?'=>'Sí. Es un archivo digital: no se envía ningún libro impreso a tu casa.',
 '¿Puedo imprimir las páginas?'=>'Sí, para que tus pequeños las coloreen en casa. Cada hoja horizontal trae el modelo a color y el dibujo para colorear.',
 '¿Cómo recibo mi compra?'=>'Al confirmarse el pago, recibes los datos de acceso a través de Hotmart. El tiempo de confirmación varía según el medio de pago.',
 '¿Necesito materiales adicionales?'=>'Crayones, lápices de color o marcadores, además de impresora y papel (o un lugar donde imprimir). Estos materiales no están incluidos.',
 '¿Cómo accedo al producto?'=>'Sigue las instrucciones del correo de compra. Usa el mismo correo con el que pagaste y revisa la carpeta de spam si no lo ves.',
 '¿Cómo se hicieron las ilustraciones?'=>'Con asistencia de inteligencia artificial. La idea, el plan y la edición son de Johny García.',
 ] as $q=>$a) echo '<details><summary>'.esc_html($q).'</summary><p>'.esc_html($a).'</p></details>'; ?>
</div></section>

<footer class="um-sec um-night um-final"><div class="um-wrap um-center">
 <h2>Los dibujos esperan sus colores</h2>
 <p class="um-lead">Regálale un rato para imaginar, crear y sentirse artista. El primer unicornio ya está listo.</p>
 <?php echo $btn('Regalar esta magia'); ?>
 <p class="um-small">© 2026 Johny García · Mundo Mágico de Unicornios</p>
</div><?php echo $castle; ?></footer>
<a class="um-sticky" href="<?php echo $href; ?>">Quiero la cartilla ✨</a>
</div>
