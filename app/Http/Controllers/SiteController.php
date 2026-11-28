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

        return back()->with('success', 'Thanks! Verdantchem will follow up within one business day.');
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
            'custom-specialty-blends' => [
                'title' => 'Custom Specialty Blends',
                'summary' => 'Formulated blends matched to process specs and QC limits.',
                'body' => 'Verdantchem builds BOMs, mixes under logged conditions, and attaches COA refs to the job.',
                'image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80',
            ],
            'toll-processing' => [
                'title' => 'Toll Processing',
                'summary' => 'Customer-owned formulas run with plant inventory discipline.',
                'body' => 'Toll jobs track customer materials separately and document yield.',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80',
            ],
            'pilot-batches' => [
                'title' => 'Pilot Batches',
                'summary' => 'Small-scale runs before full production commitment.',
                'body' => 'Pilots capture process notes so scale-up is not a guess.',
                'image' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1600&q=80',
            ],
            'drum-packaging' => [
                'title' => 'Drum & Tote Packaging',
                'summary' => 'Fill, label, and stage industrial containers for release.',
                'body' => 'Packaging includes label proof and seal checks on the record.',
                'image' => 'https://images.unsplash.com/photo-1581093588401-fbb62a02f120?auto=format&fit=crop&w=1600&q=80',
            ],
            'sds-support-packs' => [
                'title' => 'SDS Support Packs',
                'summary' => 'Documentation packs aligned to the shipped lot.',
                'body' => 'We assemble SDS and handling notes buyers need for receiving.',
                'image' => 'https://images.unsplash.com/photo-1581093458791-9d42e3c7e498?auto=format&fit=crop&w=1600&q=80',
            ],
            'scheduled-release' => [
                'title' => 'Scheduled Release Windows',
                'summary' => 'QC-gated ship windows for time-sensitive deliveries.',
                'body' => 'Release appointments keep docks and carriers aligned.',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
