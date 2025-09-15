<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Services\PayrollService;
use App\Services\MathService;
use PDF; //usaremos Dompdf aliased later
use Intervention\Image\ImageManagerStatic as Image;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

class TallerController extends Controller
{
    protected PayrollService $payroll;
    protected MathService $math;

    public function __construct(PayrollService $payroll, MathService $math)
    {
        $this->payroll = $payroll;
        $this->math = $math;
    }

    public function index()
    {
        return view('taller.index');
    }

    /**
     * Procesa formulario de empleados (puede recibir datos manuales o JSON).
     */
    public function processEmployees(Request $request)
    {
        // Esperamos recibir arrays: name[], salary[], department[]
        $names = $request->input('name', []);
        $salaries = $request->input('salary', []);
        $departments = $request->input('department', []);

        $employees = [];
        for ($i=0;$i<count($names);$i++){
            $n = $names[$i] ?? '';
            $s = isset($salaries[$i]) ? floatval($salaries[$i]) : 0;
            $d = $departments[$i] ?? '';
            $employees[] = new Employee($n,$s,$d);
        }

        $averages = $this->payroll->averageByDepartment($employees);
        $topDept = $this->payroll->departmentWithHighestAverage($employees);
        $above = $this->payroll->employeesAboveDepartmentAverage($employees);

        return view('taller.results_employees', compact('averages','topDept','above'));
    }

    /**
     * Procesa ventas (arreglo asociativo)
     */
    public function processSales(Request $request)
    {
        // Se puede subir JSON en textarea o enviar campos repetidos
        $ventasJson = $request->input('ventas_json');
        $ventas = [];
        if ($ventasJson) {
            $decoded = json_decode($ventasJson, true);
            if (is_array($decoded)) $ventas = $decoded;
        } else {
            // Ejemplo sencillo: si vienen arrays
            $ids = $request->input('id', []);
            $clientes = $request->input('cliente', []);
            $productos = $request->input('producto', []);
            $cantidades = $request->input('cantidad', []);
            $precios = $request->input('precio', []);
            $fechas = $request->input('fecha', []);
            for ($i=0;$i<count($ids);$i++){
                $ventas[] = [
                    'id' => $ids[$i] ?? null,
                    'cliente' => $clientes[$i] ?? '',
                    'producto' => $productos[$i] ?? '',
                    'cantidad' => $cantidades[$i] ?? 0,
                    'precio' => $precios[$i] ?? 0,
                    'fecha' => $fechas[$i] ?? null,
                ];
            }
        }

        $analysis = $this->payroll->analyzeSales($ventas);
        return view('taller.results_sales', compact('ventas','analysis'));
    }

    /**
     * Calculations: interest, conversions, salary neto
     */
    public function processCalculations(Request $request)
    {
        $principal = floatval($request->input('principal',0));
        $rate = floatval($request->input('rate',0));
        $periods = intval($request->input('periods',0));

        $compound = $this->math->compoundInterest($principal, $rate, $periods);

        $kmh = floatval($request->input('kmh',0));
        $ms = $this->math->kmhToMs($kmh);

        $celsius = floatval($request->input('celsius',0));
        $fahrenheit = $this->math->celsiusToFahrenheit($celsius);

        $grossSalary = floatval($request->input('gross',0));
        $salaryNet = $this->math->netSalaryColombia($grossSalary);

        return view('taller.results_calculations', compact('compound','kmh','ms','celsius','fahrenheit','grossSalary','salaryNet'));
    }

    /**
     * Generar un PDF simple del reporte con dompdf
     */
    public function generatePdf(Request $request)
    {
        // Recibe texto o HTML para convertir
        $html = $request->input('html', '<h1>Reporte de Taller</h1><p>Sin contenido</p>');
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return response($dompdf->output(), 200)->header('Content-Type', 'application/pdf');
    }

    /**
     * Subir y redimensionar imagen con Intervention Image
     */
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $img = Image::make($file->getRealPath());
            // Redimensionar manteniendo aspecto (max 800x800)
            $img->resize(800, 800, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            $filename = 'uploads/' . time() . '_' . $file->getClientOriginalName();
            $path = public_path($filename);
            $img->save($path);
            return back()->with('image_path', $filename);
        }
        return back()->withErrors('No image uploaded');
    }

    /**
     * Enviar correo con symfony/mailer (ejemplo)
     */
    public function sendMail(Request $request)
    {
        $to = $request->input('to');
        $subject = $request->input('subject','Reporte Taller');
        $body = $request->input('body','Contenido del correo');

        // Transporte SMTP (ajusta con tus credenciales SMTP)
        $dsn = env('MAIL_DSN', 'smtp://user:pass@smtp.example.com:587');
        $transport = Transport::fromDsn($dsn);
        $mailer = new Mailer($transport);

        $email = (new Email())
            ->from('no-reply@example.com')
            ->to($to)
            ->subject($subject)
            ->text($body);

        try {
            $mailer->send($email);
            return back()->with('status','Correo enviado (intento realizado)');
        } catch (\Throwable $e) {
            return back()->withErrors('Error enviando correo: '.$e->getMessage());
        }
    }
}
