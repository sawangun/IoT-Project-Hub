<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function index(): View
    {
        $orders = DB::table('orders as o')
            ->join('profiles as p','p.id','=','o.user_id')
            ->leftJoin('order_items as oi','oi.order_id','=','o.id')
            ->leftJoin('kits as k','k.id','=','oi.kit_id')
            ->leftJoin('components as c','c.id','=','oi.component_id')
            ->select('o.id','o.created_at','o.total','o.payment_method','o.status','o.meldapay_status','o.pickup_details',
                'p.name as customer_name','p.email as customer_email',
                DB::raw("string_agg(concat(coalesce(k.name,c.name,'Item'),' × ',oi.qty), ', ') as item_name"),
                DB::raw('coalesce(sum(oi.qty),0)::int as quantity'))
            ->groupBy('o.id','o.created_at','o.total','o.payment_method','o.status','o.meldapay_status','o.pickup_details','p.name','p.email')
            ->orderByDesc('o.created_at')->get();
        foreach ($orders as $order) {
            $details = json_decode($order->pickup_details ?? 'null',true);
            if (($details['method'] ?? '') !== 'delivery') continue;
            $info = decrypt($details['details']);
            $a = $info['address'];
            $order->delivery = $info;
            $order->destination = implode(', ',[$a['street'],$a['district'],$a['city'],$a['province'],$a['postal']]);
            $phone = config('services.cnc_whatsapp');
            if ($order->meldapay_status === 'paid' && in_array($order->status,['paid','processing'],true)
                && preg_match('/^[1-9][0-9]{7,14}$/D',(string)$phone)) {
                $message = implode("\n",["Pesanan IoT Hub #{$order->id}",$order->item_name,
                    "Penerima: {$a['recipient']} · {$a['phone']}",$order->destination,
                    "Catatan: ".$info['notes'],"Kirim langsung tanpa COD. Mohon konfirmasi nomor resi."]);
                $order->cnc = 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
            }
        }
        return view('admin.purchase-orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, int $order): RedirectResponse
    {
        $data = $request->validate(['status'=>['required','in:processing,ready_pickup,completed,cancelled']]);
        $purchase = DB::table('orders')->where('id',$order)->first();
        abort_if(!$purchase,404);
        abort_unless(in_array($purchase->status,['paid','processing','ready_pickup'],true),422,'Pesanan harus sudah dibayar sebelum diproses.');
        if ((json_decode($purchase->pickup_details ?? 'null',true)['method'] ?? '') === 'delivery') {
            abort_unless($purchase->meldapay_status === 'paid' &&
                ($purchase->status === 'paid' ? $data['status'] === 'processing' :
                ($purchase->status === 'processing' && $data['status'] === 'completed')),422);
        }
        DB::table('orders')->where('id',$order)->where('status',$purchase->status)->update(['status'=>$data['status'],'updated_at'=>now()]);
        return back()->with('success','Status pesanan berhasil diperbarui di Supabase.');
    }
}
