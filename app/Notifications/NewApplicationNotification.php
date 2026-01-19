<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Application;

class NewApplicationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(Application $application)
    {
        //
         $this->application = $application;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase($notifiable)
    {
         
        // Store only the relative path of the image
        $profileImage = $this->application->student->profile_image ?? null;

        return [
            'student_name'     => $this->application->student->name,
            'internship_title' => $this->application->internship->title,
            'internship_id'    => $this->application->internship->id,
            'student_image'    => $profileImage, // e.g., profile_images/filename.png
            'applied_at'       => $this->application->created_at->toDateTimeString(),
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
