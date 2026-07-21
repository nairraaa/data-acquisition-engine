<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DomainService;

class DomainController extends Controller
{
    protected $domainService;

    public function __construct(DomainService $domainService)
    {
        $this->domainService = $domainService;
    }

    public function extract(Request $request)
    {
        $request->validate([
            'domain' => 'required|string'
        ]);

        return response()->json(
            $this->domainService->extract($request->domain)
        );
    }
}