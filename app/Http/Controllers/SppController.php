<?php

namespace App\Http\Controllers;

use App\Models\SppPayment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SppController extends Controller
{
    /**
     * Dashboard & Pengelolaan SPP / Iuran Santri.
     */
    public function index(Request $request)
    {
        $currentDate = now('Asia/Jakarta');
        $selectedYear = (int) $request->input('year', $currentDate->year);
        $selectedMonth = (int) $request->input('month', $currentDate->month);
        $selectedLevel = $request->input('level');
        $selectedStatus = $request->input('status', 'all');
        $activeTab = $request->input('tab', 'monthly'); // 'monthly', 'matrix', 'history'
        $search = trim($request->input('search', ''));

        // Query active students
        $studentQuery = Student::where('status', 'Aktif');

        if ($selectedLevel && in_array($selectedLevel, ['TPA', 'Quran', 'Al-Qur\'an', 'Tahsin', 'Tahfidz'])) {
            if ($selectedLevel === 'Quran' || $selectedLevel === "Al-Qur'an") {
                $studentQuery->whereIn('level', ['Quran', "Al-Qur'an"]);
            } else {
                $studentQuery->where('level', $selectedLevel);
            }
        }

        if ($search !== '') {
            $studentQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('guardian_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%");
            });
        }

        $allActiveStudents = (clone $studentQuery)->orderBy('name')->get();
        $totalActiveStudents = $allActiveStudents->count();

        // Get all payments for the selected year and month
        $paymentsThisMonth = SppPayment::where('year', $selectedYear)
            ->where('month', $selectedMonth)
            ->get()
            ->keyBy('student_id');

        // Calculate statistics for the selected month
        $paidCount = 0;
        $unpaidCount = 0;
        $totalCollectedMonth = 0;

        foreach ($allActiveStudents as $std) {
            $pmt = $paymentsThisMonth->get($std->id);
            if ($pmt && $pmt->isPaid()) {
                $paidCount++;
                $totalCollectedMonth += $pmt->amount;
            } else {
                $unpaidCount++;
            }
        }

        $targetMonth = $totalActiveStudents * SppPayment::DEFAULT_AMOUNT;
        $paidPercentage = $totalActiveStudents > 0 ? round(($paidCount / $totalActiveStudents) * 100) : 0;

        // Total collected throughout the whole selected year
        $totalCollectedYear = (int) SppPayment::where('year', $selectedYear)
            ->where('status', 'Lunas')
            ->sum('amount');

        // Filter list based on selected status (paid / unpaid)
        $studentsList = $allActiveStudents->filter(function ($std) use ($selectedStatus, $paymentsThisMonth) {
            $pmt = $paymentsThisMonth->get($std->id);
            $isPaid = $pmt && $pmt->isPaid();

            if ($selectedStatus === 'paid') {
                return $isPaid;
            } elseif ($selectedStatus === 'unpaid') {
                return !$isPaid;
            }
            return true;
        });

        // If tab is 'matrix', load all payments for the entire year
        $matrixPayments = [];
        if ($activeTab === 'matrix') {
            $yearPayments = SppPayment::where('year', $selectedYear)->get();
            foreach ($yearPayments as $yp) {
                $matrixPayments[$yp->student_id][$yp->month] = $yp;
            }
        }

        // If tab is 'history', query transaction logs
        $historyQuery = SppPayment::with('student')
            ->where('year', $selectedYear);

        if ($search !== '') {
            $historyQuery->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $paymentHistory = $historyQuery->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $monthNames = SppPayment::MONTH_NAMES;
        $availableYears = range($currentDate->year - 2, $currentDate->year + 1);

        return view('tpq.spp.index', compact(
            'allActiveStudents',
            'studentsList',
            'paymentsThisMonth',
            'matrixPayments',
            'paymentHistory',
            'totalActiveStudents',
            'paidCount',
            'unpaidCount',
            'paidPercentage',
            'totalCollectedMonth',
            'targetMonth',
            'totalCollectedYear',
            'selectedYear',
            'selectedMonth',
            'selectedLevel',
            'selectedStatus',
            'activeTab',
            'search',
            'monthNames',
            'availableYears'
        ));
    }

    /**
     * Catat / Bayar SPP Santri (Form Modal / AJAX / POST).
     */
    public function store(Request $request)
    {
        if ($request->has('amount')) {
            $cleaned = preg_replace('/[^\d]/', '', (string) $request->input('amount'));
            $request->merge(['amount' => (int) $cleaned]);
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2035'],
            'amount' => ['required', 'integer', 'min:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $student = Student::findOrFail($validated['student_id']);

        $existing = SppPayment::where('student_id', $student->id)
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->first();

        $invoiceNumber = $existing ? $existing->invoice_number : SppPayment::generateInvoiceNumber(
            $validated['year'],
            $validated['month'],
            $student->id
        );

        $receiverName = Auth::user()->name ?? 'Admin TPQ';

        $payment = SppPayment::updateOrCreate(
            [
                'student_id' => $student->id,
                'month' => $validated['month'],
                'year' => $validated['year'],
            ],
            [
                'invoice_number' => $invoiceNumber,
                'amount' => $validated['amount'],
                'status' => 'Lunas',
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'receiver_name' => $receiverName,
                'notes' => $validated['notes'],
            ]
        );

        $monthName = SppPayment::MONTH_NAMES[$validated['month']] ?? 'Bulan ' . $validated['month'];

        return redirect()->back()->with([
            'success' => "Alhamdulillah, pembayaran SPP {$monthName} {$validated['year']} sebesar Rp " . number_format($validated['amount'], 0, ',', '.') . " untuk ananda {$student->name} berhasil dicatat!",
            'last_payment_id' => $payment->id,
        ]);
    }

    /**
     * Batalkan / Hapus Pembayaran SPP (Jika salah input).
     */
    public function destroy(SppPayment $payment)
    {
        try {
            $studentName = $payment->student->name ?? 'Santri';
            $period = $payment->period_label;

            $payment->delete();

            return redirect()->back()->with('success', "Pembayaran SPP {$period} untuk santri {$studentName} telah dibatalkan.");
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors(['Gagal membatalkan pembayaran SPP: ' . $e->getMessage()]);
        }
    }

    /**
     * Fallback jika request DELETE dikirim ke /tpq/spp dengan form payload payment_id.
     */
    public function destroyFallback(Request $request)
    {
        $paymentId = $request->input('payment_id');
        if ($paymentId) {
            $payment = SppPayment::find($paymentId);
            if ($payment) {
                return $this->destroy($payment);
            }
        }
        return redirect()->route('tpq.spp.index')->withErrors(['Pilih data pembayaran SPP yang ingin dibatalkan terlebih dahulu.']);
    }

    /**
     * Cetak Kuitansi Resmi Pembayaran SPP (Thermal / A4 / Struk).
     */
    public function receipt(SppPayment $payment)
    {
        $payment->load('student');
        $student = $payment->student;
        $terbilang = SppPayment::terbilang($payment->amount);

        return view('tpq.spp.receipt', compact('payment', 'student', 'terbilang'));
    }

    /**
     * Cetak Laporan Rekap Keuangan SPP (Untuk Laporan Takmir / Pengurus).
     */
    public function report(Request $request)
    {
        $currentDate = now('Asia/Jakarta');
        $selectedYear = (int) $request->input('year', $currentDate->year);
        $selectedMonth = (int) $request->input('month', $currentDate->month);
        $selectedLevel = $request->input('level');

        $studentQuery = Student::where('status', 'Aktif');
        if ($selectedLevel && in_array($selectedLevel, ['TPA', 'Quran', 'Al-Qur\'an', 'Tahsin', 'Tahfidz'])) {
            if ($selectedLevel === 'Quran' || $selectedLevel === "Al-Qur'an") {
                $studentQuery->whereIn('level', ['Quran', "Al-Qur'an"]);
            } else {
                $studentQuery->where('level', $selectedLevel);
            }
        }

        $students = $studentQuery->orderBy('name')->get();
        $payments = SppPayment::where('year', $selectedYear)
            ->where('month', $selectedMonth)
            ->get()
            ->keyBy('student_id');

        $totalPaid = 0;
        $totalCollected = 0;
        foreach ($students as $std) {
            $pmt = $payments->get($std->id);
            if ($pmt && $pmt->isPaid()) {
                $totalPaid++;
                $totalCollected += $pmt->amount;
            }
        }

        $monthName = SppPayment::MONTH_NAMES[$selectedMonth] ?? 'Bulan ' . $selectedMonth;

        return view('tpq.spp.report', compact(
            'students',
            'payments',
            'selectedYear',
            'selectedMonth',
            'selectedLevel',
            'monthName',
            'totalPaid',
            'totalCollected'
        ));
    }
}
