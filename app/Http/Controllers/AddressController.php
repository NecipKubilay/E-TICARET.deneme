<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Adres listesi
     */
    public function index(): View
    {
        $addresses = Address::where('user_id', auth()->id())->get();

        return view('addresses.index', compact('addresses'));
    }

    /**
     * Adres ekleme formu
     */
    public function create(): View
    {
        return view('addresses.create');
    }

    /**
     * Adres kaydetme
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'address_line' => 'required|string',
            'city' => 'required|string|max:50',
            'district' => 'required|string|max:50',
            'postal_code' => 'nullable|string|max:10',
        ]);

        Address::create([
            'user_id' => auth()->id(),
            ...$validated,
        ]);

        return redirect()->route('addresses.index')->with('success', 'Adres eklendi!');
    }

    /**
     * Adres düzenleme formu
     */
    public function edit(Address $address): View
    {
        // Kullanıcının kendi adresi mi kontrol et
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        return view('addresses.edit', compact('address'));
    }

    /**
     * Adres güncelleme
     */
    public function update(Request $request, Address $address): RedirectResponse
    {
        // Kullanıcının kendi adresi mi kontrol et
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'address_line' => 'required|string',
            'city' => 'required|string|max:50',
            'district' => 'required|string|max:50',
            'postal_code' => 'nullable|string|max:10',
        ]);

        $address->update($validated);

        return redirect()->route('addresses.index')->with('success', 'Adres güncellendi!');
    }

    /**
     * Adres silme
     */
    public function destroy(Address $address): RedirectResponse
    {
        // Kullanıcının kendi adresi mi kontrol et
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('addresses.index')->with('success', 'Adres silindi!');
    }
}
