<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ComplianceItemController;
use App\Http\Controllers\RiskAssessmentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolesandPermissionController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\KnowledgeBaseController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuditTrailController;



// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {

    // Global Dashboard Redirect
    Route::get('/dashboard', function () {
        return redirect()->route('admin.itsm.registration');
    })->name('dashboard');

    // Admin ITSM Portal
    Route::prefix('admin/itsm')->name('admin.itsm.')->group(function () {
        
        Route::get('/registration', function () {
            return view('dashboard');
        })->name('registration');

        Route::post('/registration', [CompanyController::class, 'store'])->name('registration.store');
        Route::get('/clients', [UserController::class, 'clients'])->name('clients');
        Route::patch('/clients/{company}', [CompanyController::class, 'update'])->name('clients.update');

        Route::get('/service-desk', [TicketController::class, 'index'])->defaults('portal', 'admin')->name('service-desk');
        Route::post('/service-desk', [TicketController::class, 'store'])->name('service-desk.store');
        Route::patch('/service-desk/{ticket}', [TicketController::class, 'update'])->name('service-desk.update');
    });

    // Client ITSM Portal
    Route::prefix('client/itsm')->name('client.itsm.')->group(function () {
        
        Route::get('/', function () {
            return redirect()->route('client.itsm.employees');
        })->name('dashboard');

        Route::get('/employees', [UserController::class, 'employees'])->name('employees');
        Route::post('/employees', [UserController::class, 'storeEmployee'])->name('employees.store');
        Route::patch('/employees/{employee}', [UserController::class, 'updateEmployee'])->name('employees.update');

        Route::get('/service-desk', [TicketController::class, 'index'])->defaults('portal', 'client')->name('service-desk');
        Route::post('/service-desk', [TicketController::class, 'store'])->name('service-desk.store');
        Route::patch('/service-desk/{ticket}', [TicketController::class, 'update'])->name('service-desk.update');
        Route::get('/service-desk/nexora-support', [TicketController::class, 'supportIndex'])->name('service-desk.support');
        Route::post('/service-desk/nexora-support', [TicketController::class, 'store'])->name('service-desk.support.store');

        Route::get('/compliance', [ComplianceItemController::class, 'index'])->name('compliance');
        Route::post('/compliance', [ComplianceItemController::class, 'store'])->name('compliance.store');
        Route::patch('/compliance/{compliance}', [ComplianceItemController::class, 'update'])->name('compliance.update');

        Route::get('/risk', [RiskAssessmentController::class, 'index'])->name('risk');
        Route::post('/risk', [RiskAssessmentController::class, 'store'])->name('risk.store');
        Route::patch('/risk/{risk}', [RiskAssessmentController::class, 'update'])->name('risk.update');
    });

    // Global User Management
    Route::get('/users', [UserController::class, 'employees'])->name('users.index');

    // Logout Action
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::get('/users/index', function () {
    return view('users.index');
})->name('users.index');

Route::get('/users/roles', function () {
    return view('users.rolesandpermission');
})->name('users.roles');

Route::get('/users/roles', [RolesAndPermissionController::class, 'index'])
    ->name('users.roles');

Route::post('/roles/bulk-delete', [RoleController::class, 'bulkDelete'])
    ->name('roles.bulk-delete');

Route::post('/roles/store', [RoleController::class, 'store'])
    ->name('roles.store');

Route::patch('/roles/{role}', [RoleController::class, 'update'])
    ->name('roles.update');

Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
    ->name('roles.destroy');



Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/pending', [UserController::class, 'pending'])->name('users.pending');


Route::post('/approvals/bulk-handle', [ApprovalController::class, 'bulkHandle'])
    ->name('approvals.bulk-handle');

    Route::get('/service/resolved-tickets', [ServiceController::class, 'resolvedTickets'])
    ->name('service.resolvedtickets');


Route::get('/service/knowledge-base', [ServiceController::class, 'knowledgeBase'])
    ->name('service.knowledgebase');


Route::get('/client/itsm/service-desk/resolved-tickets', [ServiceController::class, 'resolvedTickets'])
    ->name('client.itsm.service-desk.resolvedtickets');

Route::get('/client/itsm/service-desk/knowledge-base', [ServiceController::class, 'knowledgeBase'])
    ->name('client.itsm.service-desk.knowledgebase');

Route::post('/knowledge-base/store', [KnowledgeBaseController::class, 'store'])
    ->name('knowledge-base.store');

Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');

Route::get('/audittrail', [UserController::class, 'auditTrail'])->name('users.audittrail');

Route::get('/audittrail', [AuditTrailController::class, 'index'])
     ->name('client.itsm.audit-trail');
Route::get('/admin/audittrail', [AuditTrailController::class, 'index'])
     ->name('admin.itsm.audit-trail');


Route::middleware(['auth'])->group(function () {
    // Client Portal Routes
    Route::get('/client/itsm/audit-trail', [AuditTrailController::class, 'index'])->name('client.itsm.audit-trail');
    Route::get('/client/itsm/audit-trail/export', [AuditTrailController::class, 'export'])->name('client.itsm.audit-trail.export');

    // Admin Portal Routes
    Route::get('/admin/itsm/audit-trail', [AuditTrailController::class, 'index'])->name('admin.itsm.audit-trail');
    Route::get('/admin/itsm/audit-trail/export', [AuditTrailController::class, 'export'])->name('admin.itsm.audit-trail.export');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/service-desk/knowledge-base', [KnowledgeBaseController::class, 'index'])
        ->name('client.itsm.service-desk.knowledgebase');

    Route::post('/service-desk/knowledge-base/store', [KnowledgeBaseController::class, 'store'])
        ->name('client.itsm.service-desk.knowledgebase.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/client/itsm/service-desk/knowledge-base', [KnowledgeBaseController::class, 'index'])
        ->name('client.itsm.service-desk.knowledgebase');

    Route::post('/client/itsm/service-desk/knowledge-base', [KnowledgeBaseController::class, 'store'])
        ->name('client.itsm.service-desk.knowledgebase.store');

    Route::put('/client/itsm/service-desk/knowledge-base/{id}', [KnowledgeBaseController::class, 'update'])
        ->name('client.itsm.service-desk.knowledgebase.update');

    Route::delete('/client/itsm/service-desk/knowledge-base/{id}', [KnowledgeBaseController::class, 'destroy'])
        ->name('client.itsm.service-desk.knowledgebase.destroy');
});

});
