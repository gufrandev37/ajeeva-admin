{{-- resources/views/admin/layouts/header.blade.php --}}

<header class="d-flex align-items-center justify-content-between px-3 border-bottom bg-white" style="height:65px;">

    {{-- Left : Mobile Menu + Logo --}}
    <div class="d-flex align-items-center gap-3">

        {{-- Mobile Toggle --}}
        {{-- <button class="" class="btn d-md-none" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button> --}}

        {{-- Logo --}}
        <img src="{{ asset('admin/assets/images/logo.png') }}"
             alt="Logo"
             style="height:45px; object-fit:contain;">
    </div>


    {{-- Right Section --}}
    <div class="d-flex align-items-center gap-3">

        {{-- Notification --}}
        <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn position-relative text-warning">
            <i class="bi bi-bell fs-5"></i>
        </button>

        {{-- Mail --}}
        <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="btn text-primary">
            <i class="bi bi-envelope fs-5"></i>
        </button>

        {{-- Search --}}
        <form method="GET" action="{{ url()->current() }}" class="d-none d-md-block">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:border-gray-400"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Search..."
                >
            </div>
        </form>

    </div>

</header>