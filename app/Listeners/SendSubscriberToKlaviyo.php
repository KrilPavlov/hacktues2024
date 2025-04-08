<?php

namespace App\Listeners;

use App\Events\NewSubscriberToNewsletter;
use App\Services\KlaviyoService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendSubscriberToKlaviyo
{
    public $klaviyoService;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(KlaviyoService $klaviyoService)
    {
        $this->klaviyoService = $klaviyoService;

    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\NewSubscriberToNewsletter  $event
     * @return void
     */
    public function handle(NewSubscriberToNewsletter $event)
    {
        $this->klaviyoService->addSubscriber($event->newsletter);
        //dd('hi', $event->newsletter->id);
    }
}
