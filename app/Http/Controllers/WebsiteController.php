<?php

namespace App\Http\Controllers;

use App\Services\WebsiteService;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function __construct(
        protected WebsiteService $websiteService
    ) {}

    public function extract(Request $request)
    {
        return response()->json(
            $this->websiteService->extract(
                $request->input('url')
            )
        );
    }
}