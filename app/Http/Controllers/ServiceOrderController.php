<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Models\ServiceOrderPart;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceOrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $orders = ServiceOrder::with(['customer', 'technician'])->latest()->get();
        } elseif ($user->isTechnician()) {
            $orders = ServiceOrder::where('technician_id', $user->id)->with('customer')->latest()->get();
        } else {
            $orders = ServiceOrder::where('customer_id', $user->id)->latest()->get();
        }

        return view('service-orders.index', compact('orders'));
    }

    public function create()
    {
        return view('service-orders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_type' => 'required|string|max:100',
            'brand_model' => 'required|string|max:100',
            'complaint' => 'required|string',
        ]);

        $validated['customer_id'] = auth()->id();
        $validated['status'] = 'menunggu';

        ServiceOrder::create($validated);

        return redirect()->route('service-orders.index')->with('success', 'Order servis berhasil diajukan.');
    }

    public function show(ServiceOrder $serviceOrder)
    {
        if (auth()->user()->isCustomer() && $serviceOrder->customer_id !== auth()->id()) {
            abort(403);
        }

        $technicians = User::where('role', 'teknisi')->get();
        $spareparts = Sparepart::orderBy('name')->get();

        return view('service-orders.show', compact('serviceOrder', 'technicians', 'spareparts'));
    }

    public function edit(ServiceOrder $serviceOrder)
    {
        $technicians = User::where('role', 'teknisi')->get();

        return view('service-orders.edit', compact('serviceOrder', 'technicians'));
    }

    public function update(Request $request, ServiceOrder $serviceOrder)
    {
        $validated = $request->validate([
            'technician_id' => 'nullable|exists:users,id',
            'diagnosis' => 'nullable|string',
            'status' => 'required|in:menunggu,diagnosa,dikerjakan,selesai,diambil',
            'estimated_cost' => 'nullable|numeric',
            'final_cost' => 'nullable|numeric',
        ]);

        $serviceOrder->update($validated);

        return back()->with('success', 'Order servis berhasil diperbarui.');
    }

    public function destroy(ServiceOrder $serviceOrder)
    {
        $serviceOrder->delete();

        return redirect()->route('service-orders.index')->with('success', 'Order servis dihapus.');
    }

    public function generateInvoice(ServiceOrder $serviceOrder)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($serviceOrder->status !== 'selesai') {
            return back()->with('error', 'Order harus berstatus "Selesai" dulu sebelum invoice dibuat.');
        }

        $jasaCost = $serviceOrder->final_cost ?? $serviceOrder->estimated_cost ?? 0;
        $partsCost = $serviceOrder->parts->sum(fn ($p) => $p->price_at_time * $p->qty);

        $serviceOrder->invoice()->firstOrCreate([], [
            'total' => $jasaCost + $partsCost,
        ]);

        return back()->with('success', 'Invoice berhasil dibuat.');
    }

    public function addPart(Request $request, ServiceOrder $serviceOrder)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isTechnician()) {
            abort(403);
        }

        $validated = $request->validate([
            'sparepart_id' => 'required|exists:spareparts,id',
            'qty' => 'required|integer|min:1',
        ]);

        $sparepart = Sparepart::findOrFail($validated['sparepart_id']);

        if ($sparepart->stock < $validated['qty']) {
            return back()->with('error', 'Stok sparepart tidak cukup. Sisa stok: '.$sparepart->stock);
        }

        $serviceOrder->parts()->create([
            'sparepart_id' => $sparepart->id,
            'qty' => $validated['qty'],
            'price_at_time' => $sparepart->price,
        ]);

        $sparepart->decrement('stock', $validated['qty']);

        return back()->with('success', 'Sparepart berhasil ditambahkan ke order.');
    }

    public function removePart(ServiceOrder $serviceOrder, ServiceOrderPart $part)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isTechnician()) {
            abort(403);
        }

        $part->sparepart?->increment('stock', $part->qty);
        $part->delete();

        return back()->with('success', 'Sparepart dihapus dari order, stok dikembalikan.');
    }

    public function storeReview(Request $request, ServiceOrder $serviceOrder)
    {
        if ($serviceOrder->customer_id !== auth()->id()) {
            abort(403);
        }

        if ($serviceOrder->status !== 'diambil') {
            return back()->with('error', 'Ulasan hanya bisa diberikan setelah laptop diambil.');
        }

        if ($serviceOrder->review) {
            return back()->with('error', 'Kamu sudah memberi ulasan untuk order ini.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $serviceOrder->review()->create($validated);

        return back()->with('success', 'Terima kasih atas ulasannya!');
    }

    public function pay(ServiceOrder $serviceOrder)
    {
        if ($serviceOrder->customer_id !== auth()->id()) {
            abort(403);
        }

        $invoice = $serviceOrder->invoice;

        if (!$invoice) {
            return back()->with('error', 'Invoice belum tersedia, hubungi admin.');
        }

        $invoice->update(['paid_at' => now()]);
        $serviceOrder->update(['status' => 'diambil']);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi. Silakan ambil laptop kamu di toko.');
    }
}
