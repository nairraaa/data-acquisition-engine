<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WebsiteService;
use App\Services\DomainService;
use App\Services\LocationService;

class CompanyInformationController extends Controller
{
    protected $websiteService;
    protected $domainService;
    protected $locationService;

    public function __construct(
        WebsiteService $websiteService,
        DomainService $domainService,
        LocationService $locationService
    ) {
        $this->websiteService = $websiteService;
        $this->domainService = $domainService;
        $this->locationService = $locationService;
    }

    public function index(Request $request)
{
    $website = $this->websiteService->extract(
        $request->url
    );

    $domain = $this->domainService->extract(
        $request->domain
    );

    $location = $this->locationService->extract(
        $request->company
    );

    return response()->json([
        'website' => $website,
        'domain' => $domain,
        'location' => $location,
    ]);
}
}