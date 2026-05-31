<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\OwnerPayoutRequest;
use App\Models\User\ProductOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PayoutController extends Controller
{
    private function baseEligibleOrdersQuery(int $userId)
    {
        return ProductOrder::query()
            ->where('user_id', $userId)
            ->where('payment_status', 'Completed')
            ->where('payout_mode', 'platform_midtrans')
            ->where('payout_status', 'held')
            ->whereNull('payout_request_id')
            ->whereNotNull('payout_hold_until');
    }

    public function index()
    {
        $userId = getRootUser()->id;
        $now = Carbon::now();

        $availableOrders = (clone $this->baseEligibleOrdersQuery($userId))
            ->where('payout_hold_until', '<=', $now)
            ->orderBy('payout_hold_until')
            ->get();

        $heldOrders = (clone $this->baseEligibleOrdersQuery($userId))
            ->where('payout_hold_until', '>', $now)
            ->orderBy('payout_hold_until')
            ->get();

        $data['availableAmount'] = (float) $availableOrders->sum('total');
        $data['heldAmount'] = (float) $heldOrders->sum('total');
        $data['requestedAmount'] = (float) OwnerPayoutRequest::query()
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->sum('amount');
        $data['paidAmount'] = (float) OwnerPayoutRequest::query()
            ->where('user_id', $userId)
            ->where('status', 'paid')
            ->sum('amount');
        $data['availableOrders'] = $availableOrders;
        $data['heldOrders'] = $heldOrders;
        $data['payoutRequests'] = OwnerPayoutRequest::query()
            ->where('user_id', $userId)
            ->latest('id')
            ->paginate(10);

        return view('user.product.payouts.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'note' => 'nullable|string|max:1000',
        ]);

        $userId = getRootUser()->id;
        $eligibleOrders = (clone $this->baseEligibleOrdersQuery($userId))
            ->where('payout_hold_until', '<=', Carbon::now())
            ->orderBy('payout_hold_until')
            ->get();

        if ($eligibleOrders->isEmpty()) {
            Session::flash('warning', 'Belum ada dana Midtrans platform yang siap dicairkan.');
            return back();
        }

        $amount = round((float) $eligibleOrders->sum('total'), 2);

        DB::transaction(function () use ($request, $userId, $eligibleOrders, $amount) {
            $payoutRequest = OwnerPayoutRequest::query()->create([
                'user_id' => $userId,
                'amount' => $amount,
                'status' => 'pending',
                'bank_name' => $request->bank_name,
                'account_name' => $request->account_name,
                'account_number' => $request->account_number,
                'note' => $request->note,
            ]);

            ProductOrder::query()
                ->whereIn('id', $eligibleOrders->pluck('id'))
                ->update([
                    'payout_request_id' => $payoutRequest->id,
                    'payout_status' => 'requested',
                ]);
        });

        Session::flash('success', 'Permintaan pencairan berhasil dikirim ke admin platform.');

        return back();
    }
}