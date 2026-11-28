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

        return back()->with('success', 'Thanks! Afterglow will follow up within one business day.');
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
            'daytime-postpartum-visit' => [
                'title' => 'Daytime Postpartum Visit',
                'summary' => 'In-home daytime visits for rest, meals, and household pacing.',
                'body' => 'Afterglow builds visit plans around feeding windows so support creates recovery instead of more noise.',
                'image' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?auto=format&fit=crop&w=1600&q=80',
            ],
            'overnight-recovery-support' => [
                'title' => 'Overnight Recovery Support',
                'summary' => 'Booked overnight shifts with written morning handoff notes.',
                'body' => 'Overnight notes cover feeds, rest, and household tasks so parents wake with context.',
                'image' => 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80',
            ],
            'meal-prep-logistics' => [
                'title' => 'Meal Prep Logistics',
                'summary' => 'Batch meal planning and fridge organization for early weeks.',
                'body' => 'Meal kits and shopping lists live on the family job so caregivers do not reinvent dinner nightly.',
                'image' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80',
            ],
            'newborn-care-assist' => [
                'title' => 'Newborn Care Assistance',
                'summary' => 'Non-clinical newborn care help coordinated with your pediatric guidance.',
                'body' => 'We assist with soothing and routines while medical questions stay with your clinicians.',
                'image' => 'https://images.unsplash.com/photo-1493894473891-10fc1e5dbd22?auto=format&fit=crop&w=1600&q=80',
            ],
            'sibling-help' => [
                'title' => 'Sibling Help Hours',
                'summary' => 'Short blocks that keep older siblings engaged while parents rest.',
                'body' => 'Sibling kits reduce rivalry spikes during newborn weeks.',
                'image' => 'https://images.unsplash.com/photo-1566004100631-35d267a1170b?auto=format&fit=crop&w=1600&q=80',
            ],
            'recovery-plan-consult' => [
                'title' => 'Recovery Plan Consult',
                'summary' => 'One-time consult to map hours, overnight needs, and meal logistics.',
                'body' => 'Consults produce a written plan families can use even if they hire piecemeal later.',
                'image' => 'https://images.unsplash.com/photo-1489710437720-ebb67ec84dd2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
