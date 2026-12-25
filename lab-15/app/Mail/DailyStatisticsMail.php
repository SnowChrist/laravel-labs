<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class DailyStatisticsMail extends Mailable
{
    public function __construct(
        public string $date,
        public int $views,
        public int $comments
    ) {}

    public function build(): Mailable
    {
        return $this->subject('Newswire: статистика за ' . $this->date)
            ->view('emails.daily-statistics');
    }
}
