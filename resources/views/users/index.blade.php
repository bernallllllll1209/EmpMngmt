@php
    $portal = $portal ?? 'client';
    $active = $active ?? ($portal === 'admin' ? 'clients' : 'employees');
    $title = $title ?? ($portal === 'admin' ? 'Client Management' : 'Employee Management');
    $entityLabel = $entityLabel ?? ($portal === 'admin' ? 'client' : 'employee');
    $entityLabelPlural = $entityLabelPlural ?? ($portal === 'admin' ? 'clients' : 'employees');
    $primaryIdLabel = $primaryIdLabel ?? ($portal === 'admin' ? 'Client ID' : 'Employee ID');
    $navItems = $portal === 'admin'
        ? [
            ['label' => 'Registration', 'route' => route('admin.itsm.registration'), 'key' => 'registration'],
            ['label' => 'Client Management', 'route' => route('admin.itsm.clients'), 'key' => 'clients'],
            ['label' => 'Service Desk', 'route' => route('admin.itsm.service-desk'), 'key' => 'service-desk'],
        ]
        : [
            ['label' => 'Employee Management', 'route' => route('client.itsm.employees'), 'key' => 'employees'],
            ['label' => 'Service Desk', 'route' => route('client.itsm.service-desk'), 'key' => 'service-desk'],
            ['label' => 'Compliance Tracking', 'route' => route('client.itsm.compliance'), 'key' => 'compliance'],
            ['label' => 'Risk Management', 'route' => route('client.itsm.risk'), 'key' => 'risk'],
            ['label' => 'Audit Trail', 'route' => route('client.itsm.audit-trail'), 'key' => 'audit-trail'],

        ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexora | {{ $title }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/nexora-icon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="min-h-screen bg-[#1B365D] font-sans text-white">
    <div class="flex min-h-screen flex-col">
        <x-itsm-header
            :home-route="$portal === 'admin' ? route('admin.itsm.registration') : route('client.itsm.employees')"
            :active="$active"
            :nav-items="$navItems"
        />

        <main class="relative flex-1 overflow-hidden p-8">
            <img src="{{ asset('images/nexora-icon.png') }}" alt="" class="pointer-events-none absolute left-1/2 top-1/2 w-[64rem] -translate-x-1/2 -translate-y-1/2 opacity-10 blur-sm">

            <div class="relative z-10 grid min-h-[calc(100vh-10rem)] grid-cols-[22rem_1fr] gap-6">
                <aside class="rounded-[1.875rem] bg-white p-8 text-slate-950">
                    <nav class="space-y-6 text-xl">
                            <a href="{{ route('users.index') }}" class="block font-extrabold">All Employees</a>
                            <a href="{{ route('users.pending') }}" class="block font-medium hover:text-[#346DCB]">Pending Approvals</a>
                            <a href="{{ route('users.roles') }}" class="block font-medium hover:text-[#346DCB]">Roles & Permissions</a>
                    </nav>
                </aside>

                <section class="flex flex-col gap-6">
                    <div class="flex items-center justify-between rounded-[1.875rem] bg-[#e9eaef] px-10 py-6 text-slate-950">
                        <h1 class="text-4xl font-extrabold">{{ $title }}</h1>

                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-3 rounded-full bg-slate-200 px-6 py-3 text-1xl text-slate-500">
                                <span>Search</span>
                                <input type="text" id="tableSearch" class="w-48 border-0 bg-transparent text-1xl text-slate-900 outline-none">
                            </label>

                            <button type="button" id="editSelectedButton" disabled class="rounded-full bg-slate-500 px-6 py-3 text-1xl font-semibold text-white opacity-50 transition enabled:bg-[#0B1E3D] enabled:opacity-100 enabled:hover:bg-[#132B52]">
                                Edit selected
                            </button>
                        </div>
                    </div>

                    <div class="flex-1 rounded-[1.875rem] bg-white p-8 text-slate-950">
                        @if ($errors->any())
                            <div class="mb-6 rounded-md bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mb-6 rounded-md bg-green-50 px-4 py-3 text-sm font-semibold text-green-700">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('generated_credentials'))
                            <div class="mb-6 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                                <p class="font-bold">Company admin credentials</p>
                                <p class="mt-2">Username: <span class="font-mono">{{ session('generated_credentials.username') }}</span></p>
                                <p>Password: <span class="font-mono">{{ session('generated_credentials.password') }}</span></p>
                            </div>
                        @endif

                        <div class="mb-6 flex items-center justify-between">
                            <h2 class="text-xl font-semibold">All {{ $entityLabelPlural }}</h2>
                            <label class="flex items-center gap-2 text-base">
                                <input type="checkbox" id="selectAllCheckbox" class="h-5 w-5 accent-[#346DCB]">
                                Select All
                            </label>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse" id="usersTable">
                                <thead>
                                    <tr class="border-b-2 border-slate-200 text-left text-lg font-semibold">
                                        <th class="sortable cursor-pointer whitespace-nowrap px-2 py-4">{{ $primaryIdLabel }}</th>
                                        <th class="sortable cursor-pointer whitespace-nowrap px-2 py-4">{{ $portal === 'admin' ? 'Company' : 'Username' }}</th>
                                        <th class="sortable cursor-pointer whitespace-nowrap px-2 py-4">{{ $portal === 'admin' ? 'Primary Contact' : 'Full Name' }}</th>
                                        <th class="sortable cursor-pointer whitespace-nowrap px-2 py-4">{{ $portal === 'admin' ? 'Admin Login' : 'Email' }}</th>
                                        <th class="sortable cursor-pointer whitespace-nowrap px-2 py-4">{{ $portal === 'admin' ? 'Industry' : 'Department' }}</th>
                                        <th class="sortable cursor-pointer whitespace-nowrap px-2 py-4">Status</th>
                                        <th class="px-2 py-4 text-center"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $index => $user)
                                        <tr
                                            class="border-b border-slate-200"
                                            data-row-id="{{ $user->id }}"
                                            data-company-name="{{ $portal === 'admin' ? e($user->company_name) : '' }}"
                                            data-admin-name="{{ $portal === 'admin' ? e($user->admin_name) : '' }}"
                                            data-company-email="{{ $portal === 'admin' ? e($user->company_email) : '' }}"
                                            data-phone-no="{{ $portal === 'admin' ? e($user->phone_no) : '' }}"
                                            data-industry="{{ $portal === 'admin' ? e($user->industry) : '' }}"
                                            data-status="{{ e($user->status ?? 'Active') }}"
                                            data-username="{{ $portal === 'client' ? e($user->username ?? '') : '' }}"
                                            data-name="{{ $portal === 'client' ? e($user->name ?? '') : '' }}"
                                            data-email="{{ $portal === 'client' ? e($user->email ?? '') : '' }}"
                                            data-department="{{ $portal === 'client' ? e($user->department ?? '') : '' }}"
                                        >
                                            <td class="px-2 py-4">{{ $portal === 'admin' ? 'CL-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT) : 'EMP-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT) }}</td>
                                            <td class="px-2 py-4">{{ $portal === 'admin' ? $user->company_name : ($user->username ?? 'employee') }}</td>
                                            <td class="px-2 py-4">{{ $portal === 'admin' ? $user->admin_name : ($user->name ?? $user->full_name ?? 'Employee') }}</td>
                                            <td class="px-2 py-4">{{ $portal === 'admin' ? ($user->adminUser?->username ?? 'Not generated') : ($user->email ?? 'employee@company.com') }}</td>
                                            <td class="px-2 py-4">{{ $portal === 'admin' ? ($user->industry ?? 'ERP Client') : ($user->department ?? 'General') }}</td>
                                            <td class="px-2 py-4">{{ $user->status ?? 'Active' }}</td>
                                            <td class="px-2 py-4 text-center"><input type="checkbox" class="row-checkbox h-5 w-5 accent-[#346DCB]"></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-2 py-12 text-center text-slate-500">No {{ $entityLabelPlural }} found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </main>

        <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-6">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-8 text-slate-950 shadow-2xl">
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-2xl font-bold">Edit {{ ucfirst($entityLabel) }}</h2>
                    <button type="button" id="closeEditModal" class="text-2xl font-bold text-slate-500 hover:text-slate-950">&times;</button>
                </div>

                <form id="editForm" method="POST" action="#" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    @csrf
                    @method('PATCH')

                    @if ($portal === 'admin')
                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Company Name</span>
                            <input type="text" name="company_name" id="edit_company_name" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Admin Name</span>
                            <input type="text" name="admin_name" id="edit_admin_name" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Company Email</span>
                            <input type="email" name="company_email" id="edit_company_email" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Phone No.</span>
                            <input type="text" name="phone_no" id="edit_phone_no" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Industry</span>
                            <input type="text" name="industry" id="edit_industry" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>
                    @else
                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Username</span>
                            <input type="text" name="username" id="edit_username" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Full Name</span>
                            <input type="text" name="name" id="edit_name" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Email</span>
                            <input type="email" name="email" id="edit_email" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Department</span>
                            <input type="text" name="department" id="edit_department" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>
                    @endif

                    <label class="block">
                        <span class="mb-2 block text-sm font-semibold">Status</span>
                        <select name="status" id="edit_status" class="h-11 w-full rounded border border-slate-300 px-3">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Pending">Pending</option>
                            <option value="Suspended">Suspended</option>
                        </select>
                    </label>

                    <div class="flex justify-end gap-3 pt-5 md:col-span-2">
                        <button type="button" id="cancelEditModal" class="rounded-md border border-slate-300 px-5 py-2 font-semibold text-slate-700 hover:bg-slate-100">Cancel</button>
                        <button type="submit" class="rounded-md bg-[#346DCB] px-5 py-2 font-semibold text-white hover:bg-[#2554a3]">Save changes</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($portal === 'client')
            <div id="addModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-6">
                <div class="w-full max-w-2xl rounded-2xl bg-white p-8 text-slate-950 shadow-2xl">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-bold">Add Employee</h2>
                        <button type="button" id="closeAddModal" class="text-2xl font-bold text-slate-500 hover:text-slate-950">&times;</button>
                    </div>

                    <form method="POST" action="{{ route('client.itsm.employees.store') }}" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        @csrf

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Username</span>
                            <input type="text" name="username" value="{{ old('username') }}" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Full Name</span>
                            <input type="text" name="name" value="{{ old('name') }}" required class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Email</span>
                            <input type="email" name="email" value="{{ old('email') }}" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Department</span>
                            <input type="text" name="department" value="{{ old('department') }}" class="h-11 w-full rounded border border-slate-300 px-3">
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-sm font-semibold">Status</span>
                            <select name="status" class="h-11 w-full rounded border border-slate-300 px-3">
                                <option value="Active" @selected(old('status') === 'Active')>Active</option>
                                <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
                                <option value="Pending" @selected(old('status') === 'Pending')>Pending</option>
                                <option value="Suspended" @selected(old('status') === 'Suspended')>Suspended</option>
                            </select>
                        </label>

                        <div class="flex justify-end gap-3 pt-5 md:col-span-2">
                            <button type="button" id="cancelAddModal" class="rounded-md border border-slate-300 px-5 py-2 font-semibold text-slate-700 hover:bg-slate-100">Cancel</button>
                            <button type="submit" class="rounded-md bg-[#346DCB] px-5 py-2 font-semibold text-white hover:bg-[#2554a3]">Create employee</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        const portal = @json($portal);
        const updateUrlTemplate = @json($portal === 'admin'
            ? route('admin.itsm.clients.update', ['company' => '__ID__'])
            : route('client.itsm.employees.update', ['employee' => '__ID__']));
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const searchInput = document.getElementById('tableSearch');
        const tableBody = document.querySelector('#usersTable tbody');
        const editSelectedButton = document.getElementById('editSelectedButton');
        const editModal = document.getElementById('editModal');
        const editForm = document.getElementById('editForm');
        const addModal = document.getElementById('addModal');
        const getRowCheckboxes = () => document.querySelectorAll('.row-checkbox');
        const checkedRows = () => Array.from(getRowCheckboxes())
            .filter((checkbox) => checkbox.checked)
            .map((checkbox) => checkbox.closest('tr'));

        function updateEditButtonState() {
            if (!editSelectedButton) return;
            editSelectedButton.disabled = checkedRows().length !== 1;
        }

        function setField(id, value) {
            const field = document.getElementById(id);
            if (field) field.value = value ?? '';
        }

        function openEditModal(row) {
            const id = row.dataset.rowId;
            editForm.action = updateUrlTemplate.replace('__ID__', id);

            if (portal === 'admin') {
                setField('edit_company_name', row.dataset.companyName);
                setField('edit_admin_name', row.dataset.adminName);
                setField('edit_company_email', row.dataset.companyEmail);
                setField('edit_phone_no', row.dataset.phoneNo);
                setField('edit_industry', row.dataset.industry);
            } else {
                setField('edit_username', row.dataset.username);
                setField('edit_name', row.dataset.name);
                setField('edit_email', row.dataset.email);
                setField('edit_department', row.dataset.department);
            }

            setField('edit_status', row.dataset.status || 'Active');
            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
        }

        function closeEditModal() {
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function () {
                Array.from(getRowCheckboxes())
                    .filter((checkbox) => !checkbox.closest('tr').classList.contains('hidden'))
                    .forEach((checkbox) => checkbox.checked = this.checked);
                updateEditButtonState();
            });
        }

        getRowCheckboxes().forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                if (checkbox.checked) {
                    getRowCheckboxes().forEach((other) => {
                        if (other !== checkbox) other.checked = false;
                    });
                }
                updateEditButtonState();
            });
        });

        editSelectedButton?.addEventListener('click', () => {
            const row = checkedRows()[0];
            if (row) openEditModal(row);
        });

        document.getElementById('closeEditModal')?.addEventListener('click', closeEditModal);
        document.getElementById('cancelEditModal')?.addEventListener('click', closeEditModal);
        editModal?.addEventListener('click', (event) => {
            if (event.target === editModal) closeEditModal();
        });

        function openAddModal() {
            addModal?.classList.remove('hidden');
            addModal?.classList.add('flex');
        }

        function closeAddModal() {
            addModal?.classList.add('hidden');
            addModal?.classList.remove('flex');
        }

        document.getElementById('addEntityButton')?.addEventListener('click', () => {
            if (portal === 'admin') {
                window.location.href = @json(route('admin.itsm.registration'));
                return;
            }

            openAddModal();
        });
        document.getElementById('closeAddModal')?.addEventListener('click', closeAddModal);
        document.getElementById('cancelAddModal')?.addEventListener('click', closeAddModal);
        addModal?.addEventListener('click', (event) => {
            if (event.target === addModal) closeAddModal();
        });

        if (searchInput && tableBody) {
            searchInput.addEventListener('input', function (event) {
                const query = event.target.value.toLowerCase();

                tableBody.querySelectorAll('tr').forEach((row) => {
                    const rowText = Array.from(row.querySelectorAll('td'))
                        .map((cell) => cell.textContent.toLowerCase())
                        .join(' ');

                    row.classList.toggle('hidden', !rowText.includes(query));
                });

                updateEditButtonState();
            });
        }

        document.querySelectorAll('#usersTable th.sortable').forEach((header) => {
            header.addEventListener('click', () => {
                const rows = Array.from(tableBody.querySelectorAll('tr'));
                const index = Array.from(header.parentNode.children).indexOf(header);
                const direction = header.dataset.direction === 'asc' ? -1 : 1;

                document.querySelectorAll('#usersTable th.sortable').forEach((item) => item.dataset.direction = '');
                header.dataset.direction = direction === 1 ? 'asc' : 'desc';

                rows.sort((a, b) => a.children[index].textContent.trim().localeCompare(
                    b.children[index].textContent.trim(),
                    undefined,
                    { numeric: true }
                ) * direction);

                tableBody.append(...rows);
            });
        });
    </script>
</body>
</html>
