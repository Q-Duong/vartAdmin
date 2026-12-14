<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

// Gửi đồng bộ (không queue): worker trên server chạy trong ~/Vart, không phải VartAdmin.
class CertificateMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $conference_type;
    protected $conference_title;
    protected $title;
    protected $name;
    protected $code;
    protected $certificatePath;
    
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($conference_type, $conference_title, $name, $title, $code, $locale, $certificatePath = null)
    {
        $this->conference_type = $conference_type;
        $this->conference_title = $conference_title;
        $this->title = $title;
        $this->name = $name;
        $this->code = $code;
        $this->locale = $locale;
        $this->certificatePath = $certificatePath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */

    public function build()
    {
        switch ($this->conference_type) {
            case ('VART'):
                $mailFrom = $this->from('hoikythuathinhanhyhoc@gmail.com', 'VART');
                $objType = 'vart';
                break;
            case ('HART'):
                $mailFrom = $this->from('hoikythuathinhanhyhoc@gmail.com', 'HART');
                $objType = 'hart';
                break;
            case ('HRTTA'):
                $mailFrom = $this->from('hoikythuathinhanhyhoc@gmail.com', 'HRTTA');
                $objType = 'hrtta';
                break;
            case ('NVART'):
                $mailFrom = $this->from('hoikythuathinhanhyhoc@gmail.com', 'NVART');
                $objType = 'nvart';
                break;
        }
        $certificatePath = $this->certificatePath ?: storage_path('app/public/certificate/' . $this->code . '.pdf');
        switch ($this->locale) {
            case ('vn'):
                $modelContent = [
                    'title' => $this->title,
                    'name' => Str::title($this->name),
                    'conference_title' => $this->conference_title,
                ];

                $mail = $mailFrom->with($modelContent)
                    ->view('mail.certificate.' . $objType . '.national')
                    ->attach($certificatePath, [
                        'as' => 'Giấy chứng nhận CME.pdf',
                        'mime' => 'application/pdf',
                    ])
                    ->subject('GIẤY CHỨNG NHẬN CME HỘI NGHỊ 2026');

                return $mail;

                break;
            case ('en'):
                $modelContent = [
                    'title' => $this->title,
                    'name' => $this->name,
                    // 'code' => $this->code,
                    // 'conference_title' => $this->conference_title,
                ];
                // $subject = 'CME Certificate for the 2025 Conference';
                // $mail = $mailFrom->with($modelContent)->view('mail.report.hart.international')->subject($subject);

                $mail = $mailFrom->with($modelContent)
                    ->view('mail.certificate.' . $objType . '.international')
                    ->attach($certificatePath, [
                        'as' => 'Certificate.pdf',
                        'mime' => 'application/pdf',
                    ])
                    ->subject('Certificate - CPD ASIA ONLINE 58th');
                return $mail;
                break;
        }
    }
}
