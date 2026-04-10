<?php

namespace App\Console\Commands;

use Log;
use App\Mail\MailSender;

class CommandLog
{
    public static function info($line)
    {
        Log::info($line);
        echo $line . "\n";
    }
    public static function error($line, $at='')
    {
        Log::error($line);
        echo $line . "\n";
        
        if($at) $at = "at $at";
        $title = env('MAIL_TITLE_PREFIX', '[ailogue]') . ' error ' . $at;
        MailSender::sendTextMail($title, $line);
    }
    public static function exception($e, $at='')
    {
        $line = $e->getMessage() . "\n" . $e->getTraceAsString();
        CommandLog::error($line, $at);
    }
}
