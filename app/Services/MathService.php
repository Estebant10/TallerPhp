<?php

namespace App\Services;

class MathService
{
    /**
     * Calcula interés compuesto
     * A = P * (1 + r)^n
     * @param float $principal
     * @param float $rate annual decimal (ej 0.05)
     * @param int $periods número de periodos (años o meses según convención)
     * @return float
     */
    public function compoundInterest(float $principal, float $rate, int $periods): float
    {
        return $principal * pow(1 + $rate, $periods);
    }

    /**
     * Convierte Km/h a m/s
     */
    public function kmhToMs(float $kmh): float
    {
        // 1 km/h = 1000/3600 m/s = 0.277777...
        return $kmh * (1000/3600);
    }

    /**
     * Convierte Celsius a Fahrenheit
     */
    public function celsiusToFahrenheit(float $c): float
    {
        return ($c * 9/5) + 32;
    }

    /**
     * Calcula salario neto en Colombia (ejemplo simplificado):
     * - Aporte salud 4%
     * - Pensión 4%
     * - Retención en la fuente: ejemplo fijo o 10% si supera umbral
     *
     * @param float $gross
     * @return array ['net' => float, 'deductions' => float]
     */
    public function netSalaryColombia(float $gross): array
    {
        $salud = $gross * 0.04;
        $pension = $gross * 0.04;
        $deductions = $salud + $pension;

        // retención simple: si sueldo > 4'000'000 aplica 10% adicional (ejemplo)
        $retention = 0;
        if ($gross > 4000000) {
            $retention = $gross * 0.10;
            $deductions += $retention;
        }

        $net = $gross - $deductions;
        return ['net' => $net, 'deductions' => $deductions, 'breakdown' => ['salud'=>$salud,'pension'=>$pension,'retention'=>$retention]];
    }
}