<?php

namespace App\Services;

class PayrollService
{
    /**
     * Calcula el promedio de salarios por departamento.
     * @param Employee[]|array $employees
     * @return array ['Departamento' => promedio]
     */
    public function averageByDepartment(array $employees): array
    {
        $sums = [];
        $counts = [];
        foreach ($employees as $e) {
            $dept = is_object($e) ? $e->department : $e['department'];
            $salary = is_object($e) ? $e->salary : $e['salary'];
            if (!isset($sums[$dept])) { $sums[$dept] = 0; $counts[$dept] = 0; }
            $sums[$dept] += $salary;
            $counts[$dept] += 1;
        }
        $averages = [];
        foreach ($sums as $dept => $sum) {
            $averages[$dept] = $sum / $counts[$dept];
        }
        return $averages;
    }

    /**
     * Retorna el departamento con mayor salario promedio.
     */
    public function departmentWithHighestAverage(array $employees): ?string
    {
        $averages = $this->averageByDepartment($employees);
        if (empty($averages)) return null;
        arsort($averages);
        reset($averages);
        return key($averages);
    }

    /**
     * Lista empleados que ganan por encima del promedio de su departamento.
     * @return array empleados (misma estructura que entrada)
     */
    public function employeesAboveDepartmentAverage(array $employees): array
    {
        $averages = $this->averageByDepartment($employees);
        $result = [];
        foreach ($employees as $e) {
            $dept = is_object($e) ? $e->department : $e['department'];
            $salary = is_object($e) ? $e->salary : $e['salary'];
            if ($salary > ($averages[$dept] ?? 0)) {
                $result[] = $e;
            }
        }
        return $result;
    }

    /**
     * Procesa arreglo de ventas para:
     *  - total ventas (cantidad de registros)
     *  - cliente que gastó más
     *  - producto más vendido (por cantidad)
     *
     * @param array $ventas arreglo asociativo con items:
     *   ['id','cliente','producto','cantidad','precio','fecha']
     * @return array
     */
    public function analyzeSales(array $ventas): array
    {
        $totalVentas = count($ventas);
        $spentByCustomer = [];
        $qtyByProduct = [];

        foreach ($ventas as $v) {
            $cliente = $v['cliente'];
            $producto = $v['producto'];
            $cantidad = (float) $v['cantidad'];
            $precio = (float) $v['precio'];

            $spent = $cantidad * $precio;
            if (!isset($spentByCustomer[$cliente])) $spentByCustomer[$cliente] = 0;
            $spentByCustomer[$cliente] += $spent;

            if (!isset($qtyByProduct[$producto])) $qtyByProduct[$producto] = 0;
            $qtyByProduct[$producto] += $cantidad;
        }

        arsort($spentByCustomer);
        arsort($qtyByProduct);

        $topCustomer = key($spentByCustomer) ?: null;
        $topProduct = key($qtyByProduct) ?: null;

        return [
            'totalVentas' => $totalVentas,
            'topCustomer' => $topCustomer,
            'topCustomerSpent' => $spentByCustomer[$topCustomer] ?? 0,
            'topProduct' => $topProduct,
            'topProductQty' => $qtyByProduct[$topProduct] ?? 0,
        ];
    }
}
