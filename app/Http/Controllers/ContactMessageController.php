<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\BrandSetting;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        $brand = BrandSetting::current();
        $messages = ContactMessage::query()
            ->with('systemProject')
            ->latest()
            ->paginate(15);
        $unreadMessagesCount = ContactMessage::query()->where('status', 'nuevo')->count();

        return view('messages.index', compact('brand', 'messages', 'unreadMessagesCount'));
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());

        return redirect()
            ->route('portfolio.index')
            ->withFragment('contacto')
            ->with('contact_success', '¡Gracias! Tu mensaje fue registrado correctamente. Te responderemos pronto.')
            ->with('toast', 'Mensaje enviado y guardado en la base de datos.');
    }

    public function updateStatus(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:nuevo,leido,respondido'],
        ]);

        $contactMessage->update(['status' => $validated['status']]);

        return redirect()
            ->route('messages.index')
            ->with('toast', 'Estado del mensaje actualizado.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()
            ->route('messages.index')
            ->with('toast', 'Mensaje eliminado.');
    }
}
