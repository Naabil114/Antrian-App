<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sistem Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            transition: width 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
        .sidebar.collapsed .sidebar-icon {
            @apply mx-auto;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar.collapsed {
                width: 64px;
            }
        }
        .nav-item.active {
            @apply bg-gradient-to-r from-blue-500 to-indigo-600 shadow-lg text-white;
        }
        .card {
            @apply bg-white rounded-xl shadow-lg transition-all duration-300 hover:shadow-xl;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="flex items-center justify-between px-6 py-4 max-w-7xl mx-auto">
            <div class="flex items-center space-x-4">
                <button id="sidebarToggle" class="md:hidden text-gray-600 focus:outline-none">
                    <i class="fas fa-bars w-6 h-6"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-900">Admin Panel</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600 hidden sm:block">Selamat datang, Admin</span>
                <button class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 focus:ring-2 focus:ring-red-400">
                    Logout
                </button>
            </div>
        </div>
    </header>

    <!-- Main Layout -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar bg-blue-900 text-white w-64 fixed inset-y-0 z-40 md:static md:translate-x-0 transition-all duration-300">
            <div class="flex flex-col h-full">
                <div class="p-6 flex items-center justify-between">
                    <h2 class="text-xl font-semibold sidebar-text">Sistem Antrian</h2>
                    <button id="sidebarCollapse" class="hidden md:block text-white focus:outline-none">
                        <i class="fas fa-chevron-left w-5 h-5"></i>
                    </button>
                </div>
                <nav class="flex-1 px-4 py-2">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ url('dashboard') }}" class="nav-item flex items-center px-4 py-3 rounded-lg transition duration-200 hover:bg-blue-700 {{ request()->is('dashboard*') ? 'bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold shadow-lg' : 'text-gray-200 hover:text-white' }}">
                                <i class="fas fa-home w-5 h-5 mr-3 sidebar-icon"></i>
                                <span class="sidebar-text">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('antrian') }}" class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition duration-200 {{ request()->is('antrian*') ? 'bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold shadow-lg' : 'text-gray-200 hover:text-white' }}">
                                <i class="fas fa-users w-5 h-5 mr-3 sidebar-icon"></i>
                                <span class="sidebar-text">Antrian</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('loket') }}" class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition duration-200  {{ request()->is('loket*') ? 'bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold shadow-lg' : 'text-gray-200 hover:text-white' }}">
                                <i class="fas fa-ticket-alt w-5 h-5 mr-3 sidebar-icon"></i>
                                <span class="sidebar-text">Loket</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('laporan') }}" class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition duration-200 {{ request()->is('laporan*') ? 'active text-white' : '' }}">
                                <i class="fas fa-chart-bar w-5 h-5 mr-3 sidebar-icon"></i>
                                <span class="sidebar-text">Laporan</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 container mx-auto px-6 py-8 max-w-7xl">
            <div class="card p-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30，令hidden md:hidden"></div>

    <script>
        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarCollapse = document.getElementById('sidebarCollapse');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.add('hidden');
        });

        sidebarCollapse.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            sidebarCollapse.querySelector('i').classList.toggle('fa-chevron-left');
            sidebarCollapse.querySelector('i').classList.toggle('fa-chevron-right');
        });
    </script>
    @stack('scripts')
</body>
</html>