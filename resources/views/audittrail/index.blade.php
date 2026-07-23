@php
    $portal = $portal ?? 'client';
    $active = $active ?? 'audit-trail';
    $title = $title ?? 'Audit Trail';
    
    $navItems = $portal === 'admin'
        ? [
            ['label' => 'Registration', 'route' => route('admin.itsm.registration'), 'key' => 'registration'],
            ['label' => 'Client Management', 'route' => route('admin.itsm.clients'), 'key' => 'clients'],
            ['label' => 'Service Desk', 'route' => route('admin.itsm.service-desk'), 'key' => 'service-desk'],
            ['label' => 'Audit Trail', 'route' => route('admin.itsm.audit-trail'), 'key' => 'audit-trail'],
        ]
        : [
            ['label' => 'Employee Management', 'route' => route('client.itsm.employees'), 'key' => 'employees'],
            ['label' => 'Service Desk', 'route' => route('client.itsm.service-desk'), 'key' => 'service-desk'],
            ['label' => 'Compliance Tracking', 'route' => route('client.itsm.compliance'), 'key' => 'compliance'],
            ['label' => 'Risk Management', 'route' => route('client.itsm.risk'), 'key' => 'risk'],
            ['label' => 'Audit Trail', 'route' => route('client.itsm.audit-trail'), 'key' => 'audit-trail'],
        ];

    $exportRoute = $portal === 'admin' 
        ? route('admin.itsm.audit-trail.export', ['search' => request('search')]) 
        : route('client.itsm.audit-trail.export', ['search' => request('search')]);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXORA ERP - {{ $title }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/nexora-icon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#1b365d] font-sans text-white antialiased">

    <div class="flex min-h-screen flex-col">
        <!-- HEADER COMPONENT -->
        <x-itsm-header
            :home-route="$portal === 'admin' ? route('admin.itsm.registration') : route('client.itsm.employees')"
            :active="$active"
            :nav-items="$navItems"
        />
        
        <!-- MAIN BODY AREA -->
        <main class="relative flex-1 p-8 overflow-hidden bg-[#1b365d]">
            <!-- Background Image Watermark -->
            <img src="{{ asset('images/nexora-icon.png') }}" alt="" class="pointer-events-none absolute left-1/2 top-1/2 w-[64rem] -translate-x-1/2 -translate-y-1/2 opacity-10 blur-sm">

            <div class="relative z-10 flex flex-col gap-6">
                
                <!-- Page Title Box -->
                <div class="flex items-center justify-between rounded-[2rem] bg-[#E3E8EE] px-10 py-8 text-slate-950 shadow-2xl">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#3561A7]">COMPANY ADMIN PORTAL</span>
                        <h1 class="text-4xl font-black tracking-tight text-slate-950 mt-1">Audit Trail</h1>
                        <p class="text-sm font-medium text-slate-600 mt-1">Track operational, compliance, and system activity logs for your company.</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <!-- Server-Side Search Form -->
                        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-3">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Search logs..." 
                                class="w-72 rounded-full bg-white px-6 py-2.5 text-sm text-slate-800 placeholder-slate-400 outline-none shadow-sm transition focus:ring-2 focus:ring-[#3B72CD]/30"
                            >
                        </form>

                        <!-- Dynamic CSV Export Button -->
                        <a 
                            href="{{ $exportRoute }}" 
                            class="rounded-full bg-[#3B72CD] px-7 py-3 text-sm font-semibold text-white hover:bg-[#2B5EB5] transition shadow-md inline-block"
                        >
                            Export Logs
                        </a>
                    </div>
                </div>

                <!-- Main Content Card -->
                <div class="flex-1 rounded-[2rem] bg-white p-10 text-slate-950 shadow-2xl">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900">System Logs & Activities</h2>
                    </div>

                    <!-- Database Table Container -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse" id="auditTable">
                            <thead>
                                <tr class="border-b border-slate-200 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    <th class="px-4 pb-4">Log ID</th>
                                    <th class="px-4 pb-4">User</th>
                                    <th class="px-4 pb-4">Department</th>
                                    <th class="px-4 pb-4">Page/Module</th>
                                    <th class="px-4 pb-4">Date & Time</th>
                                    <th class="px-4 pb-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-slate-700">
                                @forelse ($logs as $log)
                                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                        <td class="px-4 py-4 font-semibold text-slate-900">
                                            #LOG-{{ str_pad($log->id, 3, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="px-4 py-4">{{ $log->username }}</td>
                                        <td class="px-4 py-4">{{ $log->department }}</td>
                                        <td class="px-4 py-4">{{ $log->module }}</td>
                                        <td class="px-4 py-4 text-slate-500">
                                            {{ $log->created_at->format('F d, Y - H:i') }}
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <button 
                                                type="button"
                                                class="rounded-full bg-[#EBF1FA] px-5 py-1.5 text-xs font-bold text-[#3B72CD] hover:bg-[#3B72CD] hover:text-white transition"
                                                onclick="showDetails(
                                                    '#LOG-{{ str_pad($log->id, 3, '0', STR_PAD_LEFT) }}',
                                                    '{{ e($log->username) }}',
                                                    '{{ e($log->department) }}',
                                                    '{{ e($log->action) }}',
                                                    '{{ e($log->module) }}',
                                                    '{{ $log->created_at->format('F d, Y - H:i') }}'
                                                )"
                                            >
                                                Details
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-12 text-center text-sm font-medium text-slate-400">
                                            No audit log records found in the database.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Links -->
                    <div class="mt-6">
                        {{ $logs->links() }}
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Audit Details Modal -->
    <div id="auditModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-6 backdrop-blur-sm">
        <div class="w-full max-w-lg rounded-3xl bg-white p-8 text-slate-950 shadow-2xl">
            <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-xl font-bold text-slate-900">Audit Trail Details</h3>
                <button type="button" onclick="closeModal()" class="text-2xl font-bold text-slate-400 hover:text-slate-950 transition">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Log ID</span>
                    <span id="modalLogId" class="font-semibold text-slate-900"></span>
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">User</span>
                    <span id="modalUser" class="font-medium text-slate-800"></span>
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Department</span>
                    <span id="modalDept" class="font-medium text-slate-800"></span>
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Action</span>
                    <span id="modalAction" class="font-medium text-slate-800"></span>
                </div>
                <div class="col-span-2">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Page / Module</span>
                    <span id="modalModule" class="font-medium text-slate-800"></span>
                </div>
                <div class="col-span-2">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Date & Time</span>
                    <span id="modalDatetime" class="font-medium text-slate-800"></span>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button 
                    type="button" 
                    onclick="closeModal()" 
                    class="rounded-xl bg-[#071325] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#102444] transition"
                >
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function showDetails(logId, user, department, action, module, datetime) {
            document.getElementById("modalLogId").innerText = logId;
            document.getElementById("modalUser").innerText = user;
            document.getElementById("modalDept").innerText = department;
            document.getElementById("modalAction").innerText = action;
            document.getElementById("modalModule").innerText = module;
            document.getElementById("modalDatetime").innerText = datetime;

            const modal = document.getElementById("auditModal");
            modal.classList.remove("hidden");
            modal.classList.add("flex");  
        }

        function closeModal() {
            const modal = document.getElementById("auditModal");
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        }
    </script>
</body>
</html>