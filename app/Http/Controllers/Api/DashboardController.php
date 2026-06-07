<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoodReceipt;
use App\Models\GoodsIssue;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStats(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | STATS
        |--------------------------------------------------------------------------
        */

        $totalGoodReceipt = GoodReceipt::count();

        $pickingInProgress = GoodsIssue::where('status', 'Draft')->count();

        $readyForGoodsIssue = GoodsIssue::where('status', 'Approved')->count();

        /*
        |--------------------------------------------------------------------------
        | PENDING TASKS
        |--------------------------------------------------------------------------
        */

        $pendingTasks = [];

        /*
        |--------------------------------------------------------------------------
        | QC / GOOD RECEIPT
        |--------------------------------------------------------------------------
        */

        $pendingQC = GoodReceipt::latest()
            ->take(5)
            ->get()
            ->map(function ($gr) {

                return [

                    'id' => $gr->gr_number,

                    'type' => 'Good Receipt',

                    'description' => "GR {$gr->gr_number}",

                    'items_count' => $gr->items->count(),

                    'status' => 'Pending',

                    'date' => $gr->posting_date,

                ];
            });

        $pendingTasks = array_merge(
            $pendingTasks,
            $pendingQC->toArray()
        );

        /*
        |--------------------------------------------------------------------------
        | RECENT TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        $recentTransactions = [];

        /*
        |--------------------------------------------------------------------------
        | RECENT GOOD RECEIPTS
        |--------------------------------------------------------------------------
        */

        $recentGRs = GoodReceipt::latest()
            ->take(5)
            ->get()
            ->map(function ($gr) {

                return [

                    'type' => 'Good Receipt',

                    'number' => $gr->gr_number,

                    'date' => $gr->posting_date,

                    'partner' => $gr->warehouse,

                    'status' => 'Posted',

                ];
            });

        /*
        |--------------------------------------------------------------------------
        | RECENT GOODS ISSUE
        |--------------------------------------------------------------------------
        */

        $recentGIs = GoodsIssue::latest()
            ->take(5)
            ->get()
            ->map(function ($gi) {

                return [

                    'type' => 'Goods Issue',

                    'number' => $gi->gi_number,

                    'date' => $gi->issue_date,

                    'partner' => '-',

                    'status' => $gi->status,

                ];
            });

        /*
        |--------------------------------------------------------------------------
        | MERGE TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        $recentTransactions = array_merge(
            $recentGRs->toArray(),
            $recentGIs->toArray()
        );

        usort($recentTransactions, function ($a, $b) {

            return strtotime($b['date']) - strtotime($a['date']);

        });

        $recentTransactions = array_slice($recentTransactions, 0, 10);

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'data' => [

                'total_good_receipt' => $totalGoodReceipt,

                'picking_in_progress' => $pickingInProgress,

                'ready_for_goods_issue' => $readyForGoodsIssue,

                'pending_tasks' => $pendingTasks,

                'recent_transactions' => $recentTransactions,

            ]

        ]);
    }
}