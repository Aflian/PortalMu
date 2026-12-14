<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostModerated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Post $post,
        public string $decision,
        public ?string $note = null
    ) {}

    /**
     * @return array<string, string>
     */
    public function via(object $notifiable): array
    {
        return ['database' => 'database', 'mail' => 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $decisionText = match ($this->decision) {
            'published' => 'diterbitkan',
            'revision' => 'diminta revisi',
            'rejected' => 'ditolak',
            default => $this->decision,
        };

        $mail = (new MailMessage)
            ->subject('Naskah Anda '.$this->decision)
            ->greeting('Halo '.($notifiable instanceof User ? $notifiable->name : 'User').',')
            ->line('Naskah **'.$this->post->title.'** telah '.$decisionText.' oleh editor.')
            ->action(
                'Lihat Naskah',
                $this->decision === 'published'
                    ? url(route('posts.show', $this->post->slug))
                    : url(route('manage.posts.index'))
            )
            ->line('Silakan buka naskah untuk melihat detail.');

        if ($this->decision === 'revision' && $this->note) {
            $mail->line('Catatan editor: '.$this->note);
        }

        return $mail;
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        $decisionText = match ($this->decision) {
            'published' => 'diterbitkan',
            'revision' => 'diminta revisi',
            'rejected' => 'ditolak',
            default => $this->decision,
        };

        return [
            'post_id' => (string) $this->post->id,
            'post_title' => $this->post->title,
            'decision' => $this->decision,
            'decision_text' => match ($this->decision) {
                'published' => 'diterbitkan',
                'revision' => 'diminta revisi',
                'rejected' => 'ditolak',
                default => $this->decision,
            },
            'note' => $this->note ?? '',
            'moderated_by' => auth()->check() ? auth()->user()->name : 'System',
            'moderated_at' => now()->toDateTimeString(),
            'message' => 'Naskah Anda telah '.match ($this->decision) {
                'published' => 'diterbitkan',
                'revision' => 'diminta revisi',
                'rejected' => 'ditolak',
                default => $this->decision,
            },
        ];
    }
}
