<fieldset class="formulario__fieldset">
    <legend class="formulario__legend">Información Evento</legend>
    
    <div class="formulario__campo">
        <label class="formulario__label" for="nombre">Nombre Evento</label>
        <input 
            type="text"
            class="formulario__input"
            id="nombre"
            name="nombre"
            placeholder="Nombre Evento"
            value="<?php echo s($evento->nombre ?? ''); ?>"
        />
    </div>

    <div class="formulario__campo">
        <label class="formulario__label" for="descripcion">Descripción</label>
        <textarea 
            class="formulario__input"
            id="descripcion"
            name="descripcion"
            placeholder="Descripción Evento"
            rows="8"
        /><?php echo s($evento->descripcion ?? ''); ?></textarea>
    </div>

    <div class="formulario__campo">
        <label class="formulario__label" for="categoria">Categoría o Tipo de Evento</label>
        <select 
            class="formulario__select"
            id="categoria"
            name="categoria_id"
        />
            <option value="" selected disabled>--Selectionar--</option>
            <?php foreach($categorias as $categoria): ?>
                <option <?php echo ($evento->categoria_id === $categoria->id) ? 'selected' : ''; ?> value="<?php echo s($categoria->id); ?>"><?php echo s($categoria->nombre); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="formulario__campo">
        <label class="formulario__label" for="dia">Selecciona el día</label>

        <div class="formulario__radio">
            <?php foreach($dias as $dia): ?>
                <div>
                    <label for="<?php echo s(strtolower($dia->nombre)); ?>"><?php echo s($dia->nombre); ?></label>
                    <input 
                        type="radio"
                        id="<?php echo s(strtolower($dia->nombre)); ?>"
                        name="dia"
                        value="<?php echo s($dia->id); ?>"
                        <?php echo ($evento->dia_id === $dia->id ? 'checked' : ''); ?> 
                    >
                </div>
            <?php endforeach; ?>
        </div>

        <input type="hidden" name="dia_id" value="<?php echo s($evento->dia_id); ?>">
    </div>

    <div id="horas" class="formulario__campo">
        <label class="formulario__label">Seleccionar Hora</label>

        <ul id="horas" class="horas">
            <?php foreach($horas as $hora): ?>
                <li data-hora-id="<?php echo s($hora->id); ?>" class="horas__hora horas__hora--deshabilitada"><?php echo s($hora->hora); ?></li>
            <?php endforeach; ?>
        </ul>

        <input type="hidden" name="hora_id" value="<?php echo s($evento->hora_id); ?>">
    </div>
</fieldset>

<fieldset class="formulario__fieldset">
    <legend class="formulario__legend">Información Extra</legend>
    
    <div class="formulario__campo">
        <label class="formulario__label" for="ponentes">Ponente</label>
        <input 
            type="text"
            class="formulario__input"
            id="ponentes"
            placeholder="Buscar Ponente"
        />
        <ul id="listado-ponentes" class="listado-ponentes"></ul>

        <input type="hidden" name="ponente_id" value="<?php echo s($evento->ponente_id); ?>">
    </div>

    <div class="formulario__campo">
        <label class="formulario__label" for="disponibles">Lugares Disponibles</label>
        <input 
            type="number"
            min="1"
            class="formulario__input"
            id="disponibles"
            placeholder="Ej. 20"
            name="disponibles"
            value="<?php echo s($evento->disponibles ?? ''); ?>"
        />
    </div>

</fieldset>

