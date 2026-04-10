<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Mail;

class MailSender extends Mailable
{
    use Queueable, SerializesModels;
    
    private $title = '';
    private $text = '';
    private $mailto = '';
    
    public static function sendTextMail($title, $text, $mailto=null)
    {
        if(!$mailto) $mailto = env('MAIL_TO', 'h.mochihashi@biztech-fusion.com');
        Mail::send(new MailSender($title, $text, $mailto));
    }

    public function __construct($title, $text, $mailto)
    {
        $this->title = $title;
        $this->text = $text;
        $this->mailto = $mailto;
    }

    public function build()
    {
        return $this->to($this->mailto)
        ->subject($this->title)
        ->text('mails.text')
        ->with([
            'text' => $this->text,
        ]);
    }
}