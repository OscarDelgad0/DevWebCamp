<h2 class="dashboard__heading"><?php echo $titulo ?></h2>

<div class="dashboard__contenedor-boton">
    <a href="/admin/eventos/crear" class="dashboard__boton">
        <i class="fa-solid fa-circle-plus"></i>
        Añadir eventos
    </a>
</div>

<div class="dashboard__contenedor">
    <?php if(!empty($eventos)){?>

        <table class="table">
            <thead>
                <tr class="table__thead">
                    <th scope="col" class="table__th">Evento</th>
                    <th scope="col" class="table__th">Tipo</th>
                    <th scope="col" class="table__th">Dia y hora</th>
                    <th scope="col" class="table__th">Ponente</th>
                    <th scope="col" class="table__th"></th>
                </tr>
            </thead>
            <tbody class="table__tbody">
                <?php foreach($eventos as $evento){?>
                    <tr class="table__tr">
                        <td class="table__td">
                            <?php echo $evento->nombre ; ?>
                        </td>
                        <td class="table__td">
                            <?php echo $evento->categoria->nombre ; ?>
                        </td>
                        <td class="table__td">
                            <?php echo $evento->dia->nombre . ", " . $evento->hora->hora; ?>
                        </td>

                        <td class="table__td">
                            <?php echo $evento->ponente->nombre . " " . $evento->ponente->apellido ; ?>
                        </td>
                        <td class="table__td--acciones">
                            <a class="table__action--editar" href="/admin/eventos/editar?id=<?php echo $evento->id; ?>">
                            <i class="fa-solid fa-pencil"></i>
                            Editar</a>
                            <form class="table__formulario" action="/admin/eventos/eliminar" method="POST">
                                <input type="hidden" name="id" value="<?php echo $evento->id; ?>">
                                <button class="table__action--eliminar" typpe="submit">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>

               <?php } ?>
            </tbody>
        </table>

    <?php }else {?>
        <p class="text-center">No hay eventos registrados</p>
    <?php } ?>
</div>

<?php echo $paginacion;?>