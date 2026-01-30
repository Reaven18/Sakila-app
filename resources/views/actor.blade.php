!@include('sidebar')
<!--JS-->
<script>
    document.title = "Actores"
</script>
<!--Fin JS-->
<div class="d-column center h-80 w-100" style="padding: 0 30px; ">
    <div class="d-row mb-20 w-100 mt-30">
        <h2>Actores</h2>
        <button class="btn bg-black btn-tabla" id="btn-new-client">
            <i class="material-icons">add</i>
            <span>Nuevo actor</span>
        </button>
    </div>
    <div class="table-container">
        <div class="d-row mb-20 gap-10">
            <input type="text" class="search-input" placeholder="Buscar...">
            <button class="btn bg-purple ml-20" style="width: 130px;">Buscar</button>
            <select class="select-table-container" id="miSelect" onchange="guardarValor(this)">
                <option selected hidden>&#8645 Filtrar</option>
                <option value="Reciente">Reciente</option>
                <option value="Antiguo">Antiguo</option>
                <option value="Mayor">Mayor</option>
                <option value="Menor">Menor</option>
            </select>

            <!-- Aquí se guardará el valor real -->
            <input type="hidden" name="valorSeleccionado" id="valorSeleccionado">
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th class="th-start">
                        <p class="ml-20">ID</p>
                    </th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($actors as $actor)
                <tr>
                    <td>{{ $actor['actor_id'] }}</td>
                    <td>{{ $actor['first_name'] }}</td>
                    <td>{{ $actor['last_name'] }}</td>
                    <td>
                        <i id="{{ $actor['actor_id'] }}" class="material-icons-Outlined underlined-purple">edit</i>
                        <i id="{{ $actor['actor_id'] }}" class="material-icons-outlined underlined-red">delete</i>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
<div class="splash-container hide" id="splash-container-new">
    <div class="splash-form-container">
        <div class="splash-header">
            <h2>Nuevo actor</h2>
            <i class="material-icons splash-close" id="splash-close-new">close</i>
        </div>
        <form class="splash-form" id="form" method="POST" action="{{route('actors.store')}}">
            @csrf
            <div class="d-column w-100 gap-10">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="first_name" placeholder="Inserta el nombre del actor">
            </div>
            <div class="d-column w-100 gap-10">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="last_name" placeholder="Inserta el apellido del actor">
            </div>
        </form>
        <div class="splash-footer">
            <button type="button" class="btn bg-black" id="btn-cancelar-new">Cancelar</button>
            <button type="button" id="btn-submit" class="btn bg-black ml-10">Añadir actor</button>
        </div>
    </div>
</div>
<div class="splash-container hide" id="splash-container-update">
    <div class="splash-form-container">
        <div class="splash-header">
            <h2>Actualizar datos del actor</h2>
            <i class="material-icons splash-close"  id="splash-close-update">close</i>
        </div>
        <form class="splash-form" id="form-update" method="POST" action="{{route('actors.update')}}">
            @csrf
            <input type="number" id="actor_id_update" name="actor_id" hidden>
            <div class="d-column w-100 gap-10">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre_update" name="first_name" placeholder="Inserta el nombre del actor">
            </div>
            <div class="d-column w-100 gap-10">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido_update" name="last_name" placeholder="Inserta el apellido del actor">
            </div>
        </form>
        <div class="splash-footer">
            <button type="button" class="btn bg-black" id="btn-cancelar-update">Cancelar</button>
            <button type="button" id="btn-submit-update" class="btn bg-black ml-10">Actualizar actor</button>
        </div>
    </div>
</div>

<script>
    $(".underlined-purple, .underlined-red").on("click", function() {
        const actorId = $(this).attr("id");
        if ($(this).hasClass("underlined-purple"))
            {
                var values = [];

                    $(this).parent().prevAll().each(function() {
                        values.push($(this).text());
                    });


                $("#splash-container-update").toggleClass("hide");
                $("#actor_id_update").val(values[2]);
                $("#nombre_update").val(values[1]);
                $("#apellido_update").val(values[0]);


        } else {
            $.ajax({
                url: '/actors/eliminar',
                type: 'POST',
                data: {
                    id: actorId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.ok) {
                        location.reload();
                    }
                }
            });

        }
    });
    $("#btn-submit-update").on("click", () => $("#form-update").submit())
    $("#btn-submit").on("click", () => $("#form").submit())
    $(" #splash-close-new, #btn-cancelar-new").on("click", () => $("#splash-container-new").toggleClass("hide"))
    $(" #splash-close-update, #btn-cancelar-update").on("click", () => $("#splash-container-update").toggleClass("hide"))
    $("#btn-new-client").on("click", () => {
        $("#splash-container-new").toggleClass("hide")
    });
</script>
</body>

</html>