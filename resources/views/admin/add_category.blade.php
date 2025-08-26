@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                                    <h3>Category infomation</h3>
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
                                            <a href="{{ route('admin.categories') }}">
                                                <div class="text-tiny">Categories</div>
                                            </a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <div class="text-tiny">New Category</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- new-category -->
                                <div class="wg-box">
                                    <form class="form-new-product form-style-1" action="{{ route('admin.store_category') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <fieldset class="name">
                                            <div class="body-title">Category Name <span class="tf-color-1">*</span></div>
                                            <input class="flex-grow" type="text" placeholder="Category name" name="name"
                                                tabindex="0" value="{{ old('name') }}" aria-required="true" required="">
                                        </fieldset>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror  
                                        <fieldset class="name">
                                            <div class="body-title">Category Slug <span class="tf-color-1">*</span></div>
                                            <input class="flex-grow" type="text" placeholder="Category Slug" name="slug"
                                                tabindex="0" value="{{ old('slug') }}" aria-required="true" required="">
                                        </fieldset>
                                        @error('slug')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <fieldset class="name">
                                            <div class="body-title">Category Reference <span class="tf-color-1">*</span></div>
                                            <input class="flex-grow" type="text" placeholder="Category Reference" name="reference"
                                                tabindex="0" value="{{ old('reference') }}" aria-required="true" required="">
                                        </fieldset>
                                        @error('reference')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <fieldset class="name">
                                            <div class="body-title">Category Tagline</div>
                                            <input class="flex-grow" type="text" placeholder="Category Tagline" name="tagline"
                                                tabindex="0" value="{{ old('tagline') }}">
                                        </fieldset>
                                        @error('tagline')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <fieldset class="name">
                                            <div class="body-title">Category Description</div>
                                            <textarea class="flex-grow" placeholder="Category Description" name="description" rows="4"
                                                tabindex="0">{{ old('description') }}</textarea>
                                        </fieldset>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <fieldset>
                                            <div class="body-title">Brand <span class="tf-color-1">*</span></div>
                                            <select class="flex-grow" name="brand_id" required>
                                                <option value="">Select Brand</option>
                                                @foreach ($brands as $brand)
                                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                        @error('brand_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <fieldset>
                                            <div class="body-title">Upload Image <span class="tf-color-1">*</span>
                                            </div>
                                            <div class="upload-image flex-grow">
                                                <div class="item" id="imgpreview" style="display:none">
                                                    <img src="upload-1.html" class="effect8" alt="">
                                                </div>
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
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <div class="bot">
                                            <div></div>
                                            <button class="tf-button w208" type="submit">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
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

            $("input[name='name']").on('input', function() {
                $("input[name='slug']").val(stringToSlug($(this).val()));
            });
        });

        function stringToSlug(str) {
            return str
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    </script>
@endpush