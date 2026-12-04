<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\RoleExtended;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    final public function index(): View
    {
        $user = Auth::user();
        $roleName = $user->roles->where('name', '!=', RoleExtended::ROLE_PUBLIC_USER)->first()?->name ?? RoleExtended::ROLE_SUPER_ADMIN;

        $cms_content = ['page_title' => $roleName . ' Dashboard'];

        // if ($roleName === 'Super Admin') {
        //     $stats = [
        //         ['label' => 'Total Users',       'value' => User::count(),                                             'icon' => 'ri-group-line',              'color' => 'primary',   'route' => route('role-assign')],
        //         ['label' => 'Active Orders',      'value' => Order::where('status', Order::STATUS_ACTIVE)->count(),     'icon' => 'ri-shopping-cart-2-line',     'color' => 'success',   'route' => route('order.index')],
        //         ['label' => 'Products',           'value' => Product::where('status', Product::STATUS_ACTIVE)->count(), 'icon' => 'ri-firebase-line',           'color' => 'info',      'route' => route('product.index')],
        //         ['label' => 'Open Tickets',       'value' => Ticket::open()->count(),                                   'icon' => 'ri-customer-service-2-line', 'color' => 'warning',   'route' => route('admin.tickets.index')],
        //         ['label' => 'Pending Tickets',    'value' => Ticket::pendingForAgent()->count(),                        'icon' => 'ri-alarm-warning-line',      'color' => 'danger',    'route' => route('admin.tickets.index')],
        //         ['label' => 'Subscribers',        'value' => Newsletter::where('status', Newsletter::STATUS_ACTIVE)->count(), 'icon' => 'ri-mail-line',         'color' => 'secondary', 'route' => route('newsletter.index')],
        //     ];
        // } else {
        //     $stats = $this->getStatsForRole($roleName);
        // }

        // $recentOrders  = Order::select('order_number', 'created_by', 'product_id', 'user_id', 'status')->with('user:id,name', 'product:id,name')->latest()->take(5)->get();
        // $recentTickets = Ticket::select('id', 'subject', 'status', 'created_by')->with('creator:id,name')->latest()->take(5)->get();

        // return view('backend.dashboard', compact('cms_content', 'stats', 'recentOrders', 'recentTickets', 'roleName'));
        return view('backend.dashboard', compact('cms_content', 'roleName'))->with('user', $user);
    }
    // private function getStatsForRole(string $roleName): array
    // {
    // $common = [
    //     ['label' => 'Open Tickets',    'value' => Ticket::open()->count(),            'icon' => 'ri-customer-service-2-line', 'color' => 'warning', 'route' => route('admin.tickets.index')],
    //     ['label' => 'Pending Tickets',  'value' => Ticket::pendingForAgent()->count(), 'icon' => 'ri-alarm-warning-line',      'color' => 'danger',  'route' => route('admin.tickets.index')],
    // ];

    // return match ($roleName) {
    //     'Billing Admin' => [
    //         ['label' => 'Active Orders',  'value' => Order::where('status', Order::STATUS_ACTIVE)->count(),      'icon' => 'ri-shopping-cart-2-line', 'color' => 'success', 'route' => route('order.index')],
    //         ['label' => 'Expired Orders',  'value' => Order::where('status', Order::EXPIRED)->count(),            'icon' => 'ri-time-line',            'color' => 'danger',  'route' => route('order.index')],
    //         ['label' => 'Total Products', 'value' => Product::where('status', Product::STATUS_ACTIVE)->count(),  'icon' => 'ri-firebase-line',        'color' => 'info',    'route' => route('product.index')],
    //         ...$common,
    //     ],
    //     'Support Agent' => [
    //         ...$common,
    //         ['label' => 'Replied Tickets', 'value' => Ticket::where('status', Ticket::STATUS_REPLIED)->count(), 'icon' => 'ri-reply-line',  'color' => 'info',    'route' => route('admin.tickets.index')],
    //         ['label' => 'Total Tickets',   'value' => Ticket::count(),                                           'icon' => 'ri-ticket-line', 'color' => 'primary', 'route' => route('admin.tickets.index')],
    //     ],
    //     'Technical Admin' => [
    //         ['label' => 'Products',       'value' => Product::where('status', Product::STATUS_ACTIVE)->count(),  'icon' => 'ri-firebase-line',        'color' => 'info',    'route' => route('product.index')],
    //         ['label' => 'Active Orders',  'value' => Order::where('status', Order::STATUS_ACTIVE)->count(),      'icon' => 'ri-shopping-cart-2-line', 'color' => 'success', 'route' => route('order.index')],
    //         ...$common,
    //     ],
    //     'Marketing' => [
    //         ['label' => 'Subscribers',    'value' => Newsletter::where('status', Newsletter::STATUS_ACTIVE)->count(), 'icon' => 'ri-mail-line',     'color' => 'success', 'route' => route('newsletter.index')],
    //         ['label' => 'Products',       'value' => Product::where('status', Product::STATUS_ACTIVE)->count(),       'icon' => 'ri-firebase-line', 'color' => 'info',    'route' => route('product.index')],
    //         ...$common,
    //     ],
    //     default => $common,
    // };
    // }
    final public function cache_clear(): RedirectResponse
    {
        Artisan::call('optimize:clear');
        return redirect()->back();
    }

    final public function cache_generate(): RedirectResponse
    {
        Artisan::call('optimize');
        return redirect()->back();
    }
}