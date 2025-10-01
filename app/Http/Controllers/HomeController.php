<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Authmessage;
use App\Models\Category;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Mision;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Service;
use App\Models\Servicemessage;
use App\Models\Slider;
use App\Models\WelcomeNode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    //
    public function index(){

        $sliders = Slider::all();
        $categories = Category::latest()->take(6)->get();
        $products = Product::latest()->take(8)->get();
        $clients = Client::all();
        $wellcome = WelcomeNode::first();
        $chairman = Authmessage::first();
        return view('user.home',compact('sliders','categories','products','clients','chairman','wellcome'));
    }

    public function contact(){
        
        return view('user.contact');
    }

    public function storeContact(Request $request){
        $request->validate([
            'name' => 'required|min:3',
            'phone' => 'required',
            'email' => 'nullable|email',
            'subject' => 'required',
            'message' => "required"
        ]);
        $data = $request->only(['name','phone','email','subject','message']);
        try{
            Contact::create($data);
            return redirect()->back()->with('success',"Message Sent...");
        }catch(\Exception $e){
            return redirect()->back()->with('error',"There is a Problem");
        }
    }

    public function allProducts(string $catname=null){

        $categories = Category::all();
        $searchVal = request()->query('search',null);

        if($searchVal){
            $allProduct = Product::where('name','like','%'.$searchVal.'%')->latest()->simplePaginate(9)->appends(request()->only('search'));
        }else if($catname != null){
            $cat = Category::where('name','like',"%".$catname."%")->first();
            $allProduct = Product::where('category_id',$cat->id)->latest()->simplePaginate(9);
        }else{
             $allProduct = Product::latest()->simplePaginate(9);
        }
        return view('user.shop',compact('categories','allProduct'));
    }

    public function productDetailView(string $uid){

        $product = Product::with(['brand','category','review'])->where('uid',$uid)->first();
        // return response()->json($product);
        if($product){
            return view('user.detailView',compact('product'));
        }else{
            return redirect()->back();
        }
        

    }

    public function storeProductReview(Request $request,string $uid){

        $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'review' => 'required|min:10',
    ]);

     if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator) 
            ->withInput() 
            ->with('p_review', true);
        }
        $data = $request->only(['product_id','review','name','email']);
        ProductReview::create($data);
        return redirect()->route('product.detail',['uid'=>$uid])->with('success',"Seccessfully Stored Review...!")->with('p_review',true);

    }
    public function companyAbout(){
        $aboutdetail = About::first();
        return view('user.about',compact('aboutdetail'));
    }

    public function misionVision() {
        $mision = Mision::first();
        return view('user.mission',compact(['mision']));
    }

    public function chairmanMessage(){
        $ch_message = Authmessage::first();
        return view('user.chairmanMsg',compact('ch_message'));

    }

    public function services(string $uid){
        $service = Service::where('uid',$uid)->first();
        return view('user.service',compact('service'));
    }

    public function serviceContactMessate(Request $request,string $uid){
        $request->validate([
            'name'=>'required',
            'phone' => 'required',
            'subject' => 'required|min:10',
            'message' => 'required|min:20'
        ]);
        $data = $request->only(['name','phone','subject','message','service_id']);
        try{
            Servicemessage::create($data);
            return redirect()->back()->with('success','Your Message Sent. We Will Contact You.');
        }catch(\Exception $e){
            return redirect()->back()->with('error',"There is a problem. Try Again.");
        }
       
    }

    public function allfaq(){
        $allFaqs = Faq::latest()->get();
        return view('user.faqs',compact('allFaqs'));
    }

    public function downloadCompanyQr(){
        return response()->download('assets/companyqr/Company.png');
    }



}
