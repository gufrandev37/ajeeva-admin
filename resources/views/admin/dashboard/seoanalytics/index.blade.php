@extends('admin.layouts.app')

@section('title','SEO Analytics')

@section('content')

<div class="p-6 flex-1 overflow-y-auto">

<div class="space-y-6">

<div class="flex items-center justify-between">
<h1 class="text-xl font-semibold">
SEO & Analytics Tools (Demo)
</h1>

<div class="text-sm text-gray-500">
Demo-only · No API required
</div>
</div>

{{-- Tabs --}}
<div class="flex gap-2">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="showTab('seo')" class="tab-btn active" id="tab-seo">
SEO Settings
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="showTab('schema')" class="tab-btn" id="tab-schema">
Schema Markup
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="showTab('integrations')" class="tab-btn" id="tab-integrations">
Integrations
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="showTab('tracking')" class="tab-btn" id="tab-tracking">
Heatmap & Scroll
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="showTab('broken')" class="tab-btn" id="tab-broken">
Broken Links
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="showTab('analytics')" class="tab-btn" id="tab-analytics">
Analytics (Demo)
</button>

</div>


<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-xl shadow border border-gray-300 p-6">

{{-- ================= SEO SETTINGS ================= --}}

<div id="seo" class="tab-panel">

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

<div class="md:col-span-2 space-y-4">

<h3 class="text-lg font-semibold">Meta Tags</h3>

<label class="text-sm font-medium">Meta Title</label>

<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="w-full border rounded-md p-2 text-sm"
value="Kids Winter Jackets Online - Trendy & Affordable">

<label class="text-sm font-medium">Meta Description</label>

<textarea class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="w-full border rounded-md p-2 text-sm" rows="4">
Shop kids winter jackets with cozy designs. Free shipping & easy returns. Best prices in India.
</textarea>

<div class="flex gap-2">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-3 py-2 bg-gray-100 rounded text-sm">
Copy HTML tags
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-3 py-2 bg-gray-100 text-red-600 rounded text-sm">
Reset to demo
</button>

</div>

</div>


<div class="space-y-4">

<h3 class="text-lg font-semibold">Preview</h3>

<div class="border rounded-lg p-4">

<p class="text-sm text-gray-500">
Search result preview
</p>

<div class="text-blue-600 font-medium">
Kids Winter Jackets Online - Trendy & Affordable
</div>

<div class="text-sm text-green-700">
www.example.com/product/KJW-001
</div>

<div class="text-sm text-gray-700">
Shop kids winter jackets with cozy designs. Free shipping & easy returns. Best prices in India.
</div>

</div>

<p class="text-sm text-gray-500">
Length tips: Title ≤ 60 chars, Description ≤ 160 chars
</p>

</div>

</div>

</div>


{{-- ================= SCHEMA ================= --}}

<div id="schema" class="tab-panel hidden">

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

<div class="space-y-3">

<h3 class="text-lg font-semibold">Product Schema (editable)</h3>

<label class="text-sm">Product Name</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full" value="Kids Winter Jacket">

<div class="grid grid-cols-2 gap-2">

<div>
<label class="text-sm">SKU</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full" value="KJW-001">
</div>

<div>
<label class="text-sm">Price</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full" value="799">
</div>

</div>


<div class="grid grid-cols-2 gap-2">

<div>
<label class="text-sm">Currency</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full" value="INR">
</div>

<div>
<label class="text-sm">Availability</label>
<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full">
<option>InStock</option>
<option>OutOfStock</option>
<option>PreOrder</option>
</select>
</div>

</div>


<div class="grid grid-cols-2 gap-2">

<div>
<label class="text-sm">Rating</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full" value="4.5">
</div>

<div>
<label class="text-sm">Reviews Count</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border p-2 rounded w-full" value="120">
</div>

</div>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-3 py-2 bg-gray-100 rounded text-sm">
Copy JSON-LD
</button>

</div>


<div>

<h3 class="text-lg font-semibold">JSON-LD Preview</h3>

<pre class=" p-4 text-xs rounded">
{
"@@context":"https://schema.org",
 "@type":"Product",
 "name":"Kids Winter Jacket",
 "sku":"KJW-001",
 "offers":{
   "@type":"Offer",
   "priceCurrency":"INR",
   "price":799,
   "availability":"https://schema.org/InStock"
 },
 "aggregateRating":{
   "@type":"AggregateRating",
   "ratingValue":4.5,
   "reviewCount":120
 }
}
</pre>

</div>

</div>

</div>


{{-- ================= INTEGRATIONS ================= --}}

<div id="integrations" class="tab-panel hidden">

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

<div class="space-y-4">

<h3 class="text-lg font-semibold">Connectivity</h3>

<div class="flex justify-between border p-3 rounded">

<div>
<strong>Google Analytics (GA4)</strong>
<p class="text-sm text-gray-500">
Measurement ID: G-XXXXXXX
</p>
</div>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-3 py-2 bg-green-100 text-green-700 rounded">
Connected
</button>

</div>


<div class="flex justify-between border p-3 rounded">

<div>
<strong>Meta Pixel</strong>
<p class="text-sm text-gray-500">
Pixel ID: PIXEL-ID
</p>
</div>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-3 py-2 bg-green-100 text-green-700 rounded">
Active
</button>

</div>


<div class="flex justify-between border p-3 rounded">

<div>
<strong>Google Ads</strong>
<p class="text-sm text-gray-500">
AW-XXXXXXXX
</p>
</div>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-3 py-2 bg-gray-100 rounded">
Install
</button>

</div>

</div>


<div>

<h3 class="text-lg font-semibold">Current Status</h3>

<ul class="space-y-2 mt-3">

<li class="flex justify-between border p-3 rounded">
<span>GA4</span>
<span class="text-green-700 font-medium">Connected</span>
</li>

<li class="flex justify-between border p-3 rounded">
<span>Meta Pixel</span>
<span class="text-green-700 font-medium">Active</span>
</li>

<li class="flex justify-between border p-3 rounded">
<span>Google Ads</span>
<span class="text-gray-500 font-medium">Not Installed</span>
</li>

</ul>

</div>

</div>

</div>


{{-- ================= HEATMAP ================= --}}

<div id="tracking" class="tab-panel hidden">

<h3 class="text-lg font-semibold">
Heatmap & Scroll Tracking
</h3>

<div class="mt-4 space-y-3">

<div class="flex justify-between border p-3 rounded">
<div>
<strong>Hotjar (Heatmaps)</strong>
<p class="text-sm text-gray-500">Collects click/scroll heatmaps</p>
</div>
<span class="bg-green-100 text-green-700 px-3 py-1 rounded">
Enabled
</span>
</div>

<div class="flex justify-between border p-3 rounded">
<div>
<strong>Microsoft Clarity</strong>
<p class="text-sm text-gray-500">Session tracking</p>
</div>
<span class="bg-gray-100 px-3 py-1 rounded">
Connect
</span>
</div>

</div>

</div>


{{-- ================= BROKEN LINKS ================= --}}

<div id="broken" class="tab-panel hidden">

<h3 class="text-lg font-semibold">
Broken Links / 404 Monitor
</h3>

<div class="mt-4 border rounded overflow-hidden">

<table class="min-w-full text-sm" class="w-full text-sm">

<th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100">

<tr class="hover:bg-gray-50 transition">
<th class="px-4 py-3 text-left font-semibold" class="p-3 text-left">URL</th>
<th class="px-4 py-3 text-left font-semibold" class="p-3 text-left">Status</th>
<th class="px-4 py-3 text-left font-semibold" class="p-3 text-left">Actions</th>
</tr>

</thead>

<tbody>

<tr class="hover:bg-gray-50 transition" class="border-t">

<td class="px-4 py-3" class="p-3">/old-page</td>

<td class="px-4 py-3" class="p-3">
<span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">
404 Not Found
</span>
</td>

<td class="px-4 py-3" class="p-3 flex gap-2">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="bg-gray-100 px-2 py-1 rounded">
Mark fixed
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="bg-gray-100 text-red-600 px-2 py-1 rounded">
Remove
</button>

</td>

</tr>

</tbody>

</table>

</div>

</div>


{{-- ================= ANALYTICS ================= --}}

<div id="analytics" class="tab-panel hidden">

<div class="grid grid-cols-3 gap-6">

<div class="border p-4 rounded">
<div class="text-sm text-gray-500">Monthly Visitors</div>
<div class="text-2xl font-semibold">42,132</div>
</div>

<div class="border p-4 rounded">
<div class="text-sm text-gray-500">Bounce Rate</div>
<div class="text-2xl font-semibold">42.5%</div>
</div>

<div class="border p-4 rounded">
<div class="text-sm text-gray-500">Conversions</div>
<div class="text-2xl font-semibold">125</div>
</div>

</div>

</div>

</div>
</div>
</div>

@endsection


<script>
function showTab(tab){

document.querySelectorAll('.tab-panel').forEach(el=>{
el.classList.add('hidden')
})

document.querySelectorAll('.tab-btn').forEach(el=>{
el.classList.remove('active')
})

document.getElementById(tab).classList.remove('hidden')
document.getElementById('tab-'+tab).classList.add('active')

}
</script>


<style>
.tab-btn{
padding:8px 14px;
border:1px solid #d1d5db;
border-radius:6px;
background:white;
font-size:14px;
}

.tab-btn.active{
background:#00BBAE;
color:white;
border-color:#00BBAE;
}
</style>