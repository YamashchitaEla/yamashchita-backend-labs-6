<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    // GET /subscribers
    public function index()
    {
        return response()->json([
            'message' => 'Це метод index — перегляд списку підписників'
        ]);
    }

    // POST /subscribers
    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Це метод store — створення нового підписника'
        ]);
    }
}