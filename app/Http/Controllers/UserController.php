<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function create()
    {
        return view('users.form');
    }

    public function edit($id)
    {
        return view('users.form', compact('id'));
    }

    public function store(Request $request)
    {
        return redirect()->route('users.index');
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('users.index');
    }

    public function destroy($id)
    {
        return redirect()->route('users.index');
    }
}
