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

        return back()->with('success', 'Thanks! Stemridge will follow up within one business day.');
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
            'stem-lab-tour' => [
                'title' => 'STEM Lab Tour',
                'summary' => 'STEM Lab Tour intake with ERP tracking.',
                'body' => 'Stemridge stem lab tour desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80',
            ],
            'stem-track-enrollment' => [
                'title' => 'STEM Track Enrollment',
                'summary' => 'STEM Track Enrollment intake with ERP tracking.',
                'body' => 'Stemridge stem track enrollment desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80',
            ],
            'maker-robotics-block' => [
                'title' => 'Maker & Robotics Block',
                'summary' => 'Maker & Robotics Block intake with ERP tracking.',
                'body' => 'Stemridge maker & robotics block desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80',
            ],
            'industry-mentor-conference' => [
                'title' => 'Industry Mentor Conference',
                'summary' => 'Industry Mentor Conference intake with ERP tracking.',
                'body' => 'Stemridge industry mentor conference desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1581092910564-313c66b8cd17?auto=format&fit=crop&w=1600&q=80',
            ],
            'after-school-stem-clubs' => [
                'title' => 'After-School STEM Clubs',
                'summary' => 'After-School STEM Clubs intake with ERP tracking.',
                'body' => 'Stemridge after-school stem clubs desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-aerospace-lab' => [
                'title' => 'Summer Aerospace Lab',
                'summary' => 'Summer Aerospace Lab intake with ERP tracking.',
                'body' => 'Stemridge summer aerospace lab desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
