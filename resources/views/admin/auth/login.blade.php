<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>

<style>
.login-bg{
    background:url('{{ asset("admin/assets/images/login.jpeg") }}') no-repeat center center;
    background-size:cover;
}

.bg-overlay{
    background:rgba(0,0,0,0.15);
}
</style>

</head>

<body class="login-bg min-h-screen flex items-center justify-center">

<div class="bg-overlay absolute inset-0"></div>

<div class="relative bg-white/90 backdrop-blur-lg rounded-xl shadow-2xl w-[460px] px-10 py-9">

    <!-- Logo + Title -->
    <div class="text-center mb-7">
        <img src="{{ asset('admin/assets/images/logo.png') }}" class="mx-auto h-12 mb-3">
        <h2 class="text-2xl font-bold text-gray-800">Admin Portal</h2>
        <p class="text-sm text-gray-500">Children's E-Commerce Dashboard</p>
    </div>

<form method="POST" action="{{ route('admin.login.submit') }}">
@csrf

@if ($errors->any())
<div class="mb-4 text-red-500 text-sm">
{{ $errors->first() }}
</div>
@endif

<!-- Email -->
<div class="mb-5">
<label class="text-sm text-gray-600 font-medium">Admin Email</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="email"
name="email"
value="{{ old('email') }}"
class="w-full mt-1 px-4 h-11 bg-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
placeholder="admin@example.com"
required>
</div>

<!-- Password -->
<div class="mb-5">
<label class="text-sm text-gray-600 font-medium">Password</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="password"
name="password"
class="w-full mt-1 px-4 h-11 bg-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
placeholder="••••••••"
required>
</div>

<!-- Remember -->
<div class="flex items-center justify-between mb-6 text-sm">
<label class="flex items-center space-x-2">
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox" name="remember">
<span class="text-gray-600">Remember me</span>
</label>

<a href="#" class="text-red-500 hover:underline">Forgot password?</a>
</div>

<!-- Button -->
<button type="submit"
class="w-full bg-red-600 hover:bg-red-700 text-white font-medium h-11 rounded-lg transition">
Sign In to Dashboard
</button>

</form>

<!-- Footer -->
<div class="mt-6 text-center text-xs text-gray-400 flex items-center justify-center gap-2">
<span>🔒</span>
<span>Restricted access to authorized personnel only</span>
</div>

</div>

</body>
</html>