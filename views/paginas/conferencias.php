<div class="agenda">
    <h2 class="agenda__heading">Workshops & Conferencias
        
    </h2>
    <p class="agenda__descripcion">Talleres y conferencias por expertos en desarollo web</p>

    <div class="eventos">
        <h3 class="eventos__heading">&lt; Conferencias /> </h3>
        <p class="eventos__fecha">Viernes 5 de octubre</p>

        <div class="eventos__listado slider swiper">
         <div class="swiper-wrapper">
                <?php foreach($eventos['conferencias_v'] as $evento){ ?>
                    <?php include __DIR__ . '../../templates/evento.php';?>
                <?php } ?>
            </div><!-- swiper-wrapper -->

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div><!-- Eventos-listado -->

         <p class="eventos__fecha">Sabado 6 de octubre</p>
         <div class="eventos__listado slider swiper">
            <div class="swiper-wrapper">
                    <?php foreach($eventos['conferencias_s'] as $evento){ ?>
                        <?php include __DIR__ . '../../templates/evento.php';?>
                    <?php } ?>
            </div><!-- swiper-wrapper -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
         </div><!-- Eventos-listado -->

    </div><!-- Eventos / Workshops -->

    <div class="eventos eventos--workshops">
        <h3 class="eventos__heading">&lt; Workshops /> </h3>
        <p class="eventos__fecha">Viernes 5 de octubre</p>
        <div class="eventos__listado slider swiper">
            <div class="swiper-wrapper">
                    <?php foreach($eventos['workshops_v'] as $evento){ ?>
                        <?php include __DIR__ . '../../templates/evento.php';?>
                    <?php } ?>
            </div><!-- swiper-wrapper -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
         </div><!-- Eventos-listado -->

         <p class="eventos__fecha">Sabado 6 de octubre</p>
         <div class="eventos__listado slider swiper">
            <div class="swiper-wrapper">
                    <?php foreach($eventos['workshops_s'] as $evento){ ?>
                        <?php include __DIR__ . '../../templates/evento.php';?>
                    <?php } ?>
            </div><!-- swiper-wrapper -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
         </div><!-- Eventos-listado -->

    </div> <!-- Eventos / Workshops -->

</div><!-- Agenta -->