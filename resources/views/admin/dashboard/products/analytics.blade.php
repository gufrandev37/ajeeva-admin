@extends('admin.layouts.app')

@section('title', 'Product Analytics')

@section('content')

    <style>
        .chart160 {
            height: 160px
        }

        .chart120 {
            height: 120px
        }

        .chart200 {
            height: 200px
        }
    </style>

    <div class="flex-1 overflow-y-auto p-4 space-y-6">

        <h2 class="text-xl font-semibold mb-2">
            📊 Product Performance Analytics
        </h2>

        {{-- DATE FILTER --}}
        <div class="flex gap-3 items-end">

            <div>
                <label class="block text-sm text-gray-700">Start date</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date" value="{{ $defaultStart }}" class="border border-gray-300 rounded px-2 py-1 text-sm">
            </div>

            <div>
                <label class="block text-sm text-gray-700">End date</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date" value="{{ $defaultEnd }}" class="border border-gray-300 rounded px-2 py-1 text-sm">
            </div>

            <div class="ml-auto text-sm text-gray-600">
                Showing months:
                <strong>2025-01</strong> → <strong>2025-08</strong>
            </div>

        </div>



        {{-- CHARTS --}}
        <div class="grid md:grid-cols-3 gap-6">

            <div class="p-4 border border-gray-300 rounded-lg bg-white">

                <div class="flex justify-between mb-2">
                    <h3 class="text-sm font-medium">Sales by Category</h3>
                    <div class="text-xs text-gray-500">Sum of sales</div>
                </div>

                <div class="chart160">
                    <canvas id="catChart"></canvas>
                </div>

            </div>


            <div class="p-4 border border-gray-300 rounded-lg bg-white">

                <h3 class="text-sm font-medium mb-2">Top Category</h3>

                <div id="topCategory" class="text-sm text-gray-700 font-semibold mb-1"></div>

                <div id="topSales" class="text-xs text-gray-500 mb-2"></div>

                <div class="chart120">
                    <canvas id="topChart"></canvas>
                </div>

                <div class="mt-2 text-sm text-gray-600">
                    Top season: <strong id="topSeason"></strong><br>
                    Best month: <strong id="bestMonth"></strong>
                </div>

            </div>


            <div class="p-4 border border-gray-300 rounded-lg bg-white">

                <h3 class="text-sm font-medium mb-2">Category Distribution</h3>

                <div class="chart200">
                    <canvas id="pieChart"></canvas>
                </div>

            </div>

        </div>



        {{-- TABLE --}}
        <div class="overflow-x-auto border border-gray-300 rounded-lg bg-white">

            <table class="min-w-full text-sm" class="w-full text-sm">

                <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100">

                    <tr class="hover:bg-gray-50 transition">
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300">Sr No.</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300">Product ID</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300">Product</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300">Category</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300">Total Sales</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300">Total Views</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2">Action</th>
                    </tr>

                </thead>

                <tbody id="tableBody"></tbody>

            </table>

        </div>

    </div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener("DOMContentLoaded",function(){

const products=@json($products)

const colors=[
"#0ea5a4",
"#60a5fa",
"#f97316",
"#ef4444",
"#a78bfa",
"#f59e0b"
]

function categorySales(){
let map={}
products.forEach(p=>{
let sales=p.monthlyStats.reduce((a,b)=>a+b.sales,0)
map[p.category]=(map[p.category]||0)+sales
})
return map
}

const catSales=categorySales()

const labels = Object.keys(catSales)
const values = Object.values(catSales)

/* ---- CATEGORY CHART ---- */

const catChart = new Chart(document.getElementById("catChart"),{
type:"bar",
data:{
labels:labels,
datasets:[{
data:labels.map(()=>0),   // start from 0
backgroundColor:colors
}]
},
options:{
plugins:{legend:{display:false}},
animation:{duration:1000},
scales:{y:{beginAtZero:true}}
}
})

/* animate after render */

setTimeout(()=>{
catChart.data.datasets[0].data = values
catChart.update()
},100)



/* ---- PIE CHART ---- */

const pieChart = new Chart(document.getElementById("pieChart"),{
type:"doughnut",
data:{
labels:labels,
datasets:[{
data:labels.map(()=>0),
backgroundColor:colors
}]
},
options:{
animation:{duration:1000}
}
})

setTimeout(()=>{
pieChart.data.datasets[0].data = values
pieChart.update()
},100)



/* ---- TOP CATEGORY ---- */

const top=Object.entries(catSales)
.sort((a,b)=>b[1]-a[1])[0]

document.getElementById("topCategory").innerText=top[0]
document.getElementById("topSales").innerText="Total sales: "+top[1]



let months={}

products.filter(p=>p.category===top[0])
.forEach(p=>{
p.monthlyStats.forEach(m=>{
months[m.month]=(months[m.month]||0)+m.sales
})
})

const monthLabels = Object.keys(months)
const monthValues = Object.values(months)



/* ---- TOP CATEGORY CHART ---- */

const topChart = new Chart(document.getElementById("topChart"),{
type:"bar",
data:{
labels:monthLabels,
datasets:[{
data:monthLabels.map(()=>0),
backgroundColor:"#60a5fa"
}]
},
options:{
plugins:{legend:{display:false}},
animation:{duration:1000},
scales:{y:{beginAtZero:true}}
}
})

setTimeout(()=>{
topChart.data.datasets[0].data = monthValues
topChart.update()
},100)



let maxMonth=monthLabels[monthValues.indexOf(Math.max(...monthValues))]
document.getElementById("bestMonth").innerText=maxMonth
document.getElementById("topSeason").innerText="Summer"



/* ---- TABLE ---- */

const tbody=document.getElementById("tableBody")

products.forEach((p,i)=>{

let sales=p.monthlyStats.reduce((a,b)=>a+b.sales,0)
let views=p.monthlyStats.reduce((a,b)=>a+b.views,0)

let tr=document.createElement("tr")
tr.classList.add("hover:")

tr.innerHTML=`
<td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">${i+1}</td>
<td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">${p.sku}</td>
<td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">${p.name}</td>
<td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">${p.category}</td>
<td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">${sales}</td>
<td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">${views}</td>
<td class="px-4 py-3" class="px-4 py-2 border-t text-blue-600 cursor-pointer hover:underline">
View Analytics
</td>
`

tbody.appendChild(tr)

})

})

</script>

@endsection
