<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;

class ChartLanguage extends Controller
{
    public function index()
    {
        // تعداد هر وضعیت
        $data = Info::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // داده‌ها برای Chart.js
        $labels = $data->keys();   // status ها
        $totals = $data->values(); // تعداد هر status

        return view('welcome', compact('labels', 'totals'));
    }
}
