!@include('sidebar')
<!--JS-->
<script>
    document.title = "Ciudades"
</script>
<!--Fin JS-->
<div class="d-column center h-80 w-100" style="padding: 0 30px; ">
    <div class="d-row mb-20 w-100 mt-30">
        <h2>Ciudades</h2>
        <button class="btn bg-black btn-tabla" id="btn-new-client">
            <i class="material-icons">add</i>
            <span>Nueva ciudad</span>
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
                @foreach ($cities as $city)
                <tr>
                    <td>{{ $city['city_id'] }}</td>
                    <td>{{ $city['city'] }}</td>
                    <td>{{ $city->country->country }}</td>
                    <td>
                        <i id="{{ $city['city_id'] }}" class="material-icons-Outlined underlined-purple">edit</i>
                        <i id="{{ $city['city_id'] }}" class="material-icons-outlined underlined-red">delete</i>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
<div class="splash-container hide">
    <div class="splash-form-container">
        <div class="splash-header">
            <h2>Nueva ciudad</h2>
            <i class="material-icons" id="splash-close">close</i>
        </div>
        <form class="splash-form" id="form" method="POST" action="{{route('city.store')}}">
            @csrf
            <div class="d-column w-100 gap-10">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="city" placeholder="Inserta el nombre de la ciudad">
            </div>
             <div class="d-column w-50 gap-10">
                    <label for="pais">País:</label>
                    <select name="country_id" id="pais" class="splash-form-select w-100">
                        @foreach ($countries as $country)
                        <option value="{{ $country['country_id'] }}">{{ $country['country'] }}</option>
                        @endforeach
                    </select>
                </div>
        </form>
        <div class="splash-footer">
            <button type="button" class="btn bg-black" id="btn-cancelar">Cancelar</button>
            <button type="button" id="btn-submit" class="btn bg-black ml-10">Añadir ciudad</button>
        </div>
    </div>
</div>


<script>
    $(".underlined-purple, .underlined-red").on("click", function() {
        const cityId = $(this).attr("id");
        if ($(this).hasClass("underlined-purple")) {

        } else {
            $.ajax({
                url: '/city/eliminar',
                type: 'POST',
                data: {
                    id: cityId,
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
    $("#btn-submit").on("click", () => $("#form").submit())
    $("#btn-new-client, #splash-close, #btn-cancelar").on("click", () => $(".splash-container").toggleClass("hide"))
</script>
</body>

</html>