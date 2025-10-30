<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mini Invoice</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">
    <nav class="p-4 bg-white shadow">
        <div class="container mx-auto flex gap-4">
            <a href="{{ route('invoices.index') }}">Invoices</a>
            <a href="{{ route('customers.index') }}">Customers</a>
            <a href="{{ route('products.index') }}">Products</a>
            @auth
                <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Logout</button></form>
            @endauth
        </div>
    </nav>
    <div class="container mx-auto py-6">
        @if (session('success'))
            <div class="p-3 bggreen-100">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 bgred-100">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</body>

</html>
