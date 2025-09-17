<?php
class Curp {
    public static function generar($nombre, $apellidoP, $apellidoM, $fecha, $sexo, $estado) {
        // Normalizar
        $nombre = strtoupper($nombre);
        $apellidoP = strtoupper($apellidoP);
        $apellidoM = strtoupper($apellidoM);

        // 4 primeras letras (AP + AM + N)
        $curp  = substr($apellidoP, 0, 1);
        $curp .= self::primeraVocal(substr($apellidoP, 1));
        $curp .= substr($apellidoM, 0, 1);
        $curp .= substr($nombre, 0, 1);

        // Fecha de nacimiento
        $fechaPartes = explode("-", $fecha); // [YYYY,MM,DD]
        $curp .= substr($fechaPartes[0], -2);
        $curp .= $fechaPartes[1];
        $curp .= $fechaPartes[2];

        // Sexo
        $curp .= $sexo;

        // Estado
        $curp .= $estado;

        // Consonantes internas
        $curp .= self::primeraConsonante(substr($apellidoP, 1));
        $curp .= self::primeraConsonante(substr($apellidoM, 1));
        $curp .= self::primeraConsonante(substr($nombre, 1));

        // Homoclave simple (para demo)
        $curp .= "00";

        return $curp;
    }

    private static function primeraVocal($str) {
        if (preg_match('/[AEIOU]/', $str, $m)) return $m[0];
        return "X";
    }

    private static function primeraConsonante($str) {
        if (preg_match('/[BCDFGHJKLMNPQRSTVWXYZ]/', $str, $m)) return $m[0];
        return "X";
    }
}
