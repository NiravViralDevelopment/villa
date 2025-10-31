<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    private function ensureDirectory(): void
    {
        $dir = public_path('clients');
        if (!file_exists($dir)) mkdir($dir, 0755, true);
    }

    public function index()
    {
        $clients = Client::orderBy('position')->orderByDesc('id')->paginate(20);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $this->ensureDirectory();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'website_url' => 'nullable|url|max:255',
            'is_active' => 'sometimes|boolean',
            'position' => 'nullable|integer|min:0',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $fileName = time() . '_' . uniqid() . '.' . $request->file('logo')->getClientOriginalExtension();
            $request->file('logo')->move(public_path('clients'), $fileName);
            $logoPath = 'clients/' . $fileName;
        }

        Client::create([
            'name' => $validated['name'],
            'logo' => $logoPath,
            'website_url' => $validated['website_url'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'position' => $validated['position'] ?? 0,
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client created successfully.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->ensureDirectory();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'website_url' => 'nullable|url|max:255',
            'is_active' => 'sometimes|boolean',
            'position' => 'nullable|integer|min:0',
        ]);

        $logoPath = $client->logo;
        if ($request->hasFile('logo')) {
            if ($client->logo && file_exists(public_path($client->logo))) unlink(public_path($client->logo));
            $fileName = time() . '_' . uniqid() . '.' . $request->file('logo')->getClientOriginalExtension();
            $request->file('logo')->move(public_path('clients'), $fileName);
            $logoPath = 'clients/' . $fileName;
        }

        $client->update([
            'name' => $validated['name'],
            'logo' => $logoPath,
            'website_url' => $validated['website_url'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'position' => $validated['position'] ?? 0,
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        if ($client->logo && file_exists(public_path($client->logo))) unlink(public_path($client->logo));
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', 'Client deleted successfully.');
    }
}
