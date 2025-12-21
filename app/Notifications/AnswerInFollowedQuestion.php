<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Str;

class NewAnswerInFollowedQuestion extends Notification implements ShouldQueue
{
    use Queueable;

    protected $question;
    protected $responder;
    protected $answerId;

    public function __construct(Question $question, User $responder, $answerId)
    {
        $this->question = $question;
        $this->responder = $responder;
        $this->answerId = $answerId;
    }

    public function via(object $notifiable): array
    {
        if ($notifiable->wantsNotification('follow', 'mail')) {
            return ['mail'];
        }
        return [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Update on: ' . Str::limit($this->question->title, 30))
            ->greeting('Hello ' . $notifiable->display_name)
            ->line('A question you follow has a new answer from ' . $this->responder->display_name . '.')
            ->action('View Answer', route('questions.show', $this->question->id) . '#answer-' . $this->answerId);
    }
}