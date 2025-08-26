@extends('layouts.admin')
@section('content')
                        <div class="main-content-inner">
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                                    <h3>Categories</h3>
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
                                            <div class="text-tiny">Categories</div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="wg-box">
                                    <div class="flex items-center justify-between gap10 flex-wrap">
                                        <div class="wg-filter flex-grow">
                                            <form class="form-search">
                                                <fieldset class="name">
                                                    <input type="text" placeholder="Search here..." class="" name="name"
                                                        tabindex="2" value="" aria-required="true" required="">
                                                </fieldset>
                                                <div class="button-submit">
                                                    <button class="" type="submit"><i class="icon-search"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                        <a class="tf-button style-1 w208" href="{{ route('admin.add_category') }}"><i
                                                class="icon-plus"></i>Add new</a>
                                    </div>
                                    <div class="wg-table table-all-user">
                                        <div class="table-responsive">
                                            @if (Session::has('status'))
                                                <div class="alert alert-success">
                                                    {{ Session::get('status') }}
                                                </div>
                                            @endif
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Image</th>
                                                        <th>Name</th>
                                                        <th>Slug</th>
                                                        <th>Reference</th>
                                                        <th>Tagline</th>
                                                        <th>Description</th>
                                                        <th>Brand</th>
                                                        <th>Products</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($categories as $category)
                                                    <tr>
                                                        <td>{{ $category->id }}</td>
                                                        <td class="pname">
                                                            <div class="image">
                                                                <img src="{{ asset('uploads/categories')}}/{{$category->image }}" alt="{{ $category->name }}" class="image">
                                                            </div>
                                                        </td>
                                                        <td>{{ $category->name }}</td>
                                                        <td>{{ $category->slug }}</td>
                                                        <td>{{ $category->reference }}</td>
                                                        <td>{{ $category->tagline ?? '-' }}</td>
                                                        <td>{{ Str::limit($category->description, 50) ?? '-' }}</td>
                                                        <td>{{ $category->brand->name }}</td>
                                                        <td>{{ $category->products->count() }}</td>
                                                        <td>
                                                            <div class="list-icon-function">
                                                                <a href="{{ route('admin.edit_category', ['id'=>$category->id]) }}">
                                                                    <div class="item edit">
                                                                        <i class="icon-edit-3"></i>
                                                                    </div>
                                                                </a>
                                                                <form action="{{ route('admin.delete_category', ['id'=>$category->id]) }}      " method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <div class="item text-danger delete">
                                                                        <i class="icon-trash-2"></i>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="divider"></div>
                                        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                                            {{$categories->links('pagination::bootstrap-5')}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
@endsection

@push('scripts')
    <script>
        $(function(){
            $('.delete').on('click',function(e){
                e.preventDefault();
                var form = $(this).closest('form');
                swal({
                    title: 'Are you sure?',
                    text: 'Are you sure you want to delete this category?',
                    type: 'warning',
                    buttons:['cancel','confirm'],
                    confirmButtonColor: '#3085d6',
                }).then(function(result){
                    if(result){
                        form.submit(); 
                    }
                });
            });

            $('.form-search input[name="name"]').on('keyup', function(e){
                let query = $(this).val();
                if(query.length > 0){
                    $.ajax({
                        url: "{{ route('admin.search_categories') }}",
                        data: {query: query},
                        success: function(data){
                            let html = '';
                            data.forEach(function(category){
                                html += `<tr>
                                    <td>${category.id}</td>
                                    <td class="pname">
                                        <div class="image">
                                            <img src=\"{{ asset('uploads/categories') }}/${category.image}\" alt="${category.name}" class="image">
                                        </div>
                                        <div class="name">
                                            <a href="#" class="body-title-2">${category.name}</a>
                                        </div>
                                    </td>
                                    <td>${category.slug}</td>
                                    <td>${category.reference}</td>
                                    <td>${category.brand.name}</td>
                                    <td>${category.products.count()}</td>
                                    <td><!-- Add your action buttons here --></td>
                                </tr>`;
                            });
                            $('.table tbody').html(html);
                        }
                    });
                }
            });
        });
    </script>
@endpush
