<h2 class="dashboard__heading"><?php echo $titulo ?></h2>

<div class="dashboard__contenedor-boton">
    <a href="/admin/ponentes/crear" class="dashboard__boton">
        <i class="fa-solid fa-circle-plus"></i>
        añadir ponentes
    </a>
</div>
<div class="dashboard__contenedor">
    <?php if(!empty($ponentes)){?>

        <table class="table">
            <thead>
                <tr class="table__thead">
                    <th scope="col" class="table__th">Nombre</th>
                    <th scope="col" class="table__th">Ubicacion</th>
                    <th scope="col" class="table__th">Acciones</th>
                </tr>
            </thead>
            <tbody class="table__tbody">
                <?php foreach($ponentes as $ponente){?>
                    <tr class="table__tr">
                        <td class="table__td">
                            <?php echo $ponente->nombre . " " . $ponente->apellido; ?>
                        </td>
                        <td class="table__td">
                            <?php echo $ponente->pais . " " . $ponente->ciudad; ?>
                        </td>
                        <td class="table__td--acciones">
                            <a class="table__action--editar" href="/admin/ponentes/editar?id=<?php echo $ponente->id; ?>">
                            <i class="fa-solid fa-user-pen"></i>
                            Editar</a>
                            <form class="table__formulario" action="/admin/ponentes/eliminar" method="POST">
                                <input type="hidden" name="id" value="<?php echo $ponente->id; ?>">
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
        <p class="text-center">No hay ponentes registrados</p>
    <?php } ?>
</div>

<?php echo $paginacion;?>