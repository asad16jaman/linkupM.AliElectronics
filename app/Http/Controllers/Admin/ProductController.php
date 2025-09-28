<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\ProductReview;
use Exception;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{


    public function index(?int $id = null)
    {
        $searchValue = request()->query("search", null);

        $editItem = null;
        if (!is_null($id)) {
            $editItem = Product::with('category')->findOrFail($id);
        }

        $categories = Category::where('is-active', '=', true)->get();
        $brands = Brand::all();

        if ($searchValue != null) {
            $products = Product::with(['category', 'brand'])->where("name", "like", "%" . $searchValue . "%")->orderBy('id', 'desc')->simplePaginate(3)->appends(request()->only('search'));
        } else {
            $products = Product::with(['category', 'brand'])->orderBy('id', 'desc')->simplePaginate(3)->appends(request()->only('search'));
        }

        // return response()->json($products);

        return view('admin.productView', compact(['categories', 'products', 'editItem', 'brands']));
    }


    // generating qr code of a product
    public function qrCodeGenerator($uid)
    {
        $qrProduct = Product::where('uid','=',$uid)->first();
        if(!$qrProduct){
            return [
                "status" => false,
                'message' => "Product Does Not Existis."
            ];
        }
        if($qrProduct->qr_code){
            return [
                'status' => false,
                'message' => "Already Have Qr Code"
            ];
        }
        $product_url = route('product.detail', ['uid' => $uid]);
        // --- QR Code API call ---
        $qrApi = "https://api.qrserver.com/v1/create-qr-code/";
        $response = Http::withoutVerifying()->get($qrApi, [
            'data' => $product_url,
            'size' => '400x400',
        ]);
        if ($response->successful()) {

            $qrFilename = $uid . '.png';
            Storage::disk('public')->put('product_qr/' . $qrFilename, $response->body());
            return [
                'status'=> true,
                'message' => 'product_qr/' . $qrFilename
            ];
        } else {
            Log::error("QR Code API failed for product: ");
            return [
                'status' => false,
                'message' => "There is Some Problem While Generation Qr Code."
            ];
        }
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
        $data = $request->only(['name', 'sort_description', 'price', 'sell_price', 'description', 'category_id', 'brand_id']);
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

            //
            // $qrResponse = $this->qrCodeGenerator($product->uid);
            // if(!$qrResponse['status']){
            //     return redirect()->back()->with('error',$qrResponse['message'] );
            // }
            // $product->update([
            //     'qr_code' => $qrResponse['message']
            // ]);

            return redirect()->back()->with('success', 'Successfully Product Created!');
        } catch (Exception $e) {
            Log::error("this message is from : " . __CLASS__ . "Line is : " . __LINE__ . " messages is " . $e->getMessage());
            return redirect()->route('error');
        }
    }

    public function productQrGenerator($uid){
    //    $product = Product::where('uid','=',$uid)->first();
       $qrResponse = $this->qrCodeGenerator($uid);
        if(!$qrResponse['status']){
            return redirect()->back()->with('error',$qrResponse['message'] );
        }
        $product = Product::where('uid','=',$uid)->first();
        $product->update([
            'qr_code' => $qrResponse['message']
        ]);
        return redirect()->route('admin.book')->with('success', 'Successfully Added Qr Code!');
    }

    public function downloadqr($uid){

        $product = Product::where('uid' , '=' , $uid)->first();

      
        return view("admin.qr",compact('product'));
    }

    public function destroy(int $id)
    {
        try {

            $deleteBook = Product::findOrFail($id);

            // Delete main product picture
            if ($deleteBook->picture) {
                Storage::delete($deleteBook->picture);
            }

            if ($deleteBook->qr_code) {
                Storage::delete($deleteBook->qr_code);
            }

            $deleteBook->delete();
            return redirect()->route('admin.book')->with('success', 'Successfully Product Deleted!');
        } catch (Exception $e) {
            Log::error("this message is from: " . __CLASS__ . " Line: " . __LINE__ . " message: " . $e->getMessage());
            return redirect()->route('error');
        }
    }

    public function toggleToFeature(Request $request, int $id)
    {

        $product = Product::findOrFail($id);

        if ($product->feature) {
            $product->feature = false;
        } else {
            $product->feature = true;
        }
        $product->save();

        return redirect()->route('admin.book', ['page' => request()->query('page'), 'search' => request()->query('search')])->with('success', "Updated Featured Product!");
    }

    public function allProductReview(int $id = null)
    {

        if ($id) {
            $reviews = ProductReview::with('product')->where('product_id', $id)->latest()->simplePaginate(10);
        } else {
            $reviews = ProductReview::with('product')->latest()->simplePaginate(10);
        }

        return view('admin.productReview', compact('reviews'));
    }

    public function deleteProductReview($id)
    {

        $review = ProductReview::findOrFail($id);
        try {
            $review->delete();
            return redirect()->route('admin.product.review')->with('success', "Successfully Deleted Review");
        } catch (Exception $e) {
            Log::error("this message is from: " . __CLASS__ . " Line: " . __LINE__ . " message: " . $e->getMessage());
            return redirect()->route('error');
        }
    }





}
