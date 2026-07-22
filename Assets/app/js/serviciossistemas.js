var controller = "Serviciossistemas";
var table;
var tableElement = "#tableRecords";
var tableElementJS = "tableRecords";
var configTable = "";

var divLoading = document.querySelector('.loading-panel');

// Canvas variables
var canvas = null;
var ctx = null;
var drawing = false;
var isCanvasDrawing = false;

document.addEventListener("DOMContentLoaded", function (event) {
    /*-------------------------------------------
    [ DataTable Inicializa ]*/
    if (document.getElementById(tableElementJS)) {
        /* Inicializamos los filtros de columna */
        var elemento_clone = tableElement + ' thead tr';
        var elemento_appendto = tableElement + ' thead';
        $(elemento_clone).clone(true).appendTo(elemento_appendto);

        var elemento_each = tableElement + ' thead tr:eq(1) th';
        $(elemento_each).each(function (i) {
            var title = $(this).text();
            if (i > 0) { // Omit options column
                $(this).html('<div class="form-group mb-0"><input type="text" style="max-height: 12px;" class="form-control form-control-sm text-center" placeholder="Filtrar ' + title + '"/></div>');
                $('input', this).on('keyup change', function () {
                    if (table.column(i).search() != this.value) {
                        table.column(i).search(this.value).draw();
                    }
                });
            } else {
                $(this).html('');
            }
        });

        setConfigTable(controller, 'getListaRecords');
        table = $(tableElement).DataTable(configTable);

        // Ocultar loading inicial cuando se dibuje la tabla
        $(tableElement).on('draw.dt', function () {
            table.columns.adjust();
            if (divLoading) divLoading.style.display = 'none';
        });
    }

    // Initialize Canvas Signature Events
    initSignatureCanvas();

    // Clear Canvas button click
    var btnLimpiar = document.getElementById("btnLimpiarCanvas");
    if (btnLimpiar) {
        btnLimpiar.addEventListener("click", function () {
            clearCanvas();
        });
    }

    // Save signature button click
    var btnGuardar = document.getElementById("btnGuardarFirma");
    if (btnGuardar) {
        btnGuardar.addEventListener("click", function () {
            guardarFirma();
        });
    }

    // Foto del servicio: preview al seleccionar imagen
    var inputFoto = document.getElementById("inputFotoServicio");
    if (inputFoto) {
        inputFoto.addEventListener("change", function () {
            var file = this.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                var preview = document.getElementById("foto_preview");
                var placeholder = document.getElementById("foto_placeholder");
                var btnQuitar = document.getElementById("btnQuitarFoto");
                preview.src = e.target.result;
                preview.classList.remove("d-none");
                placeholder.classList.add("d-none");
                btnQuitar.classList.remove("d-none");
            };
            reader.readAsDataURL(file);
        });
    }

    // Botón quitar foto
    var btnQuitarFoto = document.getElementById("btnQuitarFoto");
    if (btnQuitarFoto) {
        btnQuitarFoto.addEventListener("click", function () {
            resetFotoServicio();
        });
    }
});

/*==================================================================
[ Funciones Fill Selects e Inicializa Select2 ]*/

function fillSelectMedicos() {
    if (document.querySelector('#comboMedicoRecibe')) {
        getFunctionHTML('Serviciossistemas', 'getSelectMedicos', '', function (responseHTML) {
            document.querySelector('#comboMedicoRecibe').innerHTML = responseHTML;

            // Inicializar Select2 manualmente con dropdownParent apuntando al modal
            // para que el input de búsqueda funcione correctamente dentro del modal Bootstrap
            $('#comboMedicoRecibe').select2({
                dropdownParent: $('#modalFirma'),
                language: 'es',
                placeholder: 'Seleccione quien recibe...',
                allowClear: true,
                width: '100%',
                minimumResultsForSearch: 0
            });
        });
    }
}

window.addEventListener('load', function () {
    fillSelectMedicos();
}, false);

/**
 * Limpia el área de foto del servicio (preview + input)
 */
function resetFotoServicio() {
    var preview = document.getElementById("foto_preview");
    var placeholder = document.getElementById("foto_placeholder");
    var btnQuitar = document.getElementById("btnQuitarFoto");
    var input = document.getElementById("inputFotoServicio");
    if (preview) { preview.src = ""; preview.classList.add("d-none"); }
    if (placeholder) { placeholder.classList.remove("d-none"); }
    if (btnQuitar) { btnQuitar.classList.add("d-none"); }
    if (input) { input.value = ""; }
}

/**
 * Retorna el base64 de la foto seleccionada, o cadena vacía si no hay foto.
 */
function getFotoBase64() {
    var preview = document.getElementById("foto_preview");
    if (!preview || preview.classList.contains("d-none") || !preview.src) return '';
    // src ya contiene el dataURL completo (data:image/...;base64,...)
    return preview.src;
}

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
            "url": base_url + "/" + controlador + "/" + metodo,
            'dataSrc': ''
        },
        dom: 'Blfrtip',
        buttons: [
            {
                extend: 'colvis',
                postfixButtons: ['colvisRestore']
            }
        ],
        columnDefs: [
            { className: "text-center text-wrap min-wd-120 max-wd-120", targets: [0] }, // Opciones
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [1] }, // Folio
            { className: "text-center text-wrap min-wd-120 max-wd-120", targets: [2] }, // Fecha Servicio
            { className: "text-start text-wrap min-wd-150 max-wd-150", targets: [3] },  // Quién Solicitó
            { className: "text-start text-wrap min-wd-250 max-wd-250", targets: [4] },  // Descripción
            { className: "text-start text-wrap min-wd-200 max-wd-200", targets: [5] },  // Seguimiento
            { className: "text-center text-wrap min-wd-100 max-wd-100", targets: [6] }, // Estatus
            { className: "text-start text-wrap min-wd-150 max-wd-150", targets: [7] },  // Quién Recibió
            { className: "text-center text-wrap min-wd-120 max-wd-120", targets: [8] }  // Fecha Recibido
        ],
        "columns": [
            { "data": "options" },
            { "data": "folio" },
            { "data": "fecha_servicio_format" },
            { "data": "usuario_realiza_nombre" },
            { "data": "descripcion" },
            { "data": "observaciones" },
            { "data": "estatus_firma" },
            { "data": "usuario_recibe_nombre" },
            { "data": "fchregistro_recibe_format" }
        ],
        'language': idioma_espanol_complete
    };
}

/*-------------------------------------------
[ Canvas Signature Capture Functions ]*/
function initSignatureCanvas() {
    canvas = document.getElementById("canvasFirma");
    if (!canvas) return;
    ctx = canvas.getContext("2d");

    // Set line styles
    ctx.strokeStyle = "#1b2a4a";
    ctx.lineWidth = 3;
    ctx.lineCap = "round";
    ctx.lineJoin = "round";

    // Mouse Events
    canvas.addEventListener("mousedown", startDrawing, false);
    canvas.addEventListener("mousemove", draw, false);
    canvas.addEventListener("mouseup", stopDrawing, false);
    canvas.addEventListener("mouseleave", stopDrawing, false);

    // Touch Events for Mobile/Tablet
    canvas.addEventListener("touchstart", function (e) {
        var touch = e.touches[0];
        var mouseEvent = new MouseEvent("mousedown", {
            clientX: touch.clientX,
            clientY: touch.clientY
        });
        canvas.dispatchEvent(mouseEvent);
    }, false);

    canvas.addEventListener("touchmove", function (e) {
        var touch = e.touches[0];
        var mouseEvent = new MouseEvent("mousemove", {
            clientX: touch.clientX,
            clientY: touch.clientY
        });
        canvas.dispatchEvent(mouseEvent);
    }, false);

    canvas.addEventListener("touchend", function (e) {
        var mouseEvent = new MouseEvent("mouseup", {});
        canvas.dispatchEvent(mouseEvent);
    }, false);

    // Prevent scrolling when touching the canvas
    document.body.addEventListener("touchstart", function (e) {
        if (e.target == canvas) {
            e.preventDefault();
        }
    }, { passive: false });
    document.body.addEventListener("touchend", function (e) {
        if (e.target == canvas) {
            e.preventDefault();
        }
    }, { passive: false });
    document.body.addEventListener("touchmove", function (e) {
        if (e.target == canvas) {
            e.preventDefault();
        }
    }, { passive: false });
}

function startDrawing(e) {
    drawing = true;
    var coords = getCoordinates(e);
    ctx.beginPath();
    ctx.moveTo(coords.x, coords.y);
}

function draw(e) {
    if (!drawing) return;
    isCanvasDrawing = true; // Mark as drawn
    var coords = getCoordinates(e);
    ctx.lineTo(coords.x, coords.y);
    ctx.stroke();
}

function stopDrawing() {
    drawing = false;
}

function getCoordinates(e) {
    var rect = canvas.getBoundingClientRect();
    // Support clientX/Y from touch mapped events, relative to canvas bounding client rect
    return {
        x: e.clientX - rect.left,
        y: e.clientY - rect.top
    };
}

function clearCanvas() {
    if (!canvas || !ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    isCanvasDrawing = false;
}

/*-------------------------------------------
[ Action Operations (Ajax) ]*/

function openFirmaModal(id) {
    clearCanvas();
    resetFotoServicio();
    document.getElementById("service_id_firma").value = id;

    if (divLoading) divLoading.style.display = 'flex';

    $.post(base_url + '/serviciossistemas/getRecord', { id: id }, function (response) {
        if (divLoading) divLoading.style.display = 'none';

        var res = JSON.parse(response);
        if (res.respuesta == "ok") {
            var data = res.data;

            // Validar que el servicio ya haya sido realizado
            if (!data.ccveusuariorealiza || data.ccveusuariorealiza.trim() === '') {
                mensajeAlertaModal({
                    icon: 'warning',
                    timer: 5000,
                    title: iconMensajeWarning + ' ¡Atención!',
                    text: 'Este servicio aún no ha sido realizado. No es posible firmar de recibido hasta que se registre quién lo realizó.',
                    textButton: 'Entendido'
                });
                return;
            }

            // Resetear el combo de quien recibe
            $('#comboMedicoRecibe').val('');
            $('#comboMedicoRecibe').trigger('change');

            document.getElementById("f_folio").innerText = data.folio || '---';
            document.getElementById("f_fecha").innerText = data.fecha_servicio_format || '---';
            document.getElementById("f_realizo").innerText = data.usuario_realiza_nombre || data.ccveusuario || '---';
            document.getElementById("f_descripcion").innerText = data.descripcion || '---';
            document.getElementById("f_realizo_nombre").innerText = data.usuario_realizo_nombre || data.ccveusuariorealiza || '---';
            document.getElementById("f_observaciones").innerText = data.observaciones || '---';

            $('#modalFirma').modal('show');

            // Adjust canvas stroke properties after modal is shown to ensure correct drawing context
            setTimeout(function () {
                if (ctx) {
                    ctx.strokeStyle = "#1b2a4a";
                    ctx.lineWidth = 3;
                    ctx.lineCap = "round";
                    ctx.lineJoin = "round";
                }
            }, 200);
        } else {
            alerta_error({ mostrar_mensaje: true, mensaje: res.mensaje || "Error al obtener los detalles." }, "");
        }
    }).fail(function () {
        if (divLoading) divLoading.style.display = 'none';
        alerta_error({ mostrar_mensaje: true, mensaje: "Error de red al conectar con el servidor." }, "");
    });
}

function openVerFirmaModal(id) {
    if (divLoading) divLoading.style.display = 'flex';

    $.post(base_url + '/serviciossistemas/getRecord', { id: id }, function (response) {
        if (divLoading) divLoading.style.display = 'none';

        var res = JSON.parse(response);
        if (res.respuesta == "ok") {
            var data = res.data;
            document.getElementById("v_folio").innerText = data.folio || '---';
            document.getElementById("v_fecha").innerText = data.fecha_servicio_format || '---';
            document.getElementById("v_realizo").innerText = data.usuario_realiza_nombre || data.ccveusuariorealiza || '---';
            document.getElementById("v_recibio").innerText = data.usuario_recibe_nombre || data.ccveusuario_recibe || '---';
            document.getElementById("v_fecha_recibido").innerText = data.fchregistro_recibe_format || '---';
            document.getElementById("v_descripcion").innerText = data.descripcion || '---';
            document.getElementById("v_observaciones").innerText = data.observaciones || '---';

            // Set signature image src
            var imgFirma = document.getElementById("imgFirmaView");
            if (data.firma_recibe) {
                imgFirma.src = data.firma_recibe;
                imgFirma.style.display = 'inline-block';
            } else {
                imgFirma.src = '';
                imgFirma.style.display = 'none';
            }

            // Foto del servicio
            var fotoContainer = document.getElementById("v_foto_container");
            var imgFoto = document.getElementById("imgFotoServicio");
            if (data.foto_servicio) {
                imgFoto.src = base_url + '/Assets/files/servicios/' + data.foto_servicio;
                fotoContainer.style.display = 'block';
            } else {
                imgFoto.src = '';
                fotoContainer.style.display = 'none';
            }

            $('#modalVerFirma').modal('show');
        } else {
            alerta_error({ mostrar_mensaje: true, mensaje: res.mensaje || "Error al obtener los detalles." }, "");
        }
    }).fail(function () {
        if (divLoading) divLoading.style.display = 'none';
        alerta_error({ mostrar_mensaje: true, mensaje: "Error de red al conectar con el servidor." }, "");
    });
}

function guardarFirma() {
    var id = document.getElementById("service_id_firma").value;
    if (!id) return;

    // Validar que se haya seleccionado quien firma
    var ccvemedico = $('#comboMedicoRecibe').val();
    if (!ccvemedico) {
        mensajeAlertaModal({
            icon: 'warning',
            timer: 4000,
            title: iconMensajeWarning + ' ¡Atención!',
            text: 'Debe seleccionar quién firma de recibido.',
            textButton: 'Entendido'
        });
        return;
    }

    if (!isCanvasDrawing) {
        mensajeAlertaModal({
            icon: 'warning',
            timer: 4000,
            title: iconMensajeWarning + ' ¡Atención!',
            text: 'Debe dibujar su firma en el panel antes de guardar.',
            textButton: 'Entendido'
        });
        return;
    }

    // Get Base64 image string from canvas
    var firmaBase64 = canvas.toDataURL("image/png");

    // Get photo base64 (optional — empty string if no photo)
    var fotoBase64 = getFotoBase64();

    if (divLoading) divLoading.style.display = 'flex';

    $.post(base_url + '/serviciossistemas/setFirma', { id: id, firma: firmaBase64, ccvemedico: ccvemedico, foto: fotoBase64 }, function (response) {
        var res = JSON.parse(response);
        if (res.respuesta == "ok") {
            $('#modalFirma').modal('hide');

            // Show custom success alert
            alerta_success(res, divLoading);

            // Reload datatable
            if ($.fn.DataTable.isDataTable(tableElement)) {
                table.ajax.reload(null, false); // Reload without resetting pagination
            }
        } else {
            alerta_error(res, divLoading);
        }
    }).fail(function () {
        if (divLoading) divLoading.style.display = 'none';
        alerta_error({ mostrar_mensaje: true, mensaje: "Error de red al conectar con el servidor." }, "");
    });
}
