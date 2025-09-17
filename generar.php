<?php
require_once "class/Curp.php";
require_once "libs/phpqrcode/qrlib.php"; // Librería QR


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre     = $_POST["nombre"];
    $apellidoP  = $_POST["apellidoP"];
    $apellidoM  = $_POST["apellidoM"];
    $fecha      = $_POST["fecha"];
    $sexo       = $_POST["sexo"];
    $estado     = $_POST["estado"];

    $curp = Curp::generar($nombre, $apellidoP, $apellidoM, $fecha, $sexo, $estado);
     
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Constancia de CURP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }
    .curp-document {
      max-width: 800px;
      margin: 30px auto;
      padding: 20px;
      background: #fff;
      border: 3px solid #198754;
      border-radius: 10px;
    }
    .curp-header {
      text-align: center;
      border-bottom: 2px solid #198754;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
    .curp-header h5 {
      font-weight: bold;
      text-transform: uppercase;
    }
    .curp-header img {
      height: 70px;
    }
    .curp-main {
      border: 2px solid #198754;
      padding: 15px;
      margin-bottom: 20px;
    }
    .curp-main .row {
      align-items: center;
    }
    .curp-main h6 {
      font-weight: bold;
      color: #198754;
    }
    .curp-code {
      font-size: 1.4rem;
      font-weight: bold;
      color: #d32f2f;
    }
    .curp-footer {
      font-size: 0.9rem;
      margin-top: 20px;
      border-top: 1px dashed #ccc;
      padding-top: 10px;
      text-align: center;
    }
    .signature {
      margin-top: 40px;
      text-align: center;
    }
    .signature strong {
      display: block;
      border-top: 1px solid #000;
      width: 300px;
      margin: 0 auto;
    }
  </style>
</head>
<body>
  <div class="curp-document shadow">
    
    <!-- Encabezado -->
    <div class="curp-header">
      <img src="resources/img/escudo.png" alt="Escudo Nacional">
      <h5>Estados Unidos Mexicanos</h5>
      <p>Constancia de la Clave Única de Registro de Población</p>
    </div>
    
    <!-- Datos principales -->
    <div class="curp-main">
      <div class="row">
        <div class="col-3 text-center">
          <img src="resources/img/bandera.png" alt="Bandera" width="100">
          <p class="text-muted">Soy México</p>
        </div>
        <div class="col-6 text-center">
          <h6>Clave:</h6>
          <p class="curp-code"><?= $curp ?></p>
          <h6>Nombre:</h6>
          <p><?= $nombre . " " . $apellidoP . " " . $apellidoM ?></p>
        </div>
        <div class="col-3 text-center">
          <img src="resources/img/qr.png" alt="QR" width="100">
        </div>
      </div>
      <div class="row mt-3 text-center">
        <div class="col">
          <h6>Fecha de Nacimiento</h6>
          <p><?= $fecha ?></p>
        </div>
        <div class="col">
          <h6>Sexo</h6>
          <p><?= ($sexo=="H"?"Hombre":"Mujer") ?></p>
        </div>
        <div class="col">
          <h6>Entidad</h6>
          <p><?= $estado ?></p>
        </div>
      </div>
    </div>
    
    <!-- Texto explicativo -->
    <div>
      <p>El presente documento es una constancia emitida para acreditar la Clave Única de Registro de Población (CURP) del ciudadano antes mencionado.</p>
      <p>Este trámite es gratuito y válido en todo el territorio nacional.</p>
    </div>
    
    <!-- Firma -->
    <div class="signature">
      <strong>Autoridad de Registro</strong>
      <p>Secretaría de Gobernación</p>
    </div>
    
    <!-- Footer -->
    <div class="curp-footer">
      <p>TRÁMITE GRATUITO</p>
    </div>
  </div>
</body>
</html>
