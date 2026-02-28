<?php

namespace App\Exports;

use App\Models\cars;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize 
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;

    protected $from;
    protected $to;
    function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;

    }

    public function styles(Worksheet $sheet)
{
    return [
       // Style the first row as bold text.
       1    => ['font' => ['bold' => true]],
    ];
}
    public function map($cars): array
    {
        
        return [
            $cars->brand,
            $cars->model,
            $cars->variant,
            // $cars->regNo,
            $cars->price,
            $cars->paidAmount,
            ($cars->bookFlag == 2) ? 'Booked':'Not Booked'
        ];
    }
    public function headings(): array
    {
        return [
            'Brand',
            'Model',
            'variant',
            // 'Registration No',
            'Price',
            'Paid Amount',
            'Status',
        ];
    }
    public function query()
    {
        $cars=cars::where('bookFlag','=','2');
        $cars=$cars->join('pricings','cars.id','=','pricings.carId');
        $cars=$cars->join('bookings','cars.id','=','bookings.carId');
        if ($this->from && $this->to) 
        {
            $cars=$cars->whereBetween('cars.bookDate', [$this->from, $this->to]);
        }
        $cars->get();
        return $cars;
    }

}
