<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function dashboard()
    {
        // 1. Statistik Utama
        $totalSales = Transaction::sum('total_amount');
        $todaySales = Transaction::whereDate('transaction_date', today())->sum('total_amount');
        $totalTransactions = Transaction::count();

        // --- PERBAIKAN GRAFIK: FILL ZERO DATES ---
        // Kita buat array 7 hari terakhir secara manual dulu
        $endDate = now();
        $startDate = now()->subDays(6);
        $period = \Carbon\CarbonPeriod::create($startDate, $endDate);

        // Ambil data dari DB
        $salesData = Transaction::selectRaw('DATE(transaction_date) as date, SUM(total_amount) as total')
            ->whereDate('transaction_date', '>=', $startDate)
            ->groupBy(DB::raw('DATE(transaction_date)'))
            ->pluck('total', 'date')
            ->toArray();

        // Gabungkan: Jika tanggal tidak ada di DB, isi dengan 0
        $chartData = [];
        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            $chartData[] = [
                'date' => $formattedDate,
                'total' => $salesData[$formattedDate] ?? 0 // Default 0 jika kosong
            ];
        }
        // -----------------------------------------

        // 3. Produk Terlaris
        $topProductRaw = DB::table('product_transaction')
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->first();
        $productName = $topProductRaw ? Product::find($topProductRaw->product_id)->name : 'Belum ada data';
        $productSold = $topProductRaw ? $topProductRaw->total_qty : 0;

        // 4. Low Stock
        $lowStockItems = Product::where('stock', '<', 5)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->take(3)
            ->get();

        // 5. Recent Transactions
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSales',
            'todaySales',
            'totalTransactions',
            'chartData',
            'productName',
            'productSold',
            'lowStockItems',
            'recentTransactions'
        ));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $cart = $request->input('cart');

        // Validasi input
        $request->validate([
            'table_number' => 'required|string',
            'payment_method' => 'required|in:cash,qris',
        ]);

        // --- BAGIAN INI DIHAPUS ---
        // if (!$cart || count($cart) < 3) {
        //     return back()->with('error', 'Transaksi minimal harus terdiri dari 3 jenis produk (Syarat Soal UAS).');
        // }

        // Ganti dengan pengecekan standar (Minimal ada 1 item)
        if (!$cart || count($cart) <= 0) {
            return back()->with('error', 'Keranjang belanja tidak boleh kosong.');
        }
        // -------------------------

        try {
            DB::transaction(function () use ($cart, $request) {
                $subtotal = 0;

                // 1. Hitung Subtotal & Kurangi Stok
                foreach ($cart as $id => $details) {
                    $product = Product::find($id);
                    $subtotal += $product->price * $details['quantity'];

                    // Decrement stock
                    $product->decrement('stock', $details['quantity']);
                }

                // 2. Logika Bisnis (Professional Upgrade)
                $discount = ($subtotal > 100000) ? $subtotal * 0.10 : 0;
                $taxable = $subtotal - $discount;
                $tax = $taxable * 0.10;
                $grandTotal = $taxable + $tax;

                // 3. Simpan Transaksi
                $transaction = Transaction::create([
                    'user_id' => Auth::id(),
                    'table_number' => $request->table_number,
                    'customer_name' => $request->customer_name ?? 'Guest',
                    'payment_method' => $request->payment_method,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total_amount' => $grandTotal,
                    'transaction_date' => now(),
                ]);

                // 4. Simpan Detail Produk
                foreach ($cart as $id => $details) {
                    $product = Product::find($id);
                    $transaction->products()->attach($id, [
                        'quantity' => $details['quantity'],
                        'price_at_transaction' => $product->price
                    ]);
                }
            });

            $latestId = Transaction::latest()->first()->id;
            return redirect()->route('transaction.show', $latestId)->with('success', 'Transaksi Berhasil!');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['products', 'user']);
        return view('transactions.show', compact('transaction'));
    }

    public function history(Request $request)
    {
        $query = Transaction::with('user');

        // 1. Filter Pencarian (Nama / ID Transaksi)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // 2. Filter Tanggal (Dari - Sampai)
        if ($request->start_date && $request->end_date) {
            $startDate = $request->start_date . ' 00:00:00';
            $endDate = $request->end_date . ' 23:59:59';
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Ambil data (Pagination 10 per halaman)
        $transactions = $query->orderBy('created_at', 'desc')->paginate(10);
        $filteredOmzet = $query->sum('total_amount');

        return view('transactions.history', compact('transactions', 'filteredOmzet'));
    }
}