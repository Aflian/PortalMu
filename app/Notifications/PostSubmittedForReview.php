<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostSubmittedForReview extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Post $post) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Naskah Baru Butuh Moderasi')
            ->greeting('Halo '.($notifiable instanceof User ? $notifiable->name : 'User').',')
            ->line('Naskah baru **'.$this->post->title.'** telah diajukan oleh '.$this->post->author->name.' ('.$this->post->ortom->name.') dan menunggu moderasi Anda.')
            ->action('Lihat & Moderasi', url(route('manage.posts.index').'?status=pending'))
            ->line('Silakan buka antrean redaksi untuk meninjau naskah ini.');
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'post_id' => (string) $this->post->id,
            'post_title' => $this->post->title,
            'author_name' => $this->post->author->name,
            'author_ortom' => $this->post->ortom->name,
            'submitted_at' => $this->post->created_at->toDateTimeString(),
            'message' => 'Naskah baru perlu dimoderasi',
        ];
    }
}
