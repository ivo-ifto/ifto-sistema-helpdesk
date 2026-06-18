<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\NovaAvaliacaoServidorMail;
use Illuminate\Support\Facades\Mail;

class SendEmailNovaAvaliacaoServidorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $emails;
    protected $servidor;

    /**
     * Create a new job instance.
     */
    public function __construct($dados)
    {
        $this->emails = $dados['emails'];
        $this->servidor = $dados['servidor'];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach($this->emails as $email)
        {
            Mail::to($email)->send(new NovaAvaliacaoServidorMail($this->servidor->nome));
        }
    }
}

//php artisan queue:failed-table
