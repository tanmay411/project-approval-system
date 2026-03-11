<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'status'           => $this->status,
            'rejection_reason' => $this->rejection_reason,
            'files'            => $this->files ?? [],
            'submitter'        => [
                'id'    => $this->user->id,
                'name'  => $this->user->name,
                'email' => $this->user->email,
            ],
            'submitted_at'     => $this->created_at->toIso8601String(),
            'last_updated'     => $this->updated_at->toIso8601String(),
            'latest_approval'  => $this->whenLoaded('latestApproval', fn () => [
                'action'    => $this->latestApproval?->action,
                'reason'    => $this->latestApproval?->reason,
                'admin'     => $this->latestApproval?->admin?->name,
                'processed' => $this->latestApproval?->created_at?->toIso8601String(),
            ]),
        ];
    }
}
