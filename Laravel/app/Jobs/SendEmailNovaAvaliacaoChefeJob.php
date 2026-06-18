<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\NovaAvaliacaoChefeMail;
use Illuminate\Support\Facades\Mail;


class SendEmailNovaAvaliacaoChefeJob implements ShouldQueue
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
            Mail::to($email)->send(new NovaAvaliacaoChefeMail($this->servidor->nome));
        }
    }
}
