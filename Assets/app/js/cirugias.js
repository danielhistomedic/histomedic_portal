/*==================================================================
[ Variables ]*/
var controller = "Cirugias";
var controller_catalogos = "Catalogos";

var table;
var tableElement = "#tableRecords";
var tableElementJS = "tableRecords";
var configTable = "";

var divLoading = document.querySelector('.loading-panel');
var divLoadingForm = document.querySelector('.loading-form');


/*==================================================================
[ DOMContentLoaded ]*/

document.addEventListener("DOMContentLoaded", function (event) {

    /*==================================================================
       [ Form ]*/

    /*-------------------------------------------
    [ Form - Agregar evento onsubmit a todos los formularios de la pagina 
    y Obtener todos los formularios a los que queremos aplicar estilos de validación de Bootstrap personalizados.]*/
    var forms = document.getElementsByClassName('needs-validation');

    // Bucle sobre los objetos seleccionado y evitar el envío
    var validation = Array.prototype.filter.call(forms, function (form) {
        form.addEventListener('submit', function (event) {
            if (form.checkValidity() === false) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');
            } else {
                fntSet(event, this);
            }
        }, false);
    });

    /*==================================================================
    [ Input ]*/

    if (document.getElementById("paciente")) {
        var inputElement = document.getElementById('paciente');
        inputElement.oninput = function () {
            setTimeout(() => {
                ftnFiltrarPaciente(inputElement.value);
            }, 700);
        };
    }


    /*==================================================================
    [ Botons de Accion ]*/

    /*-------------------------------------------
    [ Agregar evento click a Nuevo ]*/
    if (document.getElementById("btnCreate")) {
        let btnElement = document.getElementById('btnCreate');
        btnElement.onclick = function () { fntNuevo() };
    }

    /*-------------------------------------------
       [ Agregar evento click a Editar  ]*/
    // if (document.getElementById("btnEditar")) {
    //     var btnElement = document.getElementById('btnEditar');
    //     btnElement.onclick = function() { fntEdit(this) };
    // }

    /*-------------------------------------------
     [ Agregar evento click a Regresar a Listado  ]*/
    if (document.querySelector(".btnReturnList")) {
        let btnElement = document.querySelector('.btnReturnList');
        btnElement.onclick = function () { fntReturnList() };
    }

    /*-------------------------------------------
    [ Agregar evento click a Remover paciente  ]*/
    if (document.getElementById("btnLimpiarPaciente")) {
        var btnElement = document.getElementById('btnLimpiarPaciente');
        btnElement.onclick = function () {
            removerDatosPaciente();
        };
    }

    /*-------------------------------------------
    [ Agregar evento click a Agregar paciente  ]*/
    if (document.getElementById("btnAgregarPaciente")) {
        var btnElement = document.getElementById('btnAgregarPaciente');
        btnElement.onclick = function () {
            fntAgregarPaciente();
        };
    }



    /*==================================================================
     [ DataTable ]*/

    if (document.getElementById(tableElementJS)) {

        /* Inicializamos lo filtros de columna */
        var elemento_clone = tableElement + ' thead tr';
        var elemento_appendto = tableElement + ' thead';
        $(elemento_clone).clone(true).appendTo(elemento_appendto);

        var elemento_each = tableElement + ' thead tr:eq(1) th';
        $(elemento_each).each(function (i) {

            //Nombre de la columna
            var title = $(this).text();

            //Crear el elemento imput en cada columna
            $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

            // EVento del input creado en cada columna
            $('input', this).on('keyup change', function () {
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
        $(tableElement).on('init.dt', function () {
            validaPermisoExportar(menu);
        });

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de terminar ajax ]*/
        $(tableElement).on('xhr.dt', function (e, settings, json, xhr) { });

        /*-------------------------------------------
         [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
        $(tableElement).on('draw.dt', function () {
            table.columns.adjust();
        });

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
        $(tableElement).on('click', 'tbody tr>td', function () { });
    }


    /*==================================================================
     [ Select2 ]*/

    // $(function() {
    //     initCalendar();
    // });

});

/*==================================================================
[ Window ]*/

window.addEventListener('load', function () {

    /*-------------------------------------------
    [ Funciones Fill Selects ]*/
    fillSelectQuirofanos();
    fillSelectMedicos();
    // fillSelectSexo();

}, false)

$(window).resize(function () {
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
        getFunctionHTML(controller_catalogos, 'getSelect_Quirofanos', '', function (responseHTML) {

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

function fillSelectMedicos() {

    if (document.querySelector('#comboDoctores')) {
        /*-------------------------------------------
        [ Ajax LLenar Select de catalogo de roles ]*/
        getFunctionHTML(controller_catalogos, 'getSelect_Medicos', '', function (responseHTML) {

            document.querySelector('#comboDoctores').innerHTML = responseHTML;

            //Asignar Valor Default después de Inicializar Seleclt2
            $total_registros = document.getElementById('comboDoctores').options.length;
            if ($total_registros > 1) {
                $('#comboDoctores').val('');
                $('#comboDoctores').trigger('change');
            } else {
                // document.getElementById('clear_combo_sucursal').style.display = 'none';
            }

        });
    }

}


/*==================================================================
[ Calendario ]*/

function setCalendar() {


    $programacion_data = '';

    /*-------------------------------------------
    [ Ajax LLenar Select de catalogo ]*/

    var formData = new FormData();
    postFunctionData(formData, 'Cirugias', 'getSelectProgramacion', function (responseObj) {

        let eventos = [];

        var data = responseObj.data;
        for (let index = 0; index < data.length; index++) {

            if (data[index].cEstatus == 'PROGRAMADA') {

                let fechaActual = new Date(data[index].fchCirugia);
                nuevaFecha = dateAdd(fechaActual, 'hour', data[index].duracion); // Sumar horas dinamico
                let fecha_res = Formato_Date_yyyymmddHis(nuevaFecha);
                // id: data[index].Id,

                let ReQEsp = '';
                if (data[index].cRequerimientosAdicionales != '') {
                    ReQEsp = ' Req. Esp.:' + data[index].cRequerimientosAdicionales;
                }

                let color_recepcion = '#c3624cff';
                if (data[index].IdRecepcion == null) {
                    color_recepcion = '#c3624cff';
                } else {
                    color_recepcion = '#459c36ff';
                }

                let title_it = ""
                if (rol_id_js == 2) {
                    title_it = 'Qx: ' + data[index].cdscquirofano + ';  Reservado.';
                } else {
                    title_it = 'Qx: ' + data[index].cdscquirofano + ';   Cirugía: ' + data[index].cTipoIntervencion + ';   Médico: ' + data[index].Medico_Programado + '; ' + ReQEsp
                }

                var row_in = {
                    title: title_it,
                    start: data[index].fchCirugia,
                    end: fecha_res,
                    resourceId: data[index].icvequirofano,
                    color: color_recepcion
                }
                eventos.push(row_in);

            }

        }

        postFunctionData(formData, 'Catalogos', 'getQuirofanos', function (responseObjQx) {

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
                select: function (arg) {

                    // // Hora de inicio de seleccion
                    // console.log(moment(Formato_Fecha_ddmmyyyyHis(arg.startStr), ['DDMMMMY HH:mm:ss', 'MMMMDDY HH:mm:ss']).add(24, 'hours').format('HH:mm'));

                    // // Hora Final de seleccion
                    // console.log(moment(Formato_Fecha_ddmmyyyyHis(arg.endStr), ['DDMMMMY HH:mm:ss', 'MMMMDDY HH:mm:ss']).add(24, 'hours').format('HH:mm'));

                    // // Fecha de inicio de seleccion
                    // console.log(Formato_Fecha_ddmmyyyy(arg.startStr));

                    // // Fecha de inicio de seleccion
                    // console.log(Formato_Fecha_ddmmyyyyHis(arg.startStr));

                    // // Fecha de Fin de seleccion
                    // console.log(Formato_Fecha_ddmmyyyyHis(arg.endStr));


                    // console.log(arg);
                    // console.log(arg.resource.id);
                    // console.log(arg.resource.title);

                    // console.log(arg.startStr)
                    // console.log(arg.endStr)

                    let fecha = Formato_Fecha_ddmmyyyy(arg.startStr);
                    let hora_ini = moment(Formato_Fecha_ddmmyyyyHis(arg.startStr), ['DDMMMMY HH:mm:ss', 'MMMMDDY HH:mm:ss']).add(24, 'hours').format('HH:mm');
                    let hora_fin = moment(Formato_Fecha_ddmmyyyyHis(arg.endStr), ['DDMMMMY HH:mm:ss', 'MMMMDDY HH:mm:ss']).add(24, 'hours').format('HH:mm');

                    const fechaHoraInicio = new Date(arg.startStr);
                    const fechaHoraFin = new Date(arg.endStr);

                    const diferenciaMilisegundos = fechaHoraFin.getTime() - fechaHoraInicio.getTime();
                    const diferenciaHoras = diferenciaMilisegundos / (1000 * 60 * 60);

                    // console.log("Diferencia:", diferenciaHoras, "horas");


                    // idQx, fecha, hora_inicio, hora_fin, duracion
                    setDatosSeleccionadosCalendario(arg.resource.id, fecha, hora_ini, hora_fin, diferenciaHoras);

                },
                eventClick: function (arg) { },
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

function setDatosSeleccionadosCalendario(idQx, fecha, hora_inicio, hora_fin, duracion) {

    document.getElementById("fecha_cirugia").value = fecha;
    document.getElementById("fecha_cirugia_hora_ini").value = hora_inicio;
    document.getElementById("fecha_cirugia_hora_fin").value = hora_fin;
    document.getElementById("duracion_cirugia").value = duracion;
    document.getElementById("quirofano_id").value = idQx;

    /*-------------------------------------------
    [ Asigna loa valores de selects2  ]*/
    $('#comboQuirofanos').val(idQx);
    $('#comboQuirofanos').trigger('change');

    const seccion = document.getElementById('registrar_cirugia');
    const posicionY = seccion.getBoundingClientRect().top;
    window.scrollTo(0, posicionY);

    // window.location.hash = '#registrar_cirugia';

    ftnValidaProgramacion();

}


/*==================================================================
[ Otras Funciones ]*/

function ftnValidaProgramacion() {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
     [ Ajax ]*/
    let form = document.getElementById("formRecords");
    postFunction(form, controller, 'validaProgramacionSolicitada', function (responseObj) {

        if (responseObj.respuesta != "ok") {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);

            fntNuevo();

        }

        /*-------------------------------------------
        [ Loading ]*/
        divLoading.style.display = 'none';

    });

}

function ftnSeleccionarPaciente(eL) {

    // Asignar variables
    let idRegistro = eL.getAttribute('data-id');

    // Cargar Datos de Paciente Seleccionado
    document.getElementById('paciente_id').value = idRegistro;

    /*-------------------------------------------
     [ Ajax ]*/
    var formData = new FormData();
    formData.append('record_id', idRegistro);
    postFunctionData(formData, 'Pacientes', 'getRecord', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            // Limpiar el resultado de la busqueda.
            document.getElementById('resultados-busqueda-paciente').innerHTML = '';

            // --- Carga los datos recibidos ---
            cargarDatosPaciente(responseObj);

        } else {
            removerDatosPaciente();
        }

    });


}

function ftnFiltrarPaciente(filtro) {

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('filtro', filtro);

    postFunctionDataHTML(formData, 'Pacientes', 'getHtmlPacientesAgenda', function (responseHtml) {
        document.getElementById('resultados-busqueda-paciente').innerHTML = responseHtml;

        /*-------------------------------------------
        [ Agregar evento seleccionar paciente  ]*/
        let arrSeleccionarPaciente = document.querySelectorAll(".seleccionar-paciente");
        for (let index = 0; index < arrSeleccionarPaciente.length; index++) {
            const sel = arrSeleccionarPaciente[index];
            sel.onclick = function () { ftnSeleccionarPaciente(this) };
        }

        /*-------------------------------------------
        [ Agregar evento click a Cancelar busqueda  ]*/
        if (document.querySelector('.cancelarBusqueda')) {
            var btnElement = document.querySelector('.cancelarBusqueda');
            btnElement.onclick = function () {
                document.getElementById('resultados-busqueda-paciente').innerHTML = '';
            };
        }

    });

}

function cargarDatosPaciente(responseObj) {

    /*-------------------------------------------
    [ Obtiene datos de Form  ]*/
    document.getElementById("paciente").value = responseObj.data.nombre_completo_pmn;


    document.getElementById('datos-paciente-seleccionado').innerHTML = '<div class="mb-0 w-100 alert alert-info alert-dismissible fade show d-flex flex-column justify-content-center align-items-start" role="alert"> \
                                                    <span>Nombre: <strong>' + responseObj.data.nombre_completo_pmn + '</strong></span> \
                                                    <span>Fecha Nac.: <strong>' + Formato_Fecha_ddmmyyyy(responseObj.data.fchnac) + '</strong></span> \
                                                    <span>Edad: <strong>' + responseObj.data.edad + '</strong></span> \
                                                    <span>Expediente: <strong>' + responseObj.data.num_expediente + '</strong></span> \
                                                    <button type="button" class="btn-close btnLimpiarPaciente" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button> \
                                                </div>';

    /*-------------------------------------------
    [ Agregar evento click a Remover paciente  ]*/
    var btnElement = document.querySelector('.btnLimpiarPaciente');
    btnElement.onclick = function () {
        removerDatosPaciente();
    };

}

function removerDatosPaciente() {

    /*-------------------------------------------
    [ Remover datos ]*/
    document.getElementById("paciente").value = '';
    document.getElementById('paciente_id').value = '';
    document.getElementById('datos-paciente-seleccionado').innerHTML = '';

    // == Limpair datos de nuevo paciente. == == == == == == ==
    document.getElementById("nombre").value = '';
    document.getElementById("paterno").value = '';
    document.getElementById("materno").value = '';
    document.getElementById("fecha_nacimiento").value = '';
    $("#comboSexo").val(null).trigger('change');
    // == == == == == == == == == == == == == == == == == == ==

    document.getElementById("paciente").focus();


}

function fntAgregarPaciente() {

    /*-------------------------------------------
    [ Remoiver en casp de contar con paciente seleccionado. ]*/
    removerDatosPaciente();

    /*-------------------------------------------
    [ Agregar/Quitar validación de campos requeridos, 
      y desplegar u ocultar el form de datos de paciente 
      para llenar en caso de no existir en el sistema. ]*/

    var paciente = document.querySelector("#paciente");
    var element_plus = document.querySelector(".icon-collapse-plus");
    element_plus.classList.toggle("d-none");
    var element_minus = document.querySelector(".icon-collapse-minus");
    element_minus.classList.toggle("d-none");
    var arrFormPaciente = document.querySelectorAll('.form-data-paciente');
    for (let index = 0; index < arrFormPaciente.length; index++) {
        const elementoFormPaciente = arrFormPaciente[index];
        var agregandoPaciente = element_plus.classList.contains('d-none');
        if (agregandoPaciente == true) {
            elementoFormPaciente.setAttribute('required', '');
            paciente.removeAttribute('required');
            paciente.classList.add('disabled');
            document.getElementById('nombre').focus();
        } else {
            elementoFormPaciente.removeAttribute('required');
            paciente.setAttribute('required', '');
            paciente.classList.remove('disabled');
            document.getElementById('paciente').focus();
        }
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


function fntSet(event) {

    /*-------------------------------------------
   [ Evita la recarga de la pagina. ]*/
    event.preventDefault();


    mensajeAlertaModal({
        icon: 'warning',
        title: iconMensajeWarning + ' ¡Advertencia!',
        text: "¿Está seguro de realizar una nueva programación?",
        textButton: 'Sí',
        textCancelButton: 'No, Cancelar'
    }).then(function (result) {
        if (result.si == true) { setRecord(event); };
    });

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
    postFunction(form, controller, 'setRecord', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            fntNuevo();

            /** -- Mensaje de Alerta -- */
            alerta_success(responseObj, divLoading);

            setTimeout(() => {

                /** -- Recargar tabla -- */
                table.ajax.reload(null, false);

                /** -- Regresar a Listado -- */
                // fntReturnList();

                // Establece el foco en el campo inicial de registro.
                // document.getElementById("name").focus();
                setCalendar();

            }, 12000);

        } else {

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);
        }

    });

}


/*==================================================================
[ Botones Datatable ]*/


function fntEdit(btnElement) {

    // /*-------------------------------------------
    // [ Activar/Desactivar ]*/
    // document.getElementById("btnCreate").classList.remove("active");
    // document.querySelector(".btnReturnList").classList.remove("active");

    // /*-------------------------------------------
    //  [ Obtiene id de registro ]*/
    // var idRegistro;
    // if (btnElement.getAttribute("data-id")) {
    //     idRegistro = btnElement.getAttribute("data-id");
    // } else {

    //     idRegistro = document.getElementById("record_id").value;
    // }


    // /*-------------------------------------------
    // [ Loading ]*/
    // divLoading.style.display = 'flex';

    // /*-------------------------------------------
    // [ Asignar variables ]*/
    // let list = document.getElementById('panel_lista_registros');
    // let editar = document.getElementById('panel_crear_editar');
    // let view = document.getElementById('panel_vista_datos');

    // /*-------------------------------------------
    //  [ Ajax ]*/
    // var formData = new FormData();
    // formData.append('record_id', idRegistro);
    // postFunctionData(formData, controller, 'getRecord', function(responseObj) {
    //     if (responseObj.respuesta == "ok") {

    //         // --- Carga los datos recibidos ---
    //         cargarDatosEdit(responseObj);

    //         //-----------------------------------
    //         //[ Animación de Paneles ]
    //         view.style.display = "none";
    //         list.style.display = "none";
    //         editar.style.display = "block";

    //         //Elemento que dispara la animación
    //         let eLOrigen = $(btnElement);

    //         //Elemento que recibe la animación
    //         let eLDestino = editar;

    //         // Ejecuta Funcion de animacion mostrar el Panel de Edición de Datos
    //         animationButton(eLOrigen, eLDestino);


    //     } else {

    //         /** -- Mensaje de Alerta -- */
    //         alerta_error(responseObj, "");
    //     }

    //     /*-------------------------------------------
    //     [ Loading ]*/
    //     divLoading.style.display = 'none';

    // });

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
    postFunctionData(formData, controller, 'getRecord', function (responseObj) {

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
    postFunctionData(formData, controller, 'setEstatusRecord', function (responseObj) {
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
    postFunctionData(formData, controller, 'setEstatusRecord', function (responseObj) {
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
    // if (responseObj.data.activo == 0) {
    //     document.getElementById("btnEditar").classList.add("d-none");
    // } else {
    //     document.getElementById("btnEditar").classList.remove("d-none");
    // }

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