<?php

namespace App\Exports;

use App\Models\Official;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OfficialsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        protected ?int $districtId = null
    ) {
    }

    public function collection(): Collection
    {
        return Official::with('district')
            ->when($this->districtId, fn ($query) => $query->where('dist_id', $this->districtId))
            ->orderBy('dist_id')
            ->orderBy('official_name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'District Name',
            'Participant Name',
            'Email',
            'Phone',
            'Department',
            'Designation',
        ];
    }

    public function map($official): array
    {
        return [
            $official->district->DSM_DSNM ?? 'N/A',
            $official->official_name,
            $official->email,
            $official->phone,
            $official->department,
            $official->designation,
        ];
    }
}
