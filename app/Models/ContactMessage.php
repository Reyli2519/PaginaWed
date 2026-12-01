<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'system_project_id',
        'sender_name',
        'sender_contact',
        'message',
        'status',
    ];

    public function systemProject(): BelongsTo
    {
        return $this->belongsTo(SystemProject::class);
    }

    public function getReplyTypeAttribute(): ?string
    {
        $contact = trim((string) $this->sender_contact);

        if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
            return 'email';
        }

        $digits = preg_replace('/\D+/', '', $contact);
        if (strlen((string) $digits) >= 10) {
            return 'whatsapp';
        }

        return null;
    }

    public function getReplyUrlAttribute(): ?string
    {
        $contact = trim((string) $this->sender_contact);
        $projectTitle = $this->systemProject?->title;

        if ($this->reply_type === 'email') {
            $subject = $projectTitle
                ? "Respuesta sobre {$projectTitle} · BitacoraWeb"
                : 'Respuesta a tu consulta · BitacoraWeb';

            return 'mailto:' . $contact . '?subject=' . rawurlencode($subject);
        }

        if ($this->reply_type === 'whatsapp') {
            $digits = preg_replace('/\D+/', '', $contact);
            if (str_starts_with((string) $digits, '0')) {
                $digits = '58' . substr((string) $digits, 1);
            }

            $text = $projectTitle
                ? "Hola {$this->sender_name}, te escribo desde BitacoraWeb en respuesta a tu consulta sobre {$projectTitle}."
                : "Hola {$this->sender_name}, te escribo desde BitacoraWeb en respuesta a tu mensaje.";

            return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
        }

        return null;
    }
}
