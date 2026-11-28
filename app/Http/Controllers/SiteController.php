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

        return back()->with('success', 'Thanks! Podiumcroft will follow up within one business day.');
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
            'consignment-intake' => [
                'title' => 'Consignment Intake',
                'summary' => 'On-site or warehouse review of items, reserves, and recommended sale path.',
                'body' => 'Intake logs condition notes and proposed sale dates before marketing begins.',
                'image' => 'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?auto=format&fit=crop&w=1600&q=80',
            ],
            'lot-cataloging' => [
                'title' => 'Lot Cataloging',
                'summary' => 'Photography, descriptions, and lot numbering for printed and online catalogs.',
                'body' => 'Catalog jobs track photo completion and description status per lot.',
                'image' => 'https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=1600&q=80',
            ],
            'estate-auction' => [
                'title' => 'Estate Auction',
                'summary' => 'Full estate catalogs with preview and hybrid bidding.',
                'body' => 'Estate sales store heir contacts and settlement milestones.',
                'image' => 'https://images.unsplash.com/photo-1563213126-a4273aed2016?auto=format&fit=crop&w=1600&q=80',
            ],
            'collection-auction' => [
                'title' => 'Collection Auction',
                'summary' => 'Focused sales for art, memorabilia, tools, or specialty collections.',
                'body' => 'Collection sales highlight category specialists and marketing channels.',
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-surplus' => [
                'title' => 'Commercial Surplus',
                'summary' => 'Warehouse and business liquidation auctions with volume lots.',
                'body' => 'Surplus jobs note pallet counts and pickup windows for buyers.',
                'image' => 'https://images.unsplash.com/photo-1604871000636-074fa5117948?auto=format&fit=crop&w=1600&q=80',
            ],
            'settlement-payout' => [
                'title' => 'Settlement & Payout',
                'summary' => 'Buyer invoices, seller proceeds, and unsold lot returns.',
                'body' => 'Settlement closes when payouts and returns are recorded.',
                'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
