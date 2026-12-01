<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'system_project_id',
        'sender_name',
        'sender_email',
        'country_code',
        'sender_phone',
        'sender_contact',
        'message',
        'status',
    ];

    public function systemProject(): BelongsTo
    {
        return $this->belongsTo(SystemProject::class);
    }

    public function getResolvedEmailAttribute(): ?string
    {
        if ($this->sender_email && filter_var($this->sender_email, FILTER_VALIDATE_EMAIL)) {
            return $this->sender_email;
        }

        $legacy = trim((string) $this->sender_contact);
        if (filter_var($legacy, FILTER_VALIDATE_EMAIL)) {
            return $legacy;
        }

        return null;
    }

    public function getFormattedPhoneAttribute(): ?string
    {
        if ($this->sender_phone) {
            $code = trim((string) $this->country_code);

            return $code ? "{$code} {$this->sender_phone}" : $this->sender_phone;
        }

        $legacy = trim((string) $this->sender_contact);
        if (! filter_var($legacy, FILTER_VALIDATE_EMAIL)) {
            $digits = preg_replace('/\D+/', '', $legacy);
            if (strlen((string) $digits) >= 7) {
                return $legacy;
            }
        }

        return null;
    }

    public function getEmailReplyUrlAttribute(): ?string
    {
        $email = $this->resolved_email;
        if (! $email) {
            return null;
        }

        $projectTitle = $this->systemProject?->title;
        $subject = $projectTitle
            ? "Respuesta sobre {$projectTitle} · BitacoraWeb"
            : 'Respuesta a tu consulta · BitacoraWeb';

        return 'mailto:' . $email . '?subject=' . rawurlencode($subject);
    }

    public function getWhatsappReplyUrlAttribute(): ?string
    {
        $digits = null;

        if ($this->sender_phone) {
            $codeDigits = preg_replace('/\D+/', '', (string) $this->country_code);
            $phoneDigits = ltrim((string) preg_replace('/\D+/', '', (string) $this->sender_phone), '0');
            $digits = $codeDigits . $phoneDigits;
        } else {
            $legacy = trim((string) $this->sender_contact);
            if (! filter_var($legacy, FILTER_VALIDATE_EMAIL)) {
                $rawDigits = preg_replace('/\D+/', '', $legacy);
                if (strlen((string) $rawDigits) >= 10) {
                    $digits = str_starts_with((string) $rawDigits, '0')
                        ? '58' . substr((string) $rawDigits, 1)
                        : $rawDigits;
                }
            }
        }

        if (! $digits || strlen($digits) < 9) {
            return null;
        }

        $projectTitle = $this->systemProject?->title;
        $text = $projectTitle
            ? "Hola {$this->sender_name}, te escribo desde BitacoraWeb en respuesta a tu consulta sobre {$projectTitle}."
            : "Hola {$this->sender_name}, te escribo desde BitacoraWeb en respuesta a tu mensaje.";

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
