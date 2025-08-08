<?php

namespace App\Http\Controllers;

// use App\Http\Requests\Request;
// use App\Http\Requests;
use Illuminate\Http\Request;
// use App\Http\Requests\ProductStoreRequest;
// use App\Http\Requests\ProductUpdateRequest;
// use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Categories;
use App\Models\BCategories;
use App\Models\Price;
use App\Models\Finishing;
use App\Models\Banner;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;

class frontendController extends Controller
{
    public function index()
    {
        $idk = Categories::All()->pluck('id')->toArray();
        $Categories = Categories::All();
        $Banner = Banner::where('status', 'aktif')->get();
        // dd($idk);
        $data = [
            'Product' => Product::All(),
            'BCategories' => BCategories::All(),
            'Categories' => Categories::All(),
            'Price' => Price::All(),
            'Banner' => $Banner,
            
        ];
        return view('frontend.content.home', $data);
    }

    public function product($id)
    {
        $Product = Product::where('slug', $id)->first();
        $data = [
            'Product' => $Product,
            'Price' => Price::where('product_id', $Product->id)->get(),
            'Finishing' => Finishing::where('product_id', $Product->id)->get(),
        ];
        return view('frontend.content.product', $data);
    }

    public function categories($id)
    {
        $Categories = Categories::where('slug', $id)->first();
        $Product = Product::where('categories_id', $Categories->id)->get();

        $data = [
            'Categories' => $Categories,
            'Product' => $Product,
            'Price' => Price::all(),
        ];
        return view('frontend.content.categories', $data);
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $results = Product::where('name', 'like', "%$search%")->get();
    
        // $Categories = Categories::where('slug', $id)->first();
        // $search = Product::where('name', 'like', '%' . $id . '%')->get();
        // $title = $id;

        $data = [
            'results' => $results,
            'search' => $search,
            'Price' => Price::all(),
        ];
        return view('frontend.content.search', $data);
    }

    public function get_form($id)
    {
        // $Product = Product::findOrFail($request->id);
        $Product = Product::where('id', $id)->first();
        $Finis = Finishing::where('product_id', $Product->id)->get();
        
        return response()->json(['Finis' => $Finis]);
        // $unit = preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', '', $Product->unit);
        // $Price = Price::where('product_id', $Product->id)->get()->toArray();
        // return response()->json(['Finis' => $Finis]);
    }

    public function get_data($id)
    {
        // $Product = Product::findOrFail($request->id);
        $Product = Product::where('id', $id)->first();
        $unit = preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', '', $Product->unit);
        return response()->json(['unit' => $unit]);
    }

    public function file_store(Request $request)
    {
        $name = $request->name;
        $id_trans = date("ymd") . str_random(5) . $name;
        $image_path = $request->file('file')->storeAs('reqdesain', $id_trans.'.'.$request->file('file')->getClientOriginalExtension(), 'public');

        return response()->json(['path' => $image_path]);
    }


}
