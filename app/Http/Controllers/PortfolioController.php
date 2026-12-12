<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\LearningMaterial;
use App\Models\Project;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PortfolioController extends Controller
{
    public function home()
    {
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'Aktif')->count();
        $tahfidzStudents = Student::where('level', 'Tahfidz')->count();
        $tahsinStudents = Student::where('level', 'Tahsin')->count();
        $tpaStudents = Student::where('level', 'TPA')->count();
        $quranStudents = Student::whereIn('level', ['Quran', "Al-Qur'an"])->count();
        $recentStudents = Student::latest('id')->take(4)->get();

        $recentArticles = Article::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $promoMaterials = LearningMaterial::where('is_active', true)
            ->where('is_for_sale', true)
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('home', compact(
            'totalStudents', 
            'activeStudents', 
            'tahfidzStudents', 
            'tahsinStudents', 
            'tpaStudents', 
            'quranStudents',
            'recentStudents',
            'recentArticles',
            'promoMaterials'
        ));
    }

    public function about()
    {
        return view('about');
    }

    public function projects()
    {
        $projects = $this->getPaginatedProjects(6);
        return view('projects', compact('projects'));
    }

    public function show($id)
    {
        $project = $this->getProjectById($id);
        return view('show', compact('project'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        return back()->with('success', 'Pesan berhasil dikirim! Terima kasih telah menghubungi saya.');
    }

    protected function getProjects(int $limit = 3)
    {
        try {
            return Project::latest()->take($limit)->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    protected function getPaginatedProjects(int $perPage = 6)
    {
        try {
            return Project::latest()->paginate($perPage);
        } catch (\Throwable $e) {
            return new LengthAwarePaginator([], 0, $perPage, 1);
        }
    }

    protected function getProjectById($id)
    {
        try {
            return Project::find($id) ?? (object) [
                'title' => 'Project Placeholder',
                'description' => 'Detail proyek ini sedang disiapkan. Silakan lihat halaman proyek untuk informasi lebih lanjut.',
                'technologies' => ['Laravel', 'Tailwind CSS'],
                'url' => null,
                'github' => null,
            ];
        } catch (\Throwable $e) {
            return (object) [
                'title' => 'Project Placeholder',
                'description' => 'Detail proyek ini sedang disiapkan. Silakan lihat halaman proyek untuk informasi lebih lanjut.',
                'technologies' => ['Laravel', 'Tailwind CSS'],
                'url' => null,
                'github' => null,
            ];
        }
    }
}
