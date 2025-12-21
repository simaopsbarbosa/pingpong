<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class CommentPosted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $commenter;
    protected $contentTitle;
    protected $link;

    public function __construct(User $commenter, string $contentTitle, string $link)
    {
        $this->commenter = $commenter;
        $this->contentTitle = $contentTitle;
        $this->link = $link;
    }

    public function via(object $notifiable): array
    {
        if ($notifiable->wantsNotification('comment', 'mail')) {
            return ['mail'];
        }
        return [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Comment on: ' . Str::limit($this->contentTitle, 30))
            ->greeting('Hello ' . $notifiable->display_name)
            ->line($this->commenter->display_name . ' commented on your post:')
            ->line('"' . Str::limit($this->contentTitle, 50) . '"')
            ->action('View Comment', $this->link);
    }
}