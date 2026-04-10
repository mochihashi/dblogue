<?php

namespace App\Exceptions;

use Monolog\Logger;
use Monolog\Handler\SymfonyMailerHandler;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransportFactory;
use Symfony\Component\Mime\Email;

class ErrorMailSender
{
    public function __invoke($config): Logger
    {
        $logger = new Logger('local');
        
        $levels = [
            'debug'     => Logger::DEBUG,
            'info'      => Logger::INFO,
            'notice'    => Logger::NOTICE,
            'warning'   => Logger::WARNING,
            'error'     => Logger::ERROR,
            'critical'  => Logger::CRITICAL,
            'alert'     => Logger::ALERT,
            'emergency' => Logger::EMERGENCY,
        ];
        
        // メール通知のための設定
        $subject = 'Error - ' . config('app.name');
        
        $email = (new Email())
        ->from($config['from'])
        ->to($config['to'])
        ->subject($subject);
        
        $dsn = new Dsn(
            'smtp',
            $config['host'],
            $config['user'],
            $config['password'],
            $config['port'],
            $config['smtp_options']
            );
        
        $factory   = new EsmtpTransportFactory();
        $transport = $factory->create($dsn);
        $mailer    = new Mailer($transport);
        
        // エラーレベルが指定のレベル以上のエラーが発生したときはメール通知する
        return $logger->pushHandler(new SymfonyMailerHandler($mailer, $email, $levels[$config['level']]));
    }
}