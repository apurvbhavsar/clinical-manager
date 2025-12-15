<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected $productService;
    protected $appointmentService;

    public function __construct(ProductService $productService, AppointmentService $appointmentService)
    {
        $this->middleware(['auth', 'verified']);
        $this->productService = $productService;
        $this->appointmentService = $appointmentService;
    }

    /**
     * Display the dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth()->user();
        $cacheKey = 'dashboard_stats_user_' . $user->id;

        // Cache dashboard statistics for 5 minutes
        $stats = Cache::remember($cacheKey, 300, function () use ($user) {
            $isAdmin = $user->isAdmin();
            $userId = $user->id;

            return [
                'total_products' => $this->productService->getTotalProductsCount($userId, $isAdmin),
                'total_appointments' => $this->appointmentService->getTotalAppointmentsCount(
                    $isAdmin ? null : $userId,
                    $isAdmin
                ),
                'upcoming_appointments_count' => $this->appointmentService->getUpcomingAppointments(
                    $isAdmin ? null : $userId,
                    7
                )->count(),
            ];
        });

        // Get upcoming appointments (not cached as they need to be fresh)
        $upcomingAppointments = $this->appointmentService->getUpcomingAppointments(
            $user->isAdmin() ? null : $user->id,
            7
        )->take(10);

        return view('dashboard', array_merge($stats, [
            'upcomingAppointments' => $upcomingAppointments,
            'user' => $user,
        ]));
    }
}
