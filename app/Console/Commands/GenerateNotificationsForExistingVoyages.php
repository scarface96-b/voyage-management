<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Voyage;
use App\Models\Notification;

class GenerateNotificationsForExistingVoyages extends Command
{
    protected $signature = 'notifications:generate-existing-voyages';

    protected $description = 'Generate notifications for existing voyages assigned to drivers';

    public function handle()
    {
        $voyages = Voyage::whereNotNull('sous_traitant_id')->get();

        $count = 0;
        foreach ($voyages as $voyage) {
            // Check if notification already exists for this voyage and user
            $exists = Notification::where('voyage_id', $voyage->id)
                ->where('user_id', $voyage->sous_traitant_id)
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => $voyage->sous_traitant_id,
                    'voyage_id' => $voyage->id,
                    'message' => 'Un nouveau voyage vous a été assigné. Numéro de facture: ' . $voyage->id_facture,
                ]);
                $count++;
            }
        }

        $this->info("Generated {$count} notifications for existing voyages.");
        return 0;
    }
}
