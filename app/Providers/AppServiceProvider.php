<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Mail::extend('gas', function (array $config = []) {
            return new class($config['endpoint'] ?? '') extends AbstractTransport {
             public function __construct(protected string $url)
             {
                 parent::__construct();
             }

             protected function doSend(SentMessage $message): void
             {
                 $email = MessageConverter::toEmail($message->getOriginalMessage());
                 $to = collect($email->getTo())->map(fn ($addr) => $addr->getAddress())->implode(',');

                 $response = Http::timeout(15)->post($this->url, [
                     'to' => $to,
                     'subject' => $email->getSubject(),
                     'html' => $email->getHtmlBody() ?? $email->getTextBody(),
                     'name' => config('mail.from.name'),
                 ]);

                 if ($response->failed()) {
                     throw new \RuntimeException('GAS Mail error: ' . $response->body());
                 }
             }

             public function __toString(): string
             {
                 return 'gas';
             }
         };
     });
    }
}
