<?php

namespace App\Http\Controllers\Admin;

use App\Models\BestSell;
use App\Models\Book;
use App\Models\Brand;
use App\Models\Country;
use App\Models\ProductReview;
use Exception;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{


    public function index(?int $id = null)
    {
        $searchValue = request()->query("search", null);

        $editItem = null;
        if (!is_null($id)) {
            $editItem = Product::with('category')->findOrFail($id);
        }
        
        $categories = Category::where('is-active','=',true)->get();
        $brands = Brand::all();

        if ($searchValue != null) {
            $products = Product::with(['category','brand'])->where("name", "like", "%" . $searchValue . "%")->orderBy('id', 'desc')->simplePaginate(3)->appends(request()->only('search'));
        } else {
            $products = Product::with(['category','brand'])->orderBy('id', 'desc')->simplePaginate(3)->appends(request()->only('search'));
        }

        // return response()->json($products);

        return view('admin.productView', compact(['categories', 'products', 'editItem','brands']));
    }



    public function store(Request $request, ?int $id = null)
    {
        $validationRules = [
            'name' => 'required',
            'category_id' => 'required',
            'brand_id' => 'required',
        ];

        if ($id == null || $request->hasFile('picture')) {
            $validationRules['picture'] = 'required|image|mimes:jpeg,jpg,png,gif,webp,svg';
        }

        $request->validate($validationRules);
        $data = $request->only(['name','sort_description','description', 'category_id', 'brand_id']);
        if (!is_null($id)) {
            $currentEditUser = Product::findOrFail($id);
            try {
                if ($request->hasFile('picture')) {
                    //delete if user already have profile picture...
                    if ($currentEditUser->picture != null) {
                        Storage::delete($currentEditUser->picture);
                    }
                    $path = $request->file('picture')->store('thum');
                    $data['picture'] = $path;
                }
                Product::where('id', $id)->update($data);
                return redirect()->route('admin.book', ['page' => request()->query('page'), 'search' => request()->query('search')])->with('success', 'Successfully Product Updated!');
            } catch (Exception $e) {
                Log::error("this message is from : " . __CLASS__ . "Line is : " . __LINE__ . " messages is " . $e->getMessage());
                return redirect()->route('error');
            }
        }

        try {
            if ($request->hasFile('picture')) {
                $path = $request->file('picture')->store('thum');
                $data['picture'] = $path;
            }
            //creating product
            $product = Product::create($data);

            return redirect()->back()->with('success', 'Successfully Product Created!');
        } catch (Exception $e) {
            Log::error("this message is from : " . __CLASS__ . "Line is : " . __LINE__ . " messages is " . $e->getMessage());
            return redirect()->route('error');
        }
    }

    public function destroy(int $id)
    {
        try {

            $deleteBook = Product::findOrFail($id);
            // Delete main product picture
            if ($deleteBook->picture) {
                Storage::delete($deleteBook->picture);
            }
            $deleteBook->delete();
            return redirect()->route('admin.book')->with('success', 'Successfully Product Deleted!');
        } catch (Exception $e) {
            Log::error("this message is from: " . __CLASS__ . " Line: " . __LINE__ . " message: " . $e->getMessage());
            return redirect()->route('error');
        }
    }

    public function toggleToFeature(Request $request, int $id){

        $product = Product::findOrFail($id);

        if($product->feature){
            $product->feature = false;
        }else{
            $product->feature = true;
        }
        $product->save();
    
        return redirect()->route('admin.book',['page'=>request()->query('page'),'search'=>request()->query('search')])->with('success',"Updated Featured Product!");
    }

    public function allProductReview(int $id=null){

        if($id){
            $reviews = ProductReview::with('product')->where('product_id',$id)->latest()->simplePaginate(10);
        }else{
            $reviews = ProductReview::with('product')->latest()->simplePaginate(10);
        }

        return view('admin.productReview',compact('reviews'));
    }

    public function deleteProductReview($id){

        $review = ProductReview::findOrFail($id);
        try{
            $review->delete();
            return redirect()->route('admin.product.review')->with('success',"Successfully Deleted Review");
        }catch (Exception $e) {
            Log::error("this message is from: " . __CLASS__ . " Line: " . __LINE__ . " message: " . $e->getMessage());
            return redirect()->route('error');
        }
    }

    



}
