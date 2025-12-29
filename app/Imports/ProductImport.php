<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ProductImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // Remove the heading row
        $rows->shift();

        foreach ($rows as $row) {
            Product::create([
                'name'     => $row[0],
                'detail'   => $row[1],
                'price'    => $row[2],
                'image'    => $row[3],
                'size'     => $row[4], // directly comma-separated IDs (e.g., "1,2")
                'category' => $row[5], // directly a category ID
                'color'    => $row[6], // directly comma-separated IDs (e.g., "3,4")
                'status'   => $row[7],
            ]);
        }
    }
}
