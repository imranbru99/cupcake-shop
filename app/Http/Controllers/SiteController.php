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

        return back()->with('success', 'Thanks! Swirlfinch will follow up within one business day.');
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
            'daily-counter' => [
                'title' => 'Daily Counter Cupcakes',
                'summary' => 'Rotating counter flavors with allergen tags at Pike Place.',
                'body' => 'Swirlfinch posts the morning board so guests know what is actually available.',
                'image' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-dozen' => [
                'title' => 'Custom Dozen Box',
                'summary' => 'Dozen boxes with frosting colors and filling choices.',
                'body' => 'Custom dozens lock flavor mixes and a confirmed Seattle pickup window.',
                'image' => 'https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=1600&q=80',
            ],
            'mini-flight-box' => [
                'title' => 'Mini Flight Box',
                'summary' => 'Mini cupcake flights for tastings and office desks.',
                'body' => 'Flight boxes include flavor cards so teams can vote without a meeting.',
                'image' => 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=1600&q=80',
            ],
            'event-tower' => [
                'title' => 'Event Cupcake Tower',
                'summary' => 'Stacked towers for weddings and showers with setup notes.',
                'body' => 'Towers track stand inventory and on-site assembly timing.',
                'image' => 'https://images.unsplash.com/photo-1426869981800-95ebf51cefd7?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-gift-set' => [
                'title' => 'Corporate Gift Set',
                'summary' => 'Branded dozen and mini sets for client thank-yous.',
                'body' => 'Gift sets include logo sticker options and delivery contact notes.',
                'image' => 'https://images.unsplash.com/photo-1587668178277-295251f900ce?auto=format&fit=crop&w=1600&q=80',
            ],
            'eastside-pickup' => [
                'title' => 'Eastside Pickup Window',
                'summary' => 'Bellevue and Kirkland hold windows for pre-ordered boxes.',
                'body' => 'Eastside holds keep boxes chilled until the named contact arrives.',
                'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
