<?php

namespace App\Exports;

use App\Models\Venta;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class VentasExport
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function download()
    {
        $query = Venta::with(['sucursal', 'cliente', 'usuario']);

        if ($search = $this->request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('cliente', fn($sq) => $sq->where('nombres_apellidos', 'like', "%{$search}%")->orWhere('ci_nit', 'like', "%{$search}%"))
                  ->orWhereHas('sucursal', fn($sq) => $sq->where('nombre', 'like', "%{$search}%"))
                  ->orWhereHas('usuario', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($estado = $this->request->input('estado')) {
            $query->where('estado', $estado);
        } else {
            $query->whereIn('estado', ['emitida', 'cancelada', 'devuelta']);
        }

        if ($fecha_desde = $this->request->input('fecha_desde')) {
            $query->whereDate('fecha_venta', '>=', $fecha_desde);
        }

        if ($fecha_hasta = $this->request->input('fecha_hasta')) {
            $query->whereDate('fecha_venta', '<=', $fecha_hasta);
        }

        $ventas = $query->orderBy('id', 'desc')->get();
        $ajuste = \App\Models\Ajuste::query()->first();
        $divisa = $ajuste->divisa ?? 'Bs.';
        $nombreEmpresa = $ajuste->nombre ?? 'Farmacia';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ventas');

        // Title row
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', $nombreEmpresa);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subtitle
        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', 'Reporte de Ventas — ' . now()->format('d/m/Y H:i'));
        $sheet->getStyle('A2')->getFont()->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Filters info
        $filtros = [];
        if ($this->request->input('search')) $filtros[] = 'Busqueda: ' . $this->request->input('search');
        if ($this->request->input('estado')) $filtros[] = 'Estado: ' . ucfirst($this->request->input('estado'));
        if ($this->request->input('fecha_desde')) $filtros[] = 'Desde: ' . $this->request->input('fecha_desde');
        if ($this->request->input('fecha_hasta')) $filtros[] = 'Hasta: ' . $this->request->input('fecha_hasta');

        if ($filtros) {
            $sheet->mergeCells('A3:I3');
            $sheet->setCellValue('A3', implode(' | ', $filtros));
            $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(10);
            $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $headerRow = 4;
        } else {
            $headerRow = 3;
        }

        // Blank row
        $sheet->getRowDimension($headerRow)->setRowHeight(6);

        // Headers
        $headerRowNum = $headerRow + 1;
        $headers = ['# Venta', 'Cliente', 'Documento', 'Sucursal', 'Usuario', 'Fecha', 'Tipo Pago', 'Total', 'Estado'];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . $headerRowNum, $h);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }
        $sheet->getStyle('A' . $headerRowNum . ':I' . $headerRowNum)->getFont()->setBold(true);
        $sheet->getStyle('A' . $headerRowNum . ':I' . $headerRowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Data
        $row = $headerRowNum + 1;
        foreach ($ventas as $v) {
            $sheet->setCellValue('A' . $row, $v->id);
            $sheet->setCellValue('B' . $row, $v->cliente?->nombres_apellidos ?? 'Sin cliente');
            $sheet->setCellValue('C' . $row, $v->cliente?->ci_nit ?? '');
            $sheet->setCellValue('D' . $row, $v->sucursal?->nombre ?? '');
            $sheet->setCellValue('E' . $row, $v->usuario?->name ?? '');
            $sheet->setCellValue('F' . $row, $v->fecha_venta->format('d/m/Y H:i'));
            $sheet->setCellValue('G' . $row, ucfirst($v->tipo_pago));
            $sheet->setCellValue('H' . $row, $divisa . ' ' . number_format((float) $v->total_venta, 2, '.', ''));
            $sheet->setCellValue('I' . $row, ucfirst($v->estado));
            $row++;
        }

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="ventas.xlsx"',
        ]);
    }
}
