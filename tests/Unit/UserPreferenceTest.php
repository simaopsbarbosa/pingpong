<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

class UserPreferenceTest extends TestCase
{
    #[Test]
    public function it_defaults_votes_to_off_and_others_to_on()
    {
        $user = new User();
        $user->notification_preferences = null; // Simulate new user
        
        $this->assertFalse($user->wantsNotification('vote', 'database'));

        // Assert: Answers/Comments should be ON by default
        $this->assertTrue($user->wantsNotification('answer', 'mail'));
        $this->assertTrue($user->wantsNotification('comment', 'database'));
    }

    #[Test]
    public function it_respects_user_overrides()
    {
        $user = new User();
        
        $user->notification_preferences = [
            'answer' => ['database' => false],
            'vote' => ['database' => true]
        ];

        // Assert: Answer should now be False
        $this->assertFalse($user->wantsNotification('answer', 'database'));

        // Assert: Vote should now be True
        $this->assertTrue($user->wantsNotification('vote', 'database'));
    }
}