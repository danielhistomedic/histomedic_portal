/*==================================================================
[ Variables ]*/
var controller = "Expediente";
var controller_catalogos = "Catalogos";

var table;
var tableElement = "#tableRecords";
var tableElementJS = "tableRecords";
var configTable = "";

var divLoading = document.querySelector('.loading-panel');
var divLoadingForm = document.querySelector('.loading-form');

// let dataFilter;

/*==================================================================
[ DOMContentLoaded ]*/

document.addEventListener("DOMContentLoaded", function (event) {

    /*==================================================================
       [ Form ]*/

    var form_balance = document.getElementById('formFiltroBalance');

    form_balance.addEventListener('submit', function (event) {
        if (form_balance.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
            form.classList.add('was-validated');
        } else {
            event.preventDefault();
            getDataBalanceGeneralFiltro();
            getDataBalanceGeneralResumenFiltro();
            getDataBalanceGeneralTotalesFiltro();
        }
    }, false);

    if (document.getElementById("btnRemoverFiltro")) {
        let btnElement = document.getElementById('btnRemoverFiltro');
        btnElement.onclick = function () {
            let ccvepaciente = document.getElementById('ccvepaciente').value;
            let recepcion_id = document.getElementById('recepcion_id').value;
            if (ccvepaciente !== '') {
                event.preventDefault();
                getDataBalanceGeneral(ccvepaciente, recepcion_id);
                getDataBalanceGeneralResumen(ccvepaciente, recepcion_id);
                getDataBalanceGeneralTotales(ccvepaciente, recepcion_id);
            }
        };
    }

    // /*-------------------------------------------
    // [ Form - Agregar evento onsubmit a todos los formularios de la pagina 
    // y Obtener todos los formularios a los que queremos aplicar estilos de validación de Bootstrap personalizados.]*/
    // var form_balance = document.getElementsByClassName('formFiltroBalance');

    // // Bucle sobre los objetos seleccionado y evitar el envío
    // var validation = Array.prototype.filter.call(form_balance, function(form) {
    //     form.addEventListener('submit', function(event) {
    //         if (form.checkValidity() === false) {
    //             event.preventDefault();
    //             event.stopPropagation();
    //             form.classList.add('was-validated');
    //         } else {
    //             event.preventDefault();
    //             getDataBalanceGeneralFiltro();
    //             getDataBalanceGeneralResumenFiltro();
    //             getDataBalanceGeneralTotalesFiltro();

    //         }
    //     }, false);
    // });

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


    // === Medicamentos ========
    var form_med = document.getElementById('formFiltroMed');

    form_med.addEventListener('submit', function (event) {
        if (form_med.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
            form_med.classList.add('was-validated');
        } else {
            event.preventDefault();
            getListMedicamentosFiltro();
        }
    }, false);

    if (document.getElementById("btnRemoverFiltroMed")) {
        let btnElement = document.getElementById('btnRemoverFiltroMed');
        btnElement.onclick = function () {
            let ccvepaciente = document.getElementById('ccvepaciente').value;
            if (ccvepaciente !== '') {
                document.getElementById('texto_med').value = '';
                getListMedicamentoNew(ccvepaciente);
            }
        };
    }


    /*==================================================================
    [ Botons de Accion ]*/

    /*-------------------------------------------
    [ Agregar evento click a Remover paciente  ]*/
    if (document.getElementById("btnLimpiarPaciente")) {
        var btnElement = document.getElementById('btnLimpiarPaciente');
        btnElement.onclick = function () {
            removerDatosPaciente();
        };
    }

    if (document.getElementById("btnLimpiarPacienteIngresados")) {
        var btnElement = document.getElementById('btnLimpiarPacienteIngresados');
        btnElement.onclick = function () {
            removerDatosPaciente();
        };
    }

    if (document.getElementById("btnActualizarExpedienteIngresados")) {
        var btnElement = document.getElementById('btnActualizarExpedienteIngresados');
        btnElement.onclick = function () {
            var datos = $('#comboPacientesIngresados').select2('data');
            if (datos[0].id == '') {
                var responseObj = {
                    mostrar_mensaje: true,
                    tiempo: 3000,
                    mensaje: 'Debe seleccionar un paciente de la lista.'
                }
                alerta_error(responseObj, '')
                return;
            }
            getExpediente(datos[0].id);
        };
    }

    if (document.getElementById("btnActualizarExpediente")) {
        var btnElement = document.getElementById('btnActualizarExpediente');
        btnElement.onclick = function () {
            ftnSeleccionarPacienteActualizar();
        };
    }

    /*==================================================================
    [ SideBar ]*/
    // elemento.classList.add("miClase");
    document.querySelector('html').classList.add("sidebar-left-collapsed");


    /*==================================================================
     [ Otroas funciones ]*/

    if (document.getElementById("adjustdatatable_notas")) {
        let btnElement = document.getElementById('adjustdatatable_notas');
        btnElement.onclick = function () {
            if ($.fn.DataTable.isDataTable(table_notas)) {
                table_notas.columns.adjust();
            }
        };
    }

    if (document.getElementById("adjustdatatable_indicaciones")) {
        let btnElement = document.getElementById('adjustdatatable_indicaciones');
        btnElement.onclick = function () {
            if ($.fn.DataTable.isDataTable(table_indicaciones)) {
                table_indicaciones.columns.adjust();
            }
        };
    }

    if (document.getElementById("adjustdatatable_historiaclinica")) {
        let btnElement = document.getElementById('adjustdatatable_historiaclinica');
        btnElement.onclick = function () {
            if ($.fn.DataTable.isDataTable(table_HistoriaClinica)) {
                table_HistoriaClinica.columns.adjust();
            }
        };
    }


    if (document.getElementById("adjustdatatable_pacs")) {
        let btnElement = document.getElementById('adjustdatatable_pacs');
        btnElement.onclick = function () {
            if ($.fn.DataTable.isDataTable(table_pacs)) {
                table_pacs.columns.adjust();
            }
        };
    }

    /*==================================================================
      [ Select2 ]*/
    $("#comboPacientesIngresados").on("select2:open", function (e) {

        setTimeout(() => {
            // Selecciona el contenedor de opciones de select2
            var $results = $(".select2-results__options");

            // Itera sobre las opciones y aplica el estilo alternado
            $results.children().each(function (index, element) {
                if (index % 2 === 0) {
                    $(element).css("background-color", "#eff7ff"); // Color claro
                }
            });
        }, 500);

    });

    $('#comboPacientesIngresados').on('select2:select', function (e) {

        /*-------------------------------------------
        [ Limpiar Busqueda de Paciente No Ingresados ]*/
        document.getElementById("paciente").value = '';
        document.getElementById('paciente_id').value = '';

        var data = e.params.data;
        getExpediente(data.id);

    });

    // $(function() {
    //     initCalendar();
    // });

});

/*==================================================================
[ Window ]*/

window.addEventListener('load', function () {

    /*-------------------------------------------
    [ Funciones Fill Selects ]*/
    fillSelectPacientesIngresdos();

    /*-------------------------------------------
    [ Fechas de Inicio ]*/
    cargardatos_ini();

}, false)

$(window).resize(function () {
    // if ($.fn.DataTable.isDataTable(table_med)) {
    //     table_med.columns.adjust();
    // }
    if ($.fn.DataTable.isDataTable(table_notas)) {
        table_notas.columns.adjust();
    }
    if ($.fn.DataTable.isDataTable(table_indicaciones)) {
        table_indicaciones.columns.adjust();
    }
    if ($.fn.DataTable.isDataTable(table_pacs)) {
        table_pacs.columns.adjust();
    }
    if ($.fn.DataTable.isDataTable(table_HistoriaClinica)) {
        table_HistoriaClinica.columns.adjust();
    }
});


/*==================================================================
[ Funciones Fill Selects e Inicializa Select2]*/

function formatState(state) {
    if (!state.id) { return state.text; }
    return '<i class="fa-light fa-bed fa-fw fa-xl text-primary me-2"></i><span> ' + state.text + '</span><br>';
}

function fillSelectPacientesIngresdos() {

    if (document.querySelector('#comboPacientesIngresados')) {
        /*-------------------------------------------
        [ Ajax LLenar Select de catalogo de roles ]*/
        getFunctionHTML('Expediente', 'getSelectPacientesIngresados', '', function (responseHTML) {

            document.querySelector('#comboPacientesIngresados').innerHTML = responseHTML;


            $('#comboPacientesIngresados').select2({
                theme: 'bootstrap',
                language: "es",
                placeholder: "Seleccione una opción",
                templateResult: formatState,
                formatResult: formatState,
                formatSelection: formatState,
                escapeMarkup: function (m) { return m; }
            });

            //Asignar Valor Default después de Inicializar Seleclt2
            $total_registros = document.getElementById('comboPacientesIngresados').options.length;
            if ($total_registros > 1) {
                $('#comboPacientesIngresados').val('');
                $('#comboPacientesIngresados').trigger('change');
            } else {
                // document.getElementById('clear_combo_sucursal').style.display = 'none';
            }

        });
    }

}

/*==================================================================
[ Detalle Expediente ]*/

function getExpediente(recepcion_id) {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Get Fecha Actualizacion Datos ]*/
    setUltimaFechaHoraActualizacionDatos();

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('recepcion_id', recepcion_id);
    postFunctionData(formData, 'Expediente', 'getPacienteIngresado', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            // document.getElementById('ccvepaciente').value = responseObj.data.ccvepaciente;
            document.getElementById("paciente_ficha_identificacion").innerHTML = responseObj.html;

            document.getElementById('ccvepaciente').value = responseObj.data.ccvepaciente;
            document.getElementById('recepcion_id').value = recepcion_id;

            /*-------------------------------------------
            [ Cargar Datos de Detalle de Expediente ]*/
            getDataSignos(responseObj.data.ccvepaciente);
            // getListMedicamentos(responseObj.data.ccvepaciente);
            getListMedicamentoNew(responseObj.data.ccvepaciente);
            getDataBalanceGeneral(responseObj.data.ccvepaciente, recepcion_id);
            getDataBalanceGeneralResumen(responseObj.data.ccvepaciente, recepcion_id);
            getDataBalanceGeneralTotales(responseObj.data.ccvepaciente, recepcion_id);
            getListHistoriaClinica(responseObj.data.ccvepaciente);
            getListNotas(responseObj.data.ccvepaciente);
            getListIndicaciones(responseObj.data.ccvepaciente);
            getListPacs(responseObj.data.ccvepaciente);


        } else {

            document.getElementById('ccvepaciente').value = '';
            document.getElementById('recepcion_id').value = '0';

            /*-------------------------------------------
                      [ Cargar Datos de Detalle de Expediente ]*/
            getDataSignos('');
            // getListMedicamentos('');
            getListMedicamentoNew('');
            getDataBalanceGeneral('', 0);
            getDataBalanceGeneralResumen('', 0);
            getDataBalanceGeneralTotales('', 0);
            getListHistoriaClinica('');
            getListNotas('');
            getListIndicaciones('');
            getListPacs('');

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);
        }

        document.getElementById("paciente_ficha_identificacion").classList.remove('d-none');
        document.getElementById("paciente_detalle_expediente").classList.remove('d-none');

        /*-------------------------------------------
        [ Loading ]*/
        divLoading.style.display = 'none';

    });
}

function getExpedienteBusqueda(ccvepaciente) {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Get Fecha Actualizacion Datos ]*/
    setUltimaFechaHoraActualizacionDatos();

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', ccvepaciente);
    postFunctionData(formData, 'Expediente', 'getPacienteBusqueda', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            // document.getElementById('ccvepaciente').value = responseObj.data.ccvepaciente;
            document.getElementById("paciente_ficha_identificacion").innerHTML = responseObj.html;

            document.getElementById("paciente").value = responseObj.data.Paciente

            document.getElementById('ccvepaciente').value = ccvepaciente;
            document.getElementById('recepcion_id').value = 0;

            /*-------------------------------------------
            [ Cargar Datos de Detalle de Expediente ]*/
            getDataSignos(ccvepaciente);
            // getListMedicamentos(ccvepaciente);
            getListMedicamentoNew(ccvepaciente);
            getDataBalanceGeneral(ccvepaciente, 0);
            getDataBalanceGeneralResumen(ccvepaciente, 0);
            getDataBalanceGeneralTotales(ccvepaciente, 0);
            getListHistoriaClinica(ccvepaciente);
            getListNotas(ccvepaciente);
            getListIndicaciones(ccvepaciente);
            getListPacs(ccvepaciente);


        } else {

            document.getElementById('ccvepaciente').value = '';
            document.getElementById('recepcion_id').value = '0';

            /*-------------------------------------------
            [ Cargar Datos de Detalle de Expediente ]*/
            getDataSignos('');
            // getListMedicamentos('');
            getListMedicamentoNew('');
            getDataBalanceGeneral('', 0);
            getDataBalanceGeneralResumen('', 0);
            getDataBalanceGeneralTotales('', 0);
            getListHistoriaClinica('');
            getListNotas('');
            getListIndicaciones('');
            getListPacs('');

            /** -- Mensaje de Alerta -- */
            alerta_error(responseObj, divLoading);
        }

        document.getElementById("paciente_ficha_identificacion").classList.remove('d-none');
        document.getElementById("paciente_detalle_expediente").classList.remove('d-none');

        /*-------------------------------------------
        [ Loading ]*/
        divLoading.style.display = 'none';


    });

}

function limpiarExpedienteBusqueda() {

    // document.getElementById('paciente_ficha_identificacion').innerHTML = "";
    // document.getElementById('chart_signos').innerHTML = "";

}


/*==================================================================
[ Pacientes Busqueda ]*/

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

            //reset Expediente Ingresado
            $('#comboPacientesIngresados').val(null).trigger('change');

            // --- Carga los datos recibidos ---
            getExpedienteBusqueda(responseObj.data.ccvepaciente)
            // cargarDatosPaciente(responseObj);

        } else {
            removerDatosPaciente();
        }

    });


}

function ftnSeleccionarPacienteActualizar() {


    if (document.getElementById('paciente_id').value == '') {
        var responseObj = {
            mostrar_mensaje: true,
            tiempo: 3000,
            mensaje: 'Debe seleccionar un paciente.'
        }
        alerta_error(responseObj, '')
        return;

    }


    // Asignar variables
    let idRegistro = document.getElementById('paciente_id').value;

    // // Cargar Datos de Paciente Seleccionado
    // document.getElementById('paciente_id').value = idRegistro;

    /*-------------------------------------------
     [ Ajax ]*/
    var formData = new FormData();
    formData.append('record_id', idRegistro);
    postFunctionData(formData, 'Pacientes', 'getRecord', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            // Limpiar el resultado de la busqueda.
            document.getElementById('resultados-busqueda-paciente').innerHTML = '';


            //reset Expediente INgresado
            $('#comboPacientesIngresados').val(null).trigger('change');

            // --- Carga los datos recibidos ---
            getExpedienteBusqueda(responseObj.data.ccvepaciente)
            // cargarDatosPaciente(responseObj);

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
    [ Remover datos Expediente Ingresado ]*/

    document.getElementById('ccvepaciente').value = '';
    document.getElementById('recepcion_id').value = '0';
    $('#comboPacientesIngresados').val(null).trigger('change');

    /*-------------------------------------------
    [ Cargar Datos de Detalle de Expediente ]*/
    getDataSignos('');
    // getListMedicamentos('');
    getListMedicamentoNew('');
    getDataBalanceGeneral('', 0);
    getDataBalanceGeneralResumen('', 0);
    getDataBalanceGeneralTotales('', 0);
    getListHistoriaClinica('');
    getListNotas('');
    getListIndicaciones('');
    getListPacs('');

    document.getElementById("paciente_ficha_identificacion").innerHTML = '';
    document.getElementById("paciente_detalle_expediente").classList.add('d-none');



    /*-------------------------------------------
    [ Remover datos ]*/
    document.getElementById("paciente").value = '';
    document.getElementById('paciente_id').value = '';
    document.getElementById('datos-paciente-seleccionado').innerHTML = '';

    document.getElementById("paciente").focus();


}


/*==================================================================
[ Gráfico de Signos Vitales ]*/

function getDataSignos(cvepaciente) {

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', cvepaciente);
    // formData.append('fecha_hora_ini', dataFilter.fecha_hora_ini);
    // formData.append('fecha_hora_final', dataFilter.fecha_hora_final);
    postFunctionData(formData, 'Expediente', 'getExpedienteSignos', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            //Nota: Analizar la posibiloidad de hacerlo dinamico cuando crezcan con más sucursales.
            // 1, 'SF-09', 'SUCURSAL PACHUCA'
            // 2, 'SF-05', 'SUCURSAL ACTOPAN'
            // 3, 'SF-08', 'SUCURSAL CORDOBA'
            // 4, 'SF-07', 'SUCURSAL MARTINEZ DE LA TORRE'
            // 5, 'SF-10', 'SUCURSAL ORIZABA'
            // 6, 'SF-04', 'SUCURSAL CUAUTITLAN IZCALLI'
            // 7, 'SF-13', 'SUCURSAL APIZACO'

            // symbol: La forma del marcador (ej: 'circle', 'rect', 'triangle', 'pin', 'image://url').

            //Nota: Analizar la posibiloidad de hacerlo dinamico cuando crezcan con más sucursales.
            var data = responseObj.data;
            let dimensions = ['FECHA_HORA', 'Temp', 'FC', 'FR', 'SPO2', 'PAS_Der', 'PAD_Der', 'PAS_Izq', 'PAD_Izq', 'ICH'];
            let source = [];
            let series = [
                { type: 'line', color: 'Red' },
                { type: 'line', color: 'Blue' },
                { type: 'line', color: 'Green' },
                { type: 'line', color: 'LightSeaGreen' },
                { type: 'line', color: 'Magenta', symbol: 'cross', symbolSize: [7, 7] },
                { type: 'line', color: 'Magenta', symbol: 'triangle', symbolSize: [10, 10] },
                { type: 'line', color: 'Magenta', symbol: 'cross', symbolSize: [7, 7] },
                { type: 'line', color: 'Magenta', symbol: 'triangle', symbolSize: [10, 10] },
                { type: 'line', color: 'MediumOrchid' }
            ];
            for (let index = 0; index < data.length; index++) {
                var row_in = {
                    FECHA_HORA: data[index].fchRegSignos,
                    'Temp': data[index].itemperatura,
                    'FC': data[index].cpulso,
                    'FR': data[index].cfresp,
                    'SPO2': data[index].iSpo2,
                    'PAS_Der': data[index].ipresion2_,
                    'PAD_Der': data[index].ipresion1_,
                    'PAS_Izq': data[index].ipresion2BrazoIzq_,
                    'PAD_Izq': data[index].ipresion1BrazoIzq_,
                    'ICH': data[index].ICH_
                }
                source.push(row_in);
            }

            graficarSignos(dimensions, source, series);

        } else {

            let dimensions = [];
            let source = [];
            let series = [];
            graficarSignos(dimensions, source, series);
            // divLoading.style.display = 'none';
        }

    });

}

function graficarSignos(dimensiones_data, source_data, series_data) {


    var app = {};

    var chartDom = document.getElementById('chart_signos');
    var myChart = echarts.init(chartDom, theme_chart, {
        locale: 'ES'
    });
    var option;


    option = {
        legend: {},
        tooltip: {
            trigger: 'axis',
            axisPointer: {
                type: 'shadow'
            }
        },
        toolbox: {
            show: true,
            orient: 'vertical',
            left: 'right',
            top: 'center',
            feature: {
                mark: { show: true },
                dataView: { show: true, readOnly: false },
                magicType: { show: true, type: ['line'] },
                // restore: { show: true },
                saveAsImage: { show: true }
            }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        dataset: {

            dimensions: dimensiones_data,
            source: source_data
        },
        xAxis: {
            type: 'category'
        },
        yAxis: {
            type: 'value'
        },
        // yAxis: {},

        // Declare several bar series, each will be mapped
        // to a column of dataset.source by default.
        series: series_data
    };


    myChart.setOption(option);

    // divLoading.style.display = 'none';

}


/*==================================================================
[ Balance de Liquidos ]*/

function getDataBalanceGeneral(cvepaciente, recepcion_id) {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', cvepaciente);
    formData.append('recepcion_id', recepcion_id);
    // formData.append('fecha_hora_ini', dataFilter.fecha_hora_ini);
    // formData.append('fecha_hora_final', dataFilter.fecha_hora_final);
    postFunctionData(formData, 'Expediente', 'getExpedienteBalanceGeneral', function (responseObj) {

        if (responseObj.respuesta == "ok") {
            document.getElementById('balance_general').innerHTML = responseObj.html;
        } else {
            document.getElementById('balance_general').innerHTML = '<p>No se encontraron resultados.</p>';
        }

        divLoading.style.display = 'none';

    });

}

function getDataBalanceGeneralTotales(cvepaciente, recepcion_id) {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', cvepaciente);
    formData.append('recepcion_id', recepcion_id);
    // formData.append('fecha_hora_ini', dataFilter.fecha_hora_ini);
    // formData.append('fecha_hora_final', dataFilter.fecha_hora_final);
    postFunctionData(formData, 'Expediente', 'getExpedienteBalanceGeneralTotales', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            document.getElementById('TotalIngresos').innerHTML = responseObj.TotalIngresos + ' (ml)';
            document.getElementById('TotalEgresos').innerHTML = responseObj.TotalEgresos + ' (ml)';
            document.getElementById('TotalDiferencia').innerHTML = responseObj.TotalDiferencia + ' (ml)'

            document.getElementById('filtro-aplicado').classList.add('d-inline');
            document.getElementById('filtro-aplicado-detalle').innerHTML = 'Filtro: Todos los registros del servicio activo';

            document.getElementById('filtro-aplicado-2').classList.add('d-inline');
            document.getElementById('filtro-aplicado-detalle-2').innerHTML = 'Filtro: Todos los registros del servicio activo';

        } else {
            document.getElementById('TotalIngresos').innerHTML = '';
            document.getElementById('TotalEgresos').innerHTML = '';
            document.getElementById('TotalDiferencia').innerHTML = '';

            document.getElementById('filtro-aplicado').classList.add('d-none');
            document.getElementById('filtro-aplicado-detalle').innerHTML = '';
            document.getElementById('filtro-aplicado-2').classList.add('d-none');
            document.getElementById('filtro-aplicado-detalle-2').innerHTML = '';
        }

        divLoading.style.display = 'none';

    });

}

function getDataBalanceGeneralResumen(cvepaciente, recepcion_id) {


    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', cvepaciente);
    formData.append('recepcion_id', recepcion_id);
    // formData.append('fecha_hora_ini', dataFilter.fecha_hora_ini);
    // formData.append('fecha_hora_final', dataFilter.fecha_hora_final);
    postFunctionData(formData, 'Expediente', 'getExpedienteBalanceGeneralResumen', function (responseObj) {

        if (responseObj.respuesta == "ok") {
            document.getElementById('balance-totales').innerHTML = responseObj.html;
        } else {
            document.getElementById('balance-totales').innerHTML = '';
        }

        divLoading.style.display = 'none';

    });

}

function getDataBalanceGeneralFiltro() {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    let ccvepaciente = document.getElementById('ccvepaciente').value;
    let recepcion_id = document.getElementById('recepcion_id').value;

    let fecha_ini_send = document.getElementById('fecha_ini').value;
    let fecha_fin_send = document.getElementById('fecha_fin').value;

    let hora_ini_send = document.getElementById('hora_ini').value;
    let hora_fin_send = document.getElementById('hora_fin').value;

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', ccvepaciente);
    formData.append('recepcion_id', recepcion_id);
    formData.append('fecha_ini', fecha_ini_send);
    formData.append('fecha_fin', fecha_fin_send);
    formData.append('hora_ini', hora_ini_send);
    formData.append('hora_fin', hora_fin_send);
    formData.append('filtro', true);
    postFunctionData(formData, 'Expediente', 'getExpedienteBalanceGeneral', function (responseObj) {

        if (responseObj.respuesta == "ok") {
            document.getElementById('balance_general').innerHTML = responseObj.html;
        } else {
            document.getElementById('balance_general').innerHTML = '<p>No se encontraron resultados.</p>';
        }

    });

}

function getDataBalanceGeneralTotalesFiltro() {

    let ccvepaciente = document.getElementById('ccvepaciente').value;
    let recepcion_id = document.getElementById('recepcion_id').value;

    let fecha_ini_send = document.getElementById('fecha_ini').value;
    let fecha_fin_send = document.getElementById('fecha_fin').value;

    let hora_ini_send = document.getElementById('hora_ini').value;
    let hora_fin_send = document.getElementById('hora_fin').value;


    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', ccvepaciente);
    formData.append('recepcion_id', recepcion_id);
    formData.append('fecha_ini', fecha_ini_send);
    formData.append('fecha_fin', fecha_fin_send);
    formData.append('hora_ini', hora_ini_send);
    formData.append('hora_fin', hora_fin_send);
    formData.append('filtro', true);
    postFunctionData(formData, 'Expediente', 'getExpedienteBalanceGeneralTotales', function (responseObj) {

        if (responseObj.respuesta == "ok") {
            document.getElementById('TotalIngresos').innerHTML = responseObj.TotalIngresos + ' (ml)';
            document.getElementById('TotalEgresos').innerHTML = responseObj.TotalEgresos + ' (ml)';
            document.getElementById('TotalDiferencia').innerHTML = responseObj.TotalDiferencia + ' (ml)'

            document.getElementById('filtro-aplicado').classList.add('d-inline');
            document.getElementById('filtro-aplicado-detalle').innerHTML = 'Filtro: ' + fecha_ini_send + ' ' + hora_ini_send + ' al ' + fecha_fin_send + ' ' + hora_fin_send;

            document.getElementById('filtro-aplicado-2').classList.add('d-inline');
            document.getElementById('filtro-aplicado-detalle-2').innerHTML = 'Filtro: ' + fecha_ini_send + ' ' + hora_ini_send + ' al ' + fecha_fin_send + ' ' + hora_fin_send;

        } else {

            document.getElementById('TotalIngresos').innerHTML = '';
            document.getElementById('TotalEgresos').innerHTML = '';
            document.getElementById('TotalDiferencia').innerHTML = '';

            document.getElementById('filtro-aplicado').classList.add('d-none');
            document.getElementById('filtro-aplicado-detalle').innerHTML = '';
            document.getElementById('filtro-aplicado-2').classList.add('d-none');
            document.getElementById('filtro-aplicado-detalle-2').innerHTML = '';
        }

    });

}

function getDataBalanceGeneralResumenFiltro() {

    let ccvepaciente = document.getElementById('ccvepaciente').value;
    let recepcion_id = document.getElementById('recepcion_id').value;

    let fecha_ini_send = document.getElementById('fecha_ini').value;
    let fecha_fin_send = document.getElementById('fecha_fin').value;

    let hora_ini_send = document.getElementById('hora_ini').value;
    let hora_fin_send = document.getElementById('hora_fin').value;

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', ccvepaciente);
    formData.append('recepcion_id', recepcion_id);
    formData.append('fecha_ini', fecha_ini_send);
    formData.append('fecha_fin', fecha_fin_send);
    formData.append('hora_ini', hora_ini_send);
    formData.append('hora_fin', hora_fin_send);
    formData.append('filtro', true);
    postFunctionData(formData, 'Expediente', 'getExpedienteBalanceGeneralResumen', function (responseObj) {

        if (responseObj.respuesta == "ok") {
            document.getElementById('balance-totales').innerHTML = responseObj.html;
        } else {
            document.getElementById('balance-totales').innerHTML = '';
        }

        /*-------------------------------------------
        [ Loading ]*/
        divLoading.style.display = 'none';

    });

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

function mostrarContenido(boton_sel, id_value) {
    var contenido = document.getElementById(id_value);
    if (contenido.style.display === "none") {
        contenido.style.display = "block";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-up-from-line fa-fw"></i> Ver Menos';
    } else {
        contenido.style.display = "none";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver Más';
    }
}

function mostrarContenidoIndicaiones(boton_sel, id_value) {
    var contenido = document.getElementById(id_value);
    if (contenido.style.display === "none") {
        contenido.style.display = "block";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-up-from-line fa-fw"></i> Ver Menos';
    } else {
        contenido.style.display = "none";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver Más';
    }
}

function mostrarContenidoNotas(boton_sel, id_value) {
    var contenido = document.getElementById(id_value);
    if (contenido.style.display === "none") {
        contenido.style.display = "block";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-up-from-line fa-fw"></i> Ver Menos';
    } else {
        contenido.style.display = "none";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver Más';
    }
}

function mostrarContenidoIndicaiones2(boton_sel, id_value) {
    var contenido = document.getElementById(id_value);
    if (contenido.style.display === "none") {
        contenido.style.display = "block";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-up-from-line fa-fw"></i> Ver Menos';
    } else {
        contenido.style.display = "none";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver Más';
    }
}

function mostrarContenidoHistoriaClinica(boton_sel, id_value) {
    var contenido = document.getElementById(id_value);
    if (contenido.style.display === "none") {
        contenido.style.display = "block";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-up-from-line fa-fw"></i> Ver Menos';
    } else {
        contenido.style.display = "none";
        boton_sel.innerHTML = '<i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver Más';
    }
}

function resaltarFila(fila) {
    // Remover la clase 'table-active' de todas las filas
    var filas = document.querySelectorAll('tr');
    for (var i = 0; i < filas.length; i++) {
        filas[i].classList.remove('table-active');
    }
    // Agregar la clase 'table-active' a la fila actual
    fila.classList.add('table-active');
}

function cargardatos_ini() {

    // 1. Crea un objeto Date con la fecha deseada o la actual
    var fecha = new Date();
    var fecha_ini = new Date();

    // 2. Define la cantidad de días que quieres añadir
    const diasParaSumar = -1;

    // == Balance de Liquidos ==
    document.getElementById("fecha_fin").value = fecha.toJSON().slice(0, 10);

    // 3. Obtén el día actual y súmale los días deseados
    fecha_ini.setDate(fecha_ini.getDate() + diasParaSumar);

    // La fechaActual ahora representa la fecha futura
    document.getElementById("fecha_ini").value = fecha_ini.toJSON().slice(0, 10);

    // == Medicamentos ==
    document.getElementById("fecha_fin_med").value = fecha.toJSON().slice(0, 10);
    document.getElementById("fecha_ini_med").value = fecha_ini.toJSON().slice(0, 10);


    const chkfiltro_periodo = document.getElementById('setfiltro_periodo');
    chkfiltro_periodo.checked = false;

}


/*==================================================================
[ Medicamentos ]*/

function getListMedicamentoNew(ccvepaciente) {

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', ccvepaciente);
    // formData.append('fecha_hora_ini', dataFilter.fecha_hora_ini);
    // formData.append('fecha_hora_final', dataFilter.fecha_hora_final);
    postFunctionData(formData, controller, 'getExpedienteMedicamentosNew', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            var data = responseObj.data;
            let lista = "";
            var index_before = 0

            for (let index = 0; index < data.length; index++) {

                if (index == 0) {
                    lista += '<p class="fs-16 border-bottom border-info subtitulos_panel mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow" style="padding: 0 0 0 22px;margin: 30px 0 0 53px;">' + data[index].fecha_administra + '</p>';
                } else {
                    index_before = index - 1;
                    if (index_before >= 0) {
                        if (data[index_before].fecha_administra != data[index].fecha_administra) {
                            lista += '<p class="fs-16 border-bottom border-info subtitulos_panel mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow" style="padding: 0 0 0 22px;margin: 30px 0 0 53px;">' + data[index].fecha_administra + '</p>';
                        }
                    }
                }
                lista += '<li> \
                            <div class="tm-box"> \
                                <div class="row">  \
                                    <div class="col-12 col-lg-6">\
                                        <p class="mb-0 fs-16"><small><cite>' + data[index].fecha_administra + '</cite></small> <span class="text-color-dark fw-semibold">' + data[index].hora_administra + ' hrs.</span>  </p> \
                                        <p class="mb-0 fs-16 text-dark"> \
                                            <span class="text-success">' + data[index].medicamento + '</span> ' + data[index].dosis + ' ' + data[index].via + '  \
                                        </p> \
                                        <hr class="m-0"> \
                                        <p class="mb-0 fs-12"> \
                                            <span class="text-primary">Horario:</span> ' + data[index].horario + '  \
                                        </p> \
                                        <p class="mb-0 fs-12"> \
                                            <span class="text-primary">Observaciones:</span> ' + data[index].observaciones + '  \
                                        </p> \
                                        <p class="fs-12"> \
                                            <span class="text-primary">Registró: </span> ' + data[index].registro + '  \
                                        </p> \
                                    </div> \
                                    <div class="col-12 col-lg-6"> \
                                        <div class="fs-12 toggle toggle-primary" data-plugin-toggle> \
                                            <section class="toggle"> \
                                                <label>Indicaciones Médicas Asociadas Folio: ' + data[index].folio_tratamiento + '</label> \
                                                <div class="toggle-content"> \
                                                    <p class="mb-0 pb-0" style="white-space: pre-wrap;">Medico Indica: ' + data[index].medico_indica + '</p> \
                                                    <p class="mb-0 p-0" style="white-space: pre-wrap;">Fecha Registro: ' + data[index].fecha_registra_indicaciones + '</p> \
                                                    <p class="mb-0 p-0" style="white-space: pre-wrap;">' + data[index].indicaciones + '</p> \
                                                </div> \
                                            </section> \
                                        </div> \
                                    </div> \
                                </div> \
                            </div> \
                        </li>'

            }

            document.getElementById("lista_medicamentos").innerHTML = lista;

            $('[data-plugin-toggle]').each(function () {
                var $this = $(this),
                    opts = {};

                var pluginOptions = $this.data('plugin-options');
                if (pluginOptions)
                    opts = pluginOptions;

                $this.themePluginToggle(opts);
            });

            document.getElementById('filtro-aplicado_med').classList.add('d-inline');
            document.getElementById('filtro-aplicado-detalle_med').innerHTML = 'Filtro: Todos los registros. (Ultimos 200)';

        } else {
            document.getElementById("lista_medicamentos").innerHTML = '<p class="fs-16 subtitulos_panel mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow" style="padding: 0 0 0 22px;margin: 30px 0 0 53px;">Sin Medicamentos registrados.</p>';

        }

        divLoading.style.display = 'none';

    });

}

function getListMedicamentosFiltro() {

    document.getElementById("lista_medicamentos").innerHTML = '';

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    let ccvepaciente = document.getElementById('ccvepaciente').value;
    let recepcion_id = document.getElementById('recepcion_id').value;

    let fecha_ini_send = document.getElementById('fecha_ini_med').value;
    let fecha_fin_send = document.getElementById('fecha_fin_med').value;

    let hora_ini_send = document.getElementById('hora_ini_med').value;
    let hora_fin_send = document.getElementById('hora_fin_med').value;

    let medicamento_send = document.getElementById('texto_med').value;


    let setfiltro_periodo_send = false;
    const chkfiltro_periodo = document.getElementById('setfiltro_periodo');

    if (chkfiltro_periodo.checked) {
        setfiltro_periodo_send = true;
    } else {
        setfiltro_periodo_send = false;
    }

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('ccvepaciente', ccvepaciente);
    formData.append('recepcion_id', recepcion_id);
    formData.append('fecha_ini', fecha_ini_send);
    formData.append('fecha_fin', fecha_fin_send);
    formData.append('hora_ini', hora_ini_send);
    formData.append('hora_fin', hora_fin_send);
    formData.append('medicamento', medicamento_send);
    formData.append('setfiltro_periodo', setfiltro_periodo_send);
    formData.append('filtro', true);
    postFunctionData(formData, controller, 'getExpedienteMedicamentosNew', function (responseObj) {

        if (responseObj.respuesta == "ok") {

            var data = responseObj.data;
            let lista = "";
            var index_before = 0

            for (let index = 0; index < data.length; index++) {

                if (index == 0) {
                    lista += '<p class="fs-16 border-bottom border-info subtitulos_panel mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow" style="padding: 0 0 0 22px;margin: 30px 0 0 53px;">' + data[index].fecha_administra + '</p>';
                } else {
                    index_before = index - 1;
                    if (index_before >= 0) {
                        if (data[index_before].fecha_administra != data[index].fecha_administra) {
                            lista += '<p class="fs-16 border-bottom border-info subtitulos_panel mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow" style="padding: 0 0 0 22px;margin: 30px 0 0 53px;">' + data[index].fecha_administra + '</p>';
                        }
                    }
                }
                lista += '<li> \
                            <div class="tm-box"> \
                                <div class="row">  \
                                    <div class="col-12 col-lg-6">\
                                        <p class="mb-0 fs-16"><small><cite>' + data[index].fecha_administra + '</cite></small> <span class="text-color-dark fw-semibold">' + data[index].hora_administra + ' hrs.</span> </p> \
                                        <p class="mb-0 fs-16 text-dark"> \
                                            <span class="text-success">' + data[index].medicamento + '</span> ' + data[index].dosis + ' ' + data[index].via + '  \
                                        </p> \
                                        <hr class="m-0"> \
                                        <p class="mb-0 fs-12"> \
                                            <span class="text-primary">Horario:</span> ' + data[index].horario + '  \
                                        </p> \
                                        <p class="mb-0 fs-12"> \
                                            <span class="text-primary">Observaciones:</span> ' + data[index].observaciones + '  \
                                        </p> \
                                        <p class="fs-12"> \
                                            <span class="text-primary">Registró: </span> ' + data[index].registro + '  \
                                        </p> \
                                    </div> \
                                    <div class="col-12 col-lg-6"> \
                                        <div class="fs-12 toggle toggle-primary" data-plugin-toggle> \
                                            <section class="toggle"> \
                                                <label>Indicaciones Médicas Asociadas Folio: ' + data[index].folio_tratamiento + '</label> \
                                                <div class="toggle-content"> \
                                                    <p class="mb-0 pb-0" style="white-space: pre-wrap;">Medico Indica: ' + data[index].medico_indica + '</p> \
                                                    <p class="mb-0 p-0" style="white-space: pre-wrap;">Fecha Registro: ' + data[index].fecha_registra_indicaciones + '</p> \
                                                    <p class="mb-0 p-0" style="white-space: pre-wrap;">' + data[index].indicaciones + '</p> \
                                                </div> \
                                            </section> \
                                        </div> \
                                    </div> \
                                </div> \
                            </div> \
                        </li>'

            }

            document.getElementById("lista_medicamentos").innerHTML = lista;

            $('[data-plugin-toggle]').each(function () {
                var $this = $(this),
                    opts = {};

                var pluginOptions = $this.data('plugin-options');
                if (pluginOptions)
                    opts = pluginOptions;

                $this.themePluginToggle(opts);
            });

            document.getElementById('filtro-aplicado_med').classList.add('d-inline');
            document.getElementById('filtro-aplicado-detalle_med').innerHTML = 'Filtro: ' + fecha_ini_send + ' ' + hora_ini_send + ' al ' + fecha_fin_send + ' ' + hora_fin_send;


        } else {
            document.getElementById("lista_medicamentos").innerHTML = '<p class="fs-16 subtitulos_panel mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow" style="padding: 0 0 0 22px;margin: 30px 0 0 53px;">Sin Medicamentos registrados.</p>';

        }

        divLoading.style.display = 'none';

    });

}


/* Notas */

var table_notas;
var tableElement_notas = "#tableNotas";
var tableElementJS_notas = "tableNotas";
var configTable_notas = "";

function getListNotas(ccvepaciente) {

    /*==================================================================
     [ DataTable ]*/

    /* Inicializamos lo filtros de columna */
    var elemento_clone = tableElement_notas + ' thead tr';
    var elemento_appendto = tableElement_notas + ' thead';
    $(elemento_clone).clone(true).appendTo(elemento_appendto);

    var elemento_each = tableElement_notas + ' thead tr:eq(1) th';
    $(elemento_each).each(function (i) {

        //Nombre de la columna
        var title = $(this).text();

        //Crear el elemento imput en cada columna
        $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

        // EVento del input creado en cada columna
        $('input', this).on('keyup change', function () {
            if (table_notas.column(i).search() != this.value) {
                table_notas
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });

    /*-------------------------------------------
    [ DataTable Inicializa ]*/
    setConfigTable_notas(controller, 'getExpedienteNotas', ccvepaciente);
    table_notas = $(tableElement_notas).DataTable(configTable_notas);

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de inicializar la tabla ]*/
    $(tableElement_notas).on('init.dt', function () {
        validaPermisoExportar(menu);
    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de terminar ajax ]*/
    $(tableElement_notas).on('xhr.dt', function (e, settings, json, xhr) { });

    table_notas.on('draw', function () {
        var body = $(table_notas.table().body());
        body.unhighlight();
        if (table_notas.rows({ filter: 'applied' }).data().length) {
            body.highlight(table_notas.search());
        }
    });

    /*-------------------------------------------
     [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
    $(tableElement_notas).on('draw.dt', function () {

        setTimeout(() => {
            table_notas.columns.adjust();
        }, 500);

    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
    $(tableElement_notas).on('click', 'tbody tr>td', function () { });


}

function setConfigTable_notas(controlador, metodo, ccvepaciente) {



    configTable_notas = {
        orderCellsTop: true,
        fixedHeader: true,
        searchHighlight: true,
        scrollX: "100%",
        "destroy": true,
        "select": true,
        "order": [],
        "iDisplayLength": 5,
        "lengthMenu": [
            [1, 5, 10, 25, 50, 100, -1],
            [1, 5, 10, 25, 50, 100, "Todos"]
        ],
        'ajax': {
            "url": " " + base_url + "/" + controlador + "/" + metodo + "",
            'dataSrc': '',
            'data': { 'ccvepaciente': ccvepaciente },
            'type': 'post'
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
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [0] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [1] },
            { className: "text-start text-wrap min-wd-600 max-wd-600", targets: [2] },
            { className: "text-start text-wrap min-wd-300 max-wd-300", targets: [3] },


        ],
        "columns": [
            { "data": "fchreg" },
            { "data": "usuario_registro" },
            { "data": "cexplogeneral" },
            { "data": "diagnostico" },
        ],
        'language': idioma_espanol

    };

}

/* Indicaciones  */

var table_indicaciones;
var tableElement_indicaciones = "#tableIndicaciones";
var tableElementJS_indicaciones = "tableIndicaciones";
var configTable_indicaciones = "";

function getListIndicaciones(ccvepaciente) {

    /*==================================================================
     [ DataTable ]*/

    /* Inicializamos lo filtros de columna */
    var elemento_clone = tableElement_indicaciones + ' thead tr';
    var elemento_appendto = tableElement_indicaciones + ' thead';
    $(elemento_clone).clone(true).appendTo(elemento_appendto);

    var elemento_each = tableElement_indicaciones + ' thead tr:eq(1) th';
    $(elemento_each).each(function (i) {

        //Nombre de la columna
        var title = $(this).text();

        //Crear el elemento imput en cada columna
        $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

        // EVento del input creado en cada columna
        $('input', this).on('keyup change', function () {
            if (table_indicaciones.column(i).search() != this.value) {
                table_indicaciones
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });

    /*-------------------------------------------
    [ DataTable Inicializa ]*/
    setConfigTable_indicaciones(controller, 'getExpedienteIndicaciones', ccvepaciente);
    table_indicaciones = $(tableElement_indicaciones).DataTable(configTable_indicaciones);

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de inicializar la tabla ]*/
    $(tableElement_indicaciones).on('init.dt', function () {
        validaPermisoExportar(menu);
    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de terminar ajax ]*/
    $(tableElement_indicaciones).on('xhr.dt', function (e, settings, json, xhr) { });

    table_indicaciones.on('draw', function () {
        var body = $(table_indicaciones.table().body());
        body.unhighlight();
        if (table_indicaciones.rows({ filter: 'applied' }).data().length) {
            body.highlight(table_indicaciones.search());
        }
    });

    /*-------------------------------------------
     [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
    $(tableElement_indicaciones).on('draw.dt', function () {

        setTimeout(() => {
            table_indicaciones.columns.adjust();
        }, 500);

    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
    $(tableElement_indicaciones).on('click', 'tbody tr>td', function () { });


}

function setConfigTable_indicaciones(controlador, metodo, ccvepaciente) {



    configTable_indicaciones = {
        orderCellsTop: true,
        fixedHeader: true,
        searchHighlight: true,
        scrollX: "100%",
        "destroy": true,
        "select": true,
        "order": [],
        "iDisplayLength": 5,
        "lengthMenu": [
            [1, 5, 10, 25, 50, 100, -1],
            [1, 5, 10, 25, 50, 100, "Todos"]
        ],
        'ajax': {
            "url": " " + base_url + "/" + controlador + "/" + metodo + "",
            'dataSrc': '',
            'data': { 'ccvepaciente': ccvepaciente },
            'type': 'post'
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
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [0] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [1] },
            { className: "text-start text-wrap min-wd-600 max-wd-600", targets: [2] },
            { className: "text-start text-wrap min-wd-300 max-wd-300", targets: [3] },


        ],
        "columns": [
            { "data": "fchregistro" },
            { "data": "usuario_registro" },
            { "data": "cTratamiento" },
            { "data": "diagnostico" },
        ],
        'language': idioma_espanol

    };

}

/* Historia Clinica  */

var table_HistoriaClinica;
var tableElement_HistoriaClinica = "#tableHistoriaClinica";
var tableElementJS_HistoriaClinica = "tableHistoriaClinica";
var configTable_HistoriaClinica = "";

function getListHistoriaClinica(ccvepaciente) {

    /*==================================================================
     [ DataTable ]*/

    /* Inicializamos lo filtros de columna */
    var elemento_clone = tableElement_HistoriaClinica + ' thead tr';
    var elemento_appendto = tableElement_HistoriaClinica + ' thead';
    $(elemento_clone).clone(true).appendTo(elemento_appendto);

    var elemento_each = tableElement_HistoriaClinica + ' thead tr:eq(1) th';
    $(elemento_each).each(function (i) {

        //Nombre de la columna
        var title = $(this).text();

        //Crear el elemento imput en cada columna
        $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

        // EVento del input creado en cada columna
        $('input', this).on('keyup change', function () {
            if (table_HistoriaClinica.column(i).search() != this.value) {
                table_HistoriaClinica
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });

    /*-------------------------------------------
    [ DataTable Inicializa ]*/
    setConfigTable_HistoriaClinica(controller, 'getExpedienteHistoriaClinica', ccvepaciente);
    table_HistoriaClinica = $(tableElement_HistoriaClinica).DataTable(configTable_HistoriaClinica);

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de inicializar la tabla ]*/
    $(tableElement_HistoriaClinica).on('init.dt', function () {
        validaPermisoExportar(menu);
    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de terminar ajax ]*/
    $(tableElement_HistoriaClinica).on('xhr.dt', function (e, settings, json, xhr) { });

    table_HistoriaClinica.on('draw', function () {
        var body = $(table_HistoriaClinica.table().body());
        body.unhighlight();
        if (table_HistoriaClinica.rows({ filter: 'applied' }).data().length) {
            body.highlight(table_HistoriaClinica.search());
        }
    });

    /*-------------------------------------------
     [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
    $(tableElement_HistoriaClinica).on('draw.dt', function () {

        setTimeout(() => {
            table_HistoriaClinica.columns.adjust();
        }, 500);

    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
    $(tableElement_HistoriaClinica).on('click', 'tbody tr>td', function () { });


}

function setConfigTable_HistoriaClinica(controlador, metodo, ccvepaciente) {

    configTable_HistoriaClinica = {
        orderCellsTop: true,
        fixedHeader: true,
        searchHighlight: true,
        scrollX: "100%",
        "destroy": true,
        "select": true,
        "order": [],
        "iDisplayLength": 5,
        "lengthMenu": [
            [1, 5, 10, 25, 50, 100, -1],
            [1, 5, 10, 25, 50, 100, "Todos"]
        ],
        'ajax': {
            "url": " " + base_url + "/" + controlador + "/" + metodo + "",
            'dataSrc': '',
            'data': { 'ccvepaciente': ccvepaciente },
            'type': 'post'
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
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [0] },
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [1] },
            { className: "text-start text-wrap min-wd-600 max-wd-600", targets: [2] }
        ],
        "columns": [
            { "data": "fchregistro" },
            { "data": "usuario_registro" },
            { "data": "HistoriaClinica" }
        ],
        'language': idioma_espanol

    };

}


/* PACS  */

var table_pacs;
var tableElement_pacs = "#tablePacs";
var tableElementJS_pacs = "tablePacs";
var configTable_pacs = "";

function getListPacs(ccvepaciente) {

    /*==================================================================
     [ DataTable ]*/

    /* Inicializamos lo filtros de columna */
    var elemento_clone = tableElement_pacs + ' thead tr';
    var elemento_appendto = tableElement_pacs + ' thead';
    $(elemento_clone).clone(true).appendTo(elemento_appendto);

    var elemento_each = tableElement_pacs + ' thead tr:eq(1) th';
    $(elemento_each).each(function (i) {

        //Nombre de la columna
        var title = $(this).text();

        //Crear el elemento imput en cada columna
        $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

        // EVento del input creado en cada columna
        $('input', this).on('keyup change', function () {
            if (table_pacs.column(i).search() != this.value) {
                table_pacs
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });

    /*-------------------------------------------
    [ DataTable Inicializa ]*/
    setConfigTable_pacs(controller, 'getExpedientePacs', ccvepaciente);
    table_pacs = $(tableElement_pacs).DataTable(configTable_pacs);

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de inicializar la tabla ]*/
    $(tableElement_pacs).on('init.dt', function () {
        validaPermisoExportar(menu);
    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de terminar ajax ]*/
    $(tableElement_pacs).on('xhr.dt', function (e, settings, json, xhr) { });

    table_pacs.on('draw', function () {
        var body = $(table_pacs.table().body());
        body.unhighlight();
        if (table_pacs.rows({ filter: 'applied' }).data().length) {
            body.highlight(table_pacs.search());
        }
    });

    /*-------------------------------------------
     [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
    $(tableElement_pacs).on('draw.dt', function () {

        setTimeout(() => {
            table_pacs.columns.adjust();
        }, 500);

    });

    /*-------------------------------------------
    [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
    $(tableElement_pacs).on('click', 'tbody tr>td', function () { });


}

function setConfigTable_pacs(controlador, metodo, ccvepaciente) {



    configTable_pacs = {
        orderCellsTop: true,
        fixedHeader: true,
        searchHighlight: true,
        scrollX: "100%",
        "destroy": true,
        "select": true,
        "order": [],
        "iDisplayLength": 5,
        "lengthMenu": [
            [1, 5, 10, 25, 50, 100, -1],
            [1, 5, 10, 25, 50, 100, "Todos"]
        ],
        'ajax': {
            "url": " " + base_url + "/" + controlador + "/" + metodo + "",
            'dataSrc': '',
            'data': { 'ccvepaciente': ccvepaciente },
            'type': 'post'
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
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [0] },
            { className: "text-center text-wrap min-wd-60 max-wd-60", targets: [1] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [2] },
            { className: "text-start text-wrap min-wd-150 max-wd-150", targets: [3] }


        ],
        "columns": [
            { "data": "options" },
            { "data": "fchregistro" },
            { "data": "cdscEstudio" },
            { "data": "usuario_registro" }
        ],
        'language': idioma_espanol

    };

}