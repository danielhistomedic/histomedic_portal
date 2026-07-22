let html5QrCode = null;
let currentLocations = [];
let currentServices = [];
let currentActiveLoc = null;
let currentCatalogPhoto = '';
let qrAlertTimeout = null;

$(document).ready(function () {
    // Bind buttons
    $('#btnToggleQR').on('click', function () {
        toggleQRScanner();
    });

    $('#btnStopQR').on('click', function () {
        stopQRScanner();
    });

    // Activar selector de archivos para foto del activo
    $('#btnUploadPhoto').on('click', function () {
        if (!currentActiveLoc || !currentActiveLoc.id) {
            alerta_error({
                mostrar_mensaje: true,
                tiempo: 3000,
                mensaje: "Debe seleccionar un registro de activo fijo primero."
            }, "");
            return;
        }
        $('#inputAssetPhoto').click();
    });

    // Manejar selección de imagen
    $('#inputAssetPhoto').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            uploadAssetPhoto(file);
        }
    });
});

/**
 * Carga de forma dinámica la librería Html5Qrcode desde CDN si aún no está en memoria
 */
function loadQrLibrary() {
    return new Promise((resolve, reject) => {
        if (typeof Html5Qrcode !== 'undefined') {
            resolve();
            return;
        }
        let script = document.createElement('script');
        script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

/**
 * Enciende/apaga el escáner QR de la cámara
 */
function toggleQRScanner() {
    loadQrLibrary().then(() => {
        $('#qr-reader-container').slideDown(300);
        $('#btnToggleQR').prop('disabled', true);
        
        html5QrCode = new Html5Qrcode("qr-reader");
        const config = { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };

        html5QrCode.start(
            { facingMode: "environment" },
            config,
            onQrScanSuccess,
            onQrScanFailure
        ).catch(err => {
            console.error("Error al iniciar lector QR: ", err);
            alerta_error({
                mostrar_mensaje: true,
                tiempo: 4000,
                mensaje: "No se pudo acceder a la cámara. Verifique que cuenta con permisos e intentelo nuevamente."
            }, "");
            $('#qr-reader-container').slideUp(200);
            $('#btnToggleQR').prop('disabled', false);
        });
    }).catch(err => {
        console.error("No se pudo cargar la librería de QR: ", err);
        alerta_error({
            mostrar_mensaje: true,
            tiempo: 4000,
            mensaje: "Error de red al cargar el script del lector QR."
        }, "");
    });
}

/**
 * Detiene la cámara y el escáner QR
 */
function stopQRScanner() {
    if (html5QrCode && html5QrCode.isScanning) {
        html5QrCode.stop().then(() => {
            $('#qr-reader-container').slideUp(200);
            $('#btnToggleQR').prop('disabled', false);
            html5QrCode = null;
        }).catch(err => {
            console.error("Error al detener la cámara: ", err);
        });
    } else {
        $('#qr-reader-container').slideUp(200);
        $('#btnToggleQR').prop('disabled', false);
    }
}

/**
 * Se ejecuta al leer correctamente un código QR
 */
function onQrScanSuccess(decodedText, decodedResult) {
    // Detener la cámara inmediatamente
    stopQRScanner();
    
    // Asignar el valor al buscador y ejecutar la consulta
    $('#inputSearchQuery').val(decodedText);
    searchAsset(decodedText);
}

/**
 * Se ejecuta en caso de fallas de frame de escaneo (normalmente se ignora para no inundar la consola)
 */
function onQrScanFailure(error) {
    // Es normal y ocurre constantemente mientras no detecta un QR
}

/**
 * Disparador para la búsqueda manual
 */
function triggerManualSearch() {
    const term = $('#inputSearchQuery').val();
    searchAsset(term);
}

/**
 * Realiza la llamada AJAX para buscar el activo y renderiza los resultados
 */
function searchAsset(query) {
    // Mostrar spinner/loading panel
    var divLoading = document.querySelector('.loading-panel');
    if (divLoading) {
        divLoading.style.display = 'flex';
    }
    
    $.ajax({
        url: base_url + '/activofijo/searchAsset',
        type: 'POST',
        data: { search_query: query },
        dataType: 'json',
        success: function (response) {
            if (response.status) {
                if (divLoading) {
                    divLoading.style.display = 'none';
                }
                renderAssetDetails(response.data);
            } else {
                $('#resultsPanel').slideUp(300);
                alerta_error({
                    mostrar_mensaje: true,
                    tiempo: 4000,
                    mensaje: response.msg
                }, divLoading || "");
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error: ", error);
            alerta_error({
                mostrar_mensaje: true,
                tiempo: 4000,
                mensaje: "Error de comunicación con el servidor al buscar el activo."
            }, divLoading || "");
        }
    });
}

/**
 * Renderiza los Servicios de Mantenimiento correspondientes únicamente a la serie seleccionada
 */
function renderServicesForSeries(selectedLocId) {
    const tbodyServices = $('#tbodyServices');
    tbodyServices.empty();

    if (!selectedLocId) {
        tbodyServices.append(`
            <tr>
                <td colspan="3" class="text-center text-muted py-3">
                    <i class="fa-regular fa-folder-open me-2"></i> No se encontraron registros de mantenimiento para la serie seleccionada.
                </td>
            </tr>
        `);
        return;
    }

    const filteredServices = currentServices.filter(function (ser) {
        return ser.serie_id && parseInt(ser.serie_id) === parseInt(selectedLocId);
    });

    if (filteredServices.length > 0) {
        filteredServices.forEach(function (ser) {
            tbodyServices.append(`
                <tr>
                    <td class="fw-bold">${ser.folio || '---'}</td>
                    <td>${ser.fchregistro || '---'}</td>
                    <td>${ser.seguimiento || '---'}</td>
                </tr>
            `);
        });
    } else {
        tbodyServices.append(`
            <tr>
                <td colspan="3" class="text-center text-muted py-3">
                    <i class="fa-regular fa-folder-open me-2"></i> No se encontraron servicios de mantenimiento para la serie seleccionada.
                </td>
            </tr>
        `);
    }
}

/**
 * Actualiza los datos específicos del registro de activo fijo / serie en la card de Datos Generales
 */
function updateCardGeneralDetails(loc) {
    if (loc) {
        $('#lblSerie').text(loc.cNumSerie || '---');
        $('#lblModelo').text(loc.modelo || '---');
        $('#lblProveedor').text(loc.cdscProveedor || '---');

        const partsUbic = [loc.piso, loc.area, loc.servicio].filter(function (val) {
            return val && val.toString().trim() !== '' && val !== '---';
        });
        const ubicStr = partsUbic.length > 0 ? partsUbic.join(' - ') : '---';
        $('#lblUbicacion').text(ubicStr);

        $('#lblDepartamento').text(loc.departamento || '---');
    } else {
        $('#lblSerie').text('---');
        $('#lblModelo').text('---');
        $('#lblProveedor').text('---');
        $('#lblUbicacion').text('---');
        $('#lblDepartamento').text('---');
    }
}

/**
 * Dibuja los resultados devueltos en el DOM
 */
function renderAssetDetails(data) {
    const gen = data.general;
    const photo = data.photo;
    const locations = data.locations;
    const purchases = data.purchases;
    const movements = data.movements;
    const services = data.services;
    const selectedId = data.selected_id;
    const selectedSerie = data.selected_serie;

    currentLocations = locations || [];
    currentServices = services || [];
    currentCatalogPhoto = photo || '';

    // 1. Datos Generales
    $('#lblProductKey').text(gen.ccvematerial);
    $('#lblProductDescription').text(gen.cDescripcion);
    $('#lblProductLine').text(gen.cdscclave || '---');
    $('#lblProductCode').text(gen.ccvematerial);

    // Determinar la serie/ubicación activa a mostrar en Datos Generales y Servicios
    let activeLoc = null;
    if (currentLocations.length > 0) {
        if (selectedId) {
            activeLoc = currentLocations.find(function (l) { return parseInt(l.id) === parseInt(selectedId); });
        }
        if (!activeLoc) {
            activeLoc = currentLocations[0];
        }
    }
    currentActiveLoc = activeLoc;
    updateCardGeneralDetails(activeLoc);

    // 2. Foto del Producto
    renderCardPhoto(activeLoc);

    // 3. Alerta de código QR escaneado
    if (qrAlertTimeout) {
        clearTimeout(qrAlertTimeout);
        qrAlertTimeout = null;
    }

    if (selectedId) {
        $('#lblScannedId').text(selectedId);
        $('#lblScannedSerie').text(selectedSerie || 'Sin Serie');
        $('#qrSuccessAlert').removeClass('d-none').hide().fadeIn(300);

        // Auto-cerrar la alerta después de 5 segundos
        qrAlertTimeout = setTimeout(function () {
            $('#qrSuccessAlert').fadeOut(500, function () {
                $(this).addClass('d-none');
            });
        }, 5000);
    } else {
        $('#qrSuccessAlert').addClass('d-none');
    }

    // 4. Ubicación Actual / Series (DataTable con paginación de 3 filas)
    if ($.fn.DataTable.isDataTable('#tableLocations')) {
        $('#tableLocations').DataTable().destroy();
    }

    const tbodyLocations = $('#tbodyLocations');
    tbodyLocations.empty();

    if (currentLocations && currentLocations.length > 0) {
        currentLocations.forEach(function (loc) {
            tbodyLocations.append(`
                <tr data-id="${loc.id}" style="cursor:pointer;">
                    <td class="fw-bold">${loc.id}</td>
                    <td>${loc.cNumSerie || '---'}</td>
                    <td>${loc.piso || '---'}</td>
                    <td>${loc.area || '---'}</td>
                    <td>${loc.servicio || '---'}</td>
                    <td>${loc.departamento || '---'}</td>
                </tr>
            `);
        });

        // Determinar el índice de inicio para posicionar la paginación en la página del registro activo (ej. escaneado por QR)
        let startDisplay = 0;
        if (currentActiveLoc) {
            const activeIndex = currentLocations.findIndex(function (l) {
                return parseInt(l.id) === parseInt(currentActiveLoc.id);
            });
            if (activeIndex >= 0) {
                startDisplay = Math.floor(activeIndex / 3) * 3;
            }
        }

        // Inicializar DataTable con paginación de 3 filas por página
        $('#tableLocations').DataTable({
            "language": idioma_espanol,
            "pageLength": 3,
            "displayStart": startDisplay,
            "responsive": true,
            "destroy": true,
            "drawCallback": function () {
                if (currentActiveLoc) {
                    $('#tableLocations tbody tr').each(function () {
                        if (parseInt($(this).data('id')) === parseInt(currentActiveLoc.id)) {
                            $(this).addClass('highlight-row');
                        } else {
                            $(this).removeClass('highlight-row');
                        }
                    });
                }
            }
        });

        // Evento click en la tabla de ubicaciones/series para actualizar Datos Generales, Foto y Servicios de Mantenimiento
        $('#tableLocations tbody').off('click', 'tr').on('click', 'tr', function () {
            const locId = $(this).data('id');
            if (!locId) return;

            const clickedLoc = currentLocations.find(function (l) { return parseInt(l.id) === parseInt(locId); });
            if (clickedLoc) {
                currentActiveLoc = clickedLoc;
                $('#tableLocations tbody tr').removeClass('highlight-row');
                $(this).addClass('highlight-row');
                updateCardGeneralDetails(clickedLoc);
                renderCardPhoto(clickedLoc);
                renderServicesForSeries(clickedLoc.id);
            }
        });
    } else {
        tbodyLocations.append(`
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                    <i class="fa-regular fa-folder-open me-2"></i> No se encontraron registros de ubicación o serie.
                </td>
            </tr>
        `);
    }

    // 5. Datos de Compra / Entrada
    const tbodyPurchases = $('#tbodyPurchases');
    tbodyPurchases.empty();
    if (purchases && purchases.length > 0) {
        purchases.forEach(function (pur) {
            tbodyPurchases.append(`
                <tr>
                    <td>${pur.fchRecibo || '---'}</td>
                    <td>${pur.cNumRecibo || '---'}</td>
                    <td>${pur.cNumFactura || pur.numfactura || '---'}</td>
                    <td class="fw-bold text-success">${formatMoney(pur.iCosto)}</td>
                    <td class="text-center">${pur.iCantidad}</td>
                    <td class="fw-bold text-success">${formatMoney(pur.iImporte)}</td>
                </tr>
            `);
        });
    } else {
        tbodyPurchases.append(`
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                    <i class="fa-regular fa-file-excel me-2"></i> No se encontraron registros de compra o entrada.
                </td>
            </tr>
        `);
    }

    // 7. Servicios de Mantenimiento (Filtrados por la serie activa)
    renderServicesForSeries(activeLoc ? activeLoc.id : null);

    // 6. Movimientos de Almacén (DataTable)
    if ($.fn.DataTable.isDataTable('#tableMovements')) {
        $('#tableMovements').DataTable().destroy();
    }
    const tbodyMovements = $('#tbodyMovements');
    tbodyMovements.empty();
    if (movements && movements.length > 0) {
        movements.forEach(function (mov) {
            const isEntrada = (mov.cTipoMovement === 'ENTRADA' || parseInt(mov.icvetipomovimiento) === 1);
            const badgeType = isEntrada 
                ? '<span class="badge-movement-in"><i class="fa-solid fa-arrow-down-left me-1"></i> ENTRADA</span>'
                : '<span class="badge-movement-out"><i class="fa-solid fa-arrow-up-right me-1"></i> SALIDA</span>';

            tbodyMovements.append(`
                <tr>
                    <td>${mov.fchMovimiento || '---'}</td>
                    <td>${badgeType}</td>
                    <td class="text-end fw-semibold ${parseInt(mov.iCantidad) >= 0 ? 'text-success' : 'text-danger'}">${mov.iCantidad}</td>
                    <td class="text-end fw-semibold">${mov.iExistencia}</td>
                    <td>${mov.cdscProcDest || '---'}</td>
                    <td style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${mov.cDescripcion || ''}">${mov.cDescripcion || '---'}</td>
                    <td>${mov.cNumRecibo || '---'}</td>
                    <td>${mov.cNumNotaSalida || '---'}</td>
                </tr>
            `);
        });
    }
    
    // Inicializar DataTable
    $('#tableMovements').DataTable({
        "language": idioma_espanol,
        "order": [[0, "desc"]],
        "pageLength": 10,
        "responsive": true
    });

    // Desplegar el panel de resultados
    $('#resultsPanel').slideDown(400);
}

/**
 * Formatea valores de dinero a formato estándar $0,000.00
 */
function formatMoney(amount) {
    if (amount === null || amount === undefined || isNaN(amount)) return '$0.00';
    return '$' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

/**
 * Renderiza la foto en el card "Foto del Producto" según la serie seleccionada
 */
function renderCardPhoto(loc) {
    const photoFrame = $('#photoFrame');
    const btn = $('#btnUploadPhoto');
    const lblBtn = $('#lblPhotoBtn');

    photoFrame.empty();

    if (!loc) {
        photoFrame.append(`
            <div class="no-photo-placeholder">
                <i class="fa-light fa-camera"></i>
                <span>Sin Serie Seleccionada</span>
            </div>
        `);
        btn.prop('disabled', true);
        lblBtn.html('<i class="fa-solid fa-camera me-1"></i> Registrar Foto');
        return;
    }

    btn.prop('disabled', false);

    if (loc.foto && loc.foto.trim() !== '') {
        const photoUrl = base_url + '/Assets/files/activofijo/' + loc.foto + '?v=' + new Date().getTime();
        photoFrame.append(`
            <img src="${photoUrl}" class="product-photo-img img-fluid rounded" 
                 alt="Foto del Activo Fijo" onclick="window.open(this.src,'_blank')"
                 style="cursor:pointer;" onerror="this.src='${base_url}/Assets/img/no-image.png'">
        `);
        lblBtn.html('<i class="fa-solid fa-pen-to-square me-1"></i> Reemplazar Foto');
    } else if (currentCatalogPhoto && currentCatalogPhoto.trim() !== '') {
        const photoUrl = base_url + '/Assets/files/productos/' + currentCatalogPhoto;
        photoFrame.append(`
            <img src="${photoUrl}" class="product-photo-img img-fluid rounded" 
                 alt="Foto de Catálogo" onclick="window.open(this.src,'_blank')"
                 style="cursor:pointer;" onerror="this.src='${base_url}/Assets/img/no-image.png'">
        `);
        lblBtn.html('<i class="fa-solid fa-camera me-1"></i> Registrar Foto del Activo');
    } else {
        photoFrame.append(`
            <div class="no-photo-placeholder">
                <i class="fa-light fa-camera"></i>
                <span>Sin Foto Registrada</span>
            </div>
        `);
        lblBtn.html('<i class="fa-solid fa-camera me-1"></i> Registrar Foto');
    }
}

/**
 * Comprime una imagen en el cliente usando HTML5 Canvas antes de enviarla por AJAX
 *
 * @param {File} file Archivo de imagen seleccionado
 * @param {number} maxWidth Ancho máximo permitido
 * @param {number} maxHeight Alto máximo permitido
 * @param {number} quality Calidad JPEG (0.1 a 1.0)
 * @returns {Promise<Blob>} Blob comprimido
 */
function compressImage(file, maxWidth = 1200, maxHeight = 1200, quality = 0.8) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = function (event) {
            const img = new Image();
            img.src = event.target.result;
            img.onload = function () {
                let width = img.width;
                let height = img.height;

                if (width > maxWidth || height > maxHeight) {
                    const ratio = Math.min(maxWidth / width, maxHeight / height);
                    width = Math.round(width * ratio);
                    height = Math.round(height * ratio);
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;

                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                canvas.toBlob(
                    function (blob) {
                        if (blob) {
                            resolve(blob);
                        } else {
                            reject(new Error('Error al generar Blob de la imagen.'));
                        }
                    },
                    'image/jpeg',
                    quality
                );
            };
            img.onerror = function (err) {
                reject(err);
            };
        };
        reader.onerror = function (err) {
            reject(err);
        };
    });
}

/**
 * Envía la foto comprimida vía AJAX para guardarla en el servidor
 */
function uploadAssetPhoto(file) {
    if (!currentActiveLoc || !currentActiveLoc.id) {
        alerta_error({
            mostrar_mensaje: true,
            tiempo: 3000,
            mensaje: "No hay una serie de activo fijo activa para asignar la foto."
        }, "");
        return;
    }

    const btn = $('#btnUploadPhoto');
    const spinner = $('#photoUploadingSpinner');

    btn.prop('disabled', true);
    spinner.slideDown(200);

    compressImage(file, 1200, 1200, 0.8).then(function (compressedBlob) {
        const formData = new FormData();
        formData.append('id', currentActiveLoc.id);
        formData.append('foto', compressedBlob, 'foto_series_' + currentActiveLoc.id + '.jpg');

        $.ajax({
            url: base_url + '/activofijo/uploadPhoto',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                spinner.slideUp(200);
                $('#inputAssetPhoto').val('');

                if (response.status) {
                    // Actualizar estado local
                    currentActiveLoc.foto = response.foto;
                    const locInList = currentLocations.find(function (l) { return parseInt(l.id) === parseInt(currentActiveLoc.id); });
                    if (locInList) {
                        locInList.foto = response.foto;
                    }

                    renderCardPhoto(currentActiveLoc);
                    alerta_success({
                        mostrar_mensaje: true,
                        tiempo: 3000,
                        mensaje: response.msg
                    }, "");
                } else {
                    btn.prop('disabled', false);
                    alerta_error({
                        mostrar_mensaje: true,
                        tiempo: 4000,
                        mensaje: response.msg
                    }, "");
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error al subir foto: ", error);
                spinner.slideUp(200);
                btn.prop('disabled', false);
                $('#inputAssetPhoto').val('');
                alerta_error({
                    mostrar_mensaje: true,
                    tiempo: 4000,
                    mensaje: "Error al comunicarse con el servidor para subir la foto."
                }, "");
            }
        });
    }).catch(function (err) {
        console.error("Error comprimiendo imagen: ", err);
        spinner.slideUp(200);
        btn.prop('disabled', false);
        $('#inputAssetPhoto').val('');
        alerta_error({
            mostrar_mensaje: true,
            tiempo: 4000,
            mensaje: "Ocurrió un error al comprimir la imagen antes de subirla."
        }, "");
    });
}
