<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-72 bg-slate-900 min-h-screen border-r border-slate-800 p-6 hidden lg:block">

        <h1 class="text-3xl font-bold text-cyan-400">
            AdminPro
        </h1>

        <p class="text-slate-400 mt-2 text-sm">
            Laravel Admin Panel
        </p>

        <nav class="mt-10 space-y-3">
            <a href="#" class="block bg-slate-800 hover:bg-cyan-500/20 transition px-4 py-3 rounded-2xl">
                Dashboard
            </a>

            <a href="#" class="block bg-slate-800 hover:bg-cyan-500/20 transition px-4 py-3 rounded-2xl">
                Analytics
            </a>

            <a href="#" class="block bg-slate-800 hover:bg-cyan-500/20 transition px-4 py-3 rounded-2xl">
                Orders
            </a>

            <a href="#" class="block bg-slate-800 hover:bg-cyan-500/20 transition px-4 py-3 rounded-2xl">
                Customers
            </a>

            <a href="#" class="block bg-slate-800 hover:bg-cyan-500/20 transition px-4 py-3 rounded-2xl">
                Settings
            </a>
        </nav>

    </aside>


    <!-- Main -->
    <main class="flex-1 p-8">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">

            <div>
                <h2 class="text-4xl font-bold">
                    Dashboard Overview
                </h2>

                <p class="text-slate-400 mt-2">
                    Monitor your business performance.
                </p>
            </div>

            <div class="flex items-center gap-4">

                <input
                    type="text"
                    placeholder="Search..."
                    class="bg-slate-900 border border-slate-700 px-4 py-3 rounded-2xl outline-none focus:border-cyan-500"
                >

                <div class="w-12 h-12 rounded-full bg-cyan-500 flex items-center justify-center font-bold">
                    N
                </div>

            </div>

        </div>


        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800">
                <p class="text-slate-400 text-sm">Revenue</p>
                <h3 class="text-3xl font-bold mt-2">{{ $stats['revenue'] }}</h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800">
                <p class="text-slate-400 text-sm">Users</p>
                <h3 class="text-3xl font-bold mt-2">{{ $stats['users'] }}</h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800">
                <p class="text-slate-400 text-sm">Orders</p>
                <h3 class="text-3xl font-bold mt-2">{{ $stats['orders'] }}</h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800">
                <p class="text-slate-400 text-sm">Conversion</p>
                <h3 class="text-3xl font-bold mt-2">{{ $stats['conversion'] }}</h3>
            </div>

        </div>


        <!-- Revenue Chart -->
        <div class="bg-slate-900 rounded-3xl p-6 border border-slate-800 mb-10">

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-semibold">
                        Revenue Analytics
                    </h3>

                    <p class="text-slate-400 text-sm mt-1">
                        Monthly growth statistics
                    </p>
                </div>

                <button class="bg-cyan-500 text-slate-950 px-5 py-2 rounded-xl font-semibold hover:scale-105 transition">
                    Export
                </button>
            </div>


            <div class="h-80 flex items-end gap-4">

                <div class="bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-3xl w-full h-[45%]"></div>
                <div class="bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-3xl w-full h-[70%]"></div>
                <div class="bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-3xl w-full h-[55%]"></div>
                <div class="bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-3xl w-full h-[90%]"></div>
                <div class="bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-3xl w-full h-[65%]"></div>
                <div class="bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-3xl w-full h-[120%]"></div>

            </div>

        </div>


        <!-- Orders Table -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 p-6 overflow-x-auto">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-semibold">
                        Recent Orders
                    </h3>

                    <p class="text-slate-400 text-sm mt-1">
                        Latest transactions
                    </p>
                </div>
            </div>


            <table class="w-full min-w-[700px]">

                <thead>
                    <tr class="border-b border-slate-800 text-left text-slate-400">
                        <th class="pb-4">Order ID</th>
                        <th class="pb-4">Customer</th>
                        <th class="pb-4">Amount</th>
                        <th class="pb-4">Status</th>
                        <th class="pb-4">Action</th>
                    </tr>
                </thead>


                <tbody>

                    @foreach($orders as $order)

                    <tr class="border-b border-slate-800 hover:bg-slate-800/40 transition">

                        <td class="py-5 font-medium">
                            {{ $order['id'] }}
                        </td>

                        <td>
                            {{ $order['customer'] }}
                        </td>

                        <td>
                            {{ $order['amount'] }}
                        </td>

                        <td>
                            <span class="bg-cyan-500/20 text-cyan-400 px-3 py-1 rounded-full text-sm">
                                {{ $order['status'] }}
                            </span>
                        </td>

                        <td>
                            <button class="bg-cyan-500 text-slate-950 px-4 py-2 rounded-xl font-semibold hover:scale-105 transition">
                                Details
                            </button>
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>