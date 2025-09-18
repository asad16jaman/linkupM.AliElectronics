<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    //

    public function index(Request $request, ?int $id = null)
    {
        $editbrand = null;
        if ($id != null) {
            $editbrand = Brand::findOrFail($id);
        }
        $searchValue = $request->query("search", null);
        if ($searchValue != null) {
            $allbrands = Brand::where("name", "like", "%" . $searchValue . "%")->orderBy('id', 'desc')->simplePaginate(10);
        } else {
            $allbrands = Brand::orderBy('id', 'desc')->simplePaginate(10);
        }
        return view('admin.brand', compact('allbrands', 'editbrand'));
    }


    public function store(Request $request, ?int $id = null)
    {
        $validationRules = [
            'name'=> 'required'
        ];
    //    'dimensions:width=260,height=150'
        if($request->hasFile('logo')){
            $validationRules['logo'] = [
                                'required',
                                // 'image',
                                'mimes:jpeg,jpg,png,gif,webp,svg,avif'
                            ];
        }

        $request->validate($validationRules);
        $data = $request->only(['name','description']);
        if ($id != null) {
            //edit catagory
            $currentEditUser = Brand::findOrFail($id);
            try{
                if ($request->hasFile('logo')) {

                    //delete if user already have profile picture...
                    if ($currentEditUser->logo != null) {
                        Storage::delete($currentEditUser->logo);
                    }
                    $path = $request->file('logo')->store('brand');
                    $data['logo'] = $path;
                }
                Brand::where('id', '=', $id)->update($data);
                return redirect()->route('admin.brand',['page'=>$request->query('page'),'search'=>$request->query('search')])->with("success", "Successfully Brand Updated!");
            }catch(\Exception $e){
                Log::error("this message is from : ".__CLASS__."Line is : ".__LINE__." messages is ".$e->getMessage());
                return redirect()->route('error');
            }
        }
        try{
            if ($request->hasFile('logo')) {
                $path = $request->file('logo')->store('brand');
                $data['logo'] = $path;
            }
            $data['slug'] = $data['name'].'-'.rand(1000,9999);
            Brand::create($data);
            return back()->with("success", "Successfully Brand Created!");
        }catch(\Exception $e){
            Log::error("this message is from : ".__CLASS__."Line is : ".__LINE__." messages is ".$e->getMessage());
            return redirect()->route('error');
        }
    }

    public function destroy(int $id)
    {
        $data = Brand::findOrFail($id);
        if ($data) {
            //unlink image from directory....
            try{
                if($data->hasProduct()){
                    return redirect()->route('admin.brand')->with('warning', 'This Brand Has Product First Delete Those Products');
                }else{
                    if($data->logo && Storage::exists($data->logo)){
                    Storage::delete($data->logo);
                    }
                    $data->delete();
                }
            }catch(\Exception $e){
                 Log::error("this message is from : ".__CLASS__."Line is : ".__LINE__." messages is ".$e->getMessage());
                 return redirect()->route('error');
            }
        }
        return redirect()->route('admin.brand')->with('success', 'Successfully Brand Deleted!');
    }
}
