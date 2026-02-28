<?php

namespace App\Exports;

use App\Models\cars;
use App\Models\Agent;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AgentExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize 
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;

    protected $agent;
    protected $bookFlag;
    function __construct($agent, $bookFlag)
    {
        $this->agent = $agent;
        $this->bookFlag = $bookFlag;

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
        $agent = Agent::all();
        
        $agentMapId = [];
        // $bookFlagMapId = [
        //     '1' => 'Booked',
        //     '0' => 'Not Booked',
        // ];
        
        /** Agent id map with Agent name */
        foreach ($agent as $a) {
            $agentMapId[$a->id] = $a->agent_name;
        }



        return [
            $cars->brand,
            $cars->model,
            $cars->variant,
            // $cars->regNo,
            ($cars->agentId != 0) ? $agentMapId[$cars->agentId] : '',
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
            'Agent',
            'Status',
        ];
    }
    public function query()
    {
        $cars = DB::table('cars');
        if ($this->agent) {
            $cars = $cars->where('agentId', '=', $this->agent);
        }
        if ($this->bookFlag == 1) {
            $cars = $cars->where('bookFlag', '=', 1);
        }
        if ($this->bookFlag == 2) {
            $cars = $cars->where('bookFlag', '=', 2);
        }
        $cars = $cars->orderBy('id', 'desc');
        return $cars;
    }

}
