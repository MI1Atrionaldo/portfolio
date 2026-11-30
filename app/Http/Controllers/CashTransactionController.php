<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use App\Models\SppPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CashTransactionController extends Controller
{
    /**
     * Dashboard Buku Kas & Daftar Transaksi (Pemasukan & Pengeluaran).
     */
    public function index(Request $request)
    {
        $currentDate = now('Asia/Jakarta');
        $selectedYear = (int) $request->input('year', $currentDate->year);
        $selectedMonth = $request->input('month'); // can be null for all months or 1-12
        if ($selectedMonth !== null && $selectedMonth !== '') {
            $selectedMonth = (int) $selectedMonth;
        } else {
            $selectedMonth = $currentDate->month;
        }

        $selectedType = $request->input('type'); // 'all', 'masuk', 'keluar'
        $selectedCategory = $request->input('category');
        $search = trim($request->input('search', ''));

        // Query transactions
        $query = CashTransaction::query();

        if ($selectedYear) {
            $query->whereYear('transaction_date', $selectedYear);
        }

        if ($selectedMonth) {
            $query->whereMonth('transaction_date', $selectedMonth);
        }

        if ($selectedType && in_array($selectedType, [CashTransaction::TYPE_IN, CashTransaction::TYPE_OUT])) {
            $query->where('type', $selectedType);
        }

        if ($selectedCategory) {
            $query->where('category', $selectedCategory);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('transaction_code', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('pic_name', 'like', "%{$search}%");
            });
        }

        $transactions = $query->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Financial Statistics (Integrated with SPP Santri) - Optimized single-query aggregations
        $generalTotals = CashTransaction::selectRaw("
            COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as total_in,
            COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as total_out
        ", [CashTransaction::TYPE_IN, CashTransaction::TYPE_OUT])->first();

        $generalIncomeAllTime = (int) ($generalTotals->total_in ?? 0);
        $generalExpenseAllTime = (int) ($generalTotals->total_out ?? 0);
        $sppTotalAllTime = CashTransaction::sppTotalIncome();
        $totalCurrentBalance = ($generalIncomeAllTime + $sppTotalAllTime) - $generalExpenseAllTime;

        // Selected month stats
        $monthQuery = CashTransaction::query();
        if ($selectedYear) {
            $monthQuery->whereYear('transaction_date', $selectedYear);
        }
        if ($selectedMonth) {
            $monthQuery->whereMonth('transaction_date', $selectedMonth);
        }

        $monthTotals = (clone $monthQuery)->selectRaw("
            COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as month_in,
            COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as month_out
        ", [CashTransaction::TYPE_IN, CashTransaction::TYPE_OUT])->first();

        $generalIncomeThisMonth = (int) ($monthTotals->month_in ?? 0);
        $expenseThisMonth = (int) ($monthTotals->month_out ?? 0);
        $sppThisMonth = CashTransaction::sppTotalIncome($selectedYear, $selectedMonth);
        $incomeThisMonth = $generalIncomeThisMonth + $sppThisMonth;
        $netThisMonth = $incomeThisMonth - $expenseThisMonth;

        // Year stats
        $yearTotals = CashTransaction::whereYear('transaction_date', $selectedYear)->selectRaw("
            COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as year_in,
            COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as year_out
        ", [CashTransaction::TYPE_IN, CashTransaction::TYPE_OUT])->first();

        $generalIncomeThisYear = (int) ($yearTotals->year_in ?? 0);
        $expenseThisYear = (int) ($yearTotals->year_out ?? 0);
        $sppThisYear = CashTransaction::sppTotalIncome($selectedYear, null);
        $incomeThisYear = $generalIncomeThisYear + $sppThisYear;

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $availableYears = range($currentDate->year - 2, $currentDate->year + 1);

        $incomeCategories = CashTransaction::INCOME_CATEGORIES;
        $expenseCategories = CashTransaction::EXPENSE_CATEGORIES;

        return view('tpq.cash.index', compact(
            'transactions',
            'totalCurrentBalance',
            'sppTotalAllTime',
            'generalIncomeAllTime',
            'generalExpenseAllTime',
            'sppThisMonth',
            'generalIncomeThisMonth',
            'incomeThisMonth',
            'expenseThisMonth',
            'netThisMonth',
            'incomeThisYear',
            'expenseThisYear',
            'selectedYear',
            'selectedMonth',
            'selectedType',
            'selectedCategory',
            'search',
            'monthNames',
            'availableYears',
            'incomeCategories',
            'expenseCategories'
        ));
    }

    /**
     * Catat Transaksi Kas Masuk / Kas Keluar Baru.
     */
    public function store(Request $request)
    {
        if ($request->has('amount')) {
            $cleaned = preg_replace('/[^\d]/', '', (string) $request->input('amount'));
            $request->merge(['amount' => (int) $cleaned]);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:masuk,keluar'],
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:1000'],
            'pic_name' => ['nullable', 'string', 'max:150'],
            'receipt_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'type.required' => 'Pilih jenis transaksi kas (Masuk / Keluar).',
            'category.required' => 'Pilih kategori transaksi.',
            'amount.required' => 'Nominal transaksi harus diisi.',
            'amount.min' => 'Nominal minimal Rp 1.',
            'transaction_date.required' => 'Tanggal transaksi harus ditentukan.',
            'description.required' => 'Keterangan transaksi wajib diisi.',
            'receipt_photo.image' => 'File bukti nota harus berupa gambar.',
            'receipt_photo.max' => 'Ukuran file bukti foto maksimal 3MB.',
        ]);

        $receiptPhotoPath = null;
        if ($request->hasFile('receipt_photo')) {
            $receiptPhotoPath = $request->file('receipt_photo')->store('cash_receipts', 'public');
        }

        $code = CashTransaction::generateCode($validated['type'], $validated['transaction_date']);
        $recordedBy = Auth::user()->name ?? 'Admin TPQ';

        CashTransaction::create([
            'transaction_code' => $code,
            'type' => $validated['type'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'],
            'receipt_photo' => $receiptPhotoPath,
            'pic_name' => $validated['pic_name'],
            'recorded_by' => $recordedBy,
            'notes' => $validated['notes'],
        ]);

        $typeLabel = $validated['type'] === 'masuk' ? 'Pemasukan Kas' : 'Pengeluaran Kas';
        $formattedAmount = 'Rp ' . number_format($validated['amount'], 0, ',', '.');

        return redirect()->back()->with('success', "Alhamdulillah, transaksi {$typeLabel} sebesar {$formattedAmount} ({$validated['description']}) berhasil dicatat!");
    }

    /**
     * Update Data Transaksi Kas (Edit).
     */
    public function update(Request $request, CashTransaction $cash)
    {
        if ($request->has('amount')) {
            $cleaned = preg_replace('/[^\d]/', '', (string) $request->input('amount'));
            $request->merge(['amount' => (int) $cleaned]);
        }

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:1000'],
            'pic_name' => ['nullable', 'string', 'max:150'],
            'receipt_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->hasFile('receipt_photo')) {
            if ($cash->receipt_photo && Storage::disk('public')->exists($cash->receipt_photo)) {
                Storage::disk('public')->delete($cash->receipt_photo);
            }
            $validated['receipt_photo'] = $request->file('receipt_photo')->store('cash_receipts', 'public');
        }

        $cash->update($validated);

        return redirect()->back()->with('success', "Data transaksi kas {$cash->transaction_code} berhasil diperbarui.");
    }

    /**
     * Hapus Transaksi Kas.
     */
    public function destroy(CashTransaction $cash)
    {
        try {
            $code = $cash->transaction_code;
            $desc = $cash->description;

            if ($cash->receipt_photo && Storage::disk('public')->exists($cash->receipt_photo)) {
                Storage::disk('public')->delete($cash->receipt_photo);
            }

            $cash->delete();

            return redirect()->back()->with('success', "Transaksi kas {$code} ({$desc}) berhasil dihapus dari pembukuan.");
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors(['Gagal menghapus transaksi kas: ' . $e->getMessage()]);
        }
    }

    /**
     * Fallback jika request DELETE dikirim ke /tpq/cash dengan form payload cash_id.
     */
    public function destroyFallback(Request $request)
    {
        $cashId = $request->input('cash_id');
        if ($cashId) {
            $cash = CashTransaction::find($cashId);
            if ($cash) {
                return $this->destroy($cash);
            }
        }
        return redirect()->route('tpq.cash.index')->withErrors(['Pilih data transaksi kas yang ingin dihapus terlebih dahulu.']);
    }

    /**
     * Cetak Laporan Buku Kas Umum (Buku Kas & Arus Kas Resmi).
     */
    public function report(Request $request)
    {
        $currentDate = now('Asia/Jakarta');
        $selectedYear = (int) $request->input('year', $currentDate->year);
        $selectedMonth = $request->input('month');
        if ($selectedMonth !== null && $selectedMonth !== '') {
            $selectedMonth = (int) $selectedMonth;
        } else {
            $selectedMonth = $currentDate->month;
        }

        $query = CashTransaction::whereYear('transaction_date', $selectedYear);
        if ($selectedMonth) {
            $query->whereMonth('transaction_date', $selectedMonth);
        }

        // Urutkan transaksi secara kronologis untuk menghitung saldo berjalan
        $transactions = $query->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        // Saldo awal sebelum periode ini (Kas Umum + SPP Santri)
        $firstDateOfPeriod = $selectedMonth 
            ? "{$selectedYear}-" . str_pad((string)$selectedMonth, 2, '0', STR_PAD_LEFT) . "-01"
            : "{$selectedYear}-01-01";

        $priorGeneralIncome = (int) CashTransaction::where('type', CashTransaction::TYPE_IN)
            ->whereDate('transaction_date', '<', $firstDateOfPeriod)
            ->sum('amount');

        $priorSppQuery = SppPayment::where('status', 'Lunas');
        if ($selectedMonth) {
            $priorSppQuery->where(function($q) use ($selectedYear, $selectedMonth) {
                $q->where('year', '<', $selectedYear)
                  ->orWhere(function($sub) use ($selectedYear, $selectedMonth) {
                      $sub->where('year', $selectedYear)->where('month', '<', $selectedMonth);
                  });
            });
        } else {
            $priorSppQuery->where('year', '<', $selectedYear);
        }
        $priorSpp = (int) $priorSppQuery->sum('amount');

        $priorExpense = (int) CashTransaction::where('type', CashTransaction::TYPE_OUT)
            ->whereDate('transaction_date', '<', $firstDateOfPeriod)
            ->sum('amount');

        $startingBalance = ($priorGeneralIncome + $priorSpp) - $priorExpense;

        $periodSpp = CashTransaction::sppTotalIncome($selectedYear, $selectedMonth);
        $periodGeneralIncome = (int) $transactions->where('type', CashTransaction::TYPE_IN)->sum('amount');
        $totalIncome = $periodGeneralIncome + $periodSpp;
        $totalExpense = (int) $transactions->where('type', CashTransaction::TYPE_OUT)->sum('amount');
        $endingBalance = $startingBalance + $totalIncome - $totalExpense;

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $periodLabel = $selectedMonth ? ($monthNames[$selectedMonth] . ' ' . $selectedYear) : ('Tahun ' . $selectedYear);

        return view('tpq.cash.report', compact(
            'transactions',
            'startingBalance',
            'periodSpp',
            'periodGeneralIncome',
            'totalIncome',
            'totalExpense',
            'endingBalance',
            'selectedYear',
            'selectedMonth',
            'periodLabel'
        ));
    }
}
