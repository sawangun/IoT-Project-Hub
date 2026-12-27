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
            ->select('o.id','o.created_at','o.total','o.payment_method','o.status','o.meldapay_status','o.pickup_details','o.telegram_notification_status',
                'p.name as customer_name','p.email as customer_email',
                DB::raw("string_agg(concat(coalesce(k.name,c.name,'Item'),' × ',oi.qty), ', ') as item_name"),
                DB::raw('coalesce(sum(oi.qty),0)::int as quantity'))
            ->groupBy('o.id','o.created_at','o.total','o.payment_method','o.status','o.meldapay_status','o.pickup_details','o.telegram_notification_status','p.name','p.email')
            ->orderByDesc('o.created_at')->get();
        foreach ($orders as $order) {
            $details = json_decode($order->pickup_details ?? 'null',true);
            if (($details['method'] ?? '') !== 'delivery') continue;
            $info = decrypt($details['details']);
            $a = $info['address'];
            $order->delivery = $info;
            $order->destination = implode(', ',array_filter([$a['street'],$a['village'] ?? null,$a['district'],$a['city'],$a['province'],$a['postal']]));
            // Penerusan pesanan ke mitra CNC kini dilakukan otomatis melalui Telegram.
        }
        return view('admin.purchase-orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, int $order): RedirectResponse
    {
        $data = $request->validate(['status'=>['required','in:processing,shipped,ready_pickup,completed,cancelled']]);
        $purchase = DB::table('orders')->where('id',$order)->first();
        abort_if(!$purchase,404);
        abort_unless(in_array($purchase->status,['paid','processing','ready_pickup'],true),422,'Pesanan harus sudah dibayar sebelum diproses.');
        if ((json_decode($purchase->pickup_details ?? 'null',true)['method'] ?? '') === 'delivery') {
            $nextStatus = ['paid' => 'processing', 'processing' => 'shipped', 'shipped' => 'completed'][$purchase->status] ?? null;
            abort_unless($purchase->meldapay_status === 'paid' && $data['status'] === $nextStatus, 422);
        } else {
            abort_unless($data['status'] !== 'shipped', 422);
        }
        DB::table('orders')->where('id',$order)->where('status',$purchase->status)->update(['status'=>$data['status'],'updated_at'=>now()]);
        return back()->with('success','Status pesanan berhasil diperbarui di Supabase.');
    }
}
