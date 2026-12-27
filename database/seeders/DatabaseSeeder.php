<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::exists()) return;
        foreach ([
            ['Merchandise','Graphic Design, Print','T-shirt layouts for student organizations and running events.','BG-3.png'],
            ['Motion Graphics','After Effects, Premiere Pro, Motion Design','Short-form promotional animation for a product reveal using kinetic text and polished transitions.','BG-2.png'],
            ['Editorial Publication','Cartoon','Creative visual concept designed to promote social exposure across digital channels.','BG-2.png'],
            ['Campus Arts Week','Design','Sample poster for a campus art exhibit.','BG.png'],
        ] as [$title,$category,$description,$cover]) {
            Project::create(compact('title','category','description','cover'));
        }
    }
}
