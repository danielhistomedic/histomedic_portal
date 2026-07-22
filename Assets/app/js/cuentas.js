/*==================================================================
[ Variables ]*/
var controller = "Cuentas";
var controller_catalogos = "Catalogos";

var table;
var tableElement = "#tableRecords";
var tableElementJS = "tableRecords";
var configTable = "";


var tableDetalle;
var tableElementDetalle = "#tableDetalleCuenta";
var tableElementJSDetalle = "tableDetalleCuenta";
var configTableDetalle = "";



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


}, false)

$(window).resize(function() {
    if ($.fn.DataTable.isDataTable(table)) {
        table.columns.adjust();
    }
});


/*==================================================================
[ Funciones Fill Selects e Inicializa Select2]*/

// function fillSelectQuirofanos() {

//     if (document.querySelector('#comboQuirofanos')) {
//         /*-------------------------------------------
//         [ Ajax LLenar Select de catalogo de roles ]*/
//         getFunctionHTML(controller_catalogos, 'getSelect_Quirofanos', '', function(responseHTML) {

//             document.querySelector('#comboQuirofanos').innerHTML = responseHTML;

//             //Asignar Valor Default después de Inicializar Seleclt2
//             $total_registros = document.getElementById('comboQuirofanos').options.length;
//             if ($total_registros > 1) {
//                 $('#comboQuirofanos').val('');
//                 $('#comboQuirofanos').trigger('change');
//             } else {
//                 // document.getElementById('clear_combo_sucursal').style.display = 'none';
//             }

//         });
//     }

// }

/*==================================================================
[ Barra de Botones y Botones de Accion ]*/


/*==================================================================
[ Botones Datatable ]*/


/*==================================================================
[ Detalle de Cuenta ]*/


function fntCargarDetalleCuenta(btnElement) {

    /*-------------------------------------------
    [ Obtiene id de registro ]*/
    let num_cuenta = btnElement.getAttribute("data-id-cuenta");

    /*-------------------------------------------
     [ Loading ]*/
    divLoading.style.display = 'flex';

    cargarDetalleCuenta(num_cuenta);


}

function cargarDetalleCuenta(num_cuenta) {

    if (document.getElementById(tableElementJSDetalle)) {

        /* Inicializamos lo filtros de columna */
        var elemento_clone = tableElementDetalle + ' thead tr';
        var elemento_appendto = tableElementDetalle + ' thead';
        $(elemento_clone).clone(true).appendTo(elemento_appendto);

        var elemento_each = tableElementDetalle + ' thead tr:eq(1) th';
        $(elemento_each).each(function(i) {

            //Nombre de la columna
            var title = $(this).text();

            //Crear el elemento imput en cada columna
            $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');

            // EVento del input creado en cada columna
            $('input', this).on('keyup change', function() {
                if (tableDetalle.column(i).search() != this.value) {
                    tableDetalle
                        .column(i)
                        .search(this.value)
                        .draw();
                }
            });
        });

        /*-------------------------------------------
        [ DataTable Inicializa ]*/
        setConfigTableDetalleCuenta(controller, 'getDetalleCuenta', num_cuenta);
        tableDetalle = $(tableElementDetalle).DataTable(configTableDetalle);

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de inicializar la tabla ]*/
        $(tableElementDetalle).on('init.dt', function() {
            validaPermisoExportar(menu);
        });

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de terminar ajax ]*/
        $(tableElementDetalle).on('xhr.dt', function(e, settings, json, xhr) {

            divLoading.style.display = 'none';

        });

        /*-------------------------------------------
         [ DataTable - Se ejecuta después de redibujarse la tabla ]*/
        $(tableElementDetalle).on('draw.dt', function() {
            tableDetalle.columns.adjust();
        });

        /*-------------------------------------------
        [ DataTable - Se ejecuta después de dar click en el primer elemento td del tr de la tabla ]*/
        $(tableElementDetalle).on('click', 'tbody tr>td', function() {});
    }

    /*-------------------------------------------
    [ Loading ]*/
    divLoading.style.display = 'flex';

    /*-------------------------------------------
    [ Ajax ]*/
    var formData = new FormData();
    formData.append('num_cuenta', num_cuenta);
    postFunctionData(formData, controller, 'getSaldo', function(responseObj) {
        if (responseObj.respuesta == "ok") {
            document.getElementById('num_cuenta').innerHTML = num_cuenta;
            document.getElementById('saldo_cuenta').innerHTML = responseObj.data.saldo;
            let fecha_actual = new Date();
            document.getElementById('fecha_consulta').innerHTML = Formato_Date_ddmmyyyyyHis(fecha_actual);
        }
    });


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
            { className: "text-center text-wrap min-wd-120 max-wd-120", targets: [0] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [1] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [2] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [3] },
            { className: "text-start text-wrap min-wd-250 max-wd-250", targets: [4] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [5] },
            { className: "text-start text-wrap min-wd-250 max-wd-250", targets: [6] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [7] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [8] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [9] },
            { className: "text-start text-wrap min-wd-150 max-wd-150", targets: [10] }
        ],
        "columns": [
            { "data": "options" },
            { "data": "fchregistro" },
            { "data": "tiempo_ingresado" },
            { "data": "cdsccama" },

            { "data": "NombrePaciente" },
            { "data": "iNumExpediente" },
            { "data": "cProcedimiento" },
            { "data": "medico_ingresa" },
            { "data": "cdscareaafectada" },


            { "data": "deudor" },
            { "data": "documento" }

        ],
        'language': idioma_espanol

    };

}

function setConfigTableDetalleCuenta(controlador, metodo, num_cuenta) {



    configTableDetalle = {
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
            'dataSrc': '',
            'data': { 'num_cuenta': num_cuenta },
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
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [0] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [1] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [2] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [3] },
            { className: "text-start text-wrap min-wd-300 max-wd-300", targets: [4] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [5] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [6] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [7] },
            { className: "text-center text-wrap min-wd-250 max-wd-250", targets: [8] },
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [9] },
            { className: "text-center text-wrap min-wd-150 max-wd-150", targets: [10] },
            { className: "text-start text-wrap min-wd-350 max-wd-350", targets: [11] }
        ],
        "columns": [
            { "data": "options" },
            { "data": "fchregistro" },
            { "data": "Clave" },
            { "data": "Cantidad" },
            { "data": "Descripcion" },
            { "data": "Unidad" },
            { "data": "PU" },
            { "data": "Importe" },
            { "data": "Linea_Producto" },
            { "data": "Documento" },
            { "data": "Servicio" },
            { "data": "Registro" }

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