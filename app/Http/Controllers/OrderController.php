<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::where('user_id', Auth::id())->latest()->get();

    return view('account.orders.index', compact('orders'));
}

    public function create()
    {
        $services = [
            ['name' => 'Full Body Massage', 'price' => 100, 'discount' => 10],
            ['name' => 'Foot Massage', 'price' => 60, 'discount' => 5],
            ['name' => 'Head Massage', 'price' => 50, 'discount' => 0],
            ['name' => 'Aroma Therapy', 'price' => 120, 'discount' => 15],
            ['name' => 'Deep Tissue', 'price' => 150, 'discount' => 20],
        ];
        return view('account.orders.create', compact('services'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'room' => 'required',
            'gender' => 'required',
            'race' => 'required',
            'checkin_time' => 'required',
            'service' => 'required',
            'total_amount' => 'required|numeric',
            'discount_amount' => 'required|numeric',
            'payment_type' => 'required',
        ]);

        Order::create([
            'room' => $request->room,
            'gender' => $request->gender,
            'race' => $request->race,
            'checkin_time' => $request->checkin_time,
            'service' => $request->service,
            'total_amount' => $request->total_amount,
            'discount_amount' => $request->discount_amount,
            'payment_type' => $request->payment_type,
            'payment_remark' => $request->payment_remark,
            'outlet' => session('outlet'),
            'user_id' => Auth::id(),
        ]);

            return redirect()->route('account.orders.create')->with('success', 'Order created successfully!');
    }
}
