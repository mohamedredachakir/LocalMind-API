<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    /**
     * Display a listing of questions with search.
     */
    public function index(Request $request)
    {
        // Eloquent Query Builder
        $query = Question::with('user')->withCount('responses');

        // Search by keyword in title/content
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        // Search by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $questions = $query->latest()->paginate(10);

        return response()->json($questions);
    }

    /**
     * Store a new question in DB.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'location' => 'nullable|string|max:100',
        ]);

        // Manually associating the user ID
        $question = Auth::user()->questions()->create($validated);

        return response()->json($question, 201);
    }

    /**
     * Display a specific question with its responses.
     */
    public function show(Question $question)
    {
        $question->load(['responses.user', 'user']);
        return response()->json($question);
    }

    /**
     * Update the question.
     */
    public function update(Request $request, Question $question)
    {
        if (Auth::id() !== $question->user_id && Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'location' => 'nullable|string|max:100',
        ]);

        $question->update($validated);

        return response()->json($question);
    }

    /**
     * Delete the question.
     */
    public function destroy(Question $question)
    {
        if (Auth::id() !== $question->user_id && Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $question->delete();

        return response()->json(['message' => 'Deleted!'], 204);
    }
}
