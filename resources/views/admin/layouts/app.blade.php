{{-- resources/views/admin/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Ajeeva Jewellary — @yield('title','Admin')</title>

<link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

<link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

{{-- Tailwind --}}
<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
theme:{
extend:{
colors:{
primary:{
50:'#fff0f1',
100:'#ffd6d9',
200:'#ffadb3',
300:'#f47c85',
400:'#e05c6b',
500:'#c94a59',
600:'#a83848',
700:'#872938',
800:'#661e29',
900:'#45131b'
}
},
fontFamily:{
bubble:['"Fredoka One"', 'cursive']
}
}
}
}
</script>

{{-- Google Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

{{-- Alpine --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>

body{
margin:0;
font-family:'Nunito',sans-serif;
}

.font-bubble{
font-family:'Fredoka One',cursive;
}

/* sidebar scrollbar */

.sidebar-scroll::-webkit-scrollbar{
width:4px;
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

</style>

@stack('styles')

</head>


<body class="bg-gray-100 text-gray-800">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    @include('admin.layouts.sidebar')


    {{-- RIGHT SECTION --}}
    <div class="flex flex-col flex-1 overflow-hidden">


        {{-- HEADER --}}
        @include('admin.layouts.header')


        {{-- MAIN CONTENT --}}
        <main class="flex-1 overflow-y-auto bg-gray-100 p-6 ml-64">
           @yield('content')
        </main>


    </div>

</div>


@stack('scripts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

const sidebar = document.querySelector(".sidebar-scroll");

if(!sidebar) return;

const saved = localStorage.getItem("sidebar-scroll");

if(saved){
sidebar.scrollTop = saved;
}

sidebar.addEventListener("scroll", function(){
localStorage.setItem("sidebar-scroll", sidebar.scrollTop);
});

});

</script>

</body>
</html>