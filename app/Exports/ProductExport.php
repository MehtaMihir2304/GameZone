<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::all()->map(function ($product) {
            return [
                'name'     => $product->name,
                'detail'   => $product->detail,
                'price'    => $product->price,
                'image'    => $product->image,
                'size'     => $product->size,       // raw comma-separated size IDs
                'category' => $product->category,   // raw category ID(s)
                'color'    => $product->color,      // raw comma-separated color IDs
                'status'   => $product->status,
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Details', 'Price', 'Image', 'Size IDs', 'Category IDs', 'Color IDs', 'Status'];
    }
}
