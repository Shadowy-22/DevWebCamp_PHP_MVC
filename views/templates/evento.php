<div class="evento swiper-slide">
    <p class="evento__hora"><?php echo s($evento->hora->hora); ?>

    <div class="evento__informacion">
        <h4 class="evento__nombre"><?php echo s($evento->nombre); ?></h4>

        <p class="evento__introduccion"><?php echo s($evento->descripcion); ?></p>


        <div class="evento__autor-info">
            <picture>
                <source srcset="<?php echo s($_ENV['HOST'] . '/img/speakers/' . $evento->ponente->imagen); ?>.webp" type="image/webp">
                <source srcset="<?php echo s($_ENV['HOST'] . '/img/speakers/' . $evento->ponente->imagen); ?>.png" type="image/png">
                <img class="evento__imagen-autor" loading="lazy" width="200" height="300" src="<?php echo s($_ENV['HOST'] . '/img/speakers/' . $evento->ponente->imagen); ?>.png" alt="Imagen Ponente">
            </picture>

            <p class="evento__autor-nombre"><?php echo s($evento->ponente->nombre . " " . $evento->ponente->apellido); ?></p>
        </div>
    </div>
</div>