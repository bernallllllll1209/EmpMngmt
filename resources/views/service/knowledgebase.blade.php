@php
    $portal = $portal ?? 'client';
    $active = $active ?? 'service-desk';
    $title = 'Knowledge Base';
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

    $categories = [
        'General'  => $articles->where('category', 'General')->count(),
        'HR'       => $articles->where('category', 'HR')->count(),
        'Finance'  => $articles->where('category', 'Finance')->count(),
        'Security' => $articles->where('category', 'Security')->count(),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexora | Knowledge Base</title>
    <link class="favicon" rel="icon" type="image/x-icon" href="{{ asset('images/nexora-icon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-color: #1B365D;
            --card-bg: #FFFFFF;
            --text-dark: #0F172A;
            --text-slate: #64748B;
            --border-color: #E2E8F0;
            
            /* Accent & Interactions */
            --primary-blue: #2563EB;
            --primary-hover: #1D4ED8;
            --accent-bg: #F8FAFC;
            --badge-tag-bg: #F1F5F9;
            --badge-tag-text: #475569;
            
            /* Action Colors */
            --btn-view-bg: #EFF6FF;
            --btn-view-text: #1D4ED8;
            --btn-edit-bg: #F0FDF4;
            --btn-edit-text: #16A34A;
            --btn-delete-bg: #FEF2F2;
            --btn-delete-text: #DC2626;
        }

        body {
            background-color: var(--bg-color);
            color: #FFFFFF;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .nexora-header-wrapper {
            position: relative;
            z-index: 50;
        }

        .page-wrapper {
            position: relative;
            min-height: calc(100vh - 100px);
            padding: 32px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Watermark Background Logo */
        .bg-watermark {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 72rem;
            transform: translate(-50%, -50%);
            opacity: 0.05;
            filter: blur(4px);
            pointer-events: none;
            z-index: 0;
        }

        /* CONTENT SYSTEM CONTAINERS */
        .content-container {
            display: flex;
            flex-direction: column;
            gap: 24px;
            min-width: 0;
            width: 100%;
        }

        /* HEADER BANNER CARD */
        .header-card {
            background: linear-gradient(135deg, #e9ebf0 100%, #e9ebf0 100%);
            border-radius: 20px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }

        .portal-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .page-title {
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text-dark);
            margin: 0;
        }

        .page-subtitle {
            font-size: 15px;
            color: var(--text-slate);
            margin: 0;
            font-weight: 400;
            line-height: 1.6;
            max-width: 800px;
        }

        /* QUICK CATEGORIES GRID */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .category-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 24px;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 12px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .category-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-blue);
        }

        .category-card.active-category {
            border-color: var(--primary-blue);
            background-color: var(--btn-view-bg);
        }

        .category-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: var(--accent-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            transition: background-color 0.2s ease;
        }

        .category-card:hover .category-icon-wrapper {
            background-color: var(--btn-view-bg);
        }

        .category-icon {
            width: 22px;
            height: 22px;
        }

        .category-text-container {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .category-label {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .category-count {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-slate);
        }

        /* MAIN DIRECTORY CARD */
        .content-card {
            background-color: var(--card-bg);
            border-radius: 20px;
            padding: 32px;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 24px;
            width: 100%;
        }

        .card-meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .card-label-all {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.3px;
        }

        .search-container {
            background-color: var(--accent-bg);
            border-radius: 10px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            width: 280px;
            border: 1px solid var(--border-color);
            transition: border-color 0.2s ease;
        }

        .search-container:focus-within {
            border-color: var(--primary-blue);
        }

        .search-input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 13.5px;
            color: var(--text-dark);
            font-weight: 500;
            width: 100%;
        }

        .search-input::placeholder {
            color: #94A3B8;
        }

        .action-button {
            background-color: var(--primary-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
            white-space: nowrap;
        }

        .action-button:hover {
            background-color: var(--primary-hover);
        }

        /* ARTICLE DIRECTORY TABLE */
        .table-view {
            width: 100%;
            overflow-x: auto;
        }

        .articles-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .articles-table th {
            padding: 14px 16px;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-slate);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 1.5px solid var(--border-color);
            white-space: nowrap;
        }

        .articles-table td {
            padding: 16px;
            font-size: 13.5px;
            color: var(--text-dark);
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        .articles-table tr:hover td {
            background-color: var(--accent-bg);
        }

        .articles-table tr:last-child td {
            border-bottom: none;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .pill.tag {
            background-color: var(--badge-tag-bg);
            color: var(--badge-tag-text);
        }

        .actions-flex {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .btn-mini {
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-mini-view {
            background-color: var(--btn-view-bg);
            color: var(--btn-view-text);
        }

        .btn-mini-view:hover {
            background-color: #DBEAFE;
        }

        .btn-mini-edit {
            background-color: var(--btn-edit-bg);
            color: var(--btn-edit-text);
        }

        .btn-mini-edit:hover {
            background-color: #DCFCE7;
        }

        .btn-mini-delete {
            background-color: var(--btn-delete-bg);
            color: var(--btn-delete-text);
        }

        .btn-mini-delete:hover {
            background-color: #FEE2E2;
        }

        /* MODAL WINDOW SYSTEM */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            backdrop-filter: blur(8px);
        }

        .modal-container {
            background: var(--card-bg);
            color: var(--text-dark);
            width: 100%;
            max-width: 650px;
            border-radius: 20px;
            padding: 32px;
            border: 1px solid var(--border-color);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.3px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-slate);
        }

        .form-control {
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            outline: none;
            background: var(--accent-bg);
            color: var(--text-dark);
            transition: all 0.15s ease;
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            background: #FFFFFF;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 8px;
        }

        .btn-secondary {
            background-color: var(--accent-bg);
            color: var(--text-slate);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-secondary:hover {
            background-color: var(--badge-tag-bg);
            color: var(--text-dark);
        }

        /* ALERT MESSAGES */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .alert-success { background-color: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
        .alert-error { background-color: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }

        /* RESPONSIVE LAYOUT */
        @media (max-width: 1024px) {
            .relative.grid {
                grid-template-columns: 1fr !important;
            }
            .categories-grid {
                grid-template-columns: 1fr 1fr !important;
            }
            aside {
                padding: 24px !important;
            }
            nav {
                display: flex;
                flex-direction: row;
                justify-content: space-around;
                gap: 16px;
            }
            nav a {
                margin: 0 !important;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER PRESERVED INDEPENDENTLY -->
    <div class="nexora-header-wrapper">
        <x-itsm-header
            :home-route="$portal === 'admin' ? route('admin.itsm.registration') : route('client.itsm.employees')"
            :active="$active"
            :nav-items="$navItems"
        />
    </div>

    <div class="page-wrapper">
        <img src="{{ asset('images/nexora-icon.png') }}" alt="" class="bg-watermark">

        <div class="relative z-10 grid min-h-[calc(100vh-10rem)] grid-cols-[22rem_1fr] gap-6">
            
            <!-- LEFT SIDEBAR PRESERVED INDEPENDENTLY -->
            <aside class="rounded-[1.875rem] bg-white p-8 text-slate-950">
                <nav class="space-y-6 text-xl">
                    <a href="{{ route('client.itsm.service-desk') }}" class="block font-medium hover:text-[#346DCB]">Module Ticket Dashboard</a>
                    <a href="{{ route('client.itsm.service-desk.support') }}" class="block font-medium hover:text-[#346DCB]">Ask Nexora Support</a>
                    <a href="{{ route('client.itsm.service-desk.resolvedtickets') }}" class="block font-medium hover:text-[#346DCB]">Resolved Tickets</a>
                    <a href="{{ route('client.itsm.service-desk.knowledgebase') }}" class="block font-extrabold hover:text-[#346DCB]">Knowledge Base</a>
                </nav>  
            </aside>

            <!-- KNOWLEDGE BASE SERVICE DESK WORKSPACE -->
            <div class="content-container">
                
                <!-- FLASH MESSAGES -->
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                <div class="header-card">
                    <span class="portal-label">Nexora Service Portal</span>
                    <h1 class="page-title">Technical Knowledge Directory</h1>
                    <p class="page-subtitle">Access accurate troubleshooting manuals, platform compliance rules, and direct network configuration protocols managed by system administrators.</p>
                </div>

                <!-- CARDS WITH CLEAN VECTOR ICONS -->
                <div class="categories-grid">
                    <div class="category-card" onclick="filterCategory('General')">
                        <div class="category-icon-wrapper">
                            <svg class="category-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div class="category-text-container">
                            <span class="category-label">General Setup</span>
                            <span class="category-count" id="count-General">{{ $categories['General'] }} Articles</span>
                        </div>
                    </div>

                    <div class="category-card" onclick="filterCategory('HR')">
                        <div class="category-icon-wrapper">
                            <svg class="category-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div class="category-text-container">
                            <span class="category-label">HR Modules</span>
                            <span class="category-count" id="count-HR">{{ $categories['HR'] }} Articles</span>
                        </div>
                    </div>

                    <div class="category-card" onclick="filterCategory('Finance')">
                        <div class="category-icon-wrapper">
                            <svg class="category-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="category-text-container">
                            <span class="category-label">Finance & ERP</span>
                            <span class="category-count" id="count-Finance">{{ $categories['Finance'] }} Articles</span>
                        </div>
                    </div>

                    <div class="category-card" onclick="filterCategory('Security')">
                        <div class="category-icon-wrapper">
                            <svg class="category-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div class="category-text-container">
                            <span class="category-label">IT Security</span>
                            <span class="category-count" id="count-Security">{{ $categories['Security'] }} Articles</span>
                        </div>
                    </div>
                </div>

                <!-- MAIN WORKSPACE DIRECTORY -->
                <div class="content-card">
                    <div class="card-meta-row">
                        <span class="card-label-all">Knowledge Base Articles</span>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="search-container">
                                <input type="text" id="kbSearch" class="search-input" placeholder="Search parameters..." onkeyup="filterArticles()">
                            </div>
                            <button class="action-button" onclick="openCreateModal()">Create Article</button>
                        </div>
                    </div>

                    <div class="table-view">
                        <table class="articles-table" id="articlesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Target Module</th>
                                    <th>Author</th>
                                    <th>Created Date</th>
                                    <th>Views</th>
                                    <th style="text-align: right; padding-right: 16px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="articlesTableBody">
                                @foreach($articles as $article)
                                    @php
                                        $id = is_object($article) ? $article->id : $article['id'];
                                        $titleVal = is_object($article) ? $article->title : $article['title'];
                                        $catVal = is_object($article) ? $article->category : $article['category'];
                                        $targetVal = is_object($article) ? ($article->target_module ?? 'General') : ($article['target_module'] ?? 'General');
                                        $authorVal = is_object($article) ? ($article->author_name ?? 'IT Admin') : ($article['author_name'] ?? 'IT Admin');
                                        $dateVal = is_object($article) ? ($article->created_at ? $article->created_at->format('Y-m-d') : '') : ($article['created_at'] ?? '');
                                        $viewsVal = is_object($article) ? ($article->view_count ?? 0) : ($article['view_count'] ?? 0);
                                    @endphp
                                    <tr id="article-row-{{ $id }}" class="article-row" data-category="{{ $catVal }}" data-article-obj="{{ json_encode($article) }}">
                                        <td style="font-weight: 700;">KB-{{ $id }}</td>
                                        <td style="font-weight: 600;" class="article-title-cell">{{ $titleVal }}</td>
                                        <td>
                                            <span class="pill tag article-category-cell">{{ $catVal }}</span>
                                        </td>
                                        <td class="article-module-cell">{{ $targetVal }}</td>
                                        <td class="article-author-cell">{{ $authorVal }}</td>
                                        <td>{{ $dateVal }}</td>
                                        <td>{{ $viewsVal }}</td>
                                        <td>
                                            <div class="actions-flex">
                                                <button class="btn-mini btn-mini-view" onclick="triggerView({{ $id }})">View</button>
                                                <button class="btn-mini btn-mini-edit" onclick="triggerEdit({{ $id }})">Edit</button>
                                                <button class="btn-mini btn-mini-delete" onclick="triggerDelete({{ $id }})">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- CREATE MODAL -->
    <div class="modal-overlay" id="createModal" style="{{ $errors->any() ? 'display:flex;' : '' }}">
        <div class="modal-container">
            <h2 class="modal-title">Publish KB Documentation</h2>
            
            <form id="createArticleForm" action="{{ route('client.itsm.service-desk.knowledgebase.store') }}" method="POST">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div class="form-group">
                        <label for="create_title">Article Title *</label>
                        <input type="text" id="create_title" name="title" class="form-control" required value="{{ old('title') }}" placeholder="e.g. Remote API SSL Authentication Gateway">
                        @error('title') <span style="color: #DC2626; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label for="create_category">Category Domain</label>
                            <select id="create_category" name="category" class="form-control" required>
                                <option value="General" {{ old('category') == 'General' ? 'selected' : '' }}>General Setup</option>
                                <option value="HR" {{ old('category') == 'HR' ? 'selected' : '' }}>HR Modules</option>
                                <option value="Finance" {{ old('category') == 'Finance' ? 'selected' : '' }}>Finance & ERP</option>
                                <option value="Security" {{ old('category') == 'Security' ? 'selected' : '' }}>IT Security</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="create_module">Target System/Module</label>
                            <input type="text" id="create_module" name="target_module" class="form-control" value="{{ old('target_module') }}" placeholder="e.g. Active Directory Server">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="create_tags">Tags (Optional)</label>
                        <input type="text" id="create_tags" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="e.g. ssl, security, auth">
                    </div>
                    <div class="form-group">
                        <label for="create_content">Document Content (Technical Manual) *</label>
                        <textarea id="create_content" name="content" class="form-control" rows="6" required placeholder="Outline architectural steps and configurations...">{{ old('content') }}</textarea>
                        @error('content') <span style="color: #DC2626; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeCreateModal()">Cancel</button>
                    <button type="submit" class="action-button">Publish Document</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-container">
            <h2 class="modal-title">Edit Article Documentation</h2>
            
            <form id="editArticleForm" method="POST">
                @csrf
                @method('PUT')
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div class="form-group">
                        <label for="edit_title">Article Title *</label>
                        <input type="text" id="edit_title" name="title" class="form-control" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label for="edit_category">Category Domain</label>
                            <select id="edit_category" name="category" class="form-control" required>
                                <option value="General">General Setup</option>
                                <option value="HR">HR Modules</option>
                                <option value="Finance">Finance & ERP</option>
                                <option value="Security">IT Security</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_module">Target System/Module</label>
                            <input type="text" id="edit_module" name="target_module" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="edit_tags">Tags (Optional)</label>
                        <input type="text" id="edit_tags" name="tags" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="edit_content">Document Content *</label>
                        <textarea id="edit_content" name="content" class="form-control" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="action-button">Update Article</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-container" style="max-width: 480px;">
            <h2 class="modal-title" style="color: #DC2626;">Confirm Deletion</h2>
            <p style="margin: 0; color: var(--text-slate); font-size: 14.5px; line-height: 1.5;">
                Are you sure you want to delete <strong id="deleteArticleTitle" style="color: var(--text-dark);">this article</strong>? This action cannot be undone.
            </p>

            <form id="deleteArticleForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="action-button" style="background-color: #DC2626;">Yes, Delete Article</button>
                </div>
            </form>
        </div>
    </div>

    <!-- VIEW MODAL -->
    <div class="modal-overlay" id="viewModal">
        <div class="modal-container" style="max-width: 700px;">
            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 16px;">
                <span class="portal-label" id="viewCategory">CATEGORY</span>
                <h2 class="modal-title" id="viewTitle" style="margin-top: 4px;">Article Title</h2>
                <div style="font-size: 13px; color: var(--text-slate); margin-top: 6px;">
                    Authored by <strong id="viewAuthor" style="color: var(--text-dark);">Admin</strong> on <span id="viewDate">Date</span>
                </div>
            </div>
            
            <div style="max-height: 350px; overflow-y: auto; font-size: 14.5px; line-height: 1.6; color: var(--text-dark); padding: 8px 0; white-space: pre-line;" id="viewContent">
                Article contents...
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeViewModal()">Close Document</button>
            </div>
        </div>
    </div>

    <script>
        let selectedCategoryFilter = null;

        function openCreateModal() {
            document.getElementById('createModal').style.display = 'flex';
        }

        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
        }

        function closeViewModal() {
            document.getElementById('viewModal').style.display = 'none';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        function triggerView(id) {
            const row = document.getElementById('article-row-' + id);
            if (!row) return;
            const article = JSON.parse(row.getAttribute('data-article-obj'));

            document.getElementById('viewCategory').textContent = article.category || 'General';
            document.getElementById('viewTitle').textContent = article.title || '';
            document.getElementById('viewAuthor').textContent = article.author_name || 'Admin';
            document.getElementById('viewDate').textContent = article.created_at || '';
            document.getElementById('viewContent').textContent = article.content || '';

            document.getElementById('viewModal').style.display = 'flex';
        }

        function triggerEdit(id) {
            const row = document.getElementById('article-row-' + id);
            if (!row) return;
            const article = JSON.parse(row.getAttribute('data-article-obj'));

            const form = document.getElementById('editArticleForm');
            form.action = `/client/itsm/service-desk/knowledge-base/${id}`;

            document.getElementById('edit_title').value = article.title || '';
            document.getElementById('edit_category').value = article.category || 'General';
            document.getElementById('edit_module').value = article.target_module || '';
            document.getElementById('edit_tags').value = article.tags || '';
            document.getElementById('edit_content').value = article.content || '';

            document.getElementById('editModal').style.display = 'flex';
        }

        function triggerDelete(id) {
            const row = document.getElementById('article-row-' + id);
            if (!row) return;
            const article = JSON.parse(row.getAttribute('data-article-obj'));

            const form = document.getElementById('deleteArticleForm');
            form.action = `/client/itsm/service-desk/knowledge-base/${id}`;

            document.getElementById('deleteArticleTitle').textContent = `"${article.title}"`;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        // DYNAMIC REAL-TIME FILTERING & SEARCH FUNCTION
        function filterArticles() {
            const searchQuery = document.getElementById('kbSearch').value.toLowerCase().trim();
            const rows = document.querySelectorAll('.article-row');

            rows.forEach(row => {
                const articleData = JSON.parse(row.getAttribute('data-article-obj'));
                const catMatch = !selectedCategoryFilter || (articleData.category === selectedCategoryFilter);

                const searchableText = [
                    'KB-' + articleData.id,
                    articleData.title || '',
                    articleData.category || '',
                    articleData.target_module || '',
                    articleData.author_name || '',
                    articleData.content || ''
                ].join(' ').toLowerCase();

                const searchMatch = !searchQuery || searchableText.includes(searchQuery);

                if (catMatch && searchMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function filterCategory(category) {
            if (selectedCategoryFilter === category) {
                selectedCategoryFilter = null; // Toggle off if clicked twice
            } else {
                selectedCategoryFilter = category;
            }
            filterArticles();
        }
    </script>
</body>
</html>