<?php

namespace App\Exports;

use App\Models\TestCase;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class TestCasesImport implements FromCollection
{
    public function collection(): Collection
    {
        return TestCase::all();
    }
}
