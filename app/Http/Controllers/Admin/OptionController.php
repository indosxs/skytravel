<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Option;
use App\Http\Requests\OptionRequest;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function index()
    {
        $options = Option::orderBy('category')->paginate(10);
        return view('admin.options.index', compact('options'));
    }

    public function create()
    {
        return view('admin.options.create');
    }

    public function store(OptionRequest $request)
    {
        Option::create($request->validated());
        return redirect()->route('admin.options.index')->with('success', 'Option created successfully.');
    }

    public function show(Option $option)
    {
        return view('admin.options.show', compact('option'));
    }

    public function edit(Option $option)
    {
        return view('admin.options.edit', compact('option'));
    }

    public function update(OptionRequest $request, Option $option)
    {
        $option->update($request->validated());
        return redirect()->route('admin.options.index')->with('success', 'Option updated successfully.');
    }

    public function destroy(Option $option)
    {
        $option->delete();
        return redirect()->route('admin.options.index')->with('success', 'Option deleted successfully.');
    }
}
