<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestión de los mensajes del formulario de contacto.
 *
 * ⚠️ El parámetro de la ruta es {contact_message}: la variable debe llamarse
 * $contactMessage para que funcione el binding (snake_case ↔ camelCase).
 */
class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = ContactMessage::query()
            ->when($request->boolean('unread'), fn ($query) => $query->unread())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contact-messages.index', [
            'messages' => $messages,
            'unreadCount' => ContactMessage::unread()->count(),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        return view('admin.contact-messages.show', ['message' => $contactMessage]);
    }

    /**
     * Conmutador leído ↔ no leído (PATCH: solo cambia un campo).
     */
    public function update(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->update([
            'read_at' => $contactMessage->isRead() ? null : now(),
        ]);

        return back()->with('success', 'Mensaje actualizado.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Mensaje eliminado.');
    }
}
