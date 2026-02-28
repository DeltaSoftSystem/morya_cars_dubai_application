<?php

namespace App\Exports;

use App\Models\cars;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\Seller;
use App\Models\Location;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;

class CarExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */

    use Exportable;

    protected $brand;
    protected $variant;
    protected $fuelType;
    protected $fromDate;
    protected $toDate;
    protected $status;

    function __construct($brand, $variant, $fuelType, $fromDate, $toDate, $status)
    {
        $this->brand = $brand;
        $this->variant = $variant;
        $this->fuelType = $fuelType;
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->status=$status;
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
        $location = Location::all();
        $seller = Seller::all();
        $branch = Branch::all();

        $agentMapId = [];
        $locationMapId = [];
        $sellerMapId = [];
        $branchMapId = [];

        /** Agent id map with Agent name */
        foreach ($agent as $a) {
            $agentMapId[$a->id] = $a->agent_name;
        }
        /** Location id map with Location name */
        foreach ($location as $l) {
            $locationMapId[$l->id] = $l->location_name;
        }
        /** Seller id map with Seller name */
        foreach ($seller as $s) {
            $sellerMapId[$s->id] = $s->seller_name;
        }
                /** Seller id map with Seller name */
        foreach ($branch as $b) {
            $branchMapId[$b->id] = $b->branch_name;
        }

        return [
            $cars->brand,
            $cars->model,
            $cars->variant,
            $cars->regional_speck,
            $cars->mfgDate,
            $cars->color,
            $cars->fuelType,
            $cars->usedKm,
            $cars->engineNo,
            $cars->noOfOwner,
            $cars->hayaza,
            $cars->mulkiya,
            $cars->vcc,
            $cars->semistry,
            // $cars->insurance,
            // $cars->insuranceValidity,
            // ($cars->rc == 1) ? 'Yes' : 'No',
            // ($cars->tto == 1) ? 'Yes' : 'No',
            ($cars->secondKey == 1) ? 'Yes' : 'No',
            // ($cars->pan == 1) ? 'Yes' : 'No',
            // ($cars->aadhar == 1) ? 'Yes' : 'No',
            // ($cars->bankNoc == 1) ? 'Yes' : 'No',
            ($cars->agentId != 0) ? $agentMapId[$cars->agentId] : '',
            ($cars->sellerId != 0) ? $sellerMapId[$cars->sellerId] : '',
            ($cars->branchId != 0) ? $branchMapId[$cars->branchId] : '',
            ($cars->locationId != 0) ? $locationMapId[$cars->locationId] : '',
            $cars->remark,
            $cars->created_at,
        ];
    }
    // ($cars->agentId != 0) ? $agentMapId[$cars->agentId] : '',
    public function headings(): array
    {
        return [
            'Brand',
            'Model',
            'variant',
            'Regional Specs',
            'Manufacturing Date',
            // 'Registration No',
            'color',
            'Fuel Type',
            'KM Driven',
            'Engine No.',
            // 'Vin No',
            'No Of Owner',
            'Hayaza',
            'Mulkiya',
            'VCC',
            'Semistry',
            'Second Key',
            // 'PAN',
            // 'Aadhar',
            // 'Bank Noc',
            'Agent',
            'Seller',
            'Branch',
            'Location',
            'Remarks',
            'Register Date'
        ];
    }
    public function query()
    {
        $cars = DB::table('cars');
        if ($this->brand) {
            $cars = $cars->where('brand', 'LIKE', "%" . $this->brand . "%");
        }
        if ($this->variant) {
            $cars = $cars->where('variant', 'LIKE', "%" . $this->variant . "%");
        }
        if ($this->fuelType) {
            $cars = $cars->where('fuelType', 'LIKE', "%" . $this->fuelType . "%");
        }
        if ($this->fromDate && $this->toDate) {
            $cars = $cars->where('created_at', '>=', $this->fromDate)
            ->where('created_at', '<=', $this->toDate);
        }
        if($this->status==1)
        {
            $cars = $cars->where('status', '=', 1);
        }
        else
        {
            $cars = $cars->where('status', '=', 0);
        }
        $cars = $cars->orderBy('id', 'desc');
        return $cars;
    }
}
