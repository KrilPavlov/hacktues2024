<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\RequestException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadFeedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
        public int $tries = 3;
    public int $timeout = 120;
    public function __construct()
    {
        $this->queue = 'linsonmoto';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $email = trim(config('services.linsonmoto.email', env('LINSONMOTO_EMAIL')));
        $pass  = (string) config('services.linsonmoto.pass', env('LINSONMOTO_PASS'));

        if (!$email || !$pass) {
            throw new \RuntimeException('Липсват LINSONMOTO_EMAIL или LINSONMOTO_PASS.');
        }

        $resp = Http::asForm()->timeout(60)->post('https://linsonmoto.bg/partners/download.php', [
            'email' => $email,
            'pass'  => $pass,
        ]);

        if (!$resp->ok()) {
            throw new RequestException($resp);
        }

        Storage::put('linson/products.xml', $resp->body());
    }
}
