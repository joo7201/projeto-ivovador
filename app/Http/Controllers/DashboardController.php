<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Dentist;
use App\Models\Appointment;
use App\Models\Treatment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $totalDentists = Dentist::count();
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('date', today())->count();
        $completedTreatments = Treatment::count();

        $todayAppointmentsList = Appointment::with(['patient', 'dentist'])
            ->whereDate('date', today())
            ->orderBy('time')
            ->get();

        return view('dashboard', compact(
            'totalPatients',
            'totalDentists',
            'totalAppointments',
            'todayAppointments',
            'completedTreatments',
            'todayAppointmentsList'
        ));
    }
}
