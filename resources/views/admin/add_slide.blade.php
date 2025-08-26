@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <!-- main-content-wrap -->
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Slide</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{route('admin.index')}}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('admin.slides')}}">
                        <div class="text-tiny">Slides</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">New Slide</div>
                </li>
            </ul>
        </div>
        <!-- new-category -->
        <div class="wg-box">
            <form class="form-new-product form-style-1" action="{{route('admin.store_slide')}}" method="post" enctype="multipart/form-data">
                @csrf
                <fieldset class="name">
                    <div class="body-title">Tagline <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" type="text" placeholder="Tagline" name="tagline" tabindex="0" value="{{old('tagline')}}" aria-required="true" required="">
                </fieldset>
                @error('tagline')
                    <span class="text-danger">{{$message}}</span>
                @enderror
                <fieldset class="name">
                    <div class="body-title">Title<span class="tf-color-1">*</span></div>
                    <input class="flex-grow" type="text" placeholder="Title" name="title" tabindex="0" value="{{old('title')}}" aria-required="true" required="">
                </fieldset>
                @error('title')
                    <span class="text-danger">{{$message}}</span>
                @enderror
                <fieldset class="name">
                    <div class="body-title">Subtitle <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" type="text" placeholder="Subtitle" name="subtitle" tabindex="0" value="{{old('subtitle')}}" aria-required="true" required="">
                </fieldset>
                @error('subtitle')
                    <span class="text-danger">{{$message}}</span>
                @enderror
                <fieldset class="name">
                    <div class="body-title">Link <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" type="text" placeholder="Link" name="link" tabindex="0" value="{{old('link')}}" aria-required="true" required="">
                </fieldset>
                @error('link')
                    <span class="text-danger">{{$message}}</span>
                @enderror
                <fieldset>
                    <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                    <div id="imgpreview" style="display: none; margin-bottom: 15px;">
                        <div style="border: 2px dashed #ddd; padding: 10px; border-radius: 8px; text-align: center;">
                            <img src="" alt="Image Preview" style="max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <div style="margin-top: 10px; font-size: 12px; color: #666;">Image Preview</div>
                        </div>
                    </div>
                    <div class="upload-image flex-grow">
                        <div class="item up-load">
                            <label class="uploadfile" for="myFile">
                                <span class="icon">
                                    <i class="icon-upload-cloud"></i>
                                </span>
                                <span class="body-text">Drop your image here or select 
                                    <span class="tf-color">click to browse</span>
                                </span>
                                <input type="file" id="myFile" name="image" accept="image/*">
                            </label>
                        </div>
                    </div>
                </fieldset>
                @error('image')
                    <span class="text-danger">{{$message}}</span>
                @enderror
                <fieldset class="category">
                    <div class="body-title">Status</div>
                    <div class="select flex-grow">
                        <select class="" name="status">
                            <option>Select </option>
                            <option value="1" @if(old('status') == "1") selected @endif>Active</option>
                            <option value="0" @if(old('status') == "0") selected @endif>Inactive</option>
                        </select>
                    </div>
                </fieldset>
                @error('status')
                    <span class="text-danger">{{$message}}</span>
                @enderror
                <div class="bot">
                    <div></div>
                    <button class="tf-button w208" type="submit">Save</button>
                </div>
            </form>
        </div>
        <!-- /new-category -->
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
                } else {
                    $("#imgpreview").hide();
                }
            });
        });
    </script>
@endpush