<?php

namespace Database\Factories;

use App\Enums\DocumentType;
use App\Models\Application;
use App\Models\ApplicationDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApplicationDocument>
 */
class ApplicationDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'type' => DocumentType::PassportId,
            'disk' => 'local',
            'path' => 'application-documents/'.fake()->uuid().'.pdf',
            'original_name' => 'passport.pdf',
            'mime' => 'application/pdf',
            'size' => 1024,
        ];
    }
}
