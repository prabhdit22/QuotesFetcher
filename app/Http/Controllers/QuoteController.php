<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class QuoteController extends Controller
{

    //   Default quotes.

    private array $defaultQuotes = [
        [
            'quote'  => 'Be yourself; everyone else is already taken.',
            'author' => 'Oscar Wilde',
        ],
        [
            'quote'  => 'Two things are infinite: the universe and human stupidity; and I\'m not sure about the universe.',
            'author' => 'Albert Einstein',
        ],
        [
            'quote'  => 'In three words I can sum up everything I\'ve learned about life: it goes on.',
            'author' => 'Robert Frost',
        ],
        [
            'quote'  => 'The only way to do great work is to love what you do.',
            'author' => 'Steve Jobs',
        ],
        [
            'quote'  => 'Life is what happens when you\'re busy making other plans.',
            'author' => 'John Lennon',
        ],
        [
            'quote'  => 'The future belongs to those who believe in the beauty of their dreams.',
            'author' => 'Eleanor Roosevelt',
        ],
        [
            'quote'  => 'It is during our darkest moments that we must focus to see the light.',
            'author' => 'Aristotle',
        ],
        [
            'quote'  => 'The only thing we have to fear is fear itself.',
            'author' => 'Franklin D. Roosevelt',
        ],
        [
            'quote'  => 'Do not go where the path may lead, go instead where there is no path and leave a trail.',
            'author' => 'Ralph Waldo Emerson',
        ],
        [
            'quote'  => 'Spread love everywhere you go. Let no one ever come to you without leaving happier.',
            'author' => 'Mother Teresa',
        ],
    ];


    //   Get all quotes from cache storage.

    private function getQuotes(): array
    {
        return Cache::get('quotes', $this->defaultQuotes);
    }


    //   Save quotes to cache storage.

    private function saveQuotes(array $quotes): void
    {
        Cache::put('quotes', $quotes);
    }


    //  GET /api/quotes — Retrieve all quotes as JSON.

    public function index(): JsonResponse
    {
        $quotes = $this->getQuotes();

        return response()->json([
            'success' => true,
            'count'   => count($quotes),
            'data'    => $quotes,
        ]);
    }


    //   POST /api/quotes — Store a new quote.

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'quote'  => 'required|string|min:3|max:500',
            'author' => 'required|string|min:2|max:100',
        ]);

        $quotes   = $this->getQuotes();
        $newQuote = [
            'quote'  => $validated['quote'],
            'author' => $validated['author'],
        ];

        $quotes[] = $newQuote;
        $this->saveQuotes($quotes);

        return response()->json([
            'success' => true,
            'message' => 'Quote added successfully.',
            'data'    => $newQuote,
        ], 201);
    }


    //   GET /quotes — Display quotes in a Blade view.

    public function showPage()
    {
        $quotes = $this->getQuotes();

        return view('quotes', compact('quotes'));
    }
}
