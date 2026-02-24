<?php

namespace App\Imports;

use App\Models\Official;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Throwable;

class OfficialsImport implements 
    ToModel, 
    WithHeadingRow, 
    WithValidation,
    SkipsOnFailure,
    SkipsOnError
{
    use SkipsFailures, SkipsErrors;

    protected $districtId;

    public function __construct($districtId)
    {
        $this->districtId = $districtId;
    }

    public function model(array $row)
    {
        if (Official::where('email', $row['email'])
            ->where('dist_id', $this->districtId)
            ->exists()) {
            return null;
        }
        return new Official([
            'dist_id'       => $this->districtId,
            'official_name' => trim($row['official_name']),
            'designation'   => trim($row['designation']),
            'department'    => trim($row['department']),
            'email'         => trim($row['email']),
            'phone'         => trim($row['phone']),
            'created_by'    => Auth::id(),
        ]);
    }
    public function rules(): array
    {
        return [
            '*.official_name' => 'required|string|max:150',
            '*.designation'   => 'required|string|max:150',
            '*.department'    => 'required|string|max:150',

            '*.email' => [
                'required',
                'email',
                'max:150',
            ],

            '*.phone' => [
                'required',
                'digits:10',
                'regex:/^[6-9]\d{9}$/'
            ],
        ];
    }
    public function customValidationMessages()
    {
        return [
            '*.official_name.required' => 'Official name is required.',
            '*.designation.required'   => 'Designation is required.',
            '*.department.required'    => 'Department is required.',
            '*.email.email'            => 'Invalid email format.',
            '*.phone.digits'           => 'Phone must be exactly 10 digits.',
            '*.phone.regex'            => 'Phone must start with 6,7,8,9.',
        ];
    }

    public function onError(Throwable $e)
    {
        // Skip errors silently
    }
}