<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User\OwnerPayoutRequest;
use App\Models\User\ProductOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $query = OwnerPayoutRequest::query()->with('user')->latest('id');

        if ($request->filled('status') && in_array($request->status, ['pending', 'paid'], true)) {
            $query->where('status', $request->status);
        }

        $data['currentStatus'] = (string) $request->input('status', '');
        $data['pendingAmount'] = (float) OwnerPayoutRequest::query()->where('status', 'pending')->sum('amount');
        $data['paidAmount'] = (float) OwnerPayoutRequest::query()->where('status', 'paid')->sum('amount');
        $data['requests'] = $query->paginate(15)->appends($request->only('status'));

        return view('admin.payouts.index', $data);
    }

    public function markPaid(Request $request)
    {
        $request->validate([
            'payout_request_id' => 'required|integer',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $payoutRequest = OwnerPayoutRequest::query()->findOrFail($request->payout_request_id);

        if ($payoutRequest->status === 'paid') {
            Session::flash('warning', 'Pencairan ini sudah ditandai dibayar.');
            return back();
        }

        DB::transaction(function () use ($payoutRequest, $request) {
            $paidAt = Carbon::now();

            $payoutRequest->status = 'paid';
            $payoutRequest->admin_note = $request->admin_note;
            $payoutRequest->processed_at = $paidAt;
            $payoutRequest->save();

            ProductOrder::query()
                ->where('payout_request_id', $payoutRequest->id)
                ->update([
                    'payout_status' => 'paid',
                    'payout_paid_at' => $paidAt,
                ]);
        });

        Session::flash('success', 'Pencairan owner ditandai sudah dibayar.');

        return back();
    }
}