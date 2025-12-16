<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BadgeAwarded implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $badgeName;
    public $notificationContent;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $badgeName, $notificationContent)
    {
        $this->userId = $userId;
        $this->badgeName = $badgeName;
        $this->notificationContent = $notificationContent;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new PrivateChannel('users.' . $this->userId);
    }

    public function broadcastWith()
    {
        return [
            'badge' => $this->badgeName,
            'content' => $this->notificationContent,
        ];
    }

    public function broadcastAs()
    {
        return 'badge.awarded';
    }
}
