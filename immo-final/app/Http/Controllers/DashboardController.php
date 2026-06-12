<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Property;
use App\Models\User;

class DashboardController extends Controller
{
    public function agent()
    {
        $agent = User::where('role', 'agent')->first();

        if (!$agent) {
            return redirect('/')->with('error', 'Lancez php artisan db:seed d\'abord.');
        }

        $properties = Property::where('user_id', $agent->id)->latest()->paginate(15);

        $stats = [
            'total' => Property::where('user_id', $agent->id)->count(),
            'available' => Property::where('user_id', $agent->id)->where('is_available', true)->count(),
            'appointments' => Appointment::where('agent_id', $agent->id)->whereIn('status', ['pending', 'confirmed'])->count(),
            'views' => Property::where('user_id', $agent->id)->sum('views'),
        ];

        return view('dashboard.agent', compact('properties', 'stats', 'agent'));
    }
}
