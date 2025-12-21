<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Str;

class AnswerAccepted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $question;
    protected $acceptor; 

    public function __construct(Question $question, User $acceptor)
    {
        $this->question = $question;
        $this->acceptor = $acceptor;
    }

    public function via(object $notifiable): array
    {
        if ($notifiable->wantsNotification('accept', 'mail')) {
            return ['mail'];
        }
        return [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your answer was accepted!')
            ->greeting('Great job, ' . $notifiable->display_name . '!')
            ->line($this->acceptor->display_name . ' accepted your answer to the question:')
            ->line('"' . Str::limit($this->question->title, 50) . '"')
            ->line('You earned +20 reputation points.')
            ->action('View Question', route('questions.show', $this->question->id));
    }
}