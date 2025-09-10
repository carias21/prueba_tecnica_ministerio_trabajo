<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONSENSIONARIO VEHICULOS</title>
</head>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- DataTables Buttons -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<!-- Dependencias -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="modal fade" id="modalVehiculo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formVehiculo" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Vehículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Tipo de Vehículo</label>
                    <input type="text" class="form-control" name="tipo_vehiculo" required>
                </div>
                <div class="mb-3">
                    <label>Marca</label>
                    <input type="text" class="form-control" name="marca" required>
                </div>
                <div class="mb-3">
                    <label>Modelo</label>
                    <input type="text" class="form-control" name="modelo" required>
                </div>
                <div class="mb-3">
                    <label>Detalles</label>
                    <textarea class="form-control" name="detalles"></textarea>
                </div>
                <div class="mb-3">
                    <label>Precio Venta</label>
                    <input type="number" step="0.01" class="form-control" name="precio_venta" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>




<body>
    <h1>CONCENSIONARIA DE VEHICULOS </h1>
    <table id="tblVehiculos">
        <thead>
            <tr>
                <th>ID</th>
                <th>TIPO VEHICULO</th>
                <th>MARCA</th>
                <th>MODELO</th>
                <th>DETALLES</th>
                <th>PRECIO VENTA</th>
                <th>OPCIONES</th> <!-- 🔹 añadir esta -->
            </tr>
        </thead>

    </table>

    <button class="btn btn-primary mb-3" id="btnNuevo">
        <i class="fa fa-plus"></i> Agregar Vehículo
    </button>
</body>

</html>
<script>
    $(document).ready(function() {
        $('#tblVehiculos').DataTable({
            "ajax": {
                url: "../ajax/crud.ajax.php",
                method: 'POST',
                data: {
                    'accion': 'listarVehiculos'
                },
                "dataSrc": ""
            },
            columns: [{
                    data: "id"
                },
                {
                    data: "tipo_vehiculo"
                },
                {
                    data: "marca"
                },
                {
                    data: "modelo"
                },
                {
                    data: "detalles"
                },
                {
                    data: "precio_venta"
                },
                {
                    data: "opciones",
                    render: function(data, type, row) {
                        return `
                    <button class="btnEditar" data-id="${row.id}" title="Editar">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btnEliminar" data-id="${row.id}" title="Eliminar">
                        <i class="fa fa-trash"></i>
                    </button>
                `;
                    }
                }
            ],
            dom: 'Bfrtip',
            buttons: ['excelHtml5', 'pdfHtml5', 'print']
        });
    });


    $("#formVehiculo").submit(function(e) {
        e.preventDefault();


        let tipo_vehiculo = $("input[name='tipo_vehiculo']").val();
        let marca = $("input[name='marca']").val();
        let modelo = $("input[name='modelo']").val();
        let detalles = $("textarea[name='detalles']").val();
        let precio_venta = $("input[name='precio_venta']").val();

        console.log("Tipo:", tipo_vehiculo);
        console.log("Marca:", marca);
        console.log("Modelo:", modelo);
        console.log("Detalles:", detalles);
        console.log("Precio:", precio_venta);


        let datos = {
            accion: "agregarVehiculo",
            tipo_vehiculo: tipo_vehiculo,
            marca: marca,
            modelo: modelo,
            detalles: detalles,
            precio_venta: precio_venta
        };



        $.ajax({
            url: "../ajax/crud.ajax.php",
            type: "POST",
            data: datos,
            dataType: 'json',
            success: function(respuesta) {


                if (respuesta == "ok") {
                    alert("Vehículo agregado con éxito ✅");
                    $("#modalVehiculo").modal("hide");
                    tabla.ajax.reload();
                }

            }
        });
    });


    $("#btnNuevo").click(function() {
        $("#formVehiculo")[0].reset();
        $("#modalVehiculo").modal("show");
    });

    $(document).on("click", ".btnEditar", function() {
        let id = $(this).data("id");
        alert("Editar producto con ID: " + id);

    });


    $(document).on("click", ".btnEliminar", function() {
        let id = $(this).data("id");
        if (confirm("¿Seguro que deseas eliminar el producto " + id + "?")) {

            console.log("Eliminado ID: " + id);
        }
    });
</script>