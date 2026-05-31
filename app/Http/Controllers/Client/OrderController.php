<?php

namespace App\Http\Controllers\Client;

use App\Constants\Constant;
use App\Http\Controllers\Controller;
use App\Http\Helpers\Uploader;
use App\Models\User\BasicSetting;
use App\Models\User\PaymentGateway;
use App\Models\User\ProductOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;


class OrderController extends Controller
{
    public function __construct(){}

    private function directPaymentGateways(int $userId): array
    {
        return PaymentGateway::query()
            ->where('user_id', $userId)
            ->whereIn('keyword', ['xendit', 'midtrans'])
            ->pluck('keyword')
            ->filter()
            ->values()
            ->all();
    }

    public function index()
    {
        $user = getUser();
        $orders = ProductOrder::query()
            ->where('customer_id',Auth::guard('client')->user()->id)
            ->where('user_id',$user->id)
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('user-front.client.order', [
            'orders' => $orders,
            'directPaymentGateways' => $this->directPaymentGateways($user->id),
            'paymentLinkParam' => getParam(),
        ]);
    }

    public function orderDetails($domain,$id)
    {
      
        $user = getUser();
        $data = ProductOrder::query()
            ->where('customer_id',Auth::guard('client')->user()->id)
            ->where('user_id',$user->id)->with('orderItems')
            ->find($id);     
 
        // if the order has no user_id (guest checkout), then no check
        if (!empty($data->customer_id)) {
            if (Auth::guard('client')->check()
            && Auth::guard('client')->user()->id != $data->customer_id)
            {
                return back();
            }
        }


        if (Auth::guard('client')->user()->can('viewFront', $data)) {

            return view('user-front.client.order_details', [
                'data' => $data,
                'directPaymentGateways' => $this->directPaymentGateways($user->id),
                'paymentLinkParam' => getParam(),
            ]);
        }
 
        return abort(401);
        
        
    }
    public function downloadFile($domain, Request $request){
        $user = getUser();
        $bs = BasicSetting::query()
            ->where('user_id', $user->id)
            ->first();
        try {
            return Uploader::downloadFile(Constant::WEBSITE_PRODUCT_INVOICE, $request->id, $request->id, $bs);
        } catch (FileNotFoundException $e) {
            Session::flash('error', 'Sorry, this file does not exist anymore!');
            return redirect()->back();
        }
    }

    public function downloadSignedInvoice($domain, Request $request, $order)
    {
        $user = getUser();
        $orderData = ProductOrder::query()
            ->where('user_id', $user->id)
            ->findOrFail($order);

        if (empty($orderData->invoice_number)) {
            abort(Response::HTTP_NOT_FOUND, 'Invoice order tidak tersedia.');
        }

        $bs = BasicSetting::query()
            ->where('user_id', $user->id)
            ->first();

        $relativePath = Constant::WEBSITE_PRODUCT_INVOICE . '/' . $orderData->invoice_number;
        $localPath = public_path($relativePath);

        if (is_file($localPath)) {
            return response()->download($localPath, $orderData->invoice_number);
        }

        if (
            !empty($bs?->aws_access_key_id) &&
            !empty($bs?->aws_secret_access_key) &&
            !empty($bs?->aws_default_region) &&
            !empty($bs?->aws_bucket)
        ) {
            setAwsCredentials($bs->aws_access_key_id, $bs->aws_secret_access_key, $bs->aws_default_region, $bs->aws_bucket);

            if (Storage::disk('s3')->exists($relativePath)) {
                return response(Storage::disk('s3')->get($relativePath), Response::HTTP_OK, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $orderData->invoice_number . '"',
                ]);
            }
        }

        abort(Response::HTTP_NOT_FOUND, 'Invoice order tidak ditemukan.');
    }
}
