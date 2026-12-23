var usu_id = $('#usu_idx').val();

$(document).ready(function(){
    // 1. Carga inicial de datos
    cargarDatosPerfil();

    // 2. Evento del botón actualizar
    $(document).on("click", "#btnactualizar", function(e){
        e.preventDefault();
        actualizarPerfil();
    });
});

/**
 * Obtiene los datos actuales del usuario y los pinta en el formulario
 */
function cargarDatosPerfil() {
    // Agregamos un pequeño estado de carga visual en los inputs
    $('#usu_nom, #usu_correo, #usu_pass').prop('disabled', true);

    $.post("../../controller/usuario.php?op=mostrar", { usu_id : usu_id }, function (data) {
        try {
            data = JSON.parse(data);
            
            // Llenar inputs
            $('#usu_nom').val(data.usu_nom).prop('disabled', false);
            $('#usu_correo').val(data.usu_correo).prop('disabled', false);
            $('#usu_pass').val(data.usu_pass).prop('disabled', false);
            
            // Actualizar el nombre en el Avatar superior de la nueva UI
            $('#display_name').text(data.usu_nom);
            
        } catch (error) {
            console.error("Error al procesar la información del perfil:", error);
            Swal.fire('Error', 'No se pudo cargar la información del perfil.', 'error');
        }
    });
}

/**
 * Envía la actualización al servidor con validación y manejo de estados
 */
function actualizarPerfil() {
    var nom = $('#usu_nom').val().trim();
    var correo = $('#usu_correo').val().trim();
    var pass = $('#usu_pass').val().trim();

    // 1. Validación de seguridad (Nombre y correo obligatorios; contraseña opcional para conservar la actual)
    if (nom === '' || correo === '') {
        Swal.fire({
            title: 'Atención',
            text: 'Por favor, complete su nombre y correo electrónico antes de guardar.',
            icon: 'warning',
            confirmButtonText: 'Entendido'
        });
        return;
    }

    // 2. Estado de Carga (UX) - Bloquear el botón temporalmente
    var btn = $('#btnactualizar');
    var originalText = btn.html();
    btn.html('<i class="fa fa-spinner fa-spin mr-2"></i> Guardando cambios...').prop('disabled', true);

    // 3. Petición AJAX segura
    $.ajax({
        url: "../../controller/usuario.php?op=update_perfil",
        type: "POST",
        data: { 
            usu_id : usu_id,
            usu_nom : nom,
            usu_correo : correo,
            usu_pass : pass
        },
        success: function (data) {
            // Desbloquear botón
            btn.html(originalText).prop('disabled', false);

            // Mostrar confirmación real solo cuando el servidor haya respondido
            Swal.fire({
                title: '¡Actualización Exitosa!',
                text: 'Sus credenciales y datos personales han sido actualizados.',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            });
        },
        error: function(xhr, status, error) {
            // Desbloquear botón en caso de error
            btn.html(originalText).prop('disabled', false);

            Swal.fire({
                title: 'Error de Servidor',
                text: 'No se pudo procesar la solicitud de actualización.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            console.error("Error AJAX:", status, error);
        }
    });
}