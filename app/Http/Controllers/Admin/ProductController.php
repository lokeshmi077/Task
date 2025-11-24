<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'color', 'size')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::all(),
            'colors' => Color::all(),
            'sizes' => Size::all(),
        ]);
    }

   public function store(Request $request)
{
    $request->validate([
        'name'        => 'required',
        'category_id' => 'required',
        'color_id'    => 'required',
        'size_id'     => 'required',
        'qty'         => 'required|integer',
        'price'       => 'required|numeric',
        'image'       => 'required|mimes:jpg,png,jpeg'
    ]);

    $manager = new ImageManager(new Driver());

    $webpName = null;

    if ($request->hasFile('image')) {

        $image = $request->file('image');
        $webpName = time().'.webp';

        $img = $manager->read($image->getRealPath())->toWebp(70);

        Storage::put('products/'.$webpName, $img);
    }

    Product::create([
        'name'        => $request->name,
        'category_id' => $request->category_id,
        'color_id'    => $request->color_id,
        'size_id'     => $request->size_id,
        'qty'         => $request->qty,
        'price'       => $request->price,
        'image'       => $webpName,
    ]);

    return redirect('/admin/products')->with('success', 'Product created successfully');
}


    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::all(),
            'colors'     => Color::all(),
            'sizes'      => Size::all(),
        ]);
    }

   public function update(Request $request, Product $product)
{
    $request->validate([
        'name'        => 'required',
        'category_id' => 'required',
        'color_id'    => 'required',
        'size_id'     => 'required',
        'qty'         => 'required|integer',
        'price'       => 'required|numeric',
        'image'       => 'nullable|mimes:jpg,png,jpeg'
    ]);

    $manager = new ImageManager(new Driver());

    $webpName = $product->image;

    if ($request->hasFile('image')) {

        if ($product->image) {
            Storage::delete('products/' . $product->image);
        }

        $image = $request->file('image');
        $webpName = time().'.webp';

        $img = $manager->read($image->getRealPath())->toWebp(70);

        Storage::put('products/'.$webpName, $img);
    }

    $product->update([
        'name'        => $request->name,
        'category_id' => $request->category_id,
        'color_id'    => $request->color_id,
        'size_id'     => $request->size_id,
        'qty'         => $request->qty,
        'price'       => $request->price,
        'image'       => $webpName,
    ]);

    return redirect('/admin/products')->with('success', 'Product updated successfully');
}


    public function destroy(Product $product)
    {
        Storage::delete('public/products/' . $product->image);
        $product->delete();

        return back()->with('success', 'Product deleted');
    }
}
