<?php

namespace Simo\Services\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Simo\Services\Models\Inquiry;
use Simo\Services\Models\Reservation;
use Throwable;

class AdminNotifier
{
    /**
     * Send a non-blocking plain email notification to the configured admin email.
     */
    public static function notifyReservation(Reservation $reservation): void
    {
        $body = implode("\n", [
            "Nouvelle réservation Squidlux : {$reservation->reference}",
            "Service : {$reservation->service_label}",
            "Client : {$reservation->customer_name}",
            "Téléphone : {$reservation->phone}",
            "Ville : {$reservation->city}",
            "Date : {$reservation->service_date->format('Y-m-d')} ({$reservation->time_slot})",
            $reservation->notes ? "Notes : {$reservation->notes}" : '',
            'Admin : '.route('admin.simo.services.reservations.show', ['id' => $reservation->id]),
        ]);

        self::send("[Squidlux] Nouvelle réservation {$reservation->reference}", trim($body));
    }

    /**
     * Send a non-blocking plain email notification for a new customer inquiry.
     */
    public static function notifyInquiry(Inquiry $inquiry): void
    {
        $body = implode("\n", [
            'Nouvelle question gratuite Squidlux',
            "Client : {$inquiry->name}",
            "Téléphone : {$inquiry->phone}",
            "Question : {$inquiry->question}",
            'Admin : '.route('admin.simo.services.inquiries.show', ['id' => $inquiry->id]),
        ]);

        self::send("[Squidlux] Nouvelle question de {$inquiry->name}", $body);
    }

    protected static function send(string $subject, string $body): void
    {
        $adminEmail = config('mail.admin.address') ?: env('ADMIN_MAIL_ADDRESS');

        if (! $adminEmail || ! filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::raw($body, function ($message) use ($adminEmail, $subject) {
                $message->to($adminEmail)->subject($subject);
            });
        } catch (Throwable $e) {
            Log::info('Admin notification mail skipped: '.$e->getMessage());
        }
    }
}
