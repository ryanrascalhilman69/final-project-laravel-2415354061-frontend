<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-700 antialiased">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 sticky top-0 h-screen">
            <div>
                <div class="flex items-center justify-between mb-8 px-2 py-1">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-slate-800 rounded-l-full rounded-tr-full flex items-center justify-center">
                            <div class="w-4 h-4 bg-white rounded-full translate-x-1"></div>
                        </div>
                        <span class="text-xl font-bold text-slate-800 tracking-tight">ERP</span>
                    </div>
                    <button class="text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-columns text-lg"></i>
                    </button>
                </div>

                <nav class="space-y-1">
                    <!-- <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-600 rounded-xl hover:bg-slate-50 transition">
                        <i class="fa-solid fa-user w-5 text-slate-400"></i> Users
                    </a> -->
                    <a href="/customers" class="flex items-center gap-3 px-4 py-3 text-sm font-medium {{ Request::is('customers*') ? 'text-slate-800 bg-slate-100' : 'text-slate-600 hover:bg-slate-50' }} rounded-xl transition">
                        <i class="fa-solid fa-users w-5 {{ Request::is('customers*') ? 'text-slate-500' : 'text-slate-400' }}"></i> Customers
                    </a>
                    <a href="/services" class="flex items-center gap-3 px-4 py-3 text-sm font-medium {{ Request::is('services*') ? 'text-slate-800 bg-slate-100' : 'text-slate-600 hover:bg-slate-50' }} rounded-xl transition">
                        <i class="fa-solid fa-cube w-5 {{ Request::is('services*') ? 'text-slate-500' : 'text-slate-400' }}"></i> Services
                    </a>
                    <a href="/subscriptions" class="flex items-center gap-3 px-4 py-3 text-sm font-medium {{ Request::is('subscriptions*') ? 'text-slate-800 bg-slate-100' : 'text-slate-600 hover:bg-slate-50' }} rounded-xl transition">
                        <i class="fa-solid fa-file-lines w-5 {{ Request::is('subscriptions*') ? 'text-slate-500' : 'text-slate-400' }}"></i> Subscription
                    </a>
                </nav>
            </div>

            <!-- <div>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-500 rounded-xl hover:bg-red-50 hover:text-red-600 transition">
                    <i class="fa-solid fa-door-open w-5"></i> Sign Out
                </a>
            </div> -->
        </aside>

        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>