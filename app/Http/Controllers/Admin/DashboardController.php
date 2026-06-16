<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BudgetRequest;
use App\Models\GalleryImage;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'serviceCount' => Service::count(),
            'galleryCount' => GalleryImage::count(),
            'bannerCount' => Banner::count(),
            'newBudgetCount' => BudgetRequest::where('status', 'new')->count(),
            'latestBudgetRequests' => BudgetRequest::latest()->limit(5)->get(),
        ]);
    }
}
