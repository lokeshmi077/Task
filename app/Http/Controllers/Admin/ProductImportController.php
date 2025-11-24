<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Color;
use App\Models\Size;
use Maatwebsite\Excel\Facades\Excel;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProductImportController extends Controller
{
    public function importForm()
    {
        return view('admin.products.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $path = $request->file('file')->getRealPath();
        $data = Excel::toArray([], $path)[0];

        foreach ($data as $index => $row) {

            if ($index === 0) continue; 

            if (count($row) < 7) continue;

            $name       = trim($row[0]);
            $category   = trim($row[1]);
            $color      = trim($row[2]);
            $size       = trim($row[3]);
            $qty        = (int)$row[4];
            $price      = (float)$row[5];
            $imageUrl   = trim($row[6]);

            $cat = Category::firstOrCreate(['name' => $category]);
            $col = Color::firstOrCreate(['name' => $color]);
            $siz = Size::firstOrCreate(['name' => $size]);

            $newFileName = null;

            try {
                if (!empty($imageUrl)) {
                    $imageContent = @file_get_contents($imageUrl);
                    if ($imageContent !== false) {
                        $newFileName = time() . rand(1000, 9999) . '.webp';
                        Image::make($imageContent)
                            ->encode('webp', 90)
                            ->save(storage_path('app/public/products/' . $newFileName));
                    }
                }
            } catch (\Exception $e) {
                $newFileName = null;
            }

            try {
                Product::create([
                    'name'        => $name,
                    'category_id' => $cat->id,
                    'color_id'    => $col->id,
                    'size_id'     => $siz->id,
                    'qty'         => $qty,
                    'price'       => $price,
                    'image'       => $newFileName
                ]);
            } catch (\Exception $e) {
                continue;
            }
        }

        return redirect()->back()->with('success', 'Products Imported Successfully!');
    }
}
