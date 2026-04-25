@extends('admin.layouts.app')

@section('title', 'Sales Dashboard')

@section('content')

    <div class="bg-gray-100 min-h-screen p-6">

        <div class="max-w-[1500px] mx-auto">

            {{-- TOP BAR --}}
            <div class="flex justify-between items-center mb-6">

                <div class="flex gap-3">

                    <div class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-users"></i>
                        {{ $liveVisitors }} Kids Browsing
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 border px-4 py-2 rounded-lg text-sm">
                        Updated: {{ now()->format('g:i:s A') }}
                    </div>

                </div>

                <div class="flex gap-3">

                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="bg-white border px-4 py-2 rounded-lg">
                        <i class="fas fa-sync"></i> Refresh
                    </button>

                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border px-3 py-2 rounded-lg">
                        <option>This Month</option>
                        <option>Last Month</option>
                    </select>

                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="bg-red-600 text-white px-4 py-2 rounded-lg">
                        Export Data
                    </button>

                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="bg-green-600 text-white px-4 py-2 rounded-lg">
                        Export Excel
                    </button>

                </div>
            </div>

            {{-- ORDER FILTERS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow border border-gray-200 mb-6">

            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="toggleFilters()"
class="w-full flex items-center justify-between px-5 py-3 text-left hover: rounded-xl">

                    <h2 class="text-lg font-semibold text-gray-800">
                        Order Filters
                    </h2>

                    <span class="flex items-center gap-2 text-sm text-gray-600">

                        <span id="filterText">Expand</span>

                        <i id="filterIcon" class="fas fa-chevron-down text-xs"></i>

                    </span>

                </button>


                <div id="filtersBody" class="hidden border-t border-gray-100 p-6">

                    <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        {{-- ORDER ID --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Order ID</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="orderId" class="mt-1 w-full p-2 border border-gray-200 rounded-lg"
                                placeholder="Enter Order ID">
                        </div>


                        {{-- PAYMENT ID --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Payment ID</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="paymentId" class="mt-1 w-full p-2 border border-gray-200 rounded-lg"
                                placeholder="Enter Payment ID">
                        </div>


                        {{-- CUSTOMER --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer (Name, Email, Phone)</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="customer" class="mt-1 w-full p-2 border border-gray-200 rounded-lg"
                                placeholder="Search customer">
                        </div>


                        {{-- PRODUCT --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Product Name / SKU</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="product" class="mt-1 w-full p-2 border border-gray-200 rounded-lg"
                                placeholder="Enter Product or SKU">
                        </div>


                        {{-- ORDER STATUS --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Order Status</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="orderStatus" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option value="">-- Select --</option>
                                <option>PENDING</option>
                                <option>CONFIRMED</option>
                                <option>PROCESSING</option>
                                <option>SHIPPED</option>
                                <option>DELIVERED</option>
                            </select>

                        </div>


                        {{-- PAYMENT STATUS --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Payment Status</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="paymentStatus" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option value="">-- Select --</option>
                                <option>PAID</option>
                                <option>PENDING</option>
                                <option>FAILED</option>
                                <option>REFUNDED</option>
                                <option>INITIATED</option>
                            </select>

                        </div>


                        {{-- PAYMENT MODE --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Payment Mode</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="paymentMode" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option value="">-- Select --</option>
                                <option>COD</option>
                                <option>ONLINE</option>
                                <option>CARD</option>
                                <option>NETBANKING</option>
                                <option>WALLET</option>
                            </select>

                        </div>


                        {{-- ORDER DATE FROM --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Order Date (From)</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date" name="orderDateFrom"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                        </div>


                        {{-- ORDER DATE TO --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Order Date (To)</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date" name="orderDateTo"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                        </div>


                        {{-- DELIVERY DATE FROM --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Delivery Date (From)</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date" name="deliveryDateFrom"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                        </div>


                        {{-- DELIVERY DATE TO --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Delivery Date (To)</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date" name="deliveryDateTo"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                        </div>


                        {{-- TRACKING --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Courier AWB / Tracking No.</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="trackingNo"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg" placeholder="Enter Tracking No.">
                        </div>


                        {{-- CITY --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">City</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="city" class="mt-1 w-full p-2 border border-gray-200 rounded-lg"
                                placeholder="Enter City">
                        </div>


                        {{-- STATE --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">State</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="state" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option value="">-- Select State --</option>
                                <option>State 1</option>
                                <option>State 2</option>
                            </select>

                        </div>


                        {{-- PINCODE --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pincode</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="pincode" class="mt-1 w-full p-2 border border-gray-200 rounded-lg"
                                placeholder="Enter Pincode">
                        </div>


                        {{-- PRODUCT CATEGORY --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Product Category</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" multiple name="productCategory[]"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Babywear</option>
                                <option>Toys</option>
                                <option>Accessories</option>
                            </select>

                        </div>


                        {{-- PRODUCT TYPE --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Product Type</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="productType" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Physical</option>
                                <option>Digital</option>
                                <option>Gift card</option>
                            </select>

                        </div>


                        {{-- CHANNEL --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Channel</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="channel" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Web</option>
                                <option>App (iOS/Android)</option>
                                <option>Offline POS</option>
                            </select>

                        </div>


                        {{-- UTM SOURCE --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">UTM Source</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="utmSource" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Facebook</option>
                                <option>Instagram</option>
                                <option>Email</option>
                            </select>

                        </div>


                        {{-- PROMO APPLIED --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Promo Code Applied?</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="promoApplied" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>


                        {{-- PROMO CODE --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Promo Code</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text" name="promoCode"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg" placeholder="Enter Promo Code">
                        </div>


                        {{-- CART VALUE MIN --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cart Value Min</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="cartValueMin"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg" placeholder="Min Value">
                        </div>


                        {{-- CART VALUE MAX --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cart Value Max</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="cartValueMax"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg" placeholder="Max Value">
                        </div>


                        {{-- DISCOUNT MIN --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Coupon Discount Min</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="discountMin"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg" placeholder="Min Discount">
                        </div>


                        {{-- DISCOUNT MAX --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Coupon Discount Max</label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="discountMax"
                                class="mt-1 w-full p-2 border border-gray-200 rounded-lg" placeholder="Max Discount">
                        </div>


                        {{-- COINS USED --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Coins Used?</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="coinsUsed" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>


                        {{-- GIFT WRAP --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gift Wrapping Applied?</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="giftWrap" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>


                        {{-- REPEAT CUSTOMER --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Repeat Customer?</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="repeatCustomer" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>


                        {{-- DELIVERY PARTNER --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Delivery Partner</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="deliveryPartner" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>1 Hour Delivery</option>
                                <option>DTDC</option>
                                <option>Fast Delivery</option>
                                <option>Store Pickup</option>
                            </select>

                        </div>


                        {{-- STORE PICKUP --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Store Pickup?</label>

                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="storePickup" class="mt-1 w-full p-2 border border-gray-200 rounded-lg">
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>


                        {{-- INCLUDE CANCELLED --}}
                        <div class="flex items-center gap-2">

                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox" name="includeCancelled" class="h-4 w-4 border-gray-300 rounded">

                            <label class="text-sm text-gray-700">
                                Include Cancelled/Returned?
                            </label>

                        </div>


                        {{-- APPLY BUTTON --}}
                        <div class="col-span-full">

                            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
                                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">

                                Apply Filters

                            </button>

                        </div>

                    </form>

                </div>

            </div>


            {{-- METRIC CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    <p>Total Sales</p>
                    <h2 class="text-2xl font-bold">₹{{ number_format($stats['totalSales'], 2) }}</h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    <p>Total Orders</p>
                    <h2 class="text-2xl font-bold">{{ $stats['totalOrders'] }}</h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    <p>New Customers</p>
                    <h2 class="text-2xl font-bold">{{ $stats['newCustomers'] }}</h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    <p>Avg Order Value</p>
                    <h2 class="text-2xl font-bold">₹{{ $stats['avgOrderValue'] }}</h2>
                </div>

            </div>



            {{-- SECOND ROW --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    COD Orders
                    <h2 class="text-2xl font-bold">₹{{ $stats['codOrders'] }}</h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    Online Orders
                    <h2 class="text-2xl font-bold">₹{{ $stats['onlineOrders'] }}</h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    Returns
                    <h2 class="text-2xl font-bold">{{ $stats['returns'] }}</h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl border p-6">
                    Products Sold
                    <h2 class="text-2xl font-bold">₹{{ $stats['productsSold'] }}</h2>
                </div>

            </div>



            {{-- SALES CHART + CATEGORIES --}}
            <div class="grid grid-cols-3 gap-6 mb-6">

                <div class="col-span-2 bg-white p-6 rounded-xl">

                    <h2 class="font-semibold mb-4">Sales Overview</h2>

                    <canvas id="salesChart" height="120"></canvas>

                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl">

                    <h2 class="font-semibold mb-4">Top Categories</h2>

                    @foreach ($categories as $c)
                        <div class="flex justify-between border p-4 rounded-xl mb-3">

                            <div>
                                {{ $c['name'] }}
                                <div class="text-sm text-gray-500">{{ $c['percent'] }}% of sales</div>
                            </div>

                            <div class="{{ $c['color'] }}">
                                ₹{{ number_format($c['amount']) }}
                            </div>

                        </div>
                    @endforeach

                </div>

            </div>



            {{-- PRODUCTS + BUYERS --}}
            <div class="grid grid-cols-2 gap-6 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl">

                    <h2 class="font-semibold mb-4">Top Selling Products</h2>

                    @foreach ($topProducts as $p)
                        <div class="border p-4 rounded-xl mb-3">

                            {{ $p['name'] }}

                            <div class="text-sm text-gray-500">Total Sold {{ $p['sold'] }}</div>

                        </div>
                    @endforeach

                </div>


                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl">

                    <h2 class="font-semibold mb-4">Top Buyers</h2>

                    @foreach ($topBuyers as $b)
                        <div class="flex justify-between border p-4 rounded-xl mb-3">

                            <div>

                                {{ $b['name'] }}

                                <div class="text-sm text-gray-500">{{ $b['orders'] }} orders</div>

                            </div>

                            <div class="text-green-600 font-bold">

                                ₹{{ number_format($b['spent']) }}

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>



            {{-- STATES + CITIES --}}
            <div class="grid grid-cols-2 gap-6 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl">

                    <h2 class="font-semibold mb-4">Top States</h2>

                    @foreach ($topStates as $s)
                        <div class="flex justify-between border p-4 rounded-xl mb-3">

                            <div>

                                {{ $s['name'] }}

                                <div class="text-sm text-gray-500">{{ $s['orders'] }} orders</div>

                            </div>

                            <div class="text-indigo-600">

                                {{ $s['sales'] }}

                            </div>

                        </div>
                    @endforeach

                </div>



                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl">

                    <h2 class="font-semibold mb-4">Top Cities</h2>

                    @foreach ($topCities as $c)
                        <div class="flex justify-between border p-4 rounded-xl mb-3">

                            <div>

                                {{ $c['name'] }}

                                <div class="text-sm text-gray-500">{{ $c['orders'] }} orders</div>

                            </div>

                            <div class="text-indigo-600">

                                {{ $c['sales'] }}

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>



            {{-- RECENT ORDERS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl p-6">

                <h2 class="font-semibold mb-4">Recent Orders</h2>

                <table class="min-w-full text-sm" class="w-full">

                    <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="border-b text-gray-500">

                        <tr class="hover:bg-gray-50 transition">

                            <th class="px-4 py-3 text-left font-semibold" class="text-left py-3">Order ID</th>

                            <th class="px-4 py-3 text-left font-semibold">Customer</th>

                            <th class="px-4 py-3 text-left font-semibold">Date</th>

                            <th class="px-4 py-3 text-left font-semibold">Amount</th>

                            <th class="px-4 py-3 text-left font-semibold">Status</th>

                            <th class="px-4 py-3 text-left font-semibold">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($recentOrders as $o)
                            <tr class="hover:bg-gray-50 transition" class="border-b">

                                <td class="px-4 py-3" class="py-3">{{ $o['id'] }}</td>

                                <td class="px-4 py-3">{{ $o['customer'] }}</td>

                                <td class="px-4 py-3">{{ $o['date'] }}</td>

                                <td class="px-4 py-3">₹{{ $o['amount'] }}</td>

                                <td class="px-4 py-3">{{ $o['status'] }}</td>

                                <td class="px-4 py-3">...</td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>
            {{-- DASHBOARD FOOTER STATS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow-sm p-8 mt-6 border">

                <div class="grid grid-cols-1 md:grid-cols-4 text-center gap-6">

                    {{-- Happy Kids --}}
                    <div>
                        <div class="text-3xl text-red-500 mb-2">
                            <i class="fas fa-smile"></i>
                        </div>

                        <div class="text-2xl font-bold text-gray-800">
                            2,847
                        </div>

                        <div class="text-gray-600 text-sm">
                            Happy Kids This Month
                        </div>
                    </div>


                    {{-- Customer Rating --}}
                    <div>
                        <div class="text-3xl text-yellow-500 mb-2">
                            <i class="fas fa-star"></i>
                        </div>

                        <div class="text-2xl font-bold text-gray-800">
                            4.8/5
                        </div>

                        <div class="text-gray-600 text-sm">
                            Customer Rating
                        </div>
                    </div>


                    {{-- Average Delivery --}}
                    <div>
                        <div class="text-3xl text-blue-500 mb-2">
                            <i class="fas fa-truck"></i>
                        </div>

                        <div class="text-2xl font-bold text-gray-800">
                            24h
                        </div>

                        <div class="text-gray-600 text-sm">
                            Average Delivery
                        </div>
                    </div>


                    {{-- Order Success --}}
                    <div>
                        <div class="text-3xl text-green-500 mb-2">
                            <i class="fas fa-percent"></i>
                        </div>

                        <div class="text-2xl font-bold text-gray-800">
                            98.2%
                        </div>

                        <div class="text-gray-600 text-sm">
                            Order Success Rate
                        </div>
                    </div>

                </div>


                {{-- Divider --}}
                <div class="border-t mt-6 pt-4 text-center text-gray-500 text-sm">

                    Dashboard last updated:
                    {{ now()->format('n/j/Y, g:i:s A') }}

                    <span class="mx-2">•</span>

                    <span class="inline-flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                        Real-time sync active
                    </span>

                </div>

            </div>



        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function toggleFilters() {

            let body = document.getElementById('filtersBody')
            let text = document.getElementById('filterText')

            if (body.classList.contains('hidden')) {

                body.classList.remove('hidden')
                text.innerText = 'Collapse'

            } else {

                body.classList.add('hidden')
                text.innerText = 'Expand'

            }

        }

        const data = @json($salesChartData)

        new Chart(document.getElementById('salesChart'), {

            type: 'line',

            data: {

                labels: data.map(x => x.month),

                datasets: [{

                    data: data.map(x => x.total),

                    borderColor: '#ef4444',

                    backgroundColor: 'rgba(239,68,68,0.1)',

                    fill: true,

                    tension: 0.3

                }]

            },

            options: {

                plugins: {
                    legend: {
                        display: false
                    }
                }

            }

        })
    </script>

@endsection
