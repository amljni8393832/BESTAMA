<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ComplaintService;

class DashboardController extends Controller
{
    public function __construct(private ComplaintService $service)
    {
    }

    public function index()
    {
        $stats = $this->service->getDashboardStats();
        return view('admin.dashboard', $stats);
    }
}
