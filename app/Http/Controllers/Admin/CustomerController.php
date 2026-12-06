<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'user')
            ->withCount('bookings')
            ->withSum(['bookings as paid_sum' => fn ($q) => $q->where('payment_status', 'paid')], 'total_price')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        abort_if($customer->isAdmin(), 404);
        $bookings = $customer->bookings()->with('showtime.movie', 'seats')->latest()->get();

        return view('admin.customers.show', compact('customer', 'bookings'));
    }

    public function destroy(User $customer)
    {
        abort_if($customer->isAdmin(), 404);

        $customer->delete();

        return back()->with('success', 'Đã xóa khách hàng.');
    }
}
