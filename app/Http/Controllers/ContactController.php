<?php

namespace App\Http\Controllers;

use App\Models\contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\ContactUpdateRequest;

class ContactController extends Controller
{
    public function index(): View
    {
        $contact = contact::latest()->paginate(5);

        return view('contact.index', compact('contact'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create(): View
    {
        return view('contact.create');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        contact::create($request->validated());

        return redirect()->route('contact.index')->with('success', 'Contact added successfully.');
    }

    public function show(contact $contact): View
    {
        return view('contact.show', compact('contact'));
    }

    public function edit(contact $contact): View
    {
        return view('contact.edit', compact('contact'));
    }

    public function update(ContactUpdateRequest $request, contact $contact): RedirectResponse
    {
        $contact->update($request->validated());

        return redirect()->route('contact.index')->with('success', 'Contact update successfully.');
    }

    public function destroy(contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('contact.index')->with('success', 'Contact deleted successfully.');
    }
}
