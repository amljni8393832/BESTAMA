<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ComplaintService;

class StatisticsController extends Controller
{
    public function __construct(private ComplaintService $service)
    {
    }

    public function index()
    {
        $data = $this->service->getChartData();
        return view('admin.statistics', $data);
    }
}
