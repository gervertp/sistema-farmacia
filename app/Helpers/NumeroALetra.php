<?php

namespace App\Helpers;

class NumeroALetra
{
    private static $unidades = ['', 'UN', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE', 'VEINTE'];
    private static $decenas = ['', 'VEINTI', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
    private static $centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];

    public static function convertir($numero, $mayuscula = true)
    {
        $numero = (float) $numero;
        $entero = floor($numero);
        $decimal = round(($numero - $entero) * 100);

        $literal = '';
        if ($entero == 0) {
            $literal = 'CERO';
        } elseif ($entero == 1) {
            $literal = 'UN';
        } elseif ($entero < 21) {
            $literal = self::$unidades[$entero];
        } elseif ($entero < 100) {
            $literal = self::convertirDecenas($entero);
        } elseif ($entero < 1000) {
            $literal = self::convertirCentenas($entero);
        } elseif ($entero < 1000000) {
            $literal = self::convertirMiles($entero);
        } elseif ($entero >= 1000000) {
            $literal = self::convertirMillones($entero);
        }

        if ($decimal > 0) {
            $literal .= ' CON ' . sprintf('%02d', $decimal) . '/100';
        } else {
            $literal .= ' CON 00/100';
        }

        return $mayuscula ? $literal : ucfirst(mb_strtolower($literal));
    }

    private static function convertirDecenas($numero)
    {
        if ($numero < 21) {
            return self::$unidades[$numero];
        }
        $d = floor($numero / 10);
        $u = $numero % 10;
        if ($d == 2 && $u > 0) {
            return 'VEINTI' . self::$unidades[$u];
        }
        $texto = self::$decenas[$d - 1];
        if ($u > 0) {
            $texto .= ' Y ' . self::$unidades[$u];
        }
        return $texto;
    }

    private static function convertirCentenas($numero)
    {
        if ($numero < 100) {
            return self::convertirDecenas($numero);
        }
        $c = floor($numero / 100);
        $resto = $numero % 100;
        if ($numero == 100) {
            return 'CIEN';
        }
        $texto = self::$centenas[$c];
        if ($resto > 0) {
            $texto .= ' ' . self::convertirDecenas($resto);
        }
        return $texto;
    }

    private static function convertirMiles($numero)
    {
        if ($numero < 1000) {
            return self::convertirCentenas($numero);
        }
        $m = floor($numero / 1000);
        $resto = $numero % 1000;
        $texto = ($m == 1) ? 'MIL' : self::convertirCentenas($m) . ' MIL';
        if ($resto > 0) {
            $texto .= ' ' . self::convertirCentenas($resto);
        }
        return $texto;
    }

    private static function convertirMillones($numero)
    {
        if ($numero < 1000000) {
            return self::convertirMiles($numero);
        }
        $mm = floor($numero / 1000000);
        $resto = $numero % 1000000;
        $texto = ($mm == 1) ? 'UN MILLÓN' : self::convertirCentenas($mm) . ' MILLONES';
        if ($resto > 0) {
            $texto .= ' ' . self::convertirMiles($resto);
        }
        return $texto;
    }
}
