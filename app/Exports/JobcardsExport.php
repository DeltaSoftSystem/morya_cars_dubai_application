<?php

namespace App\Exports;

use App\Models\jobcard;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JobcardsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize 
{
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
    public function map($jobcard): array
    {
        
        return [
            $jobcard->job_card_id,
            $jobcard->job_date,
            $jobcard->date_in,
            $jobcard->date_out,
            $jobcard->customer_name,
            $jobcard->customer_number,
            $jobcard->customer_number,
            $jobcard->customer_email_id,
            $jobcard->reg_no,
            $jobcard->year,
            $jobcard->mileage,
            $jobcard->brand,
            $jobcard->model,
            $jobcard->vin_no,
            $jobcard->date_re_in,
            $jobcard->date_re_out,
            /*($jobcard->status == 2) ? 'Booked':'Not Booked'*/
        ];
    }
    public function headings(): array
    {
        return [
            'job_card_id',
            'job_date',
            'date_in', 
            'date_out', 
            'customer_name', 
            'customer_number', 
            'customer_email_id', 
            'reg_no', 
            'year', 
            'mileage', 
            'brand', 
            'model', 
            'vin_no', 
            'date_re_in', 
            'date_re_out', 
            
        ];
    }
    public function query()
    {
        
        $jobcard=jobcard::select('*');
        if ($this->from && $this->to) 
        {
            $jobcard=$jobcard->whereBetween('jobcards.date', [$this->from, $this->to]);
        }
        $jobcard->get();
        return $jobcard;
    }

}
