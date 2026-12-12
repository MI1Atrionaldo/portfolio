<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\MaterialOrder;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\StudentQuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LearningMaterialController extends Controller
{
    /**
     * Admin: List all learning materials and quizzes.
     */
    public function index(Request $request)
    {
        $query = LearningMaterial::with(['quiz.questions', 'quiz.attempts']);

        if ($search = $request->input('search')) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($level = $request->input('level')) {
            $query->where('level', $level);
        }

        $materials = $query->orderByDesc('id')->paginate(8)->withQueryString();

        $stats = [
            'total_materials' => LearningMaterial::count(),
            'total_quizzes' => Quiz::count(),
            'total_questions' => QuizQuestion::count(),
            'total_attempts' => StudentQuizAttempt::count(),
            'total_stars' => StudentQuizAttempt::sum('stars_earned'),
        ];

        $categories = [
            'Tahsin/Tajwid' => 'Tahsin & Tajwid',
            'Tahfidz/Juz Amma' => 'Tahfidz & Juz \'Amma',
            'Fiqih/Ibadah' => 'Fiqih & Ibadah',
            'Kisah Islami' => 'Kisah Nabi & Sahabat',
            'Adab & Doa' => 'Adab & Doa Harian',
            'Bank Soal & Ujian' => 'Bank Soal & Latihan Ujian',
            'Modul Panduan Santri' => 'Modul Panduan Santri',
            'Buku Iqro & Tajwid' => 'Buku Iqro\' & Tajwid Praktis',
        ];

        return view('tpq.materials.index', compact('materials', 'stats', 'categories'));
    }

    /**
     * Admin: Show form to create new learning material.
     */
    public function create()
    {
        $categories = [
            'Tahsin/Tajwid' => 'Tahsin & Tajwid',
            'Tahfidz/Juz Amma' => 'Tahfidz & Juz \'Amma',
            'Fiqih/Ibadah' => 'Fiqih & Ibadah',
            'Kisah Islami' => 'Kisah Nabi & Sahabat',
            'Adab & Doa' => 'Adab & Doa Harian',
            'Bank Soal & Ujian' => 'Bank Soal & Latihan Ujian',
            'Modul Panduan Santri' => 'Modul Panduan Santri',
            'Buku Iqro & Tajwid' => 'Buku Iqro\' & Tajwid Praktis',
        ];

        return view('tpq.materials.create', compact('categories'));
    }

    /**
     * Admin: Store new learning material.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'in:Semua,TPA,Quran,Al-Qur\'an,Tahsin,Tahfidz'],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'media_type' => ['required', 'string', 'in:article,document,image,video_link,audio'],
            'media_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,mp3,wav', 'max:25600'], // 25MB
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'], // 3MB
            'price' => ['nullable', 'integer', 'min:0'],
            'promo_price' => ['nullable', 'integer', 'min:0'],
            'is_for_sale' => ['nullable', 'boolean'],
            'is_free_for_santri' => ['nullable', 'boolean'],
            'total_pages' => ['nullable', 'integer', 'min:1'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'color_theme' => ['required', 'string', 'in:emerald,gold,sky,rose,purple'],
            'create_quiz' => ['nullable', 'boolean'],
            'quiz_title' => ['nullable', 'string', 'max:255'],
        ], [
            'title.required' => 'Judul materi wajib diisi.',
            'category.required' => 'Pilih kategori pembelajaran.',
            'summary.required' => 'Ringkasan singkat materi wajib diisi.',
            'media_file.max' => 'Ukuran file dokumen/PDF maksimal 25MB.',
            'external_url.url' => 'Format URL video/link eksternal tidak valid.',
        ]);

        $filePath = null;
        if ($request->hasFile('media_file')) {
            $filePath = $request->file('media_file')->store('learning_files', 'public');
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('cover_images', 'public');
        }

        $iconMap = [
            'Tahsin/Tajwid' => 'bx-microphone',
            'Tahfidz/Juz Amma' => 'bxs-bookmark-star',
            'Fiqih/Ibadah' => 'bx-compass',
            'Kisah Islami' => 'bxs-book-heart',
            'Adab & Doa' => 'bx-heart',
            'Bank Soal & Ujian' => 'bx-task',
            'Modul Panduan Santri' => 'bx-book-reader',
            'Buku Iqro & Tajwid' => 'bx-book-bookmark',
        ];

        $material = LearningMaterial::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'level' => $validated['level'],
            'summary' => $validated['summary'],
            'content' => $validated['content'] ?? null,
            'media_type' => $validated['media_type'],
            'file_path' => $filePath,
            'cover_image' => $coverPath,
            'price' => $request->filled('price') ? (int) $request->input('price') : 0,
            'promo_price' => $request->filled('promo_price') ? (int) $request->input('promo_price') : null,
            'is_for_sale' => $request->boolean('is_for_sale'),
            'is_free_for_santri' => $request->has('is_free_for_santri') ? $request->boolean('is_free_for_santri') : true,
            'total_pages' => $request->filled('total_pages') ? (int) $request->input('total_pages') : null,
            'external_url' => $validated['external_url'] ?? null,
            'badge_icon' => $iconMap[$validated['category']] ?? 'bx-book-open',
            'color_theme' => $validated['color_theme'],
            'is_active' => true,
        ]);

        // Auto-create associated quiz if selected
        if ($request->boolean('create_quiz')) {
            Quiz::create([
                'learning_material_id' => $material->id,
                'title' => $validated['quiz_title'] ?: ('Kuis Ceria: ' . $material->title),
                'description' => 'Ayo selesaikan kuis ini untuk menguji pemahaman materi ' . $material->title . ' dan raih bintang!',
                'level' => $material->level,
                'reward_stars' => 3,
                'is_active' => true,
            ]);

            return redirect()->route('tpq.materials.quiz', $material)
                ->with('success', 'Materi berhasil ditambahkan! Silakan tambahkan soal-soal latihan interaktif untuk santri.');
        }

        return redirect()->route('tpq.materials.index')
            ->with('success', 'Materi dan media pembelajaran berhasil disimpan.');
    }

    /**
     * Admin: Show form to edit learning material.
     */
    public function edit(LearningMaterial $material)
    {
        $categories = [
            'Tahsin/Tajwid' => 'Tahsin & Tajwid',
            'Tahfidz/Juz Amma' => 'Tahfidz & Juz \'Amma',
            'Fiqih/Ibadah' => 'Fiqih & Ibadah',
            'Kisah Islami' => 'Kisah Nabi & Sahabat',
            'Adab & Doa' => 'Adab & Doa Harian',
            'Bank Soal & Ujian' => 'Bank Soal & Latihan Ujian',
            'Modul Panduan Santri' => 'Modul Panduan Santri',
            'Buku Iqro & Tajwid' => 'Buku Iqro\' & Tajwid Praktis',
        ];

        return view('tpq.materials.edit', compact('material', 'categories'));
    }

    /**
     * Admin: Update learning material.
     */
    public function update(Request $request, LearningMaterial $material)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'in:Semua,TPA,Quran,Al-Qur\'an,Tahsin,Tahfidz'],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'media_type' => ['required', 'string', 'in:article,document,image,video_link,audio'],
            'media_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,mp3,wav', 'max:25600'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'price' => ['nullable', 'integer', 'min:0'],
            'promo_price' => ['nullable', 'integer', 'min:0'],
            'is_for_sale' => ['nullable', 'boolean'],
            'is_free_for_santri' => ['nullable', 'boolean'],
            'total_pages' => ['nullable', 'integer', 'min:1'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'color_theme' => ['required', 'string', 'in:emerald,gold,sky,rose,purple'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $filePath = $material->file_path;
        if ($request->hasFile('media_file')) {
            if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }
            $filePath = $request->file('media_file')->store('learning_files', 'public');
        }

        $coverPath = $material->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($material->cover_image && Storage::disk('public')->exists($material->cover_image)) {
                Storage::disk('public')->delete($material->cover_image);
            }
            $coverPath = $request->file('cover_image')->store('cover_images', 'public');
        }

        $iconMap = [
            'Tahsin/Tajwid' => 'bx-microphone',
            'Tahfidz/Juz Amma' => 'bxs-bookmark-star',
            'Fiqih/Ibadah' => 'bx-compass',
            'Kisah Islami' => 'bxs-book-heart',
            'Adab & Doa' => 'bx-heart',
            'Bank Soal & Ujian' => 'bx-task',
            'Modul Panduan Santri' => 'bx-book-reader',
            'Buku Iqro & Tajwid' => 'bx-book-bookmark',
        ];

        $material->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'level' => $validated['level'],
            'summary' => $validated['summary'],
            'content' => $validated['content'] ?? null,
            'media_type' => $validated['media_type'],
            'file_path' => $filePath,
            'cover_image' => $coverPath,
            'price' => $request->filled('price') ? (int) $request->input('price') : 0,
            'promo_price' => $request->filled('promo_price') ? (int) $request->input('promo_price') : null,
            'is_for_sale' => $request->boolean('is_for_sale'),
            'is_free_for_santri' => $request->has('is_free_for_santri') ? $request->boolean('is_free_for_santri') : true,
            'total_pages' => $request->filled('total_pages') ? (int) $request->input('total_pages') : null,
            'external_url' => $validated['external_url'] ?? null,
            'badge_icon' => $iconMap[$validated['category']] ?? 'bx-book-open',
            'color_theme' => $validated['color_theme'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('tpq.materials.index')
            ->with('success', 'Materi pembelajaran "' . $material->title . '" berhasil diperbarui.');
    }

    /**
     * Admin: Daftar Pesanan Modul & Bank Soal PDF dari Pengunjung Umum.
     */
    public function orders(Request $request)
    {
        $query = MaterialOrder::with('material');

        if ($search = $request->input('search')) {
            $search = trim($search);
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('buyer_name', 'like', "%{$search}%")
                  ->orWhere('buyer_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('payment_status', $status);
        }

        $orders = $query->orderByDesc('id')->paginate(12)->withQueryString();

        $stats = [
            'total_orders' => MaterialOrder::count(),
            'pending_orders' => MaterialOrder::where('payment_status', 'pending')->count(),
            'paid_orders' => MaterialOrder::where('payment_status', 'paid')->count(),
            'total_revenue' => (int) MaterialOrder::where('payment_status', 'paid')->sum('amount'),
        ];

        return view('tpq.materials.orders', compact('orders', 'stats'));
    }

    /**
     * Admin: Verifikasi Pesanan Modul LUNAS (Kirim token akses).
     */
    public function approveOrder(MaterialOrder $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        $order->material?->increment('download_count');

        return back()->with('success', 'Alhamdulillah! Pesanan ' . $order->order_code . ' milik ' . $order->buyer_name . ' berhasil disetujui LUNAS. Akses download PDF telah aktif.');
    }

    /**
     * Admin: Tolak / Batalkan Pesanan Modul.
     */
    public function rejectOrder(MaterialOrder $order)
    {
        $order->update([
            'payment_status' => 'rejected',
        ]);

        return back()->with('success', 'Pesanan ' . $order->order_code . ' telah dibatalkan.');
    }

    /**
     * Admin: Delete learning material and associated files.
     */
    public function destroy(LearningMaterial $material)
    {
        try {
            if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }

            $title = $material->title;
            $material->delete();

            return redirect()->route('tpq.materials.index')
                ->with('success', 'Materi pembelajaran "' . $title . '" beserta kuisnya berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->route('tpq.materials.index')
                ->withErrors(['Gagal menghapus materi: ' . $e->getMessage()]);
        }
    }

    /**
     * Fallback jika request DELETE dikirim ke /tpq/materials tanpa ID pada URL.
     */
    public function destroyFallback(Request $request)
    {
        $materialId = $request->input('material_id');
        if ($materialId) {
            $material = LearningMaterial::find($materialId);
            if ($material) {
                return $this->destroy($material);
            }
        }
        return redirect()->route('tpq.materials.index')->withErrors(['Pilih materi yang ingin dihapus terlebih dahulu.']);
    }

    /**
     * Admin: Manage quiz & questions for a material.
     */
    public function manageQuiz(LearningMaterial $material)
    {
        $quiz = $material->quiz;

        if (!$quiz) {
            $quiz = Quiz::create([
                'learning_material_id' => $material->id,
                'title' => 'Kuis Ceria: ' . $material->title,
                'description' => 'Ayo uji pemahaman materi ' . $material->title . ' dan raih bintang prestasimu!',
                'level' => $material->level,
                'reward_stars' => 3,
                'is_active' => true,
            ]);
        }

        $quiz->load(['questions', 'attempts.student']);

        return view('tpq.materials.quiz', compact('material', 'quiz'));
    }

    /**
     * Admin: Add a question to the quiz.
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'arabic_text' => ['nullable', 'string'],
            'explanation' => ['nullable', 'string'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_answer' => ['required', 'string', 'in:A,B,C,D'],
            'points' => ['required', 'integer', 'min:5', 'max:100'],
        ]);

        $nextOrder = ($quiz->questions()->max('order_num') ?? 0) + 1;

        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $validated['question'],
            'arabic_text' => $validated['arabic_text'] ?? null,
            'explanation' => $validated['explanation'] ?? null,
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => $validated['option_c'],
            'option_d' => $validated['option_d'] ?? null,
            'correct_answer' => $validated['correct_answer'],
            'points' => $validated['points'],
            'order_num' => $nextOrder,
        ]);

        return back()->with('success', 'Soal kuis baru berhasil ditambahkan.');
    }

    /**
     * Admin: Delete a quiz question.
     */
    public function destroyQuestion(QuizQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Soal berhasil dihapus.');
    }

    /**
     * Admin: Leaderboard and progress report for student quizzes.
     */
    public function leaderboard()
    {
        $attempts = StudentQuizAttempt::with(['student', 'quiz.material'])
            ->orderByDesc('completed_at')
            ->paginate(15);

        // Top students by stars
        $topStudents = StudentQuizAttempt::with('student')
            ->selectRaw('student_id, sum(stars_earned) as total_stars, count(id) as total_attempts, avg(score) as avg_score')
            ->groupBy('student_id')
            ->orderByDesc('total_stars')
            ->take(10)
            ->get();

        return view('tpq.materials.leaderboard', compact('attempts', 'topStudents'));
    }
}
