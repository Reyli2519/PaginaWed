<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\BookingService;
use App\Models\BrandSetting;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public const TIME_SLOTS = [
        '08:00', '09:00', '10:00', '11:00',
        '13:00', '14:00', '15:00', '16:00', '17:00',
    ];

    public function index(Request $request): View
    {
        $brand = BrandSetting::current();
        $services = BookingService::query()->where('is_active', true)->orderBy('name')->get();

        $activeStatus = $request->query('status');
        $allowedStatuses = ['pendiente', 'confirmada', 'completada', 'cancelada'];
        if (! in_array($activeStatus, $allowedStatuses, true)) {
            $activeStatus = null;
        }

        $appointments = Appointment::query()
            ->with('service')
            ->when($activeStatus, fn ($q) => $q->where('status', $activeStatus))
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $allAppointments = Appointment::query()->with('service')->get();
        $bookedSlotsMap = Appointment::query()
            ->where('status', '!=', 'cancelada')
            ->get(['booking_service_id', 'appointment_date', 'appointment_time'])
            ->map(fn (Appointment $a) => $a->booking_service_id . '|' . $a->appointment_date->format('Y-m-d') . '|' . $a->appointment_time)
            ->values()
            ->all();

        $stats = [
            'total' => $allAppointments->count(),
            'pendiente' => $allAppointments->where('status', 'pendiente')->count(),
            'confirmada' => $allAppointments->where('status', 'confirmada')->count(),
            'completada' => $allAppointments->where('status', 'completada')->count(),
            'cancelada' => $allAppointments->where('status', 'cancelada')->count(),
            'projected_usd' => $allAppointments
                ->whereIn('status', ['pendiente', 'confirmada', 'completada'])
                ->sum(fn (Appointment $a) => (float) ($a->service?->price_usd ?? 0)),
        ];

        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        return view('apps.bookings', compact(
            'brand',
            'services',
            'appointments',
            'activeStatus',
            'bookedSlotsMap',
            'stats',
            'unreadMessagesCount'
        ));
    }

    public function storeAppointment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_service_id' => ['required', 'integer', 'exists:booking_services,id'],
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'min:7', 'max:40'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'string', 'in:' . implode(',', self::TIME_SLOTS)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_service_id.required' => 'Selecciona un servicio.',
            'customer_name.required' => 'Indica el nombre del cliente.',
            'customer_email.email' => 'Ingresa un correo electrónico válido.',
            'customer_phone.required' => 'Indica un teléfono de contacto.',
            'appointment_date.after_or_equal' => 'La fecha de la cita no puede estar en el pasado.',
            'appointment_time.in' => 'Selecciona un bloque horario válido.',
        ]);

        $alreadyTaken = Appointment::query()
            ->where('booking_service_id', $validated['booking_service_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->where('status', '!=', 'cancelada')
            ->exists();

        if ($alreadyTaken) {
            return back()
                ->withInput()
                ->withErrors(['appointment_time' => 'Ese horario ya está reservado para este servicio. Elige otra hora o fecha.']);
        }

        $nextNumber = (Appointment::query()->max('id') ?? 0) + 1;
        $code = sprintf('CIT-%s-%04d', date('Y'), $nextNumber);

        Appointment::query()->create([
            'booking_code' => $code,
            'booking_service_id' => $validated['booking_service_id'],
            'customer_name' => trim($validated['customer_name']),
            'customer_email' => mb_strtolower(trim($validated['customer_email'])),
            'customer_phone' => trim($validated['customer_phone']),
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'pendiente',
            'notes' => ! empty($validated['notes']) ? trim((string) $validated['notes']) : null,
        ]);

        return redirect()
            ->route('apps.bookings.index')
            ->withFragment('agenda')
            ->with('toast', "Cita {$code} agendada correctamente.");
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pendiente,confirmada,completada,cancelada'],
        ]);

        $appointment->update(['status' => $validated['status']]);

        return redirect()
            ->route('apps.bookings.index')
            ->withFragment('agenda')
            ->with('toast', "Estado de la cita {$appointment->booking_code} actualizado a {$validated['status']}.");
    }

    public function destroyAppointment(Appointment $appointment): RedirectResponse
    {
        $code = $appointment->booking_code;
        $appointment->delete();

        return redirect()
            ->route('apps.bookings.index')
            ->withFragment('agenda')
            ->with('toast', "Cita {$code} eliminada.");
    }

    public function storeService(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'specialist_name' => ['required', 'string', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'price_usd' => ['required', 'numeric', 'min:1', 'max:99999'],
        ]);

        BookingService::query()->create([
            'name' => trim($validated['name']),
            'category' => trim($validated['category']),
            'specialist_name' => trim($validated['specialist_name']),
            'duration_minutes' => (int) $validated['duration_minutes'],
            'price_usd' => round((float) $validated['price_usd'], 2),
            'is_active' => true,
        ]);

        return redirect()
            ->route('apps.bookings.index')
            ->withFragment('servicios-agenda')
            ->with('toast', 'Nuevo servicio agregado a AgendaPro.');
    }
}
