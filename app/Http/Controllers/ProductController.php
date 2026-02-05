<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products= Product::all();

        return view('products.index',compact('products'));
    }
    public function search(Request $request)
    {
        $query = $request->query('query');

        if ($query == '') {
            return response()->json(Product::all());
        }

        $products = Product::where('name', 'LIKE', "%$query%")
            ->orWhere('price', 'LIKE', "%$query%")
            ->orWhere('quantity', 'LIKE', "%$query%")
            ->get();

        return response()->json($products);
    }
    public function create()
    {
        return view('products.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'image'    => 'nullable|image|mimes:jpg,png,jpeg|max:1024',
            'cropped_image'=>'nullable|string',
        ]);

        $imageName=null;

        if($request->cropped_image){
            $image=$request->cropped_image;
            $image=str_replace('data:image/png;base64,','',$image);
            $image=str_replace(' ','+',$image);

            $imageName='product_'.Str::random(10).'.png';
            Storage::disk('public')->put('products/'.$imageName,base64_decode($image));

        }
        Product::create([
            'name'     => $request->name,
            'price'    => $request->price,
            'quantity' => $request->quantity,
            'image'=>$imageName
        ]);

        return redirect()
                ->route('products.index')
                ->with('success', 'Product added successfully!');
    }
}
