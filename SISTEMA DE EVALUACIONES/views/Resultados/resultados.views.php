<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="p-3" style="background:white;">

<h3 class="mb-3">Resultados de Evaluaciones</h3>

<button class="btn btn-dark mb-3" data-bs-toggle="modal" data-bs-target="#modalRes" onclick="nuevoRes()">
  Nuevo Resultado
</button>

<table id="tablaResultados" class="table table-striped table-bordered" style="width:100%">
    <thead style="background:black; color:white;">
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Evaluación</th>
            <th>Nota</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="modalRes" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
        
      <div class="modal-header" style="background:black; color:white;">
        <h5 class="modal-title" id="tituloModalRes">Nuevo Resultado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form id="formResultado">
      <div class="modal-body">

        <input type="hidden" name="id" id="idRes">

        <input type="number" class="form-control mb-2" name="id_estudiante" id="id_estudiante" placeholder="ID Estudiante" required>
        <input type="number" class="form-control mb-2" name="id_evaluacion" id="id_evaluacion" placeholder="ID Evaluación" required>
        <input type="number" class="form-control mb-2" step="0.01" name="nota" id="nota" placeholder="Nota" required>

      </div>

      <div class="modal-footer">
        <button type="submit" id="btnGuardarRes" class="btn btn-dark">Guardar</button>
      </div>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="../../views/js/resultados.js"></script>

</body>
</html>
