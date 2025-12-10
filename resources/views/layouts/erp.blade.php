<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khashab ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Dosis:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .logo-fixed {
            width: 300px !important;
            height: auto !important;
            max-width: unset !important;
        }

        .sidebar-item span {
            position: relative;
            display: inline-block;
            padding-bottom: 2px;
            /* spacing above the line */
        }

        .sidebar-item span::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: #553527;
            border-radius: 2px;
            transition: width 0.25s ease-in-out;
        }

        /* Hover underline */
        .sidebar-item:hover span::after {
            width: 100%;
        }

        /* Active: underline stays */
        .sidebar-item.active span::after {
            width: 100%;
        }
    </style>
</head>

<body class="bg-[#e8dfcf] flex relative z-0 font-sans">


    <!-- Sidebar -->
    <aside class="w-64 h-screen bg-[#fef7e9] shadow-md fixed left-0 top-0 flex flex-col">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-gray-800">Khashab ERP</h1>
        </div>

        <nav class="flex-1 p-4">
            <ul class="space-y-2">

                <li>
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-item block px-4 py-2
   {{ request()->is('dashboard') ? 'active font-bold text-[#553527]' : '' }}">
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('customers.index') }}"
                        class="sidebar-item block px-4 py-2
                       {{ request()->is('customers*') ? 'active font-bold text-[#553527]' : '' }}">
                        <span>Clients</span>
                    </a>
                </li>

                <li>
                    <a href="/projects"
                        class="sidebar-item block px-4 py-2
                       {{ request()->is('projects*')? 'active font-bold text-[#553527]' : '' }}">
                        <span>Projects</span>
                    </a>
                </li>

                <li>
                    <a href="/quotations"
                        class="sidebar-item block px-4 py-2
                       {{ request()->is('quotations*')? 'active font-bold text-[#553527]' : '' }}">
                        <span>Quotations</span>
                    </a>
                </li>

                <li>
                    <a href="/production"
                        class="sidebar-item block px-4 py-2
                       {{ request()->is('production*') ? 'active font-bold text-[#553527]' : '' }}">
                        <span> Production</span>
                    </a>
                </li>

                <li>
                    <a href="/payments"
                        class="sidebar-item block px-4 py-2
                       {{ request()->is('payments*')? 'active font-bold text-[#553527]' : '' }}">
                        <span>Payments</span>
                    </a>
                </li>


            </ul>
        </nav>

        <div class="p-4 border-t">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-[#553527] text-white py-2 rounded-lg hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="ml-64 w-full min-h-screen p-8 relative transform-none">

        <div class="flex justify-start mb-4">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Khashab Logo"
                class="logo-fixed block">

        </div>

        @yield('content')
    </main>

    @yield('scripts')

</body>

</html>