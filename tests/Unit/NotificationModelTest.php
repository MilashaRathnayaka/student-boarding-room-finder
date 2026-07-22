<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Notification;
use App\Models\Student;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationModelTest extends TestCase
{
    public function test_notification_has_correct_fillable_fields()
    {
        $notification = new Notification();

        $this->assertEquals([
            'student_id',
            'title',
            'message',
            'type',
            'is_read',
        ], $notification->getFillable());
    }

    public function test_notification_casts_is_read_to_boolean()
    {
        $notification = new Notification();

        $this->assertEquals('boolean', $notification->getCasts()['is_read']);
    }

    public function test_notification_belongs_to_student()
    {
        $notification = new Notification();

        $this->assertInstanceOf(
            BelongsTo::class,
            $notification->student()
        );

        $this->assertEquals(
            Student::class,
            $notification->student()->getRelated()::class
        );
    }
}