@extends('admin.layouts.admin')

@section('content')

<h3 class="mb-4">Danh sách người dùng</h3>

<form method="GET" 
      action="{{ route('admin.users.index') }}" 
      class="row mb-4">

    <div class="col-md-4">
        <input type="text"
               name="keyword"
               class="form-control"
               placeholder="Tìm theo tên hoặc email..."
               value="{{ request('keyword') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">
            Tìm kiếm
        </button>
    </div>

</form>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Role</th>
            <th>Ngày tạo</th>
            <th width="180">Thao tác</th>
        </tr>
    </thead>

    <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $user->id }}</td>

            <td>{{ $user->name }}</td>

            <td>{{ $user->email }}</td>

            <td>
                @if($user->role === 'admin')
                    <span class="badge bg-danger">Admin</span>
                @else
                    <span class="badge bg-success">User</span>
                @endif
            </td>

            <td>{{ $user->created_at->format('d/m/Y') }}</td>

            <td>
                <form action="{{ route('admin.users.updateRole', $user->id) }}"
                      method="POST"
                      style="display:inline-block;">
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-warning btn-sm">
                        Đổi role
                    </button>
                </form>

                @if($user->role !== 'admin')
                <form action="{{ route('admin.users.destroy', $user->id) }}"
                      method="POST"
                      style="display:inline-block;"
                      onsubmit="return confirm('Xóa user này?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Xóa
                    </button>
                </form>
                @endif
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted">
                Không có người dùng
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $users->withQueryString()->links() }}
</div>

@endsection
