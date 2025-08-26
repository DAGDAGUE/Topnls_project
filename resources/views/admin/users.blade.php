@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Users</h3>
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
                    <div class="text-tiny">All User</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <form class="form-search">
                        <fieldset class="name">
                            <input type="text" placeholder="Search here..." class="" name="name"
                                tabindex="2" value="" aria-required="true" required="" autocomplete="off">
                        </fieldset>
                        <div class="button-submit">
                            <button class="" type="submit"><i class="icon-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="wg-table table-all-user">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->mobile ?? '-' }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <div class="list-icon-function">
                                        <form action="{{ route('admin.delete_user', ['id' => $user->id]) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="item text-danger delete" @if(auth()->id() == $user->id) disabled title="You cannot delete yourself" @endif>
                                                <i class="icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $('.delete').on('click',function(e){
        if($(this).is(':disabled')) return;
        e.preventDefault();
        var form = $(this).closest('form');
        swal({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete this user?',
            type: 'warning',
            buttons:['cancel','confirm'],
            confirmButtonColor: '#3085d6',
        }).then(function(result){
            if(result){
                form.submit(); 
            }
        });
    });

    // AJAX search for users
    $('.form-search input[name="name"]').on('keyup', function(e){
        let query = $(this).val();
        if(query.length > 0){
            $.ajax({
                url: "{{ route('admin.search_users') }}",
                data: {query: query},
                success: function(data){
                    let html = '';
                    data.forEach(function(user){
                        html += `<tr>
                            <td>${user.id}</td>
                            <td>${user.name}</td>
                            <td>${user.mobile ? user.mobile : '-'}</td>
                            <td>${user.email}</td>
                            <td class=\"text-center\"><a href=\"#\" target=\"_blank\">${user.orders_count ? user.orders_count : 0}</a></td>
                            <td><div class=\"list-icon-function\">`;
                        if (parseInt(user.id) === {{ auth()->id() }}) {
                            html += `<span class=\"text-muted\">Not allowed</span>`;
                        } else {
                            html += `<form action=\"{{ route('admin.delete_user', ['id' => 'USER_ID']) }}\" method=\"POST\" style=\"display:inline-block;\">
                                @csrf
                                @method('DELETE')
                                <button type=\"submit\" class=\"item text-danger delete\">
                                    <i class=\"icon-trash-2\"></i>
                                </button>
                            </form>`.replace('USER_ID', user.id);
                        }
                        html += `</div></td></tr>`;
                    });
                    $('.table tbody').html(html);
                }
            });
        }
    });
});
</script>
@endpush 