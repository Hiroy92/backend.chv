<?php

/**

* TEMPLATE AGRICULTURA HOMe
*/

class templateBlogHome
{

    function __construct()

    {

    }

    // *******************************************************************************************************
    // *******************************************************************************************************
    // FUNCTIONS HOME HTML BOX
    // *******************************************************************************************************
    // *******************************************************************************************************

    function bloque_1($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_1 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="destacados"
          class="main-section | u-relative | row | mobile:my-end-36 | desktop:my-end-32 desktop:-my-start-132"
        >
          <div class="col-md-3">
            <article class="the-card">
              <div class="the-card__media">
                <a href="#nacional" class="the-card__bag | the-bag">Nacional</a>

                <picture class="the-card__picture">
                  <source
                    srcset="https://placehold.co/350x226"
                    media="(max-width: 767px)"
                  >
                  <img
                    loading="lazy"
                    src="https://placehold.co/297x226"
                    alt="{title}"
                    width="297"
                    height="226"
                    class="the-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 350/226; --desktop-aspect-ratio: 297/226;"
                  >
                </picture>
              </div>

              <div class="the-card__caption">
                <h2 class="the-card__title">
                  <a href="#" class="the-card__permalink">
                    Mujer murió en medio de peregrinación hacia el Santuario de
                    Lo Vásquez
                  </a>
                </h2>
              </div>
            </article>
          </div>

          <div class="col-md-3">
            <article class="the-card" data-mobile-type="lateral">
              <div class="the-card__media">
                <a
                  href="#deportes"
                  class="the-card__bag | the-bag | mobile:hide"
                  >Deportes</a
                >

                <picture class="the-card__picture">
                  <source
                    srcset="https://placehold.co/136x106"
                    media="(max-width: 767px)"
                  >
                  <img
                    loading="lazy"
                    src="https://placehold.co/297x226"
                    alt="{title}"
                    width="297"
                    height="226"
                    class="the-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 136/106; --desktop-aspect-ratio: 297/226;"
                  >
                </picture>
              </div>

              <div class="the-card__caption">
                <a
                  href="#deportes"
                  class="the-card__category | the-bag | desktop:hide | all:my-end-8"
                  data-size="smaller"
                  >Deportes</a
                >

                <h2 class="the-card__title">
                  <a href="#" class="the-card__permalink">
                    ¡Campaña histórica! Colo Colo venció a Universidad de Chile
                    y se coronó tetracampeón del fútbol femenino
                  </a>
                </h2>
              </div>
            </article>
          </div>

          <div class="col-md-3">
            <article class="the-card" data-mobile-type="lateral">
              <div class="the-card__media">
                <a
                  href="#chv-noticias"
                  class="the-card__bag | the-bag | mobile:hide"
                  >CHV Noticias</a
                >

                <span class="the-card__icon | the-circle-icon | mobile:hide">
                  <svg
                    alt="Reproducir"
                    aria-hidden="true"
                    class="the-circle-icon__image"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                  </svg>
                </span>

                <picture class="the-card__picture">
                  <source
                    srcset="https://placehold.co/136x106"
                    media="(max-width: 767px)"
                  >
                  <img
                    loading="lazy"
                    src="https://placehold.co/297x226"
                    alt="{title}"
                    width="297"
                    height="226"
                    class="the-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 136/106; --desktop-aspect-ratio: 297/226;"
                  >
                </picture>
              </div>

              <div class="the-card__caption">
                <a
                  href="#chv-noticias"
                  class="the-card__category | the-bag | desktop:hide | all:my-end-8"
                  data-size="smaller"
                  >CHV Noticias</a
                >

                <h2 class="the-card__title">
                  <a href="#" class="the-card__permalink">
                    VIDEO | Vendedor ambulante fue detenido en Lo Vásquez tras
                    resistirse a control policial
                  </a>
                </h2>
              </div>
            </article>
          </div>

          <div
            class="col-md-3 | u-size u-mobile-center | mobile:my-start-8"
            style="--size: 300px;"
          >
            <div class="u-the-banner u-overflow:hidden u-border-radius">
              <img
                src="https://placehold.co/300x250/yellow/black"
                alt="{banner}"
              >
            </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section class="main-highlight-section | mob:my-end-32 | desk:my-end-64" >
          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-2 | desk:flex-1"
          >
            <article class="main-card | all:my-end-16">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag">Último minuto</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article class="main-card">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag" data-color="gray">País</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-1 | desk:flex-2"
          >
            <article class="main-card" data-size="bigger" data-inverse>
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/632x356"
                  alt="{title}"
                  width="632"
                  height="356"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <ul class="main-list | all:my-start-16">
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >FBI conducts search at John Bolton’s home as part of resumed
                  national security investigation</a
                >
              </li>
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >'Ketamine Queen' pleads guilty in Matthew Perry overdose case</a
                >
              </li>
            </ul>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-3 | desk:flex-1"
          >
            <article class="main-card | all:my-end-16">
              <div class="main-card__media">
                <a href="#1" class="main-card__button main-card-button">
                  <i
                    class="main-card-button__icon | fa-solid fa-volume-xmark"
                    aria-hidden="true"
                  ></i>
                  Activar sonido
                </a>

                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article
              class="main-card | all:my-end-16"
              data-orientation="lateral"
            >
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/120x68"
                  alt="{title}"
                  width="120"
                  height="68"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article
              class="main-card | all:my-end-16"
              data-orientation="lateral"
            >
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/120x68"
                  alt="{title}"
                  width="120"
                  height="68"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article class="main-card" data-orientation="lateral">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/120x68"
                  alt="{title}"
                  width="120"
                  height="68"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>
        </section>

        <? /*
        <section id="portada" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="highlight-section | main-section__body | all:my-start-20">
            <div class="highlight-section__item highlight-section__content | u-position:relative">
              <figure class="overlay-card | mob:-mx-16">
                <picture class="overlay-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $data[0]['images_by_sizes']['medium'] ?>" width="832" height="547">
                  <img
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $data[0]['imagen_src']; ?>" 
                    alt="<?= $data[0]['titulo']; ?>"
                    width="430"
                    height="370"
                    class="overlay-card__image | u-aspect-ratio"
                    style="--mob-aspect: 390/335; --desk-aspect: 832/547"
                  >
                </picture>
                <figcaption class="overlay-card__caption">
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $data[0]['categoria_url']; ?>" class="overlay-card__bag the-bag | u-cover:overlap" title='<?= $data[0]['categoria']; ?>'><?= $data[0]['categoria']; ?></a>
                  <?php endif; ?>
                  <h1 class="overlay-card__title">
                    <a href="<?= $data[0]['url']?>" class="overlay-card__permalink | u-cover:link" title='<?= $data[0]['titulo']?>'><?= $data[0]['titulo']?></a>
                  </h1>
                  <p class="overlay-card__excerpt">
                    <?= $data[0]['extracto']?>
                  </p>
                </figcaption>
              </figure>
            </div>
            <?php array_shift($data); ?>
            <aside class="highlight-section__item highlight-section__aside">
              <!-- <h2 class="the-title | all:my-end-24">Lo más leído / ahora</h2> -->
              <?php foreach($data as $key => $value): if($key < 3){?>
              <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                <picture class="main-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="162" height="145">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="127"
                    height="127"
                    class="main-card__image | u-aspect-ratio"
                    style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                  >
                </picture>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <h3 class="main-card__title">
                    <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                      <?= $value['titulo']; ?>
                    </a>
                  </h3>
                </figcaption>
              </figure>
              <?php }else{ continue; } endforeach; ?>
            </aside>
          </div>
        </section>
        */ ?>
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_2($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      $col = $extra['section'] == true ? 4 : 3;

      ob_start();

      ?>
      <!-- bloque_2 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="chv-noticias"
          class="main-section | u-bg u-full-width | mobile:py-start-36 mobile:py-end-48 | desktop:py-start-40 desktop:py-end-84"
          style="--color-bg:var(--color-noticias-100); --color-fg: var(--color-white-100);"
        >
          <div class="main-section__container | u-container">
            <header
              class="main-section__header | mobile:my-end-28 | desktop:my-end-40 desktop:px-start-36"
            >
              <svg
                alt="CHV"
                aria-hidden="true"
                class="main-section__icon | u-img"
                height="46"
                style="--mobile-width: 10.375rem; --desktop-width: 13.375rem;"
                width="214"
              >
                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#chv-alt"></use>
              </svg>
            </header>

            <div class="main-section__body | mobile:hide">
              <div class="main-grid" data-template="3-columns-a">
                <div class="main-grid__item">
                  <div
                    class="the-box"
                    style="--main-color-bg: var(--color-noticias-300);"
                  >
                    <article class="the-card">
                      <div class="the-card__media">
                        <span
                          class="the-card__icon | the-circle-icon"
                          data-icon-size="medium"
                        >
                          <svg
                            alt="Reproducir"
                            aria-hidden="true"
                            class="the-circle-icon__image"
                          >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>

                        <picture class="the-card__picture">
                          <source
                            srcset="https://placehold.co/248x154"
                            media="(max-width: 767px)"
                          >

                          <img
                            loading="lazy"
                            src="https://placehold.co/432x230"
                            alt="{title}"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 248/154; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="#" class="the-card__permalink">
                            Tras días de búsqueda: Encuentran cuerpo de joven
                            que desapareció tras salir a pescar en Los Ríos
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <div class="main-grid__item">
                  <article class="the-card">
                    <div class="the-card__media">
                      <a href="#nacional" class="the-card__bag | the-bag"
                        >Nacional</a
                      >

                      <img
                        loading="lazy"
                        src="https://placehold.co/234x168"
                        alt="{title}"
                        width="234"
                        height="168"
                        class="the-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 234/168"
                      >
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          VIDEO | Vendedor ambulante fue detenido en Lo Vásquez
                          tras resistirse a control policial
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

                <div class="main-grid__item">
                  <article class="lateral-card">
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="https://placehold.co/174x125"
                        alt="{title}"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="#" class="lateral-card__permalink">
                          Mujer murió en medio de peregrinación hacia el
                          Santuario de Lo Vásquez
                        </a>
                      </h2>
                    </div>
                  </article>

                  <article class="lateral-card | all:my-start-16">
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="https://placehold.co/174x125"
                        alt="{title}"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="#" class="lateral-card__permalink">
                          De Coquimbo a Los Lagos: Emiten aviso por tormentas
                          eléctricas en 8 regiones del país
                        </a>
                      </h2>
                    </div>
                  </article>

                  <article class="lateral-card | all:my-start-16">
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="https://placehold.co/174x125"
                        alt="{title}"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="#" class="lateral-card__permalink">
                          <strong class="lateral-card__mark | u-font-weight:700"
                            >13:45
                          </strong>“Lo único que no quiero...”: Paulina Nin
                          rompe el silencio tras inesperado despido
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
              </div>
            </div>

            <div class="main-section__body | desktop:hide | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="3-columns-a">
                <div class="main-grid__item">
                  <div
                    class="the-box"
                    style="--main-color-bg: var(--color-noticias-300);"
                    data-mobile-size="smaller"
                  >
                    <article
                      class="the-card"
                      data-mobile-title="small"
                      data-mobile-title-weight="500"
                    >
                      <div class="the-card__media">
                        <span
                          class="the-card__icon | the-circle-icon"
                          data-icon-size="medium"
                        >
                          <svg
                            alt="Reproducir"
                            aria-hidden="true"
                            class="the-circle-icon__image"
                          >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>

                        <picture class="the-card__picture">
                          <source
                            srcset="https://placehold.co/247x154"
                            media="(max-width: 767px)"
                          >

                          <img
                            loading="lazy"
                            src="https://placehold.co/432x230"
                            alt="{title}"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 247/154; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="#" class="the-card__permalink">
                            Tras días de búsqueda: Encuentran cuerpo de joven
                            que desapareció tras salir a pescar en Los Ríos
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <div class="main-grid__item">
                  <article
                    class="the-card | all:my-start-16"
                    data-mobile-title="small"
                    data-mobile-title-weight="500"
                  >
                    <div class="the-card__media">
                      <a
                        href="#nacional"
                        class="the-card__bag | the-bag | mobile:hide"
                        >Nacional</a
                      >

                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/276x155"
                          media="(max-width: 767px)"
                        >
                        <img
                          loading="lazy"
                          src="https://placehold.co/234x168"
                          alt="{title}"
                          width="234"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          VIDEO | Vendedor ambulante fue detenido en Lo Vásquez
                          tras resistirse a control policial
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
              </div>
            </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="musica" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?> <?php if(isset($extra['color_fondo'])): ?> | u-full-width u-bg | desk:py-60 <?php endif; ?>" <?php if(isset($extra['color_fondo'])): ?> style="--clr-bg: <?= $extra['color_fondo']; ?>" data-mobile-bg="transparent" <?php endif; ?>>
          <div class="main-section__container <?php if(!$extra['section']): ?> | u-container <?php endif; ?>">
            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
            <header class="main-section__header">
              <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
              <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
              <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
            </header>
            <?php endif ?>
            <div class="main-section__body | all:my-start-20">
              <div class="_row" style="--col-gap: 1.375rem; --mob-row-gap: 2.5rem;">
                <?php foreach($data as $key => $value): ?>
                <div class="_col-md-3">
                  <figure class="main-card | u-position:relative">
                    <picture class="main-card__picture">
                      <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="294" height="226">
                      <img
                        <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="350"
                        height="226"
                        class="main-card__image | u-aspect-ratio"
                        style="--mob-aspect: 350/226; --desk-aspect: 294/226"
                      >
                    </picture>
                    <figcaption class="main-card__caption">
                      <?php if($extra['mostrar_cat']): ?>
                        <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                      <?php endif; ?>
                      <?php if($extra['mostrar_hr_fc']): ?>
                      <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                      <?php endif; ?>
                      <h3 class="main-card__title">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                          <?= $value['titulo']; ?>
                          <?php /*
                          <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                          </svg>
                          */ ?>
                        </a>
                      </h3>
                    </figcaption>
                  </figure>
                </div>
                <?php endforeach; ?>
                <?php if(isset($extra['script_banner_block'])): ?>
                <div class="mob:hide | _col-md-3 | u-banner-size" style="display: flex; justify-content: center; min-height: 250px;">
                  <div class="u-the-banner">
                    <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                    <?= $extra['script_banner_block']; ?>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </section>
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_3($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      // var_dump($data); die();

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_3 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="programas"
          class="media-section | u-full-width | mobile:my-end-76 | desktop:my-end-56"
        >
          <img
            src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/programa-bg.jpg"
            alt="Fiebre de Baile"
            class="media-section__image"
            aria-hidden="true"
          >

          <div class="media-section__container | u-container">
            <div class="media-section__wrapper | mobile:-mx-end">
              <div
                class="media-section__carousel | media-section-carousel | swiper | js-media-section-carousel"
              >
                <div class="swiper-wrapper | media-section-carousel__wrapper">
                  <div class="swiper-slide | media-section-carousel__slide">
                    <a href="#" class="media-section-card">
                      <img
                        src="https://placehold.co/232x309"
                        alt="{title}"
                        width="232"
                        height="309"
                        loading="lazy"
                        class="media-section-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 232/309"
                      >
                    </a>
                  </div>

                  <div class="swiper-slide | media-section-carousel__slide">
                    <a href="#" class="media-section-card">
                      <img
                        src="https://placehold.co/232x309"
                        alt="{title}"
                        width="232"
                        height="309"
                        loading="lazy"
                        class="media-section-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 232/309"
                      >
                    </a>
                  </div>

                  <div class="swiper-slide | media-section-carousel__slide">
                    <a href="#" class="media-section-card">
                      <img
                        src="https://placehold.co/232x309"
                        alt="{title}"
                        width="232"
                        height="309"
                        loading="lazy"
                        class="media-section-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 232/309"
                      >
                    </a>
                  </div>

                  <div class="swiper-slide | media-section-carousel__slide">
                    <a href="#" class="media-section-card">
                      <img
                        src="https://placehold.co/232x309"
                        alt="{title}"
                        width="232"
                        height="309"
                        loading="lazy"
                        class="media-section-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 232/309"
                      >
                    </a>
                  </div>

                  <div class="swiper-slide | media-section-carousel__slide">
                    <a href="#" class="media-section-card">
                      <img
                        src="https://placehold.co/232x309"
                        alt="{title}"
                        width="232"
                        height="309"
                        loading="lazy"
                        class="media-section-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 232/309"
                      >
                    </a>
                  </div>

                  <div class="swiper-slide | media-section-carousel__slide">
                    <a href="#" class="media-section-card">
                      <img
                        src="https://placehold.co/232x309"
                        alt="{title}"
                        width="232"
                        height="309"
                        loading="lazy"
                        class="media-section-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 232/309"
                      >
                    </a>
                  </div>
                </div>
              </div>

              <div
                class="media-section-carousel__button media-section-carousel__prev | swiper-button-prev"
              >
                <svg
                  alt="Anterior"
                  aria-hidden="true"
                  class="media-section-carousel__icon"
                >
                  <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                </svg>
              </div>

              <div
                class="media-section-carousel__button media-section-carousel__next | swiper-button-next"
              >
                <svg
                  alt="Siguiente"
                  aria-hidden="true"
                  class="media-section-carousel__icon"
                >
                  <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                </svg>
              </div>
            </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="programas" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
         <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="main-section__body | all:my-start-20 | u-full-width">
            <div class="swiper | programs-slider | js-programs-slider">
              <div class="swiper-wrapper | programs-slider__wrapper">
                <?php foreach($data as $key => $value): ?>
                <div class="swiper-slide | programs-slider__slide">
                  <figure class="programs-slider__card">
                    <div class="programs-slider__media">
                      <picture class="programs-slider__picture | u-display:contents">
                        <source
                          media="(min-width: 768px)"
                          srcset="<?= $value['imagen_src']; ?>"
                          width="311"
                          height="237"
                        >
                        <img
                          <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="154"
                          height="118"
                          class="programs-slider__image | u-aspect-ratio"
                          style="--mob-aspect: 154/118; --desk-aspect: 311/237"
                        >
                      </picture>
                      <!-- <span class="programs-slider__bag the-bag the-bag--no-active">En vivo</span> -->
                    </div>
                    <figcaption class="programs-slider__caption">
                      <h3 class="programs-slider__title | u-text:uppercase">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>  
                          <?= $value['titulo']; ?>
                        </a>
                      </h3>
                      <h4 class="programs-slider__subtitle"><?= $value['presentador']; ?></h4>
                      <p class="programs-slider__text"><?= $value['horario']; ?></p>
                    </figcaption>
                  </figure>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </section>
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_4($data=[],$device='',$extra=[]){

      $html      = '';

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_4 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="deportes"
          class="main-section | u-bg u-full-width | mobile:py-start-20 mobile:py-end-48 mobile:my-end-32 | desktop:py-start-40 desktop:py-end-84 desktop:my-end-48"
          style="--color-bg: var(--color-deportes-100);"
        >
          <div class="main-section__container | u-container">
            <header
              class="main-section__header | mobile:my-end-20 | desktop:px-start-8 desktop:my-end-40"
            >
              <svg
                alt="CHV Deportes"
                aria-hidden="true"
                class="main-section__icon | u-img"
                height="65"
                style="--mobile-width: 11.875rem; --desktop-width: 17.6875rem;"
                width="283"
              >
                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#deportes"></use>
              </svg>
            </header>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="4-columns-a">
                <div class="main-grid__item">
                  <div
                    class="the-box"
                    style="--main-color-bg: var(--color-deportes-200);"
                    data-mobile-size="smaller"
                  >
                    <article class="the-card">
                      <div class="the-card__media">
                        <span
                          class="the-card__icon | the-circle-icon"
                          data-icon-size="medium"
                        >
                          <svg
                            alt="Reproducir"
                            aria-hidden="true"
                            class="the-circle-icon__image"
                          >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>

                        <picture class="the-card__picture">
                          <source
                            srcset="https://placehold.co/247x155"
                            media="(max-width: 767px)"
                          >

                          <img
                            loading="lazy"
                            src="https://placehold.co/432x230"
                            alt="{title}"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 247/155; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="#" class="the-card__permalink">
                            Con récord de medallas: Así le fue al Team Chile en
                            los Juegos Bolivarianos 2025
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <div class="main-grid__item">
                  <article
                    class="the-card | mobile:my-start-16"
                    data-type="light"
                  >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/276x155"
                          media="(max-width: 767px)"
                        >

                        <img
                          loading="lazy"
                          src="https://placehold.co/234x168"
                          alt="{title}"
                          width="234"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          Arturo Vidal disparó con todo tras fracaso de Colo
                          Colo masculino: "El equipo está siempre en el aire"
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

                <div class="main-grid__item">
                  <article
                    class="the-card | mobile:my-start-16"
                    data-type="light"
                  >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/276x155"
                          media="(max-width: 767px)"
                        >

                        <img
                          loading="lazy"
                          src="https://placehold.co/234x168"
                          alt="{title}"
                          width="234"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          ¡Gloria al León de Collao! Deportes Concepción le ganó
                          a Cobreloa y vuelve a Primera después de 17 años
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

                <div class="main-grid__item">
                  <article
                    class="the-card | mobile:my-start-16"
                    data-type="light"
                  >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/276x155"
                          media="(max-width: 767px)"
                        >

                        <img
                          loading="lazy"
                          src="https://placehold.co/234x168"
                          alt="{title}"
                          width="234"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          “No estamos contentos”: Clark lamenta final del
                          campeonato con la U cuarta y sin cupo a la
                          Libertadores
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
              </div>
            </div>
          </div>
        </section>


      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="destacados" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="main-section__body | all:my-start-20">
            <div class="mob:-mx-16">
              <div class="highlight-slider | swiper | js-highlight-slider">
                <div class="highlight-slider__wrapper | swiper-wrapper">
                  <?php foreach($data as $key => $value): ?>
                  <div class="highlight-slider__slide | swiper-slide">
                    <figure class="main-card | u-position:relative">
                      <picture class="main-card__picture">
                        <img
                          <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="274"
                          height="407"
                          class="main-card__image | u-aspect-ratio"
                          style="--mob-aspect: 274/407;"
                        >
                      </picture>
                      <figcaption class="main-card__caption">
                        <?php if($extra['mostrar_cat']): ?>
                          <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                        <?php endif; ?>
                        <?php if($extra['mostrar_hr_fc']): ?>
                        <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                        <?php endif; ?>
                        <h3 class="main-card__title">
                          <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                            <?= $value['titulo']; ?>
                          </a>
                        </h3>
                      </figcaption>
                    </figure>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_5($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();

      ?>
      <!-- bloque_5 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="admision-escolar"
          class="main-section the-box | mobile:my-end-120 | desktop:my-end-120 | mobile:-mx-end"
          data-mobile-border-end-radius="disabled"
          style="--main-color-bg: hsl(0 0% 93%);"
        >
          <div class="the-box__header | all:my-end-12 | desktop:hide">
            <img
              src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/admision-escolar@mobile.png"
              alt="Admisión Escolar"
              class="special-header__image | u-img"
              width="140"
              height="97.8"
              style="--width: 8.75rem;"
            >
          </div>

          <div
            class="row | x-scroll | mobile:-mx-end"
            style="--item-size: 18.5625rem;"
          >
            <div class="col-md-3 | mobile:hide">
              <div class="special-header | all:py-start-28">
                <img
                  src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/admision-escolar.png"
                  alt="Admisión Escolar"
                  class="special-header__image | u-img | all:my-end-8"
                  width="140"
                  height="140"
                  style="--width: 8.75rem;"
                >

                <a
                  href="#"
                  class="special-header__button | the-button"
                  data-type="dark"
                  >Ver especial</a
                >
              </div>
            </div>

            <article
              class="the-card | col-md-3"
              data-bg="true"
              data-type="light"
            >
              <div class="the-card__media">
                <picture class="the-card__picture">
                  <source
                    srcset="https://placehold.co/267x160"
                    media="(max-width: 767px)"
                  >

                  <img
                    loading="lazy"
                    src="https://placehold.co/234x168"
                    alt="{title}"
                    width="234"
                    height="168"
                    class="the-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 267/160; --desktop-aspect-ratio: 234/168;"
                  >
                </picture>
              </div>

              <div class="the-card__caption">
                <h2 class="the-card__title">
                  <a href="#" class="the-card__permalink">
                    ¿Quién es Joesley Batista? El empresario que media entre
                    EEUU y Venezuela
                  </a>
                </h2>
              </div>
            </article>

            <article
              class="the-card | col-md-3"
              data-bg="true"
              data-type="light"
            >
              <div class="the-card__media">
                <picture class="the-card__picture">
                  <source
                    srcset="https://placehold.co/267x160"
                    media="(max-width: 767px)"
                  >

                  <img
                    loading="lazy"
                    src="https://placehold.co/234x168"
                    alt="{title}"
                    width="234"
                    height="168"
                    class="the-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 267/160; --desktop-aspect-ratio: 234/168;"
                  >
                </picture>
              </div>

              <div class="the-card__caption">
                <h2 class="the-card__title">
                  <a href="#" class="the-card__permalink">
                    Tenso y dramático momento en aeropuerto: Videos muestran
                    momento en que incendio obliga a suspender vuelo de LATAM
                  </a>
                </h2>
              </div>
            </article>

            <article
              class="the-card | col-md-3"
              data-bg="true"
              data-type="light"
            >
              <div class="the-card__media">
                <picture class="the-card__picture">
                  <source
                    srcset="https://placehold.co/267x160"
                    media="(max-width: 767px)"
                  >

                  <img
                    loading="lazy"
                    src="https://placehold.co/234x168"
                    alt="{title}"
                    width="234"
                    height="168"
                    class="the-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 267/160; --desktop-aspect-ratio: 234/168;"
                  >
                </picture>
              </div>

              <div class="the-card__caption">
                <h2 class="the-card__title">
                  <a href="#" class="the-card__permalink">
                    ¿Quién es Fernando Carrillo? El famoso actor que defendió a
                    Nicolás Maduro en Contigo en la Mañana
                  </a>
                </h2>
              </div>
            </article>
          </div>

          <div class="the-box__footer | all:my-start-24 | desktop:hide">
            <a
              href="#"
              class="special-header__button | the-button"
              data-type="dark"
              >Ver especial</a
            >
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="actualidad" class="inner-section__content | _col-md-8 | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title <?php if(isset($extra["section"])): ?> | mob:my-end-16 | desk:my-end-28 <?php endif;?>" <?php if(isset($extra["section"])): ?> data-size="bigger" <?php endif;?>>
              <?= $extra["titulo_bloque"] ;?>
            </h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <?php if(!empty($extra["child_categories"])): ?>
          <ul class="bag-list | mob:my-end-40 | desk:my-end-48">
            <?php foreach($extra["child_categories"] as $key => $value): ?>
            <li class="bag-list__item">
              <a href="<?php if(isset($extra["section"])): echo $extra["enlace_bloque"]; endif; ?><?php echo $value->slug; ?>/" class="bag-list__link" title="<?php echo $value->name; ?>"><?php echo $value->name; ?></a>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <div class="_row" style="--col-gap: 1.75rem; --row-gap: 2.5rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-6">
              <figure class="main-card | u-position:relative">
                <div class="main-card__media">
                  <picture class="main-card__picture">
                    <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="401" height="308">
                    <img
                      <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="350"
                      height="226"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 350/226; --desk-aspect: 401/308"
                    >
                  </picture>
                  <!-- <a href="#" class="main-card__label the-bag">Universo al día</a> -->
                </div>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <div class="main-card__wrapper">
                    <h3 class="main-card__title | u-display:inline">
                      <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link">
                        <?= $value['titulo']; ?>
                        <?php /*
                        <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                        </svg>
                        */ ?>
                      </a>
                    </h3>
                  </div>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_6($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_6 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="principal"
          class="main-section | main-grid | mobile:my-start-32 mobile:my-end-32 | desktop:my-start-20 desktop:my-end-40"
          data-template="principal"
        >
          <article class="main-grid__item | overlay-card" data-size="bigger">
            <a href="#caida-de-maduro" class="overlay-card__category | the-tag">
              Caída de Maduro
            </a>

            <picture class="overlay-card__picture">
              <source
                srcset="https://placehold.co/350x377"
                media="(max-width: 767px)"
              >
              <img
                loading="lazy"
                src="https://placehold.co/757x468"
                alt="{title}"
                width="757"
                height="468"
                class="overlay-card__image | u-aspect-ratio"
                style="--mobile-aspect-ratio: 350/377; --desktop-aspect-ratio: 757/468;"
              >
            </picture>

            <div class="overlay-card__caption">
              <a href="#" class="overlay-card__bag | the-bag">International</a>

              <h1 class="overlay-card__title">
                <a href="#" class="overlay-card__permalink">
                  Armada venezolana respalda a Maduro y exige su liberación:
                  “Está secuestrado“
                </a>
              </h1>
            </div>
          </article>

          <article class="main-grid__item | overlay-card">
            <picture class="overlay-card__picture">
              <source
                srcset="https://placehold.co/350x206"
                media="(max-width: 767px)"
              >
              <img
                loading="lazy"
                src="https://placehold.co/232x468"
                alt="{title}"
                width="232"
                height="468"
                class="overlay-card__image | u-aspect-ratio"
                style="--mobile-aspect-ratio: 350/206; --desktop-aspect-ratio: 232/468;"
              >
            </picture>

            <div class="overlay-card__caption">
              <a href="#" class="overlay-card__bag | the-bag">International</a>

              <h1 class="overlay-card__title">
                <a href="#" class="overlay-card__permalink">
                  China pide a Estados Unidos la liberación inmediata de Nicolás
                  Maduro y su esposa
                </a>
              </h1>
            </div>
          </article>

          <article class="main-grid__item | overlay-card">
            <picture class="overlay-card__picture">
              <source
                srcset="https://placehold.co/350x206"
                media="(max-width: 767px)"
              >
              <img
                loading="lazy"
                src="https://placehold.co/232x468"
                alt="{title}"
                width="232"
                height="468"
                class="overlay-card__image | u-aspect-ratio"
                style="--mobile-aspect-ratio: 350/206; --desktop-aspect-ratio: 232/468;"
              >
            </picture>

            <div class="overlay-card__caption">
              <a href="#" class="overlay-card__bag | the-bag">International</a>

              <h1 class="overlay-card__title">
                <a href="#" class="overlay-card__permalink">
                  Fuente anónima del NYT revela cifra de muertos que habría
                  dejado ataque de EEUU en Venezuela
                </a>
              </h1>
            </div>
          </article>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <article id="programas" class="mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger">Programas</h1>
          <div class="_row" style="--mob-row-gap: 2.25rem; --desk-col-gap: 1.375rem; --desk-row-gap: 4rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <img
                    <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="308"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/308"
                  >
                </div>
                <figcaption class="program-card__caption | all:my-start-12">
                  <a href="<?= $value['url']; ?>" class="program-card__bag | u-cover:overlap"  title='<?= $value['titulo']; ?>'>
                    <?= $value['titulo']; ?>
                  </a>
                  <h2 class="program-card__title | all:my-start-12">
                    <p class="program-card__permalink | u-cover:link"> <?= $value['presentador']; ?> </p>
                  </h2>
                  <span class="program-card__date"><?= $value['horario']; ?></span>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>              

          </div>
        </article>
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_7($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_7 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="deportes"
          class="main-section | u-bg u-full-width | desktop:py-start-40 desktop:py-end-76 desktop:my-end-48 | mobile:hide"
          style="--color-bg: var(--color-highlight-100);"
        >
          <div class="main-section__container | u-container">
            <header
              class="main-section__header | mobile:my-end-16 | desktop:my-end-16"
            >
              <h2 class="main-section__title | the-title" data-color="tertiary">
                La Roja
              </h2>
            </header>

            <div class="main-section__body">
              <div class="main-grid | all:my-end-68">
                <div class="main-grid__content">
                  <article
                    class="main-grid__item | overlay-card"
                    data-size="highlight"
                  >
                    <picture class="overlay-card__picture">
                      <source
                        srcset="https://placehold.co/350x377"
                        media="(max-width: 767px)"
                      >
                      <img
                        loading="lazy"
                        src="https://placehold.co/741x420"
                        alt="{title}"
                        width="741"
                        height="420"
                        class="overlay-card__image | u-aspect-ratio"
                        style="--mobile-aspect-ratio: 350/377; --desktop-aspect-ratio: 741/420;"
                      >
                    </picture>

                    <div class="overlay-card__caption">
                      <h1 class="overlay-card__title">
                        <a href="#" class="overlay-card__permalink">
                          “Nos asustó harto”: Hija de Nelson Acosta entregó
                          detalles de su reciente hospitalización
                        </a>
                      </h1>
                    </div>
                  </article>
                </div>

                <div class="main-grid__aside">
                  <div
                    class="the-box"
                    data-mobile-size="smaller"
                    style="--main-color-bg: var(--color-deportes-200);"
                  >
                    <article class="the-card">
                      <div class="the-card__media">
                        <span class="the-card__icon | the-circle-icon">
                          <svg
                            alt="Reproducir"
                            aria-hidden="true"
                            class="the-circle-icon__image"
                          >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>

                        <picture class="the-card__picture">
                          <source
                            srcset="https://placehold.co/315x192"
                            media="(max-width: 767px)"
                          >

                          <img
                            loading="lazy"
                            src="https://placehold.co/435x230"
                            alt="{title}"
                            width="435"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="#" class="the-card__permalink">
                            Chile vs Paraguay | Goles, resumen y compacto del
                            partido
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <article class="the-card">
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/350x226"
                          media="(max-width: 767px)"
                        >
                        <img
                          loading="lazy"
                          src="https://placehold.co/405x277"
                          alt="{title}"
                          width="405"
                          height="277"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/277; --desktop-aspect-ratio: 405/277;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          Chile se recompone en la Liga de Naciones Femenina y
                          consigue un triunfo de oro ante Paraguay
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

                <div class="col-md-4">
                  <article class="the-card">
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/350x226"
                          media="(max-width: 767px)"
                        >
                        <img
                          loading="lazy"
                          src="https://placehold.co/405x277"
                          alt="{title}"
                          width="405"
                          height="277"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/277; --desktop-aspect-ratio: 405/277;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          Con novedades: Chile confirmó formación para el
                          partido ante Paraguay por Liga de Naciones Femenina
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

                <div class="col-md-4">
                  <article class="the-card">
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/350x226"
                          media="(max-width: 767px)"
                        >
                        <img
                          loading="lazy"
                          src="https://placehold.co/405x277"
                          alt="{title}"
                          width="405"
                          height="277"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/277; --desktop-aspect-ratio: 405/277;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          Chile vs Paraguay EN VIVO: Dónde verlo ONLINE y GRATIS
                          partido por Liga de Naciones Femenina
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
              </div>
            </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <article id="programas" class="mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger">Programas</h1>
          <div class="_row" style="--mob-row-gap: 2.25rem; --desk-col-gap: 1.375rem; --desk-row-gap: 4rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <img
                    <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="308"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/308"
                  >
                </div>
                <figcaption class="program-card__caption | all:my-start-12">
                  <a href="<?= $value['url']; ?>" class="program-card__bag | u-cover:overlap"  title='<?= $value['titulo']; ?>'>
                    <?= $value['titulo']; ?>
                  </a>
                  <h2 class="program-card__title | all:my-start-12">
                    <p class="program-card__permalink | u-cover:link"> <?= $value['presentador']; ?> </p>
                  </h2>
                  <span class="program-card__date"><?= $value['horario']; ?></span>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>              

          </div>
        </article>
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_8($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_8 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <div
          class="main-grid | mobile:my-end-32 | desktop:my-end-68"
          style="--desktop-main-gap: 1.25rem;"
        >
          <div class="main-grid__item main-grid__content">
            <div class="main-video | u-overflow:hidden u-border-radius">
              <iframe
                width="1360"
                height="765"
                src="https://www.youtube.com/embed/qQ8JFl7sR94"
                title="🔴 EN VIVO | CHV Noticias 24/7 - Señal Online"
                frameborder="0"
                allow="
                  accelerometer;
                  autoplay;
                  clipboard-write;
                  encrypted-media;
                  gyroscope;
                  picture-in-picture;
                  web-share;
                "
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen
                class="main-video__embed | u-responsive-video"
              ></iframe>
            </div>
          </div>

          <div class="main-grid__item main-grid__aside">
            <div
              class="the-box"
              data-mobile-size="smaller"
              style="--main-color-bg: var(--color-noticias-300); --main-color-fg: var(--color-white-100);"
            >
              <article class="the-card">
                <div class="the-card__media">
                  <a
                    href="#show"
                    class="the-card__bag | the-bag"
                    data-color="primary"
                    >Show</a
                  >

                  <span class="the-card__icon | the-circle-icon">
                    <svg
                      alt="Reproducir"
                      aria-hidden="true"
                      class="the-circle-icon__image"
                    >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                    </svg>
                  </span>

                  <picture class="the-card__picture">
                    <source
                      srcset="https://placehold.co/315x192"
                      media="(max-width: 767px)"
                    >

                    <img
                      loading="lazy"
                      src="https://placehold.co/435x272"
                      alt="{title}"
                      width="435"
                      height="272"
                      class="the-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/272;"
                    >
                  </picture>
                </div>

                <div class="the-card__caption">
                  <h2 class="the-card__title">
                    <a href="#" class="the-card__permalink">
                      Tras días de búsqueda: Encuentran cuerpo de joven que
                      desapareció tras salir a pescar en Los Ríos
                    </a>
                  </h2>
                </div>
              </article>
            </div>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_9($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_9 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <div
          class="main-grid | mobile:my-end-24 | desktop:my-end-68"
          style="--desktop-main-gap: 1.25rem; --mobile-main-gap: 2rem;"
          data-template="news"
        >
          <div
            class="main-grid__item main-grid__content | mobile:-mx mobile:-my-start-24"
          >
            <article
              class="alt-card"
              data-roundness="true"
              data-stack="true"
              data-title-shadow="true"
              data-mobile-roundness="false"
            >
              <div class="alt-card__media">
                <picture class="alt-card__picture">
                  <source
                    srcset="https://placehold.co/395x346"
                    media="(max-width: 767px)"
                  >
                  <img
                    loading="lazy"
                    src="https://placehold.co/897x648"
                    alt="{title}"
                    width="897"
                    height="648"
                    class="alt-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 395/346; --desktop-aspect-ratio: 897/648;"
                  >
                </picture>
              </div>

              <div class="alt-card__caption">
                <h1 class="alt-card__title">
                  <a href="#" class="alt-card__permalink">
                    Con amplia ventaja en todas las regiones, Kast es elegido
                    Presidente
                  </a>
                </h1>
              </div>
            </article>
          </div>

          <div
            class="main-grid__item main-grid__aside | the-list | flex justify-between"
            data-roundness="true"
          >
            <article class="alt-card | the-list__item">
              <div class="alt-card__media">
                <img
                  src="https://placehold.co/334x189"
                  alt="{title}"
                  width="334"
                  height="189"
                  loading="lazy"
                  class="alt-card__image | u-aspect-ratio"
                  style="--aspect-ratio: 334/189"
                >
              </div>

              <div class="alt-card__caption">
                <h2 class="alt-card__title">
                  <a href="#" class="alt-card__permalink">
                    Elecciones Presidenciales: De Paine a La Moneda: La historia
                    y el camino de José Antonio Kast
                  </a>
                </h2>
              </div>
            </article>

            <article class="alt-card | the-list__item">
              <div class="alt-card__media">
                <img
                  src="https://placehold.co/334x189"
                  alt="{title}"
                  width="334"
                  height="189"
                  loading="lazy"
                  class="alt-card__image | u-aspect-ratio"
                  style="--aspect-ratio: 334/189"
                >
              </div>

              <div class="alt-card__caption">
                <h2 class="alt-card__title">
                  <a href="#" class="alt-card__permalink">
                    Presidente Boric recibe en La Moneda a José Antonio Kast
                    tras su amplio triunfo en el balotaje
                  </a>
                </h2>
              </div>
            </article>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_superespecial($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_1 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <div class="main-hero u-full-width | mobile:py-start-36 mobile:py-end-36 mobile:my-end-32 | desktop:py-start-80" >
          <img
            src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/home-bg.png"
            alt="¡Llegó las gata! Cata Days expuso lo mejor de su repertorio con un reggaetón intenso"
            class="main-hero__image"
            aria-hidden="true"
          >

          <div class="main-hero__container | u-container">
            <article class="main-hero__card | main-hero-card | desktop:px-start-68">
              <a href="#" class="main-hero-card__media">
                <picture class="main-hero-card__picture">
                  <source
                    srcset="https://placehold.co/243x187"
                    media="(max-width: 767px)"
                  >
                  <img
                    loading="lazy"
                    src="https://placehold.co/294x226"
                    alt="{title}"
                    width="294"
                    height="226"
                    class="main-hero-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 243/187; --desktop-aspect-ratio: 294/226;"
                  >
                </picture>

                <span class="main-hero-card__icon | the-circle-icon">
                  <svg
                    alt="Reproducir"
                    aria-hidden="true"
                    class="the-circle-icon__image"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                  </svg>
                </span>
              </a>

              <div class="main-hero-card__caption">
                <a href="#" class="main-hero-card__category">Fiebre de Baile</a>

                <h1 class="main-hero-card__title | all:my-start-4">
                  <a href="#" class="main-hero-card__permalink">
                    ¡Llegó las gata! Cata Days expuso lo mejor de su repertorio con
                    un reggaetón intenso
                  </a>
                </h1>
              </div>
            </article>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section class="main-highlight-section | mob:my-end-32 | desk:my-end-64" >
          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-2 | desk:flex-1"
          >
            <article class="main-card | all:my-end-16">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag">Último minuto</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article class="main-card">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag" data-color="gray">País</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-1 | desk:flex-2"
          >
            <article class="main-card" data-size="bigger" data-inverse>
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/632x356"
                  alt="{title}"
                  width="632"
                  height="356"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <ul class="main-list | all:my-start-16">
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >FBI conducts search at John Bolton’s home as part of resumed
                  national security investigation</a
                >
              </li>
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >'Ketamine Queen' pleads guilty in Matthew Perry overdose case</a
                >
              </li>
            </ul>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-3 | desk:flex-1"
          >
            <article class="main-card | all:my-end-16">
              <div class="main-card__media">
                <a href="#1" class="main-card__button main-card-button">
                  <i
                    class="main-card-button__icon | fa-solid fa-volume-xmark"
                    aria-hidden="true"
                  ></i>
                  Activar sonido
                </a>

                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article
              class="main-card | all:my-end-16"
              data-orientation="lateral"
            >
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/120x68"
                  alt="{title}"
                  width="120"
                  height="68"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article
              class="main-card | all:my-end-16"
              data-orientation="lateral"
            >
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/120x68"
                  alt="{title}"
                  width="120"
                  height="68"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article class="main-card" data-orientation="lateral">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/120x68"
                  alt="{title}"
                  width="120"
                  height="68"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>
        </section>

        <? /*
        <section id="portada" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="highlight-section | main-section__body | all:my-start-20">
            <div class="highlight-section__item highlight-section__content | u-position:relative">
              <figure class="overlay-card | mob:-mx-16">
                <picture class="overlay-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $data[0]['images_by_sizes']['medium'] ?>" width="832" height="547">
                  <img
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $data[0]['imagen_src']; ?>" 
                    alt="<?= $data[0]['titulo']; ?>"
                    width="430"
                    height="370"
                    class="overlay-card__image | u-aspect-ratio"
                    style="--mob-aspect: 390/335; --desk-aspect: 832/547"
                  >
                </picture>
                <figcaption class="overlay-card__caption">
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $data[0]['categoria_url']; ?>" class="overlay-card__bag the-bag | u-cover:overlap" title='<?= $data[0]['categoria']; ?>'><?= $data[0]['categoria']; ?></a>
                  <?php endif; ?>
                  <h1 class="overlay-card__title">
                    <a href="<?= $data[0]['url']?>" class="overlay-card__permalink | u-cover:link" title='<?= $data[0]['titulo']?>'><?= $data[0]['titulo']?></a>
                  </h1>
                  <p class="overlay-card__excerpt">
                    <?= $data[0]['extracto']?>
                  </p>
                </figcaption>
              </figure>
            </div>
            <?php array_shift($data); ?>
            <aside class="highlight-section__item highlight-section__aside">
              <!-- <h2 class="the-title | all:my-end-24">Lo más leído / ahora</h2> -->
              <?php foreach($data as $key => $value): if($key < 3){?>
              <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                <picture class="main-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="162" height="145">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="127"
                    height="127"
                    class="main-card__image | u-aspect-ratio"
                    style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                  >
                </picture>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <h3 class="main-card__title">
                    <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                      <?= $value['titulo']; ?>
                    </a>
                  </h3>
                </figcaption>
              </figure>
              <?php }else{ continue; } endforeach; ?>
            </aside>
          </div>
        </section>
        */ ?>
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_anidado($data=[],$device='',$extra=[]){

        $html      = '';

        // var_dump($data); die();

        ob_start();

        ?>
        <!-- bloque_anidado -->
        <?php if($device=='desktop' /* && count($data)>0 */ ): ?>

            <div
              class="main-grid__item | main-grid__aside | mobile:my-start-36"
            >
              <div class="the-box">
                <div class="the-box__header | all:my-end-12">Lo Último</div>

                <div class="the-box__body">
                  <article
                    class="the-card | mobile:my-end-16 | desktop:my-end-36"
                    data-title="alt"
                    data-media-no-shadow="true"
                    data-mobile-title="small"
                  >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="https://placehold.co/313x210"
                          media="(max-width: 767px)"
                        >

                        <img
                          loading="lazy"
                          src="https://placehold.co/435x278"
                          alt="{title}"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="#" class="the-card__permalink">
                          <strong class="the-card__mark | u-font-weight:700"
                            >19:48
                          </strong>Globos de Oro 2026: Revisa acá el listado
                          completo de nominaciones
                        </a>
                      </h2>
                    </div>
                  </article>

                  <article
                    class="lateral-card | all:my-start-16"
                    data-mobile-only-text="true"
                  >
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="https://placehold.co/174x125"
                        alt="{title}"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="#" class="lateral-card__permalink">
                          <strong class="lateral-card__mark | u-font-weight:700"
                            >16:05
                          </strong>Teletón 2025: Consigue AQUÍ entradas GRATIS
                          para el Teatro Teletón y el Estadio Nacional
                        </a>
                      </h2>
                    </div>
                  </article>

                  <article
                    class="lateral-card | all:my-start-16"
                    data-mobile-only-text="true"
                  >
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="https://placehold.co/174x125"
                        alt="{title}"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="#" class="lateral-card__permalink">
                          <strong class="lateral-card__mark | u-font-weight:700"
                            >14:00
                          </strong>Tras días de búsqueda: Encuentran cuerpo de
                          joven que desapareció tras salir a pescar en Los Ríos
                        </a>
                      </h2>
                    </div>
                  </article>

                  <article
                    class="lateral-card | all:my-start-16"
                    data-mobile-only-text="true"
                  >
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="https://placehold.co/174x125"
                        alt="{title}"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="#" class="lateral-card__permalink">
                          <strong class="lateral-card__mark | u-font-weight:700"
                            >13:45
                          </strong>“Lo único que no quiero...”: Paulina Nin
                          rompe el silencio tras inesperado despido
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
              </div>
            </div>

          <?php /*
          <?php if($extra['incluir_lateral_mas_leidos']): ?>
            <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
          <?php else: ?>
            <?php if(!empty($extra['script_banner_block'])){ ?>
              <div class="u-the-banner | all:my-end-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block']; ?>
              </div>
            <?php } ?>
  

            <?php if(count($data)>0){ ?>
            <section id="lo-mas-leido-ahora" class="aside-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
              <header class="aside-section__header | all:my-end-24">
                <h2 class="aside-section__title the-title">Lo más leído / ahora</h2>
              </header>
              <div class="aside-section__body">
                <?php foreach($data as $key=>$value): ?>
                <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                  <picture class="main-card__picture">
                    <source
                      media="(min-width: 768px)"
                      srcset="<?= $value['imagen_src']; ?>"
                      width="162"
                      height="145"
                    >
                    <img
                      loading="lazy"
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="127"
                      height="127"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                    >
                  </picture>
                  <figcaption class="main-card__caption">
                    <time datetime="<?=$value["fecha_post"];?>" class="main-card__date"><?=$value["fecha"];?></time>
                    <?php if($extra['mostrar_cat']): ?>
                      <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                    <?php endif; ?>
                    <h3 class="main-card__title">
                      <a href="<?=$value["url"];?>" class="main-card__permalink | u-cover:link" title='<?=$value["titulo"];?>' >
                        <?=$value["titulo"];?>
                      </a>
                    </h3>
                  </figcaption>
                </figure>
                <?php endforeach; ?>
              </div>
            </section>
            <?php } ?>
            <?php if(!empty($extra['script_banner_block_2'])){ ?>
              <div class="u-the-banner | all:my-start-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block_2']; ?>
              </div>
            <?php } ?>
          <?php endif; ?>
          */ ?>

        <?php elseif($device=='mobile' /*&& count($data)>0*/ ): ?>
          <?php if($extra['incluir_lateral_mas_leidos']): ?>
            <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
          <?php else: ?>
            <?php if(!empty($extra['script_banner_block']) && false){ ?>
              <div class="u-the-banner | all:my-end-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block']; ?>
              </div>
            <?php } ?>
            

            <?php if(count($data)>0){ ?>
            <section id="lo-mas-leido-ahora" class="aside-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
              <header class="aside-section__header | all:my-end-24">
                <h2 class="aside-section__title the-title">Lo más leído / ahora</h2>
              </header>
              <div class="aside-section__body">
                <?php foreach($data as $key=>$value): ?>
                <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                  <picture class="main-card__picture">
                    <source
                      media="(min-width: 768px)"
                      srcset="<?= $value['imagen_src']; ?>"
                      width="162"
                      height="145"
                    >
                    <img
                      loading="lazy"
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="127"
                      height="127"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                    >
                  </picture>
                  <figcaption class="main-card__caption">
                    <time datetime="<?=$value["fecha_post"];?>" class="main-card__date"><?=$value["fecha"];?></time>
                    <?php if($extra['mostrar_cat']): ?>
                      <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                    <?php endif; ?>
                    <h3 class="main-card__title">
                      <a href="<?=$value["url"];?>" class="main-card__permalink | u-cover:link" title='<?=$value["titulo"];?>' >
                        <?=$value["titulo"];?>
                      </a>
                    </h3>
                  </figcaption>
                </figure>
                <?php endforeach; ?>
              </div>
            </section>
            <?php } ?>
            <?php if(!empty($extra['script_banner_block_2']) && false){ ?>
              <div class="u-the-banner | all:my-strat-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block_2']; ?>
              </div>
            <?php } ?>
  

          <?php endif; ?>
        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        // var_dump($html); die();

        return $html;

    }

    function bloque_publicidad($data=[],$device=''){

        $html      = '';

        ob_start();

        ?>
        <!-- Bloque Publicidad -->
        <?php if($device=='desktop' /*&& isset($data['banner_d']) && !empty($data['banner_d'])*/ ): ?>

          <div class="u-the-banner | all:my-<?= $data['margen_desk'] ?> | mob:hide" style="display: flex; justify-content: center; min-height: 90px;">
            <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 970px; height: 250px; position: absolute;"></div>
            <?php echo $data['banner_d'] ?>
          </div>

        <?php elseif($device=='mobile' && isset($data['banner_m']) && !empty($data['banner_m']) ): ?>   

          <div class="u-the-banner | all:py-16 all:my-<?= $data['margen_mobi'] ?> | u-the-banner u-bg | desk:hide" style="--clr-bg: var(--clr-highlight);" style="display: flex; justify-content: center; min-height: 90px;">
            <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 90px; position: absolute;"></div>
            <?php echo $data['banner_m'] ?>
          </div>

        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        return $html;

    }

  

}