<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'description'     => $this->description,
            'priority'        => $this->priority,
            'status'          => $this->status,
            'attachment_url'  => $this->attachment_path ? asset('storage/' . $this->attachment_path) : null,
            'category'        => [
                'id'   => $this->category?->id,
                'name' => $this->category?->name,
            ],
            'reporter'        => [
                'id'    => $this->user?->id,
                'name'  => $this->user?->name,
                'email' => $this->user?->email,
            ],
            'comments_count'  => $this->whenCounted('comments'),
            'created_at'      => $this->created_at?->toIso8601String(),
            'updated_at'      => $this->updated_at?->toIso8601String(),
        ];
    }
}
