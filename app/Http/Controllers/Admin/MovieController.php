<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieRequest;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $movies = Movie::with('genre')
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.form', ['movie' => new Movie, 'genres' => Genre::orderBy('name')->get()]);
    }

    public function store(MovieRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }
        Movie::create($data);

        return redirect()->route('admin.movies.index')->with('success', 'Đã thêm phim mới.');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.form', ['movie' => $movie, 'genres' => Genre::orderBy('name')->get()]);
    }

    public function update(MovieRequest $request, Movie $movie)
    {
        $data = $request->validated();
        $oldPoster = $movie->poster;
        $newPoster = null;

        if ($request->hasFile('poster')) {
            $newPoster = $request->file('poster')->store('posters', 'public');
            if (! $newPoster) {
                return back()->withInput()->withErrors(['poster' => 'Không thể lưu ảnh poster mới.']);
            }
            $data['poster'] = $newPoster;
        }

        try {
            $movie->update($data);
        } catch (Throwable $exception) {
            if ($newPoster) {
                Storage::disk('public')->delete($newPoster);
            }

            throw $exception;
        }

        if ($newPoster && $oldPoster) {
            Storage::disk('public')->delete($oldPoster);
        }

        return redirect()->route('admin.movies.index')->with('success', 'Đã cập nhật phim.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete(); // soft delete: giữ nguyên lịch sử vé

        return back()->with('success', 'Đã xóa phim.');
    }
}
