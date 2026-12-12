<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\MaterialOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ModuleProductController extends Controller
{
    /**
     * Halaman Publik: Katalog Promo Buku, Modul Panduan & Bank Soal PDF.
     */
    public function index(Request $request)
    {
        $query = LearningMaterial::where('is_active', true);

        // Filter kategori jika dipilih
        if ($cat = $request->input('category')) {
            $query->where('category', $cat);
        }

        // Filter tipe (soal/modul/buku)
        if ($search = $request->input('search')) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Tampilkan produk yang dijual maupun materi santri
        $products = $query->orderByDesc('is_for_sale')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $promoCount = LearningMaterial::where('is_active', true)
            ->where('is_for_sale', true)
            ->whereNotNull('promo_price')
            ->count();

        return view('modul.index', compact('products', 'promoCount'));
    }

    /**
     * Detail Modul / Buku Digital & Pratinjau.
     */
    public function show(LearningMaterial $material)
    {
        abort_unless($material->is_active, 404);

        $isAccessible = $material->isAccessibleBy(Auth::user());
        $relatedProducts = LearningMaterial::where('is_active', true)
            ->where('id', '!=', $material->id)
            ->where('is_for_sale', true)
            ->take(3)
            ->get();

        return view('modul.show', compact('material', 'isAccessible', 'relatedProducts'));
    }

    /**
     * Proses Pemesanan / Beli Modul untuk Pengunjung Umum.
     */
    public function order(Request $request, LearningMaterial $material)
    {
        abort_unless($material->is_active, 404);

        // Jika santri sudah login dan materi ini gratis untuk santri, langsung arahkan ke download
        if ($material->isAccessibleBy(Auth::user())) {
            return redirect()->route('modul.download', $material)
                ->with('success', 'Alhamdulillah! Karena ananda adalah Santri Resmi TPQ Mushalla Al-Muttaqin, modul ini dapat diunduh 100% GRATIS.');
        }

        $validated = $request->validate([
            'buyer_name' => ['required', 'string', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:25'],
            'buyer_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'buyer_name.required' => 'Nama pemesan wajib diisi.',
            'buyer_phone.required' => 'Nomor WhatsApp aktif wajib diisi untuk pengiriman modul.',
            'buyer_email.email' => 'Format email tidak valid.',
        ]);

        $orderCode = 'TPQ-MODUL-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        $accessToken = Str::random(40);
        $effectivePrice = $material->effective_price;

        $order = MaterialOrder::create([
            'order_code' => $orderCode,
            'learning_material_id' => $material->id,
            'buyer_name' => trim($validated['buyer_name']),
            'buyer_phone' => trim($validated['buyer_phone']),
            'buyer_email' => !empty($validated['buyer_email']) ? trim($validated['buyer_email']) : null,
            'amount' => $effectivePrice,
            'payment_status' => 'pending',
            'access_token' => $accessToken,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('modul.order.success', $order)
            ->with('success', 'Pesanan modul berhasil dibuat! Silakan lakukan pembayaran dan konfirmasi via WhatsApp.');
    }

    /**
     * Halaman Konfirmasi Pesanan & Instruksi Pembayaran.
     */
    public function orderSuccess(MaterialOrder $order)
    {
        $order->load('material');
        return view('modul.order_success', compact('order'));
    }

    /**
     * Upload Bukti Pembayaran dari Pembeli.
     */
    public function uploadProof(Request $request, MaterialOrder $order)
    {
        $request->validate([
            'proof_payment' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'proof_payment.required' => 'Pilih foto struk/bukti transfer terlebih dahulu.',
            'proof_payment.image' => 'File harus berupa foto bukti transfer.',
            'proof_payment.max' => 'Ukuran file maksimal 3MB.',
        ]);

        if ($order->proof_payment && Storage::disk('public')->exists($order->proof_payment)) {
            Storage::disk('public')->delete($order->proof_payment);
        }

        $proofPath = $request->file('proof_payment')->store('order_proofs', 'public');
        $order->update([
            'proof_payment' => $proofPath,
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah! Pengurus TPQ akan segera memverifikasi pesanan Anda.');
    }

    /**
     * Unduh File PDF Resmi (Dicek Hak Akses Santri / Admin / Token).
     */
    public function downloadProtected(Request $request, LearningMaterial $material)
    {
        abort_unless($material->is_active, 404);

        if (!$material->file_path || !Storage::disk('public')->exists($material->file_path)) {
            return back()->with('error', 'File dokumen PDF belum diunggah oleh pengurus.');
        }

        $token = $request->input('token');
        $user = Auth::user();

        // Verifikasi apakah santri terdaftar, admin, atau memiliki token lunas
        if (!$material->isAccessibleBy($user, $token)) {
            return redirect()->route('modul.show', $material)
                ->with('error', 'Akses terkunci! Dokumen PDF ini khusus untuk Santri Resmi TPQ Mushalla Al-Muttaqin atau pembeli umum yang telah lunas. Silakan lakukan pemesanan atau login akun santri.');
        }

        $material->increment('download_count');
        $filename = Str::slug($material->title) . '.pdf';

        return Storage::disk('public')->download($material->file_path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Unduh File PDF melalui Token Pembeli Resmi yang Lunas.
     */
    public function downloadWithToken(string $token)
    {
        $order = MaterialOrder::with('material')->where('access_token', $token)->firstOrFail();
        $material = $order->material;

        if (!$order->isPaid()) {
            return redirect()->route('modul.order.success', $order)
                ->with('error', 'Pembayaran pesanan Anda masih menunggu verifikasi pengurus. Setelah diverifikasi lunas, file PDF dapat langsung diunduh.');
        }

        if (!$material->file_path || !Storage::disk('public')->exists($material->file_path)) {
            return back()->with('error', 'File PDF belum tersedia di server. Silakan hubungi admin TPQ.');
        }

        $material->increment('download_count');
        $filename = Str::slug($material->title) . '.pdf';

        return Storage::disk('public')->download($material->file_path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
