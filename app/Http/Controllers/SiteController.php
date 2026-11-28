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

        return back()->with('success', 'Thanks! Velura will confirm your request within one business day.');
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
            'brazilian-wax' => [
                'title' => 'Brazilian Wax',
                'summary' => 'Full Brazilian with hard or soft wax matched to skin sensitivity.',
                'body' => 'Velura maps your preferred wax type and aftercare so repeat visits stay consistent — not reinvented every four weeks.',
                'image' => 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=1600&q=80',
            ],
            'brow-sculpt' => [
                'title' => 'Brow Sculpt',
                'summary' => 'Shape, clean-up, and tint-ready brow waxing with photo notes.',
                'body' => 'Brow work includes a shape map on your client record so the next artist matches the same arch.',
                'image' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1600&q=80',
            ],
            'facial-wax' => [
                'title' => 'Facial Wax',
                'summary' => 'Lip, chin, cheek, and sideburn waxing with calming prep.',
                'body' => 'Facial waxing uses smaller pots and gentler pulls — aftercare notes go home with you.',
                'image' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80',
            ],
            'leg-wax-package' => [
                'title' => 'Leg Wax Package',
                'summary' => 'Half or full leg waxing timed for smooth coverage.',
                'body' => 'Leg packages include exfoliation reminders so regrowth stays even between visits.',
                'image' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80',
            ],
            'underarm-wax' => [
                'title' => 'Underarm Wax',
                'summary' => 'Underarm maintenance with sensitive-skin options.',
                'body' => 'We note deodorant timing and product sensitivities so irritation stays rare.',
                'image' => 'https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=1600&q=80',
            ],
            'first-timer-consult' => [
                'title' => 'First-Timer Consult',
                'summary' => 'Short consult before first Brazilian or multi-area visit.',
                'body' => 'First visits start with expectations, timing, and aftercare — then we book the service that fits.',
                'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
