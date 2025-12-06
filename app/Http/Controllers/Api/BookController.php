<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class BookController extends Controller
{
    /**
     * 1. Index dengan paginate optional
     * GET /api/books?paginate=5
     */


    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paginate' => 'nullable|integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            return $this->responseError($validator->errors());
        }

        if ($request->filled('paginate')) {
            $books = Book::paginate($request->paginate);
        } else {
            $books = Book::all();
        }

        return $this->responseSuccess("Books fetched successfully", $books);
    }



    /**
     * 2. Search by title (LIKE)
     * GET /api/books/search?title=Laravel
     */
    public function search(Request $request)
    {
        $title = $request->query('title');

        $books = Book::where('title', 'LIKE', '%' . $title . '%')->get();

        return response()->json([
            'status' => 'success',
            'message' => "Books searched by title: {$title}",
            'data' => $books
        ]);
    }


    /**
     * 3. Filter by year
     * GET /api/books/filter-year?year=2023
     */
    public function filterByYear(Request $request)
    {
        $year = $request->query('year');

        $books = Book::where('year', $year)->get();

        return response()->json([
            'status' => 'success',
            'message' => "Books filtered by year: {$year}",
            'data' => $books
        ]);
    }


    /**
     * 4. Filter by publisher & author
     * GET /api/books/filter?publisher=Gramedia&author=Arif
     */
    public function filterByPublisherAndAuthor(Request $request)
    {
        $publisher = $request->query('publisher');
        $author = $request->query('author');

        $books = Book::where('publisher', $publisher)
            ->where('author', $author)
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => "Books filtered by publisher: {$publisher} and author: {$author}",
            'data' => $books
        ]);
    }

    public function yearRange(Request $request)
    {
        // validation
        $validator = Validator::make($request->all(), [
            'start' => 'required|integer',
            'end' => 'required|integer|gte:start', // ensure end >= start
        ]);

        if ($validator->fails()) {
            return $this->responseError($validator->errors()->first(), 422);
        }

        // query
        $books = Book::whereBetween('year', [(int) $request->start, (int) $request->end])->get();

        // return standardized response
        return response()->json([
            'status' => 'success',
            'message' => "Books published between years {$request->start} and {$request->end}",
            'data' => $books
        ]);

    }

    public function sortByYear(Request $request)
    {
        $request->validate([
            'order' => 'in:asc,desc'
        ]);

        $order = $request->order ?? 'asc';

        $books = Book::orderBy('year', $order)->get();

        return response()->json([
            'status' => 'true',
            'message' => "Data retrieved successfully in {$order} order",
            'data' => $books
        ]);
    }

}