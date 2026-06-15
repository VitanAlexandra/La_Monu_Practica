<?php

namespace Database\Seeders;

use App\Models\EventType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventTypes = [
            ['name' => 'Nunți', 'slug' => 'nunti', 'status' => 1, 'description' => 'Pentru ziua în care fiecare detaliu contează. La Monu oferă un cadru elegant și cald pentru cununia voastră, petrecere, fotografii și momentele care vor rămâne în familie pentru ani.', 'button_text' => 'Întreabă despre Nunți', 'button_link' => '/rezervari?tip=nunti', 'sort_order' => 0],
            ['name' => 'Cumetrii', 'slug' => 'cumetrii', 'status' => 1, 'description' => 'Un eveniment de familie are nevoie de un loc primitor, bine organizat și potrivit pentru invitați de toate vârstele. La Monu oferă o atmosferă caldă, elegantă și relaxată.', 'button_text' => 'Întreabă despre Cumetrii', 'button_link' => '/rezervari?tip=cumetrii', 'sort_order' => 1],
            ['name' => 'Petreceri private', 'slug' => 'petreceri-private', 'status' => 1, 'description' => 'Aniversări, reuniuni de familie sau seri speciale alături de oamenii apropiați. La Monu este locul potrivit pentru petreceri cu stil, dar fără formalitate excesivă.', 'button_text' => 'Întreabă despre Petreceri private', 'button_link' => '/rezervari?tip=petreceri-private', 'sort_order' => 2],
            ['name' => 'Evenimente corporate', 'slug' => 'evenimente-corporate', 'status' => 1, 'description' => 'Pentru echipe, parteneri sau clienți, La Monu oferă un cadru diferit de agitația orașului — elegant, aerisit și potrivit pentru experiențe memorabile.', 'button_text' => 'Întreabă despre Evenimente corporate', 'button_link' => '/rezervari?tip=evenimente-corporate', 'sort_order' => 3],
            ['name' => 'Sesiuni foto', 'slug' => 'sesiuni-foto', 'status' => 1, 'description' => 'Grădina verde și spațiile atent amenajate pot deveni decorul potrivit pentru ședințe foto de cuplu, familie, maternitate, branding sau evenimente speciale.', 'button_text' => 'Întreabă despre Sesiuni foto', 'button_link' => '/rezervari?tip=sesiuni-foto', 'sort_order' => 4],
        ];

        $allowedSlugs = array_column($eventTypes, 'slug');
        EventType::whereNotIn('slug', $allowedSlugs)->delete();

        foreach ($eventTypes as $type) {
            EventType::updateOrCreate(['slug' => $type['slug']], $type);
        }

        $this->command->info('Event types seeded successfully!');
    }
}
