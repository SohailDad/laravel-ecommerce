@extends('admin.master')

@section('title', 'Users')

@section('content')
<div class="app-wrapper">
    <div class="container">
        <div class="app-page-head text-center">
            <h1 class="app-page-title">Users</h1>
            <p class="mb-0 text-muted">View all registered users</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="card overflow-hidden">
                    <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between border-0 pb-0">
                        <h6 class="card-title mb-0">All Users</h6>
                        <div id="dt_Users_Search"></div>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table id="dt_Users" class="table display table-row-rounded align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <span class="badge {{ $user->is_admin ? 'bg-primary' : 'bg-secondary' }}">
                                                    {{ $user->is_admin ? 'Admin' : 'Customer' }}
                                                </span>
                                            </td>
                                            <td>{{ $user->created_at?->format('d M Y') ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-4 text-muted">No users found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
