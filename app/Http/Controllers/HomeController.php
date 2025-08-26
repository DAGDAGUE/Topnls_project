<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Slide;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function main()
    {
        session()->forget('current_brand');
        $brands = Brand::all();
        return view('main', compact('brands'));
    }

    public function index()
    {
        session()->forget('current_brand');
        $brands = Brand::all();
        $categories = Category::all();
        $products = Product::all();
        $slides = Slide::all();
        return view('dashboard.index', compact('brands', 'categories', 'products', 'slides'));
    }

    public function about()
    {
        $brand = session('current_brand');
        return view('dashboard.about', compact('brand'));
    }

    public function contact()
    {
        $brand = session('current_brand');
        return view('dashboard.contact', compact('brand'));
    }

    public function store_contact(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits:10',
            'company' => 'required|max:100',
            'industry' => 'required|max:100',
            'subject' => 'required|max:100',
            'message' => 'required',
        ]);

        $contact = new Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->company = $request->company;
        $contact->industry = $request->industry;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();
        return redirect()->back()->with('success','Your Message has Sent Successfuly !!');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $results = Product::where('name', 'LIKE', "{$query}%")->get()->take(8);
        return response()->json($results);
    }

    public function topNetDashboard()
    {
        $brand = Brand::where('name', 'TopNet')->first();
        session(['current_brand' => $brand]);
        $categories = Category::where('brand_id', $brand->id)->get();
        $categoryIds = $categories->pluck('id');
        $products = Product::whereIn('category_id', $categoryIds)->get();
        $slides = Slide::all();
        return view('dashboard.index', compact('brand', 'categories', 'products', 'slides'));
    }

    public function topLinkDashboard()
    {
        $brand = Brand::where('name', 'TopLink')->first();
        session(['current_brand' => $brand]);
        $categories = Category::where('brand_id', $brand->id)->get();
        $categoryIds = $categories->pluck('id');
        $products = Product::whereIn('category_id', $categoryIds)->get();
        $slides = Slide::all();
        return view('dashboard.index', compact('brand', 'categories', 'products', 'slides'));
    }

    public function topSatDashboard()
    {
        $brand = Brand::where('name', 'TopSat')->first();
        session(['current_brand' => $brand]);
        $categories = Category::where('brand_id', $brand->id)->get();
        $categoryIds = $categories->pluck('id');
        $products = Product::whereIn('category_id', $categoryIds)->get();
        $slides = Slide::all();
        return view('dashboard.index', compact('brand', 'categories', 'products', 'slides'));
    }

    public function product_details($brand_slug, $product_slug)
    {
        $product = Product::where('slug', $product_slug)->firstOrFail();
        $brand = session('current_brand');
        return view('dashboard.product_detailes', compact('product', 'brand'));
    }

    public function products($brand_slug, $category_slug)
    {
        $brand = Brand::where('slug', $brand_slug)->firstOrFail();
        session(['current_brand' => $brand]);
        $category = Category::where('slug', $category_slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->get();
        return view('dashboard.products', compact('brand', 'category', 'products'));
    }


}
