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
    public function index(Request $request): View
    {
        $brand = BrandSetting::current();
        $activeStatus = $request->query('status');
        $allowedStatuses = ['nuevo', 'leido', 'respondido'];

        if (! in_array($activeStatus, $allowedStatuses, true)) {
            $activeStatus = null;
        }

        $messages = ContactMessage::query()
            ->with('systemProject')
            ->when($activeStatus, fn ($query) => $query->where('status', $activeStatus))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => ContactMessage::query()->count(),
            'nuevo' => ContactMessage::query()->where('status', 'nuevo')->count(),
            'leido' => ContactMessage::query()->where('status', 'leido')->count(),
            'respondido' => ContactMessage::query()->where('status', 'respondido')->count(),
        ];

        $unreadMessagesCount = $counts['nuevo'];

        return view('messages.index', compact(
            'brand',
            'messages',
            'unreadMessagesCount',
            'activeStatus',
            'counts'
        ));
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ContactMessage::query()->create([
            'sender_name' => $validated['sender_name'],
            'sender_email' => $validated['sender_email'],
            'country_code' => $validated['country_code'],
            'sender_phone' => $validated['sender_phone'],
            'sender_contact' => "{$validated['sender_email']} · {$validated['country_code']} {$validated['sender_phone']}",
            'message' => $validated['message'],
            'system_project_id' => $validated['system_project_id'] ?? null,
        ]);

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
