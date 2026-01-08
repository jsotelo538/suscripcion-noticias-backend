<?php

namespace App\Jobs;

use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $subscribers = Subscriber::all();

        foreach ($subscribers as $subscriber) {
            Mail::raw(
                'Bienvenido a nuestro sistema de noticias',
                function ($message) use ($subscriber) {
                    $message->to($subscriber->email)
                            ->subject('Bienvenido');
                }
            );
        }
    }
}