<?php

namespace App\Notifications;

use App\Models\Question;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class AnswerPosted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $question;

    protected $responder;

    protected $answerId;

    /**
     * Create a new notification instance.
     */
    public function __construct(Question $question, User $responder, $answerId)
    {
        $this->question = $question;
        $this->responder = $responder;
        $this->answerId = $answerId;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        if ($notifiable->wantsNotification('answer', 'mail')) {
            return ['mail'];
        }

        return [];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Answer: '.Str::limit($this->question->title, 30))
            ->greeting('Hello '.$notifiable->display_name.'!')
            ->line($this->responder->display_name.' has posted an answer to your question:')
            ->line('"'.Str::limit($this->question->title, 100).'"')
            ->action('View Answer', route('questions.show', $this->question->id).'#answer-'.$this->answerId)
            ->line('Thank you for using PingPong!');
    }
}
