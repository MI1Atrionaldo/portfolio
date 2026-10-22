<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Student;
use App\Models\StudentQuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SantriController extends Controller
{
    /**
     * Show the Santri Portal for student role.
     */
    public function portal()
    {
        $user = Auth::user();

        // If admin visits, allow them to view sample santri view
        if ($user->isAdmin() && !$user->student_id) {
            $student = Student::first();
        } else {
            $student = $user->student;
            
            // If student record not linked, try matching by name or fallback
            if (!$student) {
                $student = Student::where('name', $user->name)->first() ?? Student::first();
            }
        }

        $grade = $student ? $student->latestGrade : null;
        $attendance = $student ? $student->latestAttendance : null;

        // Learning & Quiz stats for this student
        $myStars = $student ? $student->totalStarsEarned() : 0;
        $myCompletedQuizzesCount = $student ? $student->quizAttempts()->count() : 0;
        $availableMaterialsCount = LearningMaterial::where('is_active', true)->count();
        $recentMaterials = LearningMaterial::where('is_active', true)
            ->with('quiz')
            ->orderByDesc('id')
            ->take(3)
            ->get();
        $currentYear = now('Asia/Jakarta')->year;
        $mySppPayments = $student ? $student->sppPayments()->where('year', $currentYear)->get()->keyBy('month') : collect();
        $sppPaidCount = $mySppPayments->where('status', 'Lunas')->count();

        return view('santri.portal', compact(
            'user', 
            'student', 
            'grade', 
            'attendance', 
            'myStars', 
            'myCompletedQuizzesCount', 
            'availableMaterialsCount',
            'recentMaterials',
            'currentYear',
            'mySppPayments',
            'sppPaidCount'
        ));
    }

    /**
     * Santri: Pusat Belajar Ceria (Katalog Materi & Media Edukasi).
     */
    public function belajar(Request $request)
    {
        $user = Auth::user();
        $student = $user->student ?? ($user->isAdmin() ? Student::first() : null);

        $query = LearningMaterial::where('is_active', true)->with('quiz');

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($level = $request->input('level')) {
            if ($level !== 'Semua') {
                $query->where(function($q) use ($level) {
                    $q->where('level', $level)->orWhere('level', 'Semua');
                });
            }
        }

        if ($search = $request->input('search')) {
            $search = trim($search);
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $materials = $query->orderByDesc('id')->paginate(9)->withQueryString();

        $categories = [
            'Tahsin/Tajwid' => ['label' => 'Tahsin & Tajwid', 'icon' => 'bx-microphone', 'color' => 'sky'],
            'Tahfidz/Juz Amma' => ['label' => 'Tahfidz Qur\'an', 'icon' => 'bxs-bookmark-star', 'color' => 'gold'],
            'Fiqih/Ibadah' => ['label' => 'Fiqih & Ibadah', 'icon' => 'bx-compass', 'color' => 'purple'],
            'Kisah Islami' => ['label' => 'Kisah Nabi', 'icon' => 'bxs-book-heart', 'color' => 'rose'],
            'Adab & Doa' => ['label' => 'Adab & Doa', 'icon' => 'bx-heart', 'color' => 'emerald'],
        ];

        // Stats for current student
        $myStars = $student ? $student->totalStarsEarned() : 0;
        $myCompletedQuizIds = $student ? $student->quizAttempts()->pluck('quiz_id')->toArray() : [];

        return view('santri.belajar.index', compact(
            'materials', 
            'categories', 
            'student', 
            'myStars', 
            'myCompletedQuizIds'
        ));
    }

    /**
     * Santri: Baca & Pelajari Materi Pembelajaran.
     */
    public function materi(LearningMaterial $material)
    {
        $user = Auth::user();
        $student = $user->student ?? ($user->isAdmin() ? Student::first() : null);

        $material->increment('views_count');
        $material->load(['quiz.questions', 'quiz.attempts']);

        $myAttempt = null;
        if ($student && $material->quiz) {
            $myAttempt = StudentQuizAttempt::where('student_id', $student->id)
                ->where('quiz_id', $material->quiz->id)
                ->latest()
                ->first();
        }

        $relatedMaterials = LearningMaterial::where('is_active', true)
            ->where('id', '!=', $material->id)
            ->where('category', $material->category)
            ->take(3)
            ->get();

        return view('santri.belajar.show', compact('material', 'student', 'myAttempt', 'relatedMaterials'));
    }

    /**
     * Santri: Halaman Kuis Interaktif Ramah Anak.
     */
    public function kuis(Quiz $quiz)
    {
        $user = Auth::user();
        $student = $user->student ?? ($user->isAdmin() ? Student::first() : null);

        $quiz->load(['material', 'questions']);

        if ($quiz->questions->isEmpty()) {
            return back()->with('info', 'Kuis untuk materi ini sedang dipersiapkan oleh Ustadz/Ustadzah. Silakan coba kembali nanti ya!');
        }

        $previousAttempt = null;
        if ($student) {
            $previousAttempt = StudentQuizAttempt::where('student_id', $student->id)
                ->where('quiz_id', $quiz->id)
                ->latest()
                ->first();
        }

        return view('santri.belajar.kuis', compact('quiz', 'student', 'previousAttempt'));
    }

    /**
     * Santri: Kirim Jawaban Kuis & Periksa Skor.
     */
    public function submitKuis(Request $request, Quiz $quiz)
    {
        $user = Auth::user();
        $student = $user->student ?? ($user->isAdmin() ? Student::first() : null);

        if (!$student) {
            return back()->with('error', 'Akun Anda belum terhubung dengan data santri TPQ.');
        }

        $answers = $request->input('answers', []);
        $questions = $quiz->questions;

        $correctCount = 0;
        $totalQuestions = $questions->count();
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questions as $question) {
            $totalPoints += $question->points;
            $userAns = strtoupper(trim($answers[$question->id] ?? ''));
            if ($userAns === strtoupper(trim($question->correct_answer))) {
                $correctCount++;
                $earnedPoints += $question->points;
            }
        }

        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;

        // Calculate stars
        if ($score >= 85) {
            $stars = 3;
            $badge = 'Mumtaz (Istimewa) 🏆';
            $message = 'Alhamdulillah luar biasa sekali! Jawabanmu sangat hebat, pertahankan prestasimu!';
        } elseif ($score >= 60) {
            $stars = 2;
            $badge = 'Jayyid Jiddan (Bagus Sekali) 🌟';
            $message = 'Masya Allah bagus sekali! Tingkatkan terus belajarmu agar meraih 3 Bintang!';
        } else {
            $stars = 1;
            $badge = 'Semangat Terus (Ijtihad) 💪';
            $message = 'Alhamdulillah sudah berusaha dengan baik. Ayo baca kembali materinya dan ulangi kuisnya ya!';
        }

        // Save student attempt
        $attempt = StudentQuizAttempt::create([
            'student_id' => $student->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'stars_earned' => $stars,
            'correct_answers' => $correctCount,
            'total_questions' => $totalQuestions,
            'completed_at' => now(),
        ]);

        return redirect()->route('santri.materi', $quiz->material ?? $quiz->learning_material_id)
            ->with('quiz_result', [
                'score' => $score,
                'stars' => $stars,
                'badge' => $badge,
                'message' => $message,
                'correct' => $correctCount,
                'total' => $totalQuestions,
            ]);
    }

    /**
     * Santri: Lihat & Cetak Lapor Hasil Belajar (Rapor Resmi).
     * Santri hanya bisa melihat jika sudah ditekan tombol "Terbitkan Rapor" oleh Admin.
     */
    public function rapor()
    {
        $user = Auth::user();
        if ($user->isAdmin() && !$user->student_id) {
            $student = Student::first();
        } else {
            $student = $user->student ?? (Student::where('name', $user->name)->first() ?? Student::first());
        }

        if (!$student) {
            return redirect()->route('santri.portal')->with('error', 'Data santri tidak ditemukan.');
        }

        $grade = $student->latestGrade;
        $attendance = $student->latestAttendance;

        // Cek apakah rapor sudah resmi diterbitkan oleh Admin
        $isPublished = $grade && $grade->is_published;

        if (!$user->isAdmin() && !$isPublished) {
            return view('santri.rapor_unpublished', compact('user', 'student', 'grade'));
        }

        return view('tpq.rapor_print', [
            'student' => $student,
            'grade' => $grade,
            'attendance' => $attendance,
            'isSantri' => true,
        ]);
    }

    /**
     * Santri: Lihat & Cetak Kartu Santri Resmi dengan QR Code Kehadiran.
     */
    public function card()
    {
        $user = Auth::user();
        if ($user->isAdmin() && !$user->student_id) {
            $student = Student::first();
        } else {
            $student = $user->student ?? (Student::where('name', $user->name)->first() ?? Student::first());
        }

        if (!$student) {
            return redirect()->route('santri.portal')->with('error', 'Data santri belum ditemukan.');
        }

        return view('tpq.attendance.card', [
            'students' => collect([$student]),
            'single' => true,
            'isSantri' => true,
            'title' => 'Kartu Santri & QR Kehadiran • ' . $student->name,
        ]);
    }

    /**
     * Santri: Cetak / Lihat Kuitansi Pembayaran SPP Sendiri.
     */
    public function sppReceipt(\App\Models\SppPayment $payment)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            $student = $user->student ?? (Student::where('name', $user->name)->first() ?? null);
            if (!$student || $student->id !== $payment->student_id) {
                abort(403, 'Akses tidak diizinkan. Kuitansi ini milik santri lain.');
            }
        }

        $payment->load('student');
        $student = $payment->student;
        $terbilang = \App\Models\SppPayment::terbilang($payment->amount);

        return view('tpq.spp.receipt', compact('payment', 'student', 'terbilang'));
    }
}
