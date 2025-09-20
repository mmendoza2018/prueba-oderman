// Deshabilitar la detección automática de Dropzone para personalizarlo.
Dropzone.autoDiscover = false;

// Configuración de Dropzone
var myDropzone = new Dropzone("form#upload-form", {
    url: "/upload",
    // Solo acepta archivos con las extensiones .pdf y .csv
    acceptedFiles: ".pdf,.csv",
    // Tamaño máximo del archivo en MB
    maxFilesize: 5,
    // Mensajes personalizados
    dictDefaultMessage: "", // Dejamos el mensaje por defecto del HTML
    dictFileTooBig: "El archivo es demasiado grande ({{filesize}}MB). Tamaño máximo: {{maxFilesize}}MB.",
    dictInvalidFileType: "Tipo de archivo no válido. Solo se permiten PDF y CSV.",

    // Eventos para manejar el éxito y el fracaso
    init: function (response) {
        this.on("success", function (file, response) {
            Swal.fire({
                position: "center",
                icon: "success",
                title: `${response.message || 'Archivo subido con éxito.'}`,
                showConfirmButton: false,
                timer: 1500
            });
        });

        this.on("error", function (file, errorMessage) {
            Swal.fire({
                position: "center",
                icon: "success",
                title: `Error: ${errorMessage}`,
                showConfirmButton: false,
                timer: 1500
            });
        });
    }
});


$(document).ready(function () {
    if ($('#filesTable')) {
        $('#filesTable').DataTable();
    }
});