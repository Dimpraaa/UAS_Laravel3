<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfDay();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();

        $query = Transaction::whereBetween('created_at', [$startDate, $endDate]);

        $totalOmzet = (clone $query)->sum('total_amount');
        $totalTransaksi = (clone $query)->count();

        $transactions = $query->orderBy('id', 'desc')->paginate(10);

        return view('reports.index', compact('transactions', 'totalOmzet', 'totalTransaksi', 'startDate', 'endDate'));
    }

    public function settings()
    {
        $setting = DB::table('settings')->first();
        return view('settings.index', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_logo' => 'nullable|image|max:1024',
        ]);

        $data = [
            'shop_name' => $request->shop_name,
            'shop_address' => $request->shop_address,
            'shop_phone' => $request->shop_phone,
            'updated_at' => now(),
        ];

        if ($request->hasFile('shop_logo')) {
            $old = DB::table('settings')->first();
            if ($old->shop_logo && file_exists(public_path('uploads/logo/' . $old->shop_logo))) {
                unlink(public_path('uploads/logo/' . $old->shop_logo));
            }

            $file = $request->file('shop_logo');
            $name = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/logo'), $name);
            $data['shop_logo'] = $name;
        }

        DB::table('settings')->where('id', 1)->update($data);
        return back()->with('success', 'Pengaturan toko berhasil diperbarui!');
    }
}