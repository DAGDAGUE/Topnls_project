<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Slide;
use App\Models\User;
use App\Services\SpecificationService;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;


class AdminController extends Controller
{
    public function index()
    {
        $categories = Category::with(['brand', 'products'])->orderBy('created_at', 'DESC')->take(5)->get();
        return view('admin.index', compact('categories'));
    }

    //brands:

    public function brands()
    {
        $brands = Brand::orderBy('id', 'DESC')->paginate(10);
        return view('admin.brands', compact('brands'));
    }

    public function add_brand()
    {
        return view('admin.add_brand');
    }

    public function store_brand(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:brands,slug',
            'logo' => 'mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $brand = new Brand();
            $brand->name = $request->name;
            $brand->slug = Str::slug($request->name);
            
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                $file_extension = $logo->getClientOriginalExtension();
                $file_name = Carbon::now()->timestamp . '.' . $file_extension;
                
                $destinationPath = public_path('uploads/brands');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                
                $logo->move($destinationPath, $file_name);
                $brand->logo = $file_name;
            }
            
            $brand->save();
            
            Session::flash('success', 'Brand created successfully');
            return redirect()->route('admin.brands');
            
        } catch (\Exception $e) {
            Session::flash('error', 'Error creating brand: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit_brand($id)
    {
        $brand = Brand::find($id);
        return view('admin.edit_brand', compact('brand'));
    }

    public function update_brand(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:brands,slug,'.$request->id,
            'logo' => 'mimes:jpeg,png,jpg|max:2048'
        ]);

        $brand = Brand::find($request->id);
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->slug);
        
        if ($request->hasFile('logo')) {
            if(File::exists(public_path('uploads/brands').'/'.$brand->logo)) {
                File::delete(public_path('uploads/brands').'/'.$brand->logo);
            }

            $logo = $request->file('logo');
            $file_extension = $logo->getClientOriginalExtension();
            $file_name = Carbon::now()->timestamp . '.' . $file_extension;
            
            $logo->move(public_path('uploads/brands'), $file_name);
            
            $brand->logo = $file_name;
        }

        $brand->save();
        return redirect()->route('admin.brands')->with('status', 'Brand updated successfully');
    }

    public function delete_brand($id)
    {
        $brand = Brand::find($id);
        if(File::exists(public_path('uploads/brands').'/'.$brand->logo))
        {
            File::delete(public_path('uploads/brands').'/'.$brand->logo);
        }
        $brand->delete();
        return redirect()->route('admin.brands')->with('status', 'Brand deleted successfully');
    }

    public function search_brands(Request $request)
    {
        $query = $request->input('query');
        $results = Brand::where('name', 'LIKE', "{$query}%")->get()->take(8);
        return response()->json($results);
    }

    //categories:

    public function categories()
    {
        $categories = Category::orderBy('id', 'DESC')->paginate(10);
        return view('admin.categories', compact('categories'));
    }

    public function add_category()
    {
        $brands = Brand::select('id', 'name')->orderBy('name')->get();
        return view('admin.add_category', compact('brands'));
    }

    public function store_category(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug',
            'reference' => 'required|unique:categories,reference',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'mimes:jpeg,png,jpg,webp|max:2048',
            'brand_id' => 'required'
        ]);

        try {
            $category = new Category();
            $category->name = $request->name;
            $category->slug = Str::slug($request->name);
            $category->reference = $request->reference;
            $category->tagline = $request->tagline;
            $category->description = $request->description;
            $category->brand_id = $request->brand_id;


            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $file_extension = $image->getClientOriginalExtension();
                $file_name = Carbon::now()->timestamp . '.' . $file_extension;
                
                $destinationPath = public_path('uploads/categories');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                
                $image->move($destinationPath, $file_name);
                $category->image = $file_name;
            }
            
            $category->save();
            
            Session::flash('success', 'Category created successfully');
            return redirect()->route('admin.categories');
            
        } catch (\Exception $e) {
            Session::flash('error', 'Error creating category: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit_category($id)
    {
        $category = Category::find($id);
        $brands = Brand::select('id', 'name')->orderBy('name')->get();
        return view('admin.edit_category', compact('category', 'brands'));
    }

    public function update_category(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug,'.$request->id,
            'reference' => 'required|unique:categories,reference,'.$request->id,
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'mimes:jpeg,png,jpg,webp|max:2048',
            'brand_id' => 'required'
        ]);

        $category = Category::find($request->id);
        $category->name = $request->name;
        $category->slug = Str::slug($request->slug);
        $category->reference = $request->reference;
        $category->tagline = $request->tagline;
        $category->description = $request->description;
        $category->brand_id = $request->brand_id;
    
        if ($request->hasFile('image')) {
            if(File::exists(public_path('uploads/categories').'/'.$category->image)) {
                File::delete(public_path('uploads/categories').'/'.$category->image);
            }

            $image = $request->file('image');
            $file_extension = $image->getClientOriginalExtension();
            $file_name = Carbon::now()->timestamp . '.' . $file_extension;
            
            $image->move(public_path('uploads/categories'), $file_name);
            
            $category->image = $file_name;
        }

        $category->save();
        return redirect()->route('admin.categories')->with('status', 'Category updated successfully');
    }

    public function delete_category($id)
    {
        $category = Category::find($id);
        if(File::exists(public_path('uploads/categories').'/'.$category->image))
        {
            File::delete(public_path('uploads/categories').'/'.$category->image);
        }
        $category->delete();
        return redirect()->route('admin.categories')->with('status', 'Category deleted successfully');
    }

    public function search_categories(Request $request)
    {
        $query = $request->input('query');
        $results = Category::where('name', 'LIKE', "{$query}%")->get()->take(8);
        return response()->json($results);
    }

    //products:

    public function products()
    {
        $products = Product::orderBy('created_at', 'DESC')->paginate(10);
        return view('admin.products', compact('products'));
    }

    public function add_product()
    {
        $categories = Category::select('id', 'name', 'brand_id')->orderBy('name')->get();
        $brands = Brand::select('id', 'name')->orderBy('name')->get();
        return view('admin.add_product', compact('categories', 'brands'));
    }

    public function store_product(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:products,slug',
            'short_description' => 'required',
            'description' => 'required',
            'reference' => 'required',
            'image' => 'required|mimes:jpeg,png,jpg,webp|max:2048',
            'quantity' => 'required',
            'category_id' => 'required',
            'brand_id' => 'required',
            'specifications_file' => 'nullable|file|mimes:svg,csv,json,txt|max:2048',
            'features_images.*' => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::slug($request->slug);
        $product->short_description = $request->short_description;
        $product->description = $request->description;
        $product->reference = $request->reference;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;

        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $destinationPath = public_path('uploads/products');
        
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
        
            
            $image->move($destinationPath, $imageName);
            $product->image = $imageName;
        }

        
        $galleryImages = [];
        if ($request->hasFile('images')) {
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'webp'];
            $counter = 1;
        
            foreach ($request->file('images') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
            
                if (in_array($extension, $allowedExtensions)) {
                    $fileName = time().'_'.$counter.'.'.$extension;
                    $destinationPath = public_path('uploads/products/gallery');
                
                    
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }
                
                    
                    $file->move($destinationPath, $fileName);
                    $galleryImages[] = $fileName;
                    $counter++;
                }
            }
        }

        $product->images = implode(',', $galleryImages);
        
        // Handle features images upload
        $featuresImages = [];
        if ($request->hasFile('features_images')) {
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'webp'];
            $counter = 1;
        
            foreach ($request->file('features_images') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
            
                if (in_array($extension, $allowedExtensions)) {
                    $fileName = time().'_feature_'.$counter.'.'.$extension;
                    $destinationPath = public_path('uploads/products/features');
                
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }
                
                    $file->move($destinationPath, $fileName);
                    $featuresImages[] = $fileName;
                    $counter++;
                }
            }
        }
        $product->features_images = implode(',', $featuresImages);
        
        // Handle specifications file upload
        if ($request->hasFile('specifications_file')) {
            $specFile = $request->file('specifications_file');
            $specFileName = time().'_specs_'.$specFile->getClientOriginalName();
            $specDestinationPath = public_path('uploads/products/specifications');
            
            if (!file_exists($specDestinationPath)) {
                mkdir($specDestinationPath, 0777, true);
            }
            
            $specFile->move($specDestinationPath, $specFileName);
            $product->specifications_file = $specFileName;
            
            // Process the specifications file
            $this->processSpecificationsFile($product, $specDestinationPath . '/' . $specFileName);
        }
        
        // Handle datasheet file upload
        if ($request->hasFile('datasheet_file')) {
            $datasheetFile = $request->file('datasheet_file');
            $datasheetFileName = time().'_datasheet_'.$datasheetFile->getClientOriginalName();
            $datasheetDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($datasheetDestinationPath)) {
                mkdir($datasheetDestinationPath, 0777, true);
            }
            $datasheetFile->move($datasheetDestinationPath, $datasheetFileName);
            $product->datasheet_file = $datasheetFileName;
        }

        // Handle manual file upload
        if ($request->hasFile('manual_file')) {
            $manualFile = $request->file('manual_file');
            $manualFileName = time().'_manual_'.$manualFile->getClientOriginalName();
            $manualDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($manualDestinationPath)) {
                mkdir($manualDestinationPath, 0777, true);
            }
            $manualFile->move($manualDestinationPath, $manualFileName);
            $product->manual_file = $manualFileName;
        }

        // Handle certificates file upload
        if ($request->hasFile('certificates_file')) {
            $certFile = $request->file('certificates_file');
            $certFileName = time().'_certificates_'.$certFile->getClientOriginalName();
            $certDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($certDestinationPath)) {
                mkdir($certDestinationPath, 0777, true);
            }
            $certFile->move($certDestinationPath, $certFileName);
            $product->certificates_file = $certFileName;
        }

        // Handle images zip file upload
        if ($request->hasFile('images_zip_file')) {
            $zipFile = $request->file('images_zip_file');
            $zipFileName = time().'_images_'.$zipFile->getClientOriginalName();
            $zipDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($zipDestinationPath)) {
                mkdir($zipDestinationPath, 0777, true);
            }
            $zipFile->move($zipDestinationPath, $zipFileName);
            $product->images_zip_file = $zipFileName;
        }
        
        $product->save();

        Session::flash('success', 'Product created successfully');
        return redirect()->route('admin.products');
    }

    public function edit_product($id)
    {
        $product = Product::find($id);
        $categories = Category::select('id', 'name', 'brand_id')->orderBy('name')->get();
        $brands = Brand::select('id', 'name')->orderBy('name')->get();
        return view('admin.edit_product', compact('product', 'categories', 'brands'));
    }

    public function update_product(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'name' => 'required',
            'slug' => 'required|unique:products,slug,'.$request->id,
            'short_description' => 'required',
            'description' => 'required',
            'reference' => 'required',
            'quantity' => 'required',
            'image' => 'mimes:jpeg,png,jpg,webp|max:2048',
            'category_id' => 'required',
            'brand_id' => 'required',
            'specifications_file' => 'nullable|file|mimes:svg,csv,json,txt|max:2048',
            'features_images.*' => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product = Product::find($request->id);
        $product->name = $request->name;
        $product->slug = Str::slug($request->slug);
        $product->short_description = $request->short_description;
        $product->description = $request->description;
        $product->reference = $request->reference;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;

        
        if ($request->hasFile('image')) {
        
            if ($product->image && file_exists(public_path('uploads/products/'.$product->image))) {
                unlink(public_path('uploads/products/'.$product->image));
            }

            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $destinationPath = public_path('uploads/products');
        
        
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
     
            $image->move($destinationPath, $imageName);
            $product->image = $imageName;
        }

    
        $galleryImages = $product->images ? explode(',', $product->images) : [];
    
        if ($request->hasFile('images')) {
            foreach ($galleryImages as $oldImage) {
                if (file_exists(public_path('uploads/products/gallery/'.$oldImage))) {
                    unlink(public_path('uploads/products/gallery/'.$oldImage));
                }
            }
        
            $galleryImages = []; 
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'webp'];
            $counter = 1;
        
            foreach ($request->file('images') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
            
                if (in_array($extension, $allowedExtensions)) {
                    $fileName = time().'_'.$counter.'.'.$extension;
                    $destinationPath = public_path('uploads/products/gallery');
                
                
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }
                
                
                    $file->move($destinationPath, $fileName);
                    $galleryImages[] = $fileName;
                    $counter++;
                }
            }
        }
    
    
        $product->images = implode(',', $galleryImages);
        
        // Handle features images upload
        $featuresImages = $product->features_images ? explode(',', $product->features_images) : [];
        
        if ($request->hasFile('features_images')) {
            // Delete old features images
            foreach ($featuresImages as $oldImage) {
                if (file_exists(public_path('uploads/products/features/'.$oldImage))) {
                    unlink(public_path('uploads/products/features/'.$oldImage));
                }
            }
            
            $featuresImages = [];
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'webp'];
            $counter = 1;
        
            foreach ($request->file('features_images') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
            
                if (in_array($extension, $allowedExtensions)) {
                    $fileName = time().'_feature_'.$counter.'.'.$extension;
                    $destinationPath = public_path('uploads/products/features');
                
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }
                
                    $file->move($destinationPath, $fileName);
                    $featuresImages[] = $fileName;
                    $counter++;
                }
            }
        }
        $product->features_images = implode(',', $featuresImages);
        
        // Handle specifications file upload
        if ($request->hasFile('specifications_file')) {
            // Delete old specifications file if exists
            if ($product->specifications_file && file_exists(public_path('uploads/products/specifications/'.$product->specifications_file))) {
                unlink(public_path('uploads/products/specifications/'.$product->specifications_file));
            }
            
            $specFile = $request->file('specifications_file');
            $specFileName = time().'_specs_'.$specFile->getClientOriginalName();
            $specDestinationPath = public_path('uploads/products/specifications');
            
            if (!file_exists($specDestinationPath)) {
                mkdir($specDestinationPath, 0777, true);
            }
            
            $specFile->move($specDestinationPath, $specFileName);
            $product->specifications_file = $specFileName;
            
            // Process the specifications file
            $this->processSpecificationsFile($product, $specDestinationPath . '/' . $specFileName);
        }
        
        // Handle datasheet file upload
        if ($request->hasFile('datasheet_file')) {
            // Delete old datasheet file if exists
            if ($product->datasheet_file && file_exists(public_path('uploads/products/resources/'.$product->datasheet_file))) {
                unlink(public_path('uploads/products/resources/'.$product->datasheet_file));
            }
            $datasheetFile = $request->file('datasheet_file');
            $datasheetFileName = time().'_datasheet_'.$datasheetFile->getClientOriginalName();
            $datasheetDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($datasheetDestinationPath)) {
                mkdir($datasheetDestinationPath, 0777, true);
            }
            $datasheetFile->move($datasheetDestinationPath, $datasheetFileName);
            $product->datasheet_file = $datasheetFileName;
        }

        // Handle manual file upload
        if ($request->hasFile('manual_file')) {
            // Delete old manual file if exists
            if ($product->manual_file && file_exists(public_path('uploads/products/resources/'.$product->manual_file))) {
                unlink(public_path('uploads/products/resources/'.$product->manual_file));
            }
            $manualFile = $request->file('manual_file');
            $manualFileName = time().'_manual_'.$manualFile->getClientOriginalName();
            $manualDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($manualDestinationPath)) {
                mkdir($manualDestinationPath, 0777, true);
            }
            $manualFile->move($manualDestinationPath, $manualFileName);
            $product->manual_file = $manualFileName;
        }

        // Handle certificates file upload
        if ($request->hasFile('certificates_file')) {
            // Delete old certificates file if exists
            if ($product->certificates_file && file_exists(public_path('uploads/products/resources/'.$product->certificates_file))) {
                unlink(public_path('uploads/products/resources/'.$product->certificates_file));
            }
            $certFile = $request->file('certificates_file');
            $certFileName = time().'_certificates_'.$certFile->getClientOriginalName();
            $certDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($certDestinationPath)) {
                mkdir($certDestinationPath, 0777, true);
            }
            $certFile->move($certDestinationPath, $certFileName);
            $product->certificates_file = $certFileName;
        }

        // Handle images zip file upload
        if ($request->hasFile('images_zip_file')) {
            // Delete old images zip file if exists
            if ($product->images_zip_file && file_exists(public_path('uploads/products/resources/'.$product->images_zip_file))) {
                unlink(public_path('uploads/products/resources/'.$product->images_zip_file));
            }
            $zipFile = $request->file('images_zip_file');
            $zipFileName = time().'_images_'.$zipFile->getClientOriginalName();
            $zipDestinationPath = public_path('uploads/products/resources');
            if (!file_exists($zipDestinationPath)) {
                mkdir($zipDestinationPath, 0777, true);
            }
            $zipFile->move($zipDestinationPath, $zipFileName);
            $product->images_zip_file = $zipFileName;
        }
        
        $product->save();
    
        Session::flash('success', 'Product updated successfully');
        return redirect()->route('admin.products');
    }

    public function GenerateProductThumbnailsImage($image, $imageName)
    {    
        $destinationPathThumbnail = public_path('uploads/products/thumbnails');
        $destinationPath = public_path('uploads/products');
        
        // Create directories if they don't exist
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }
        if (!file_exists($destinationPathThumbnail)) {
            mkdir($destinationPathThumbnail, 0777, true);
        }

        try {
            $img = Image::make($image->getRealPath());

            $img->fit(540, 689, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath . '/' . $imageName, 80);

            $thumbnail = Image::make($image->getRealPath());
            
            $thumbnail->fit(124, 124, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPathThumbnail . '/' . $imageName, 80);

        } catch (\Exception $e) {
            throw new \Exception('Error processing image: ' . $e->getMessage());
        }
    }

    public function delete_product($id)
    {
        $product = Product::find($id);
        if(File::exists(public_path('uploads/products').'/'.$product->image))
        {
            File::delete(public_path('uploads/products').'/'.$product->image);
        }
        if(File::exists(public_path('uploads/products/gallery').'/'.$product->images))
        {
            File::delete(public_path('uploads/products/gallery').'/'.$product->images);
        }
        foreach(explode(',', $product->images) as $image)
        {
            if(File::exists(public_path('uploads/products').'/'.$image))
            {
                File::delete(public_path('uploads/products').'/'.$image);
            }
            if(File::exists(public_path('uploads/products/gallery').'/'.$image))
            {
                File::delete(public_path('uploads/products/gallery').'/'.$image);
            }
        }
        $product->delete();
        return redirect()->route('admin.products')->with('status', 'Product deleted successfully');
    }

    //Sliders:
    public function slides()
    {
        $slides = Slide::orderBy('id' , 'DESC')->paginate(12);
        return view('admin.slides', compact('slides'));
    }


    public function add_slide()
    { 
        return view('admin.add_slide');
    }


    public function store_slide(Request $request)
    {
        $request->validate([
            'tagline' => 'required',
            'title' => 'required',
            'subtitle' => 'required',
            'link' => 'required',
            'image' => 'required|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required',
        ]);

        try {
            $slide = new Slide();
            $slide->tagline = $request->tagline;
            $slide->title = $request->title;
            $slide->subtitle = $request->subtitle;
            $slide->link = $request->link;
            $slide->status = $request->status;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'_'.$image->getClientOriginalName();
                $destinationPath = public_path('uploads/slides');
            
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
            
                $image->move($destinationPath, $imageName);
                $slide->image = $imageName;
            }

            $slide->save();

            Session::flash('success', 'Slide created successfully');
            return redirect()->route('admin.slides');
            
        } catch (\Exception $e) {
            Session::flash('error', 'Error creating slide: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }


    public function edit_slide($id)
    {
        $slide = Slide::find($id);
        return view('admin.edit_slide', compact('slide'));
    }


    public function update_slide(Request $request)
    {
        $request->validate([
            'tagline' => 'required',
            'title' => 'required',
            'subtitle' => 'required',
            'link' => 'required',
            'image' => 'mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required',
        ]);

        $slide = Slide::find($request->id);
        $slide->tagline = $request->tagline;
        $slide->title = $request->title;
        $slide->subtitle = $request->subtitle;
        $slide->link = $request->link;
        $slide->status = $request->status;
    
        if ($request->hasFile('image')) {
            if(File::exists(public_path('uploads/slides').'/'.$slide->image)) {
                File::delete(public_path('uploads/slides').'/'.$slide->image);
            
        }

        $image = $request->file('image');
        $file_extension = $image->getClientOriginalExtension();
        $file_name = Carbon::now()->timestamp . '.' . $file_extension;
        
        $image->move(public_path('uploads/slides'), $file_name);
        
        $slide->image = $file_name;
        }

        $slide->save();
        return redirect()->route('admin.slides')->with('status', 'Slide updated successfully !!');
    }

    public function GenerateSlideThumbnailsImage($image, $imageName)
    {    
        $destinationPathThumbnail = public_path('uploads/slides/thumbnails');
        $destinationPath = public_path('uploads/slides');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }
        if (!file_exists($destinationPathThumbnail)) {
            mkdir($destinationPathThumbnail, 0777, true);
        }

        try {
            $img = Image::make($image->getRealPath());

            $img->fit(540, 689, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath . '/' . $imageName, 80);

            $thumbnail = Image::make($image->getRealPath());
            
            $thumbnail->fit(124, 124, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPathThumbnail . '/' . $imageName, 80);

        } catch (\Exception $e) {
            throw new \Exception('Error processing image: ' . $e->getMessage());
        }
    }

    public function delete_slide($id)
    {
        $slide = Slide::find($id);
        if(File::exists(public_path('uploads/slides').'/'.$slide->image))
        {
            File::delete(public_path('uploads/slides').'/'.$slide->image);
        }
        $slide->delete();
        return redirect()->route('admin.slides')->with('status', 'Slide deleted successfully !!');
    }

    //Contacts:
    public function contacts()
    {
        $contacts = Contact::orderBy('created_at','DESC')->paginate(10);
        return view('admin.contacts',compact('contacts'));
    }
    
    public function delete_contact($id)
    {
        $contact = Contact::find($id);
        $contact->delete();
        return redirect()->route('admin.contacts')->with('success','Message Deleted Successfuly !!');
    }


    //Users:
    public function users()
    {
        $users = User::where('utype', 'USR')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function delete_user($id)
    {
        if (auth()->id() == $id) {
            return redirect()->back()->with('status', 'You cannot delete yourself!');
        }
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('status', 'User deleted successfully!');
    }

    public function search_users(Request $request)
    {
        $query = $request->input('query');
        $results = User::where('utype', 'USR')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "{$query}%")
                  ->orWhere('email', 'LIKE', "{$query}%");
            })
            ->take(8)
            ->get();
        return response()->json($results);
    }

    //search:
    public function search(Request $request)
    {
        $query = $request->input('query');
        $results = Product::where('name', 'LIKE', "{$query}%")->get()->take(8);
        return response()->json($results);
    }
    
    
     //  Process specifications file and extract data :
     
    private function processSpecificationsFile($product, $filePath)
    {
        $specService = new SpecificationService();
        $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
        $fileContent = file_get_contents($filePath);
        
        $specifications = [];
        
        switch (strtolower($fileExtension)) {
            case 'svg':
                $specifications = $specService->parseSvgSpecifications($fileContent);
                break;
            case 'csv':
                $specifications = $specService->parseCsvSpecifications($fileContent);
                break;
            case 'json':
                $specifications = $specService->parseJsonSpecifications($fileContent);
                break;
            case 'txt':
                // For text files, try to parse as CSV first, then as simple key-value pairs
                $specifications = $specService->parseCsvSpecifications($fileContent);
                if (empty($specifications)) {
                    $specifications = $this->parseTextSpecifications($fileContent);
                }
                break;
        }
        
        if (!empty($specifications)) {
            $product->setSpecificationsArray($specifications);
        }
    }
    
    
     // Parse simple text specifications :
     
    private function parseTextSpecifications($content)
    {
        $specifications = [];
        $lines = explode("\n", $content);
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line)) {
                if (strpos($line, ':') !== false) {
                    $parts = explode(':', $line, 2);
                    if (count($parts) == 2) {
                        $specifications[] = [
                            'property' => trim($parts[0]),
                            'value' => trim($parts[1])
                        ];
                    }
                } elseif (strpos($line, '=') !== false) {
                    $parts = explode('=', $line, 2);
                    if (count($parts) == 2) {
                        $specifications[] = [
                            'property' => trim($parts[0]),
                            'value' => trim($parts[1])
                        ];
                    }
                }
            }
        }
        
        return $specifications;
    }

    
     // Download product resource file (datasheet, manual, certificates, images zip) :
     
    public function downloadProductResource(Product $product, $type)
    {
        $fieldMap = [
            'datasheet' => 'datasheet_file',
            'manual' => 'manual_file',
            'certificates' => 'certificates_file',
            'images' => 'images_zip_file',
        ];

        if (!isset($fieldMap[$type]) || !$product->{$fieldMap[$type]}) {
            abort(404);
        }

        $filePath = public_path('uploads/products/resources/' . $product->{$fieldMap[$type]});
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath);
    }
}
