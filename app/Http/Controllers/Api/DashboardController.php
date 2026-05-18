<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\GoodsReceipt;
use App\Models\GoodsIssue;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStats(Request $request)
    {
        $user = $request->user();
        
        // Stats based on role
        $doPending = PurchaseOrder::where('status', 'Open')->count();
        $pickingInProgress = GoodsIssue::where('status', 'Draft')->count();
        $readyForGoodsIssue = GoodsIssue::where('status', 'Approved')->count();
        
        // Pending tasks based on role
        $pendingTasks = [];
        
        if ($user->canAccess('view_po')) {
            $pendingPOs = PurchaseOrder::with('supplier')
                ->where('status', 'Pending Approval')
                ->take(5)
                ->get()
                ->map(function($po) {
                    return [
                        'id' => $po->po_number,
                        'type' => 'Purchase Order',
                        'description' => "PO {$po->po_number} - {$po->supplier->name}",
                        'items_count' => $po->items->count(),
                        'status' => $po->status,
                        'date' => $po->order_date->format('Y-m-d')
                    ];
                });
            $pendingTasks = array_merge($pendingTasks, $pendingPOs->toArray());
        }
        
        if ($user->canAccess('perform_qc')) {
            $pendingQC = GoodsReceipt::with('supplier')
                ->where('status', 'QC Pending')
                ->take(5)
                ->get()
                ->map(function($gr) {
                    return [
                        'id' => $gr->gr_number,
                        'type' => 'QC Inspection',
                        'description' => "GR {$gr->gr_number} - {$gr->supplier->name}",
                        'items_count' => $gr->items->count(),
                        'status' => $gr->qc_status,
                        'date' => $gr->receipt_date->format('Y-m-d')
                    ];
                });
            $pendingTasks = array_merge($pendingTasks, $pendingQC->toArray());
        }
        
        // Recent transactions
        $recentTransactions = [];
        
        $recentGRs = GoodsReceipt::with('supplier')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($gr) {
                return [
                    'type' => 'Goods Receipt',
                    'number' => $gr->gr_number,
                    'date' => $gr->receipt_date->format('Y-m-d'),
                    'partner' => $gr->supplier->name,
                    'status' => $gr->status
                ];
            });
            
        $recentGIs = GoodsIssue::latest()
            ->take(5)
            ->get()
            ->map(function($gi) {
                return [
                    'type' => 'Goods Issue',
                    'number' => $gi->gi_number,
                    'date' => $gi->issue_date->format('Y-m-d'),
                    'partner' => $gi->costCenter->name ?? '-',
                    'status' => $gi->status
                ];
            });
            
        $recentTransactions = array_merge($recentGRs->toArray(), $recentGIs->toArray());
        usort($recentTransactions, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        $recentTransactions = array_slice($recentTransactions, 0, 10);
        
        return response()->json([
            'success' => true,
            'data' => [
                'do_pending' => $doPending,
                'picking_in_progress' => $pickingInProgress,
                'ready_for_goods_issue' => $readyForGoodsIssue,
                'pending_tasks' => $pendingTasks,
                'recent_transactions' => $recentTransactions
            ]
        ]);
    }
}