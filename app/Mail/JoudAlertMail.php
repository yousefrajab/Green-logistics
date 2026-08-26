<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JoudAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $title;
    public string $bodyMessage;
    public string $actionUrl;

    /**
     * بناء محتوى البريد الإلكتروني المخصص
     */
    public function __construct(string $title, string $bodyMessage, string $actionUrl = '')
    {
        $this->title = $title;
        $this->bodyMessage = $bodyMessage;
        $this->actionUrl = $actionUrl;
    }

    /**
     * تحديد عنوان الرسالة والترويسة
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'منصة جود لحفظ النعمة: ' . $this->title,
        );
    }

    /**
     * دمج قالب التصميم الفاخر للإيميل بالـ HTML المباشر لسهولة الاستقرار
     */
    public function content(): Content
    {
        // تنقية أي HTML من العناوين والنصوص قبل الدمج المباشر، لأن هذه القيم قد تأتي من مدخلات مستخدمين
        // (مثل اسم المنشأة أو عنوان الإعلان) ولا يجب الوثوق بها كـ HTML خام داخل قالب البريد
        $safeTitle = e($this->title);
        $safeBody = nl2br(e($this->bodyMessage));
        $safeActionUrl = $this->actionUrl !== '' ? e($this->actionUrl) : '';

        return new Content(
            htmlString: "
            <div dir='rtl' style='font-family: Arial, sans-serif; background-color: #f8fafc; padding: 20px; text-align: right;'>
                <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);'>
                    <!-- الهيدر الزمردي -->
                    <div style='background-color: #041d2d; padding: 25px; text-align: center; color: #ffffff;'>
                        <h2 style='margin: 0; font-size: 20px;'>منصة جود لحفظ النعمة</h2>
                        <p style='margin: 5px 0 0 0; font-size: 11px; color: #10b981;'>سلسلة لوجستية ذكية ومستدامة</p>
                    </div>
                    <!-- محتوى الرسالة -->
                    <div style='padding: 30px; color: #334155; line-height: 1.8;'>
                        <h3 style='color: #0f172a; margin-top: 0;'>{$safeTitle}</h3>
                        <p style='font-size: 14px; text-align: justify;'>{$safeBody}</p>
                        " . (!empty($safeActionUrl) ? "
                        <div style='text-align: center; margin-top: 30px;'>
                            <a href='{$safeActionUrl}' style='display: inline-block; padding: 12px 24px; background-color: #10b981; color: #ffffff; text-decoration: none; font-weight: bold; border-radius: 8px; font-size: 13px; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);'>الدخول للوحة التحكم والمتابعة</a>
                        </div>
                        " : "") . "
                    </div>
                    <!-- الفوتر -->
                    <div style='background-color: #f1f5f9; padding: 15px; text-align: center; font-size: 10px; color: #64748b; border-t: 1px solid #e2e8f0;'>
                        <p style='margin: 0;'>لقد تلقيت هذا البريد لأنك عضو مسجل في عائلة جود لحفظ النعمة.</p>
                        <p style='margin: 5px 0 0 0;'>جود © 2026 - جميع الحقوق محفوظة.</p>
                    </div>
                </div>
            </div>
            "
        );
    }
}