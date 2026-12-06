<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRequest;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $promotions = Promotion::query()
            ->withCount(['bookings as used_count' => fn ($q) => $q->where('payment_status', 'paid')->whereNull('cancelled_at')])
            ->when($request->q, fn ($q, $s) => $q->where(function ($w) use ($s) {
                $w->where('code', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%");
            }))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'off', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.form', [
            'promotion' => new Promotion(['type' => 'percent', 'is_active' => true]),
        ]);
    }

    public function store(PromotionRequest $request)
    {
        Promotion::create($request->payload());

        return redirect()->route('admin.promotions.index')->with('success', 'Đã thêm mã khuyến mãi.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(PromotionRequest $request, Promotion $promotion)
    {
        $promotion->update($request->payload());

        return redirect()->route('admin.promotions.index')->with('success', 'Đã cập nhật mã khuyến mãi.');
    }

    public function destroy(Promotion $promotion)
    {
        // Mã đã có đơn dùng thì giữ lại để không mất lịch sử giảm giá; chỉ cho tắt
        if ($promotion->bookings()->exists()) {
            return back()->withErrors(['promotion' => 'Không thể xóa: mã này đã được áp vào đơn đặt vé. Hãy tắt mã thay vì xóa.']);
        }
        $promotion->delete();

        return back()->with('success', 'Đã xóa mã khuyến mãi.');
    }
}
