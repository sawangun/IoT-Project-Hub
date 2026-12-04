<?php

namespace Tests\Feature;

use App\Services\Meldapay;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class MeldapayTest extends TestCase
{
    public function test_status_requires_matching_invoice_and_total_before_settlement(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
            'services.meldapay.key' => 'test']);
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('total');
            $table->string('status');
            $table->string('meldapay_id');
            $table->integer('meldapay_total');
            $table->string('meldapay_status');
            $table->timestamps();
        });
        DB::table('orders')->insert(['id' => 1, 'total' => 50000, 'status' => 'pending',
            'meldapay_id' => 'inv-test', 'meldapay_total' => 50100, 'meldapay_status' => 'pending']);
        $invoice = ['invoice_id' => 'inv-test', 'amount' => 50000, 'fee' => 100, 'total' => 50100, 'status' => 'paid'];
        Http::preventStrayRequests();
        Http::fake(['https://meldapay.com/api/invoice/status*' => Http::sequence()
            ->push(array_replace($invoice, ['invoice_id' => 'different']))
            ->push(array_replace($invoice, ['total' => 51000, 'fee' => 1000]))
            ->push($invoice)->push(array_replace($invoice, ['status' => 'expired']))]);
        $service = new Meldapay();
        $order = DB::table('orders')->first();
        for ($i = 0; $i < 2; $i++) {
            try {
                $service->sync($order);
                $this->fail('Invoice yang tidak cocok harus ditolak.');
            } catch (ValidationException) {
                $this->assertDatabaseHas('orders', ['id' => 1, 'status' => 'pending']);
            }
        }
        $service->sync($order);
        $service->sync($order); // A concurrent worker still holds the old pending snapshot.
        $this->assertDatabaseHas('orders', ['id' => 1, 'status' => 'paid', 'meldapay_status' => 'paid']);
    }
}
