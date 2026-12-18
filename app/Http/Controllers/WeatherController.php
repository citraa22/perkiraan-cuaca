<?php

namespace App\Http\Controllers;

use App\Services\BmkgService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    protected $bmkgService;

    public function __construct(BmkgService $bmkgService)
    {
        $this->bmkgService = $bmkgService;
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $results = $this->bmkgService->searchArea($request->q);

        return response()->json([
            'success' => true,
            'message' => 'Pencarian wilayah berhasil',
            'data' => $results,
        ]);
    }

    public function children(Request $request)
    {
        $request->validate([
            'level' => 'required|in:province,regency,district',
            'code' => 'required|string',
        ]);

        $results = $this->bmkgService->getChildren(
            $request->level,
            $request->code
        );

        return response()->json([
            'success' => true,
            'message' => 'Daftar wilayah berhasil diambil',
            'data' => $results,
        ]);
    }

    public function show(Request $request)
    {
        $request->validate([
            'adm4' => 'required|string',
        ]);

        $data = $this->bmkgService->getForecast($request->adm4);

        return response()->json([
            'success' => true,
            'message' => 'Data prakiraan cuaca berhasil diambil',
            'data' => $data,
        ]);
    }
}
