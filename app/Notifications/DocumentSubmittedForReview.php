<?php

namespace App\Notifications;

use App\Models\MemberDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DocumentSubmittedForReview extends Notification
{
    use Queueable;

    public function __construct(
        public MemberDocument $document
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'document_id' => $this->document->id,
            'document_title' => $this->document->title,
            'message' => 'A new legislative document has been forwarded for review.',
            'status' => $this->document->status,
        ];
    }
}