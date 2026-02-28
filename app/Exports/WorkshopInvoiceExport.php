<?php

namespace App\Exports;

use App\Models\workshopInvoice;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorkshopInvoiceExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize 
{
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
    public function map($invoice): array
    {
        
        return [
            $invoice->id,
            $invoice->invoice_no,
            $invoice->date,
            $invoice->jobcard_no,
            $invoice->technician_name,
            $invoice->sub_total,
            $invoice->gst_amount,
            $invoice->discount,
            $invoice->total,
            $invoice->gst_percent,
            $invoice->gst_no,
            $invoice->pan_adhar_no,
            $invoice->remark,
            
        ];
    }
    public function headings(): array
    {
        return [
            'id',
            'invoice_no', 
            'date', 
            'jobcard_no', 
            'technician_name', 
            'sub_total', 
            'gst_amount', 
            'discount', 
            'total', 
            'gst_percent', 
            'gst_no', 
            'pan_adhar_no', 
            'remark'
            
        ];
    }
    public function query()
    {
        
       $invoice=workshopInvoice::select('*');
        if ($this->from && $this->to) 
        {
            $invoice=$invoice->whereBetween('workshop_invoice.date', [$this->from, $this->to]);
        }
        $invoice->get();
        return $invoice;
    }

}
