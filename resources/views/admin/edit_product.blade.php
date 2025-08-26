@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
                            <!-- main-content-wrap -->
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                                    <h3>Add Product</h3>
                                    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                        <li>
                                            <a href="{{ route('admin.index') }}">
                                                <div class="text-tiny">Dashboard</div>
                                            </a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.products') }}">
                                                <div class="text-tiny">Products</div>
                                            </a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <div class="text-tiny">Edit product</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- form-add-product -->
                                <form class="tf-section-2 form-add-product" method="POST" enctype="multipart/form-data" action="{{ route('admin.update_product') }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                    <div class="wg-box">
                                        <fieldset class="name">
                                            <div class="body-title mb-10">Product name <span class="tf-color-1">*</span>
                                            </div>
                                            <input class="mb-10" type="text" placeholder="Enter product name"
                                                name="name" tabindex="0" value="{{ $product->name }}" aria-required="true" required="">
                                            <div class="text-tiny">Do not exceed 100 characters when entering the
                                                product name.</div>
                                        </fieldset>
                                        @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset class="name">
                                            <div class="body-title mb-10">Slug <span class="tf-color-1">*</span></div>
                                            <input class="mb-10" type="text" placeholder="Enter product slug"
                                                name="slug" tabindex="0" value="{{ $product->slug }}" aria-required="true" required="">
                                            <div class="text-tiny">Do not exceed 100 characters when entering the
                                                product name.</div>
                                        </fieldset>
                                        @error('slug')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset class="brand">
                                            <div class="body-title mb-10">Brand <span class="tf-color-1">*</span></div>
                                            <div class="select">
                                                <select class="brand-select" name="brand_id" id="brand-select">
                                                    <option value="">Choose Brand</option>
                                                    @foreach ($brands as $brand)
                                                    <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </fieldset>
                                        @error('brand_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <div class="gap22 cols">
                                            <fieldset class="category">
                                                <div class="body-title mb-10">Category <span class="tf-color-1">*</span></div>
                                                <div class="select">
                                                    <select class="category-select" name="category_id" id="category-select">
                                                        <option value="">Choose Category</option>
                                                        @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}" data-brand="{{ $category->brand_id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </fieldset>
                                            @error('category_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <fieldset class="shortdescription">
                                            <div class="body-title mb-10">Short Description <span
                                                    class="tf-color-1">*</span></div>
                                            <textarea class="mb-10 ht-150" name="short_description"
                                                placeholder="Short Description" tabindex="0" aria-required="true"
                                                required="" >{{ $product->short_description }}</textarea>
                                            <div class="text-tiny">Do not exceed 100 characters when entering the
                                                product name.</div>
                                        </fieldset>
                                        @error('short_description')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset class="name">
                                            <div class="body-title mb-10">Reference <span
                                                    class="tf-color-1">*</span></div>
                                            <input class="mb-10" type="text" placeholder="Enter Reference"
                                                name="reference" tabindex="0" value="{{ $product->reference }}" aria-required="true"
                                                required="">
                                        </fieldset>
                                        @error('reference')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        <fieldset class="name">
                                            <div class="body-title mb-10">Quantity <span
                                                    class="tf-color-1">*</span></div>
                                            <input class="mb-10" type="text" placeholder="Enter quantity"
                                                name="quantity" tabindex="0" value="{{ $product->quantity }}" aria-required="true"
                                                required="">
                                        </fieldset>
                                        @error('quantity')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset class="description">
                                            <div class="body-title mb-10">Description <span class="tf-color-1">*</span>
                                            </div>
                                            <textarea class="mb-10" name="description" placeholder="Description"
                                                tabindex="0" aria-required="true" required="">{{ $product->description }}</textarea>
                                            <div class="text-tiny">Do not exceed 100 characters when entering the
                                                product name.</div>
                                        </fieldset>
                                        @error('description')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        
                                        <fieldset>
                                            <div class="body-title">Upload image <span class="tf-color-1">*</span>
                                            </div>
                                            <div class="upload-image flex-grow">
                                                @if($product->image)
                                                <div class="item" id="imgpreview" >
                                                    <img src="{{ asset('uploads/products') }}/{{ $product->image }}"
                                                        class="effect8" alt="">
                                                </div>
                                                @endif
                                                <div id="upload-file" class="item up-load">
                                                    <label class="uploadfile" for="myFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="body-text">Drop your images here or select <span
                                                                class="tf-color">click to browse</span></span>
                                                        <input type="file" id="myFile" name="image" accept="image/*">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    
                                        <fieldset>
                                            <div class="body-title mb-10">Upload Gallery Images</div>
                                            <div class="upload-image mb-16">
                                                @if($product->images)
                                                @foreach(explode(',', $product->images) as $img)
                                                <div class="item gitems">
                                                    <img src="{{ asset('uploads/products/gallery') }}/{{ trim($img) }}" alt="">
                                                </div>
                                                @endforeach
                                                @endif
                                                <div id="gallery-preview" class="d-flex flex-wrap gap-2">
                                                </div>
                                                <div id="galUpload" class="item up-load">
                                                    <label class="uploadfile" for="gFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Drop your images here or select <span
                                                                class="tf-color">click to browse</span></span>
                                                        <input type="file" id="gFile" name="images[]" accept="image/*"
                                                            multiple="">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('images')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                    </div>
                                    <div class="wg-box">
                                        
                                        
                                        <fieldset>
                                            <div class="body-title mb-10">Upload Features Images (Optional)</div>
                                            <div class="upload-image mb-16">
                                                @if($product->features_images)
                                                @foreach(explode(',', $product->features_images) as $img)
                                                <div class="item gitems">
                                                    <img src="{{ asset('uploads/products/features') }}/{{ trim($img) }}" alt="">
                                                </div>
                                                @endforeach
                                                @endif
                                                <div id="features-preview" class="d-flex flex-wrap gap-2">
                                                </div>
                                                <div id="featuresUpload" class="item up-load">
                                                    <label class="uploadfile" for="featuresFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Drop your features images here or select <span
                                                                class="tf-color">click to browse</span></span>
                                                        <input type="file" id="featuresFile" name="features_images[]" accept="image/*"
                                                            multiple="">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('features_images')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        
                                        <fieldset>
                                            <div class="body-title mb-10">Upload Specifications File (Optional)</div>
                                            <div class="upload-image mb-16">
                                                @if($product->specifications_file)
                                                <div class="text-tiny mb-2">
                                                    <strong>Current file:</strong> {{ $product->specifications_file }}
                                                </div>
                                                @endif
                                                <div id="spec-preview" class="d-flex flex-wrap gap-2 mb-2">
                                                </div>
                                                <div id="specUpload" class="item up-load">
                                                    <label class="uploadfile" for="specFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Upload specifications file <span
                                                                class="tf-color">click to browse</span></span>
                                                        <input type="file" id="specFile" name="specifications_file" accept=".svg,.csv,.json,.txt">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('specifications_file')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        
                                        <fieldset>
                                            <div class="body-title mb-10">Upload Datasheet (PDF)</div>
                                            <div class="upload-image mb-16">
                                                @if($product->datasheet_file)
                                                <div class="text-tiny mb-2">
                                                    <strong>Current file:</strong> {{ $product->datasheet_file }}
                                                </div>
                                                @endif
                                                <div class="item up-load">
                                                    <label class="uploadfile" for="datasheetFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Upload datasheet file <span class="tf-color">click to browse</span></span>
                                                        <input type="file" id="datasheetFile" name="datasheet_file" accept="application/pdf">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('datasheet_file')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset>
                                            <div class="body-title mb-10">Upload Manual (PDF)</div>
                                            <div class="upload-image mb-16">
                                                @if($product->manual_file)
                                                <div class="text-tiny mb-2">
                                                    <strong>Current file:</strong> {{ $product->manual_file }}
                                                </div>
                                                @endif
                                                <div class="item up-load">
                                                    <label class="uploadfile" for="manualFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Upload manual file <span class="tf-color">click to browse</span></span>
                                                        <input type="file" id="manualFile" name="manual_file" accept="application/pdf">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('manual_file')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset>
                                            <div class="body-title mb-10">Upload Certificates (PDF)</div>
                                            <div class="upload-image mb-16">
                                                @if($product->certificates_file)
                                                <div class="text-tiny mb-2">
                                                    <strong>Current file:</strong> {{ $product->certificates_file }}
                                                </div>
                                                @endif
                                                <div class="item up-load">
                                                    <label class="uploadfile" for="certificatesFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Upload certificates file <span class="tf-color">click to browse</span></span>
                                                        <input type="file" id="certificatesFile" name="certificates_file" accept="application/pdf">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('certificates_file')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror

                                        <fieldset>
                                            <div class="body-title mb-10">Upload Images ZIP</div>
                                            <div class="upload-image mb-16">
                                                @if($product->images_zip_file)
                                                <div class="text-tiny mb-2">
                                                    <strong>Current file:</strong> {{ $product->images_zip_file }}
                                                </div>
                                                @endif
                                                <div class="item up-load">
                                                    <label class="uploadfile" for="imagesZipFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Upload images ZIP <span class="tf-color">click to browse</span></span>
                                                        <input type="file" id="imagesZipFile" name="images_zip_file" accept=".zip">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        @error('images_zip_file')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                        
                                        

                                            



                                        <div class="cols gap10">
                                            <button class="tf-button w-full" type="submit">Update product</button>
                                        </div>
                                    </div>
                                </form>
                                <!-- /form-add-product -->
                            </div>
                            <!-- /main-content-wrap -->
                        </div>
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            $('#myFile').on('change', function() {
                const [file] = this.files;
                if (file) {
                    $("#imgpreview img").attr("src", URL.createObjectURL(file));
                    $("#imgpreview").show();
                }
            });

            $('#gFile').on('change', function() {
                const files = this.files;
                $("#gallery-preview").empty(); // Clear previous previews
                
                $.each(files, function(key, file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $("#gallery-preview").append(`
                            <div class="item gitems" style="width: 100px; height: 100px; margin: 5px;">
                                <img src="${e.target.result}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        `);
                    }
                    reader.readAsDataURL(file);
                });
            });

            $('#specFile').on('change', function() {
                const file = this.files[0];
                $("#spec-preview").empty(); // Clear previous preview
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const fileContent = e.target.result;
                        const fileName = file.name;
                        const fileSize = (file.size / 1024).toFixed(2) + ' KB';
                        
                        $("#spec-preview").append(`
                            <div class="item" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; margin: 5px; min-width: 200px;">
                                <div style="font-weight: bold; color: #495057; margin-bottom: 4px;">${fileName}</div>
                                <div style="font-size: 12px; color: #6c757d; margin-bottom: 8px;">${fileSize}</div>
                                <div style="font-size: 11px; color: #6c757d; max-height: 100px; overflow-y: auto; background: white; padding: 8px; border-radius: 4px; border: 1px solid #e9ecef;">
                                    <pre style="margin: 0; white-space: pre-wrap; font-family: monospace;">${fileContent.substring(0, 500)}${fileContent.length > 500 ? '...' : ''}</pre>
                                </div>
                            </div>
                        `);
                    }
                    reader.readAsText(file);
                }
            });

            $('#featuresFile').on('change', function() {
                const files = this.files;
                $("#features-preview").empty(); // Clear previous previews
                
                $.each(files, function(key, file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $("#features-preview").append(`
                            <div class="item gitems" style="width: 100px; height: 100px; margin: 5px;">
                                <img src="${e.target.result}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        `);
                    }
                    reader.readAsDataURL(file);
                });
            });

            $('#datasheetFile').on('change', function()     {
                const file = this.files[0];
                $("#datasheet-preview").empty(); // Clear previous preview
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const fileContent = e.target.result;
                        const fileName = file.name;
                        const fileSize = (file.size / 1024).toFixed(2) + ' KB';
                        
                        $("#datasheet-preview").append(`
                            <div class="item" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; margin: 5px; min-width: 200px;">
                                <div style="font-weight: bold; color: #495057; margin-bottom: 4px;">${fileName}</div>
                                <div style="font-size: 12px; color: #6c757d; margin-bottom: 8px;">${fileSize}</div>
                                <div style="font-size: 11px; color: #6c757d; max-height: 100px; overflow-y: auto; background: white; padding: 8px; border-radius: 4px; border: 1px solid #e9ecef;">
                                    <pre style="margin: 0; white-space: pre-wrap; font-family: monospace;">${fileContent.substring(0, 500)}${fileContent.length > 500 ? '...' : ''}</pre>
                                </div>
                            </div>
                        `);
                    }
                    reader.readAsText(file);
                }
            });

            $('#manualFile').on('change', function() {
                const file = this.files[0];
                $("#manual-preview").empty(); // Clear previous preview
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const fileContent = e.target.result;  
                    }
                    reader.readAsText(file);
                }
            });

            $('#certificatesFile').on('change', function() {
                const file = this.files[0];
                $("#certificates-preview").empty(); // Clearprevious preview

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const fileContent = e.target.result;
                        const fileName = file.name;
                        const fileSize = (file.size / 1024).toFixed(2) + ' KB';
                        
                        $("#certificates-preview").append(` 
                            <div class="item" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; margin: 5px; min-width: 200px;">
                                <div style="font-weight: bold; color: #495057; margin-bottom: 4px;">${fileName}</div>
                                <div style="font-size: 12px; color: #6c757d; margin-bottom: 8px;">${fileSize}</div>
                                <div style="font-size: 11px; color: #6c757d; max-height: 100px; overflow-y: auto; background: white; padding: 8px; border-radius: 4px; border: 1px solid #e9ecef;">
                                    <pre style="margin: 0; white-space: pre-wrap; font-family: monospace;">${fileContent.substring(0, 500)}${fileContent.length > 500 ? '...' : ''}</pre>
                                </div>
                            </div>
                        `);
                    }
                    reader.readAsText(file);
                }
            });

            $('#imagesZipFile').on('change', function() {
                const file = this.files[0];
                $("#images-zip-preview").empty(); // Clear previous preview
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const fileContent = e.target.result;    
                    }
                    reader.readAsText(file);
                }
            });
        });
    </script>
@endpush