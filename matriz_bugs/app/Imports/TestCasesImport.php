<?php

namespace App\Imports;

use App\Models\TestCase;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;

class TestCasesImport implements ToModel
{
    public function model(array $row): Model|null
    {
        return new TestCase([
            //
        ]);
    }
}
