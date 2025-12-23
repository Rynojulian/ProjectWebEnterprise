<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Submission;

class SubmissionSeeder extends Seeder
{
    public function run()
    {
        $user = User::first();
        if (!$user) return;

        Submission::factory()->count(5)->create([
            'user_id' => $user->id,
            'text' => 'Ini contoh teks sample untuk menguji sistem plagiarisme. Teks ini mengandung beberapa kata yang mungkin sama.',
            'status' => 'done'
        ]);
    }
}
