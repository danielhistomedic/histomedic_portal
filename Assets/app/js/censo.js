/*==================================================================
[ Variables ]*/
var controller = "Censo";
var controller_catalogos = "Catalogos";

var table;
var tableElement = "#tableRecords";
var tableElementJS = "tableRecords";
var configTable = "";

var divLoading = document.querySelector('.loading-panel');
var divLoadingForm = document.querySelector('.loading-form');


/*==================================================================
[ DOMContentLoaded ]*/

document.addEventListener("DOMContentLoaded", function(event) {

    /*==================================================================
       [ Form ]*/

    /*-------------------------------------------
    [ Form - Agregar evento onsubmit a todos los formularios de la pagina 
    y Obtener todos los formularios a los que queremos aplicar estilos de validación de Bootstrap personalizados.]*/
    var forms = document.getElementsByClassName('needs-validation');

    // Bucle sobre los objetos seleccionado y evitar el envío
    var validation = Array.prototype.filter.call(forms, function(form) {
        form.addEventListener('submit', function(event) {
            if (form.checkValidity() === false) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');
            } else {
                setRecord(event, this);
            }
        }, false);
    });


    /*==================================================================
    [ Botons de Accion ]*/

    /*-------------------------------------------
    [ Agregar evento click a Nuevo ]*/
    if (document.getElementById("btnCreate")) {
        let btnElement = document.getElementById('btnCreate');
        btnElement.onclick = function() { fntNuevo() };
    }

    /*-------------------------------------------
       [ Agregar evento click a Editar  ]*/
    if (document.getElementById("btnEditar")) {
        var btnElement = document.getElementById('btnEditar');
        btnElement.onclick = function() { fntEdit(this) };
    }

    /*-------------------------------------------
     [ Agregar evento click a Regresar a Listado  ]*/
    if (document.querySelector(".btnReturnList")) {
        let btnElement = document.querySelector('.btnReturnList');
        btnElement.onclick = function() { fntReturnList() };
    }

    /*==================================================================
     [ DataTable ]*/

    if (document.getElementById(tableElementJS)) {

        /* Inicializamos lo filtros de columna */
        var elemento_clone = tableElement + ' thead tr';
        var elemento_appendto = tableElement + ' thead';
        $(elemento_clone).clone(true).appendTo(elemento_appendto);

        var elemento_each = tableElement + ' thead tr:eq(1) th';
        $(elemento_each).each(function(i) {

            //Nombre de la columna
            var title = $(this).text();

            //Crear el elemento imput en cada columna
            $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

            // EVento del input creado en cada columna
            $('input', this).on('keyup change', function() {
                if (table.column(i).search() != this.value) {
                    table
                        .column(i)
                        .search(this.value)
                        .draw();
                }
            });
        });

        /*-------------------------------------------
        [ DataTable Inicializa ]*/
        setConfigTable(controller, 'getListaRecords');
        table = $(tableElement).DataTable(configTable);

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de inicializar la tabla ]*/
        $(tableElement).on('init.dt', function() {
            validaPermisoExportar(menu);
        });

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de terminar ajax ]*/
        $(tableElement).on('xhr.dt', function(e, settings, json, xhr) {});

        /*-------------------------------------------
         [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
        $(tableElement).on('draw.dt', function() {
            table.columns.adjust();
        });

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
        $(tableElement).on('click', 'tbody tr>td', function() {});
    }


    /*==================================================================
     [ Select2 ]*/

    // $(function() {
    //     initCalendar();
    // });

});

/*==================================================================
[ Window ]*/

window.addEventListener('load', function() {

    /*-------------------------------------------
    [ Funciones Fill Selects ]*/
    // fillSelectQuirofanos();
    // fillSelectSexo();

}, false)

$(window).resize(function() {
    if ($.fn.DataTable.isDataTable(table)) {
        table.columns.adjust();
    }
});


/*==================================================================
[ Funciones Fill Selects e Inicializa Select2]*/

function fillSelectQuirofanos() {

    if (document.querySelector('#comboQuirofanos')) {
        /*-------------------------------------------
        [ Ajax LLenar Select de catalogo de roles ]*/
        getFunctionHTML(controller_catalogos, 'getSelect_Quirofanos', '', function(responseHTML) {

            document.querySelector('#comboQuirofanos').innerHTML = responseHTML;

            //Asignar Valor Default después de Inicializar Seleclt2
            $total_registros = document.getElementById('comboQuirofanos').options.length;
            if ($total_registros > 1) {
                $('#comboQuirofanos').val('');
                $('#comboQuirofanos').trigger('change');
            } else {
                // document.getElementById('clear_combo_sucursal').style.display = 'none';
            }

        });
    }

}

/*==================================================================
[ Barra de Botones y Botones de Accion ]*/


function fntNuevo() {

    /*-------------------------------------------
    [ Activar/Desactivar ]*/
    document.getElementById("btnCreate").classList.add("active");
    document.querySelector(".btnReturnList").classList.remove("active");


    /*-------------------------------------------
    [ Limpiar Form ]*/
    let m_sucursal_id = $('#comboSucursal').val();

    let formElement = document.getElementById('formRecords');
    document.getElementById("record_id").value = '';
    resetForm(formElement, '#formRecords');

    $('#comboSucursal').val(m_sucursal_id);
    $('#comboSucursal').trigger('change');

    /*-------------------------------------------
    [ Asignar variables ]*/
    let list = document.getElementById('panel_lista_registros');
    let editar = document.getElementById('panel_crear_editar');
    let view = document.getElementById('panel_vista_datos');
    view.style.display = "none";
    list.style.display = "none";
    editar.style.display = "block";

    //-----------------------------------
    //[ Animación de Paneles ]

    //Elemento que dispara la animación
    let eLOrigen = document.getElementById("btnCreate");

    //Elemento que recibe la animación
    let eLDestino = editar;

    // Ejecuta Funcion de animacion mostrar el Panel de Edición de Datos
    animationButton(eLOrigen, eLDestino);

    // Establece el foco en el campo inicial de registro.
    // document.getElementById("name").focus();
    setCalendar();

}

function setCalendar() {


    $programacion_data = '';

    /*-------------------------------------------
    [ Ajax LLenar Select de catalogo ]*/

    var formData = new FormData();
    postFunctionData(formData, 'Cirugias', 'getSelectProgramacion', function(responseObj) {

        let eventos = [];

        var data = responseObj.data;
        for (let index = 0; index < data.length; index++) {

            if (data[index].cEstatus == 'PROGRAMADA') {

                let fechaActual = new Date(data[index].fchCirugia);
                nuevaFecha = dateAdd(fechaActual, 'hour', data[index].duracion); // Sumar horas dinamico
                let fecha_res = Formato_Date_yyyymmddHis(nuevaFecha);
                // id: data[index].Id,
                var row_in = {
                    title: 'Qx: ' + data[index].cdscquirofano + ';   Cirugía: ' + data[index].cTipoIntervencion + ';   Médico: ' + data[index].Medico_Programado,
                    start: data[index].fchCirugia,
                    end: fecha_res,
                    resourceId: data[index].icvequirofano,
                    color: '#ff9f89'
                }
                eventos.push(row_in);

            }

        }

        postFunctionData(formData, 'Catalogos', 'getQuirofanos', function(responseObjQx) {

            // { id: 'qx2', title: 'QUIROFANO 02' }
            let quirofanos = [];
            var dataqx = responseObjQx.data;
            for (let index = 0; index < dataqx.length; index++) {

                var row_in_qx = {
                    id: dataqx[index].icvequirofano,
                    title: dataqx[index].cdscquirofano
                }
                quirofanos.push(row_in_qx);

            }
            console.log(quirofanos);

            // hour: 'numeric',
            // minute: '2-digit',

            const fechaActual = new Date();

            var calendarEl = document.getElementById('calendar');
            // timeGridWeek
            var calendar = new FullCalendar.Calendar(calendarEl, {
                schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'listWeek,dayGridMonth,resourceTimeGridDay,resourceTimeGridFourDay'
                },
                initialView: mobileCheck() ? "listWeek" : "listWeek",
                views: {
                    resourceTimeGridFourDay: {
                        type: 'resourceTimeGrid',
                        duration: { days: mobileCheck() ? 2 : 3 },
                        buttonText: mobileCheck() ? "2 dias" : "3 dias"
                    }
                    // ,
                    // dayGridMonth: { // Configuración específica para la vista dayGridMonth
                    //     allDay: false
                    // }
                },
                expandRows: true,
                slotDuration: '00:30', // 2 hours
                locale: 'es',
                timeZone: 'America/Mexico_City',
                eventOverlap: false,
                initialDate: fechaActual,
                navLinks: true, // can click day/week names to navigate views
                selectable: true,
                selectMirror: true,
                resources: quirofanos,
                select: function(arg) {

                    // Hora de inicio de seleccion
                    console.log(moment(Formato_Fecha_ddmmyyyyHis(arg.startStr), ['DDMMMMY HH:mm:ss', 'MMMMDDY HH:mm:ss']).add(24, 'hours').format('HH:mm'));

                    // Hora Final de seleccion
                    console.log(moment(Formato_Fecha_ddmmyyyyHis(arg.endStr), ['DDMMMMY HH:mm:ss', 'MMMMDDY HH:mm:ss']).add(24, 'hours').format('HH:mm'));


                    // Fecha de inicio de seleccion
                    console.log(Formato_Fecha_ddmmyyyyHis(arg.startStr));

                    // Fecha de Fin de seleccion
                    console.log(Formato_Fecha_ddmmyyyyHis(arg.endStr));


                    console.log(arg);
                    console.log(arg.resource.id);
                    console.log(arg.resource.title);

                    // console.log('Fecha seleccionada:', Formato_Fecha_ddmmyyyyHis(arg.startStr), 'hasta', Formato_Fecha_ddmmyyyyHis(arg.endStr));

                    // var title = prompt('Event Title:');
                    // if (title) {
                    //     calendar.addEvent({
                    //         title: title,
                    //         start: arg.start,
                    //         end: arg.end,
                    //         allDay: arg.allDay
                    //     })
                    // }
                    // calendar.unselect()

                },
                eventClick: function(arg) {

                    // console.log(arg);
                    // console.log(arg.event.title);
                    // console.log(arg.event.id);

                    // if (confirm('Are you sure you want to delete this event?')) {
                    //     arg.event.remove()
                    // }
                },
                editable: false,
                dayMaxEvents: true, // allow "more" link when too many events
                handleWindowResize: true, // Ajuste automático al cambiar el tamaño de la ventana
                // contentHeight: 'auto', // Altura automática
                events: eventos
            });

            calendar.setOption('height', 500);

            // if (mobileCheck) {
            //     calendar.setOption('height', 600);
            // }

            calendar.render();


        });

    });






}

function fntReturnList() {

    /*-------------------------------------------
    [ Activar/Desactivar ]*/
    document.getElementById("btnCreate").classList.remove("active");
    document.querySelector(".btnReturnList").classList.add("active");

    /*-------------------------------------------
    [ Asignar Variables ]*/
    let list = document.getElementById('panel_lista_registros');
    let editar = document.getElementById('panel_crear_editar');
    let view = document.getElementById('panel_vista_datos');
    list.style.display = "block";
    editar.style.display = "none";
    view.style.display = "none";

    //-----------------------------------
    //[ Animación de Paneles ]

    //Elemento que dispara la animación
    let eLOrigen = document.querySelector(".btnReturnList");

    //Elemento que recibe la animación
    let eLDestino = list;

    // Ejecuta Funcion de animacion mostrar el Panel de Edición de Datos
    animationButton(eLOrigen, eLDestino);

}

function setRecord(event) {

    /*-------------------------------------------
    [ Evita la recarga de la pagina. ]*/
    event.preventDefault();

    /*-------------------------------------------
      [ Loading ]*/
    divLoading.style.display = 'flex';


    /*-------------------------------------------
     [ Ajax ]*/
    let form = document.getElementById("formRecords");
    postFunction(form, controller, 'setRecord', function(responseObj) {

        if (responseObj.respuesta == "ok") {

            /** -- Recargar tabla -- */
            table.ajax.reload(null, false);

            /** -- Regresar a Listado -- */
            fntReturnList();

            /** -- Mensaje de Alerta -- */
            alerta_success(responseObj, divLoading);

        } else {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);
        }

    });

}


/*==================================================================
[ Botones Datatable ]*/


function fntEdit(btnElement) {

    /*-------------------------------------------
    [ Activar/Desactivar ]*/
    document.getElementById("btnCreate").classList.remove("active");
    document.querySelector(".btnReturnList").classList.remove("active");

    /*-------------------------------------------
     [ Obtiene id de registro ]*/
    var idRegistro;
    if (btnElement.getAttribute("data-id")) {
        idRegistro = btnElement.getAttribute("data-id");
    } else {

        idRegistro = document.getElementById("record_id").value;
    }


    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Asignar variables ]*/
    let list = document.getElementById('panel_lista_registros');
    let editar = document.getElementById('panel_crear_editar');
    let view = document.getElementById('panel_vista_datos');

    /*-------------------------------------------
     [ Ajax ]*/
    var formData = new FormData();
    formData.append('record_id', idRegistro);
    postFunctionData(formData, controller, 'getRecord', function(responseObj) {
        if (responseObj.respuesta == "ok") {

            // --- Carga los datos recibidos ---
            cargarDatosEdit(responseObj);

            //-----------------------------------
            //[ Animación de Paneles ]
            view.style.display = "none";
            list.style.display = "none";
            editar.style.display = "block";

            //Elemento que dispara la animación
            let eLOrigen = $(btnElement);

            //Elemento que recibe la animación
            let eLDestino = editar;

            // Ejecuta Funcion de animacion mostrar el Panel de Edición de Datos
            animationButton(eLOrigen, eLDestino);


        } else {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, "");
        }

        /*-------------------------------------------
        [ Loading ]*/
        divLoading.style.display = 'none';

    });

}

function fntView(btnElement) {

    /*-------------------------------------------
    [ Activar/Desactivar ]*/
    document.getElementById("btnCreate").classList.remove("active");
    document.querySelector(".btnReturnList").classList.remove("active");

    /*-------------------------------------------
     [ Obtiene id de registro ]*/
    let idRegistro = btnElement.getAttribute("data-id");

    /*-------------------------------------------
     [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Asignar variables ]*/
    let list = document.getElementById('panel_lista_registros');
    let editar = document.getElementById('panel_crear_editar');
    let view = document.getElementById('panel_vista_datos');

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('record_id', idRegistro);
    console.log(idRegistro);
    postFunctionData(formData, controller, 'getRecord', function(responseObj) {

        if (responseObj.respuesta == "ok") {

            // --- Cargar datos recibidos ---
            cargarDatos(responseObj);

            //-----------------------------------
            //[ Animación de Paneles ]
            list.style.display = "none";
            editar.style.display = "none";
            view.style.display = "block";

            //Elemento que dispara la animación
            let eLOrigen = $('.panel_vista_datos');

            //Elemento que recibe la animación
            let eLDestino = view;

            // Ejecuta Funcion de animacion mostrar el Panel de Edición de Datos
            animationButton(eLOrigen, eLDestino);

        } else {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, "");
        }

        /*-------------------------------------------
        [ Loading ]*/
        divLoading.style.display = 'none';

    });

}

function fntActive(btnElement) {

    /*-------------------------------------------
     [ Obtiene id de registro ]*/
    let idRegistro = btnElement.getAttribute("data-id");

    /*-------------------------------------------
      [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('record_id', idRegistro);
    formData.append('estatus', 1);
    postFunctionData(formData, controller, 'setEstatusRecord', function(responseObj) {
        if (responseObj.respuesta == "ok") {

            // --- Recarga datos de tabla ---
            table.ajax.reload(null, false);

            /** -- Mensaje de Alerta -- */
            alerta_success(responseObj, divLoading);
        } else {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);
        }

    });

}

function fntDeleteRecord(btnElement) {

    /*-------------------------------------------
    [ Obtiene id de registro ]*/
    let idRegistro = btnElement.getAttribute("data-id");

    /*-------------------------------------------
      [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('record_id', idRegistro);
    formData.append('estatus', 0);
    postFunctionData(formData, controller, 'setEstatusRecord', function(responseObj) {
        if (responseObj.respuesta == "ok") {

            // --- Recarga datos de tabla ---
            table.ajax.reload(null, false);

            /** -- Mensaje de Alerta -- */
            alerta_success(responseObj, divLoading);
        } else {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);
        }

        /*-------------------------------------------
      [ Loading ]*/
        divLoading.style.display = 'none';

    });

}

/*==================================================================
[ Carga de Datos ]*/

function cargarDatosEdit(responseObj) {

    /*-------------------------------------------
    [ Mostrar Loading en div. ]*/
    divLoading.style.display = "flex";

    /*-------------------------------------------
    [ Obtiene datos de Form  ]*/
    document.getElementById("record_id").value = responseObj.data.id;
    document.getElementById("name").value = responseObj.data.name;
    document.getElementById("descripcion").value = responseObj.data.descripcion;

    /*-------------------------------------------
    [ Asigna loa valores de selects2  ]*/
    // $('#comboSucursal').val(responseObj.data.sucursal_id);
    // $('#comboSucursal').trigger('change');

    divLoading.style.display = 'none';

}

function cargarDatos(responseObj) {

    /*-------------------------------------------
    [ Valida boton de edición de datos  ]*/
    if (responseObj.data.activo == 0) {
        document.getElementById("btnEditar").classList.add("d-none");
    } else {
        document.getElementById("btnEditar").classList.remove("d-none");
    }

    /*-------------------------------------------
    [ Asigna valor del registro a editar  ]*/
    document.getElementById("record_id").value = responseObj.data.id;

    /*-------------------------------------------
    [ Llena los datos del form view  ]*/
    document.getElementById("cEstatus_read").innerHTML = responseObj.data.cEstatus;
    document.getElementById("Id_read").innerHTML = responseObj.data.Id;
    document.getElementById("cdscquirofano_read").innerHTML = responseObj.data.cdscquirofano;
    document.getElementById("fchCita_read").innerHTML = responseObj.data.fchCita;
    document.getElementById("duracion_read").innerHTML = responseObj.data.duracion;
    document.getElementById("cTipoIntervencion_read").innerHTML = responseObj.data.cTipoIntervencion;
    document.getElementById("Medico_Programado_read").innerHTML = responseObj.data.Medico_Programado;
    document.getElementById("Paciente_read").innerHTML = responseObj.data.Paciente;
    document.getElementById("cRequerimientosAdicionales_read").innerHTML = responseObj.data.cRequerimientosAdicionales;


    // if ($estatus == 'CANCELADA') {
    //                     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-danger"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
    //                     $color = "red";
    //                 } else if ($estatus == 'PROGRAMADA') {
    //                     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-warning"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
    //                     $color = "";
    //                 } else if ($estatus == 'REPROGRAMADA') {
    //                     $arrData[$i]['cEstatus'] = '<button style="background-color: #a74fdf!important;" type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
    //                     $color = "#a74fdf";
    //                 } else if ($estatus == 'REALIZADA') {
    //                     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
    //                     $color = "";
    //                 } else {
    //                     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-default"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
    //                     $color = "";
    //                 }


    let estatus = '';

    if (responseObj.data.cEstatus == 'CANCELADA') {
        estatus = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-danger"><i class="fa-sharp fa-regular fa-circle-check"></i> ' + responseObj.data.cEstatus + '</button>';
    } else if (responseObj.data.cEstatus == 'PROGRAMADA') {
        estatus = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-warning"><i class="fa-sharp fa-regular fa-circle-check"></i> ' + responseObj.data.cEstatus + '</button>';
    } else if (responseObj.data.cEstatus == 'REPROGRAMADA') {
        estatus = '<button style="background-color: #a74fdf!important;" type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' + responseObj.data.cEstatus + '</button>';
    } else if (responseObj.data.cEstatus == 'REALIZADA') {
        estatus = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' + responseObj.data.cEstatus + '</button>';
    } else {
        estatus = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-default"><i class="fa-sharp fa-regular fa-circle-check"></i> ' + responseObj.data.cEstatus + '</button>';
    }

    document.getElementById("cEstatus_read").innerHTML = estatus;

    document.getElementById("fechaRegistro_read").innerHTML = responseObj.data.fchregistro;
    document.getElementById("usuarioRegistro_read").innerHTML = responseObj.data.Medico_Registro_Orden;

}


/*==================================================================
[ DataTable ]*/

function setConfigTable(controlador, metodo) {

    configTable = {
        orderCellsTop: true,
        fixedHeader: true,
        scrollX: "100%",
        "destroy": true,
        "select": true,
        "order": [],
        "iDisplayLength": 5,
        "lengthMenu": [
            [5, 10, 25, 50, 100, -1],
            [5, 10, 25, 50, 100, "Todos"]
        ],
        'ajax': {
            "url": " " + base_url + "/" + controlador + "/" + metodo + "",
            'dataSrc': ''
        },
        dom: 'Blfrtip',
        buttons: [{
                extend: 'excelHtml5',
                autoFilter: true,
                sheetName: controller,
                extend: 'excel',
                messageTop: "",
                title: 'Lista de Registros',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'colvis',
                postfixButtons: ['colvisRestore']
            }
        ],
        columnDefs: [
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [0] },
            { className: "text-center text-wrap min-wd-120 max-wd-120", targets: [1] },
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [2, 5] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [3] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [4] },
            { className: "text-start text-wrap min-wd-350 max-wd-350", targets: [6] },
            { className: "text-start text-wrap min-wd-350 max-wd-350", targets: [7, 8] },
            { className: "text-start text-wrap min-wd-350 max-wd-350", targets: [9] }
        ],
        "columns": [
            { "data": "options" },
            { "data": "cEstatus" },
            { "data": "Id" },
            { "data": "cdscquirofano" },
            { "data": "fchCita" },
            { "data": "duracion" },
            { "data": "cTipoIntervencion" },
            { "data": "Medico_Programado" },
            { "data": "Paciente" },
            { "data": "cRequerimientosAdicionales" }

        ],
        'language': idioma_espanol

    };

}

/*==================================================================
[ Otras funciones ]*/

/* Create function to initialize the correct view */
function mobileCheck() {
    if (window.innerWidth >= 768) {
        return false;
    } else {
        return true;
    }
};