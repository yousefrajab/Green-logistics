<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NotificationService
{
    protected string $twilioSid;
    protected string $twilioToken;
    protected string $twilioFrom;

    protected string $whatsAppInstance;
    protected string $whatsAppToken;

    public function __construct()
    {
        $this->twilioSid = config('services.twilio.sid') ?? '';
        $this->twilioToken = config('services.twilio.token') ?? '';
        $this->twilioFrom = config('services.twilio.from') ?? '';

        $this->whatsAppInstance = config('services.ultramsg.instance') ?? '';
        $this->whatsAppToken = config('services.ultramsg.token') ?? '';
    }

    public function sendSMS(string $to, string $message): bool
    {
        if (empty($this->twilioSid) || $this->twilioSid === 'your_twilio_sid_here') {
            logger()->info("🤖 [SIMULATOR - SMS] TO: {$to} | MSG: {$message}");
            return true;
        }

        try {
            $response = Http::withBasicAuth($this->twilioSid, $this->twilioToken)
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$this->twilioSid}/Messages.json", [
                    'To' => $to,
                    'From' => $this->twilioFrom,
                    'Body' => $message,
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            logger()->error('Twilio SMS Error: ' . $e->getMessage());
            return false;
        }
    }

    public function sendWhatsApp(string $to, string $message): bool
    {
        if (empty($this->whatsAppToken) || $this->whatsAppToken === 'your_ultramsg_token_here') {
            logger()->info("🤖 [SIMULATOR - WhatsApp] TO: {$to} | MSG: {$message}");
            return true;
        }

        try {
            $response = Http::post("https://api.ultramsg.com/{$this->whatsAppInstance}/messages/chat", [
                    'token' => $this->whatsAppToken,
                    'to' => $to,
                    'body' => $message,
                    'priority' => 10,
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            logger()->error('UltraMsg WhatsApp Error: ' . $e->getMessage());
            return false;
        }
    }
}
