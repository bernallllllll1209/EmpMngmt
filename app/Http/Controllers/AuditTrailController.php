<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $portal = $request->routeIs('admin.*') ? 'admin' : 'client';
        $search = $request->input('search');

        $logs = AuditLog::when($search, function ($query, $search) {
            $query->where('username', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('module', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(20)
        ->withQueryString();

        return view('audittrail.index', [
            'portal' => $portal,
            'active' => 'audit-trail',
            'title'  => 'Audit Trail',
            'logs'   => $logs,
            'search' => $search,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $fileName = 'Audit_Trail_Report_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $search = $request->input('search');

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($search) {
            $handle = fopen('php://output', 'w');

            // CSV Header Column Titles
            fputcsv($handle, ['Log ID', 'User', 'Department', 'Action', 'Page/Module', 'Date & Time', 'IP Address']);

            AuditLog::when($search, function ($query, $search) {
                $query->where('username', 'like', "%{$search}%")
                      ->orWhere('department', 'like', "%{$search}%")
                      ->orWhere('action', 'like', "%{$search}%")
                      ->orWhere('module', 'like', "%{$search}%");
            })
            ->latest()
            ->chunk(200, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        '#LOG-' . str_pad($log->id, 3, '0', STR_PAD_LEFT),
                        $log->username,
                        $log->department,
                        $log->action,
                        $log->module,
                        $log->created_at->format('F d, Y - H:i'),
                        $log->ip_address,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}