<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Generar CURP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 28rem;">
      <h4 class="text-center mb-3">Generar CURP</h4>
      <form action="generar.php" method="POST">
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre(s)</label>
          <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
          <label for="apellidoP" class="form-label">Apellido Paterno</label>
          <input type="text" class="form-control" id="apellidoP" name="apellidoP" required>
        </div>
        <div class="mb-3">
          <label for="apellidoM" class="form-label">Apellido Materno</label>
          <input type="text" class="form-control" id="apellidoM" name="apellidoM" required>
        </div>
        <div class="mb-3">
          <label for="fecha" class="form-label">Fecha de Nacimiento</label>
          <input type="date" class="form-control" id="fecha" name="fecha" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Sexo</label>
          <select class="form-select" name="sexo" required>
            <option value="">Selecciona...</option>
            <option value="H">Hombre</option>
            <option value="M">Mujer</option>
          </select>
        </div>
        <div class="mb-3">
  <label for="estado" class="form-label">Entidad Federativa</label>
  <select class="form-select" id="estado" name="estado" required>
    <option value="">Selecciona...</option>
    <option value="AS">Aguascalientes</option>
    <option value="BC">Baja California</option>
    <option value="BS">Baja California Sur</option>
    <option value="CC">Campeche</option>
    <option value="CL">Coahuila</option>
    <option value="CM">Colima</option>
    <option value="CS">Chiapas</option>
    <option value="CH">Chihuahua</option>
    <option value="DF">Ciudad de México</option>
    <option value="DG">Durango</option>
    <option value="GT">Guanajuato</option>
    <option value="GR">Guerrero</option>
    <option value="HG">Hidalgo</option>
    <option value="JC">Jalisco</option>
    <option value="MC">México</option>
    <option value="MN">Michoacán</option>
    <option value="MS">Morelos</option>
    <option value="NT">Nayarit</option>
    <option value="NL">Nuevo León</option>
    <option value="OC">Oaxaca</option>
    <option value="PL">Puebla</option>
    <option value="QT">Querétaro</option>
    <option value="QR">Quintana Roo</option>
    <option value="SP">San Luis Potosí</option>
    <option value="SL">Sinaloa</option>
    <option value="SR">Sonora</option>
    <option value="TC">Tabasco</option>
    <option value="TS">Tamaulipas</option>
    <option value="TL">Tlaxcala</option>
    <option value="VZ">Veracruz</option>
    <option value="YN">Yucatán</option>
    <option value="ZS">Zacatecas</option>
    <option value="NE">Nacido en el Extranjero</option>
  </select>
</div>
        <button type="submit" class="btn btn-primary w-100">Generar CURP</button>
      </form>
    </div>
  </div>
</body>
</html>
