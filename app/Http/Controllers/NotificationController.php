<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    // Student Notification List
    public function index()
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('login')
                ->with('error', 'Please login first.');
        }

        $studentId = session('student_id');

        // Get student notifications
        $notifications = Notification::where(
            'student_id',
            $studentId
        )
            ->latest()
            ->get();

        // Mark unread notifications as read
        Notification::where('student_id', $studentId)
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        return view(
            'student.notifications',
            compact('notifications')
        );
    }
}