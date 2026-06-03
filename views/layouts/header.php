<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee IMS</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#f0f4ff',
                            100: '#e0eaff',
                            200: '#c7d7fe',
                            300: '#a5bcfd',
                            400: '#8098fb',
                            500: '#6270f7',
                            600: '#4a4feb',
                            700: '#3d3ecf',
                            800: '#3234a7',
                            900: '#2d3184',
                        },
                        slate: {
                            850: '#172033',
                            950: '#0b1120',
                        }
                    },
                    fontFamily: {
                        sans: ['"DM Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        * { font-family: 'DM Sans', sans-serif; }
        body { background: #f8faff; }

        /* Sidebar */
        .sidebar { background: linear-gradient(180deg, #1e2440 0%, #151929 100%); }
        .nav-link { transition: all 0.15s ease; }
        .nav-link:hover, .nav-link.active {
            background: rgba(98,112,247,0.18);
            color: #a5bcfd;
            border-left: 3px solid #6270f7;
        }
        .nav-link { border-left: 3px solid transparent; }

        /* Cards */
        .stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(98,112,247,0.12); }

        /* DataTable custom */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #6270f7 !important;
            color: white !important;
            border: none !important;
            border-radius: 6px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #4a4feb !important;
            color: white !important;
            border: none !important;
            border-radius: 6px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 4px 12px;
            outline: none;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 4px 8px;
        }
        table.dataTable thead th {
            background: #f8faff;
            color: #475569;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        table.dataTable tbody tr:hover { background: #f0f4ff !important; }

        /* Status badges */
        .badge-active   { background:#dcfce7; color:#166534; }
        .badge-inactive { background:#f1f5f9; color:#475569; }
        .badge-resigned { background:#fee2e2; color:#991b1b; }
        .badge-leave    { background:#fef3c7; color:#92400e; }

        /* Modal */
        .modal-backdrop {
            background: rgba(15,20,40,0.6);
            backdrop-filter: blur(4px);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #1e2440; }
        ::-webkit-scrollbar-thumb { background: #4a4feb; border-radius: 10px; }

        /* Flash */
        .flash-success { background: #dcfce7; border-left: 4px solid #22c55e; color: #166534; }
        .flash-error   { background: #fee2e2; border-left: 4px solid #ef4444; color: #991b1b; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

<?php
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments    = explode('/', $currentPath);
// Detect current page — skip the folder prefix (e.g. "employee-ims")
$scriptDir   = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
$stripped    = $scriptDir ? ltrim(str_replace($scriptDir, '', '/' . $currentPath), '/') : $currentPath;
$parts       = explode('/', trim($stripped, '/'));
$currentPage = $parts[0] ?: 'dashboard';
?>

<!-- Sidebar -->
<aside class="sidebar w-64 flex-shrink-0 flex flex-col h-full overflow-y-auto">

    <!-- Logo -->
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <div class="w-9 h-9 rounded-xl bg-brand-600 flex items-center justify-center shadow-lg">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-white font-semibold text-sm leading-tight">Employee IMS</p>
            <p class="text-white/40 text-xs">HR Management</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 space-y-1">

        <p class="text-white/30 text-xs uppercase font-semibold tracking-wider px-3 mb-2 mt-1">Main</p>

        <a href="<?= $basePath ?>/dashboard"
           class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?> flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <a href="<?= $basePath ?>/employees/index"
           class="nav-link <?= $currentPage === 'employees' ? 'active' : '' ?> flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Employees
        </a>

        <p class="text-white/30 text-xs uppercase font-semibold tracking-wider px-3 mb-2 mt-4">Settings</p>

        <a href="<?= $basePath ?>/sites/index"
           class="nav-link <?= $currentPage === 'sites' ? 'active' : '' ?> flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Sites
        </a>

        <a href="<?= $basePath ?>/roles/index"
           class="nav-link <?= $currentPage === 'roles' ? 'active' : '' ?> flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Roles
        </a>

        <a href="<?= $basePath ?>/shifts/index"
           class="nav-link <?= $currentPage === 'shifts' ? 'active' : '' ?> flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Shifts
        </a>
    </nav>

    <!-- Footer -->
    <div class="px-4 py-4 border-t border-white/10">
        <p class="text-white/25 text-xs text-center">Employee IMS v1.0</p>
    </div>
</aside>

<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">

    <!-- Top Bar -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm flex-shrink-0">
        <div>
            <h1 class="text-slate-800 font-semibold text-lg capitalize">
                <?= $currentPage === 'dashboard' ? 'Dashboard' : ucfirst($currentPage) ?>
            </h1>
            <p class="text-slate-400 text-xs"><?= date('l, F j, Y') ?></p>
        </div>
        <?php if ($currentPage === 'employees'): ?>
        <a href="<?= $basePath ?>/employees/create"
           class="flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Employee
        </a>
        <?php endif; ?>
    </header>

    <!-- Page Content -->
    <main class="flex-1 overflow-y-auto p-6">

    <?php if (isset($flash) && $flash): ?>
        <div class="flash-<?= $flash['type'] ?> px-4 py-3 rounded-lg mb-5 flex items-center gap-3 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <?php if ($flash['type'] === 'success'): ?>
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                <?php else: ?>
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                <?php endif; ?>
            </svg>
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>
