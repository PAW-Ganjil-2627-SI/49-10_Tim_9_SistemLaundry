<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mesin;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $data = [
            'recentServices' => Service::latest('id')->limit(4)->get(),
        ];

        if ($user->isStaff()) {
            $data['serviceCount'] = Service::count();
            $data['customerCount'] = Customer::count();
            $data['machineCount'] = Mesin::count();
            $data['recentMachines'] = Mesin::latest('id')->limit(3)->get();
        } else {
            $data['profile'] = $user->customer;
        }

        return view('dashboard', $data);
    }
}
