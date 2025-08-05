<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubcontractorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
            'status' => $this->status,
            'license_number' => $this->license_number,
            'license_type' => $this->license_type,
            'experience_years' => $this->experience_years,
            'hourly_rate' => $this->hourly_rate,
            'notes' => $this->notes,
            'rating' => $this->rating,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Relationships
            'role' => [
                'id' => $this->role?->id,
                'name' => $this->role?->name,
            ],
            
            // Counts
            'drivers_count' => $this->when(
                $this->relationLoaded('activeDrivers'),
                fn() => $this->activeDrivers->count()
            ),
            'vehicles_count' => $this->when(
                $this->relationLoaded('vehicles'),
                fn() => $this->vehicles->count()
            ),
            'voyages_count' => $this->when(
                isset($this->voyages_sous_traitant_count),
                $this->voyages_sous_traitant_count
            ),
            
            // Detailed relationships (only when loaded)
            'drivers' => DriverResource::collection($this->whenLoaded('activeDrivers')),
            'vehicles' => VehicleResource::collection($this->whenLoaded('vehicles')),
            'recent_voyages' => VoyageResource::collection($this->whenLoaded('voyagesSousTraitant')),
            
            // Statistics (when available)
            'statistics' => $this->when(
                isset($this->statistics),
                $this->statistics
            ),
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'resource_type' => 'subcontractor',
                'generated_at' => now()->toISOString(),
            ],
        ];
    }
}
