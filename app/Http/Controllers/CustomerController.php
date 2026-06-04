<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\User;

class CustomerController extends Controller
{
    public function index() {
        $customers = Customer::where('user_id', Auth::id())->get();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'notes'   => 'nullable|string',
            'status'  => 'required|in:Active,Inactive,Blocked',
        ]);

        Customer::create([
            'user_id' => Auth::id(),
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'company' => $request->company,
            'notes'   => $request->notes,
            'status'  => $request->status,
        ]);

        return back()
            ->with('success', 'Customer added successfully!')
            ->with('toast_type', 'success');
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'notes'   => 'nullable|string',
            'status'  => 'required|in:Active,Inactive,Blocked',
        ]);

        $customer = Customer::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $customer->update($request->only(['name','email','phone','address','company','notes','status']));

        return back()
            ->with('success', 'Customer updated successfully!')
            ->with('toast_type', 'info');
    }

    public function destroy($id) {
        $customer = Customer::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $customer->delete();

        return back()
            ->with('success', 'Customer deleted successfully!')
            ->with('toast_type', 'delete');
    }

    public function dashboard() {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $totalCustomers  = Customer::count();
            $totalUsers      = User::count();
            $activeCount     = Customer::where('status', 'Active')->count();
            $inactiveCount   = Customer::where('status', 'Inactive')->count();
            $blockedCount    = Customer::where('status', 'Blocked')->count();
        } else {
            $totalCustomers  = Customer::where('user_id', $user->id)->count();
            $totalUsers      = null;
            $activeCount     = Customer::where('user_id', $user->id)->where('status', 'Active')->count();
            $inactiveCount   = Customer::where('user_id', $user->id)->where('status', 'Inactive')->count();
            $blockedCount    = Customer::where('user_id', $user->id)->where('status', 'Blocked')->count();
        }

        return view('dashboard', compact(
            'totalCustomers', 'totalUsers',
            'activeCount', 'inactiveCount', 'blockedCount'
        ));
    }
}