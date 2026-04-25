@extends('admin.layouts.app')

@section('title', 'Admin RBAC')

@section('content')

    <div class="container-fluid p-4">

        <h4 class="mb-4 fw-semibold">
            Role-Based Access Control (RBAC)
        </h4>


        <div class="row g-4">

            {{-- ================= ROLES ================= --}}
            <div class="col-md-6">

                <div class="card shadow-sm border">
                    <div class="card-body">

                        <h5 class="mb-3">Available Roles</h5>

                        <ul class="list-group mb-3">

                            @foreach ($roles as $role)
                                <li class="list-group-item d-flex justify-content-between align-items-center">

                                    <span>{{ $role['name'] }}</span>

                                    <div class="d-flex gap-3">

                                        <label class="small">
                                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox" {{ $role['twoFA'] ? 'checked' : '' }}>
                                            2FA
                                        </label>

                                        <label class="small">
                                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox" {{ $role['notifyOnLogin'] ? 'checked' : '' }}>
                                            Notify on Login
                                        </label>

                                    </div>

                                </li>
                            @endforeach

                        </ul>

                        <div class="d-flex gap-2">

                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" class="form-control" placeholder="New Role Name">

                            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn btn-primary">
                                Add Role
                            </button>

                        </div>

                    </div>
                </div>

            </div>


            {{-- ================= MODULES ================= --}}
            <div class="col-md-6">

                <div class="card shadow-sm border">

                    <div class="card-body">

                        <h5 class="mb-3">Available Modules</h5>

                        <ul class="list-group mb-3">

                            @foreach ($modules as $module)
                                <li class="list-group-item">
                                    {{ $module }}
                                </li>
                            @endforeach

                        </ul>

                        <div class="d-flex gap-2">

                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" class="form-control" placeholder="New Module Name">

                            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn btn-purple" style="background:#8b5cf6;color:white;">
                                Add Module
                            </button>

                        </div>

                    </div>
                </div>

            </div>

        </div>



        {{-- ================= USER MANAGEMENT ================= --}}
        <div class="card shadow-sm border mt-4">

            <div class="card-body">

                <h5 class="mb-3">User Management</h5>

                <table class="min-w-full text-sm" class="table table-bordered">

                    <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="table-light">

                        <tr class="hover:bg-gray-50 transition">
                            <th class="px-4 py-3 text-left font-semibold">Email</th>
                            <th class="px-4 py-3 text-left font-semibold">Role</th>
                            <th class="px-4 py-3 text-left font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-4 py-3">{{ $user['email'] }}</td>

                                <td class="px-4 py-3">{{ $user['role'] }}</td>

                                <td class="px-4 py-3">
                                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn btn-sm btn-primary">
                                        Edit
                                    </button>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>


                <div class="d-flex gap-2 flex-wrap mt-3">

                    <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="email" class="form-control" placeholder="User Email" style="max-width:200px;">

                    <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="password" class="form-control" placeholder="Password" style="max-width:200px;">

                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="form-select" style="max-width:200px;">

                        <option>Select Role</option>

                        @foreach ($roles as $role)
                            <option>{{ $role['name'] }}</option>
                        @endforeach

                    </select>

                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn btn-success">
                        Add User
                    </button>

                </div>

            </div>
        </div>



        {{-- ================= PERMISSIONS ================= --}}
        <div class="card shadow-sm border mt-4">

            <div class="card-body">

                <h5 class="mb-3">Permissions</h5>

                <div class="table-responsive">

                    <table class="min-w-full text-sm" class="table table-bordered text-center">

                        <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="table-light">

                            <tr class="hover:bg-gray-50 transition">

                                <th class="px-4 py-3 text-left font-semibold" rowspan="2">Role</th>

                                @foreach ($modules as $module)
                                    <th class="px-4 py-3 text-left font-semibold" colspan="4">
                                        {{ $module }}
                                    </th>
                                @endforeach

                            </tr>

                            <tr class="hover:bg-gray-50 transition">

                                @foreach ($modules as $module)
                                    <th class="px-4 py-3 text-left font-semibold">View</th>
                                    <th class="px-4 py-3 text-left font-semibold">Add</th>
                                    <th class="px-4 py-3 text-left font-semibold">Edit</th>
                                    <th class="px-4 py-3 text-left font-semibold">Delete</th>
                                @endforeach

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($roles as $role)
                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-4 py-3" class="fw-semibold">

                                        <div class="d-flex justify-content-between align-items-center">

                                            <span>{{ $role['name'] }}</span>

                                            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn btn-sm btn-outline-secondary">
                                                Save
                                            </button>

                                        </div>

                                    </td>

                                    @foreach ($modules as $module)
                                        @foreach ($actions as $action)
                                            <td class="px-4 py-3">

                                                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox">

                                            </td>
                                        @endforeach
                                    @endforeach

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>

@endsection
