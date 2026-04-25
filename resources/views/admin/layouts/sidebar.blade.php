<style>
.sidebar-scroll::-webkit-scrollbar{
width:5px;
}

.sidebar-scroll::-webkit-scrollbar-track{
background:transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb{
background:#475569;
border-radius:20px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover{
background:#64748b;
}

.submenu-link{
padding:6px 12px;
display:block;
border-radius:8px;
transition:all .2s ease;
}

.submenu-link:hover{
background:#334155;
color:#fff;
}

.active-menu{
background:#334155;
color:#fff;
}

.submenu-link.active{
background:#334155;
color:#fff;
}
</style>


<aside x-data="{
openMenu:'{{ request()->is('admin/products*')
? 'products'
: (request()->is('admin/categories*')
? 'categories'
: (request()->is('admin/collections*')
? 'collections'
: (request()->is('admin/colors*') || request()->is('admin/materials*')
? 'filter'
: (request()->is('admin/banners*')
? 'banners'
: (request()->is('admin/coupons*')
? 'coupons'
: (request()->is('admin/customers*') || request()->is('admin/referrals*')
? 'customers'
: (request()->is('admin/blogs*')
? 'blogs'
: null))))))) }}'
}"

class="fixed left-0 top-16 z-50 flex flex-col w-64
bg-slate-800 text-white
h-[calc(100vh-64px)] overflow-y-auto sidebar-scroll">


<div class="p-4">
<div class="relative">

<i class="fa-solid fa-search absolute left-3 top-3 text-white"></i>

<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
placeholder="Search..."
class="w-full pl-9 pr-3 py-2 rounded-lg
bg-slate-700 placeholder-gray-300 text-gray-200
focus:outline-none"
/>

</div>
</div>


<nav class="flex-1 px-4 space-y-2">


<a href="{{ route('admin.dashboard') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->routeIs('admin.dashboard') ? 'active-menu' : '' }}">
<i class="fa-solid fa-house mr-3"></i>
Dashboard
</a>


<a href="{{ route('admin.sales.analytics') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->routeIs('admin.sales.analytics') ? 'active-menu' : '' }}">
<i class="fa-solid fa-chart-line mr-3"></i>
Sales Dashboard
</a>

{{-- COLLECTIONS --}}
<div>

<button
@click="openMenu=openMenu==='collections'?null:'collections'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/collections*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-layer-group mr-3"></i>
Collections
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='collections'" class="pl-10 space-y-1">

<a href="{{ route('admin.collections.index') }}"
class="submenu-link {{ request()->routeIs('admin.collections.index') ? 'active' : '' }}">
All Collections
</a>

<a href="{{ route('admin.collections.create') }}"
class="submenu-link {{ request()->routeIs('admin.collections.create') ? 'active' : '' }}">
Add Collection
</a>

</div>
</div>
{{-- CATEGORIES --}}
<div>

<button
@click="openMenu=openMenu==='categories'?null:'categories'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/categories*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-tag mr-3"></i>
Categories
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='categories'" class="pl-10 space-y-1">

<a href="{{ route('admin.categories.index') }}"
class="submenu-link {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
All Categories
</a>

<a href="{{ route('admin.categories.create') }}"
class="submenu-link {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
Add New
</a>

{{-- <a href="{{ route('admin.age-groups.index') }}"
class="submenu-link {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
Age Groups
</a> --}}
</div>

{{-- PRODUCTS --}}
<div>

<button
@click="openMenu=openMenu==='products'?null:'products'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/products*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-box mr-3"></i>
Products
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='products'" class="pl-10 space-y-2">

{{-- LINKS --}}
<a href="{{ route('admin.products.index') }}"
class="submenu-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
All Products
</a>

<a href="{{ route('admin.products.create') }}"
class="submenu-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
Add New
</a>

<a href="{{ route('admin.products.analytics') }}"
class="submenu-link {{ request()->routeIs('admin.products.analytics') ? 'active' : '' }}">
Product Analytics
</a>


{{-- FILTER (ONLY ON PRODUCT PAGES) --}}
@if(request()->is('admin/products*'))
<div class="mt-4 pr-4">

<div class="text-gray-300 text-xs font-semibold mb-2">
Filter
</div>

<form method="GET" action="{{ route('admin.products.index') }}">

@include('admin.dashboard.filters.metal')
@include('admin.dashboard.filters.purity')
@include('admin.dashboard.filters.stone')
@include('admin.dashboard.filters.size')

<button class="w-full bg-blue-600 py-2 rounded text-white text-sm mt-2">
Apply
</button>

</form>

</div>

@endif

</div>

</div>

<a href="{{ route('admin.inventory.index') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.inventory.index') ? 'active-menu' : '' }}">
<i class="fa-solid fa-boxes-stacked mr-3"></i>
Inventory
</a>


<a href="{{ route('admin.loyalty.index') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.loyalty.index') ? 'active-menu' : '' }}">
<i class="fa-solid fa-users mr-3"></i>
Loyalty Dashboard
</a>


<a href="{{ route('admin.orders.index') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.orders.index') ? 'active-menu' : '' }}">
<i class="fa-solid fa-cart-shopping mr-3"></i>
Order History
</a>


<a href="{{ route('admin.invoices.index') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.invoices.index') ? 'active-menu' : '' }}">
<i class="fa-solid fa-file-invoice mr-3"></i>
Invoices
</a>



{{-- BANNERS --}}
<div>

<button
@click="openMenu=openMenu==='banners'?null:'banners'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/banners*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-file mr-3"></i>
Banners
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='banners'" class="pl-10 space-y-1">

<a href="{{ route('admin.banners.index') }}"
class="submenu-link {{ request()->routeIs('admin.banners.index') ? 'active' : '' }}">
All Banners
</a>

<a href="{{ route('admin.banners.delay') }}"
class="submenu-link {{ request()->routeIs('admin.banners.delay') ? 'active' : '' }}">
Delay Banners
</a>

</div>
</div>



{{-- COUPONS --}}
<div>

<button
@click="openMenu=openMenu==='coupons'?null:'coupons'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/coupons*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-ticket mr-3"></i>
Coupons
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='coupons'" class="pl-10 space-y-1">

<a href="{{ route('admin.coupons.index') }}"
class="submenu-link {{ request()->routeIs('admin.coupons.index') ? 'active' : '' }}">
All Coupons
</a>

<a href="{{ route('admin.coupons.create') }}"
   class="submenu-link {{ request()->routeIs('admin.coupons.create') ? 'active' : '' }}">
   Add Coupon
</a>
<a href="{{ route('admin.coupons.analytics') }}"
class="submenu-link {{ request()->routeIs('admin.coupons.analytics') ? 'active' : '' }}">
Coupon Analytics
</a>

</div>

</div>


{{-- CUSTOMERS --}}
<div>

<button
@click="openMenu=openMenu==='customers'?null:'customers'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/customers*') || request()->is('admin/referrals*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-users mr-3"></i>
Customers
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='customers'" class="pl-10 space-y-1">

<a href="{{ route('admin.customers.index') }}"
class="submenu-link {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">
All Customers
</a>

<a href="{{ route('admin.referral.index') }}"
class="submenu-link {{ request()->routeIs('admin.referrals.dashboard') ? 'active' : '' }}">
Referral Dashboard
</a>

</div>
</div>



<a href="{{ route('admin.seo.analytics') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.seo.analytics') ? 'active-menu' : '' }}">
<i class="fa-solid fa-chart-line mr-3"></i>
SEO Analytics
</a>
{{-- NOTIFICATIONS --}}
<div>

<button
@click="openMenu=openMenu==='notifications'?null:'notifications'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/notifications*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-bell mr-3"></i>
Notifications
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='notifications'" class="pl-10 space-y-1">

<a href="{{ route('admin.notifications.index') }}"
   class="submenu-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
    Notifications
</a>

<a href="{{ route('admin.notifications.logger') }}"
   class="submenu-link {{ request()->routeIs('admin.notifications.logger') ? 'active' : '' }}">
    Notification Logger
</a>
</div>

</div>


<a href="{{ route('admin.reviews.index') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.reviews.index') ? 'active-menu' : '' }}">
<i class="fa-solid fa-star mr-3"></i>
Review
</a>



{{-- BLOGS --}}
<div>

<button
@click="openMenu=openMenu==='blogs'?null:'blogs'"
class="flex items-center justify-between w-full px-4 py-2 rounded-lg hover:bg-slate-700
{{ request()->is('admin/blogs*') ? 'active-menu' : '' }}">

<span class="flex items-center">
<i class="fa-solid fa-blog mr-3"></i>
Blogs
</span>

<i class="fa-solid fa-chevron-down"></i>

</button>


<div x-show="openMenu==='blogs'" class="pl-10 space-y-1">

<a href="{{ route('admin.blogs.index') }}"
class="submenu-link {{ request()->routeIs('admin.blogs.index') ? 'active' : '' }}">
All Blogs
</a>

<a href="{{ route('admin.blogs.create') }}"
class="submenu-link {{ request()->routeIs('admin.blogs.create') ? 'active' : '' }}">
Add Blog
</a>

</div>
</div>



<a href="{{ route('admin.payments.index') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.payments.index') ? 'active-menu' : '' }}">
<i class="fa-solid fa-credit-card mr-3"></i>
Payments
</a>


<a href="{{ route('admin.rbac') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.rbac') ? 'active-menu' : '' }}">
<i class="fa-solid fa-user-shield mr-3"></i>
Admin
</a>


<a href="{{ route('admin.profile') }}"
class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.profile') ? 'active-menu' : '' }}">
<i class="fa-solid fa-user mr-3"></i>
Profile
</a>



<form method="POST" action="{{ route('admin.logout') }}">
@csrf

<button class="flex items-center w-full px-4 py-2 rounded-lg hover:bg-slate-700">
<i class="fa-solid fa-right-from-bracket mr-3"></i>
Logout
</button>

</form>


</nav>
</aside>