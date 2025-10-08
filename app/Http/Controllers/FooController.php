<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;


class FooController extends Controller
{
    public function index()
    {
        return Inertia::render('Foo', [
            'items' => \App\Models\ListItem::all()
        ]);
    }
}
