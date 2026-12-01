<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Openreach will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'open-enrollment' => [
                'title' => 'Open Enrollment',
                'summary' => 'Barrier-free registration with starter module packs.',
                'body' => 'Openreach enrollment desks log identity checks and starter module selections on one ERP learner record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
            'course-modules' => [
                'title' => 'Course Modules',
                'summary' => 'Self-paced units with tutor-marked assignments.',
                'body' => 'Module pages store pacing notes and tutor feedback registrars use before graduation clearance.',
                'image' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80',
            ],
            'credit-transfer-rpl' => [
                'title' => 'Credit Transfer & RPL',
                'summary' => 'Prior learning reviews and articulation agreements.',
                'body' => 'RPL jobs track evidence portfolios, assessor rosters, and credit awards sponsors expect.',
                'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80',
            ],
            'study-support' => [
                'title' => 'Study Support',
                'summary' => 'Tutor callbacks, accessibility, and wellness desks.',
                'body' => 'Study support cases attach to the same profile graduation desks reference.',
                'image' => 'https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80',
            ],
            'graduation-credentials' => [
                'title' => 'Graduation & Credentials',
                'summary' => 'Final audits, parchment orders, and digital badges.',
                'body' => 'Graduation workflows gate holds so learners see one consolidated credential status page.',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80',
            ],
            'alumni-learning' => [
                'title' => 'Alumni Learning',
                'summary' => 'Refresher modules, professional certificates, and seminars.',
                'body' => 'Alumni enrollments stack toward advanced credentials when learners return for stacked degrees.',
                'image' => 'https://images.unsplash.com/photo-1541332197863-1bdb4c7e7a02?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
