<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvisingNoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'topic' => $this->topic,
            'approval_status' => $this->approval_status,
            'note' => $this->note,
            'note_date' => $this->note_date,
            'advisor' => $this->whenLoaded('advisor', fn (): array => [
                'id' => $this->advisor->id,
                'name' => $this->advisor->name,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
