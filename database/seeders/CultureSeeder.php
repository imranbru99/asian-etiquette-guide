<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Suzhou gardens'],
            [
                'title' => 'Suzhou gardens',
                'happened_on' => 'Open to visitors',
                'place' => 'Suzhou',
                'summary' => 'Scholar gardens such as the Humble Administrator\'s Garden. Paths are designed, not wild.',
                'practice' => 'Walk the published route. Do not pick the plants.',
                'source' => 'UNESCO World Heritage listing',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'West Lake'],
            [
                'title' => 'West Lake',
                'happened_on' => 'Hangzhou',
                'place' => 'Zhejiang',
                'summary' => 'The lake poems and the causeways are the heritage, not a single viewpoint.',
                'practice' => 'Credit the poet if you quote a line you have checked.',
                'source' => 'Public place',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'New Year phrase'],
            [
                'title' => 'New Year phrase',
                'happened_on' => '春节快乐',
                'place' => 'Mandarin',
                'summary' => 'Chūnjié kuàilè means Happy Spring Festival. 你好 is the ordinary hello.',
                'practice' => 'Tone marks matter. Do not teach a phrase you have not heard spoken.',
                'source' => 'Standard Mandarin',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Paper couplets'],
            [
                'title' => 'Paper couplets',
                'happened_on' => 'Before New Year',
                'place' => 'China',
                'summary' => 'Duilian are written and pasted before the reunion dinner.',
                'practice' => 'Practice on scrap. A crooked couplet is a draft, not a door.',
                'source' => 'Festival custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lion dance'],
            [
                'title' => 'Lion dance',
                'happened_on' => 'New Year streets',
                'place' => 'Chinese diaspora',
                'summary' => 'A team sport with a drum. The lion is operated by two people.',
                'practice' => 'Hire a troupe. Do not put a child in a rented head and call it the rite.',
                'source' => 'Performance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Seasonal food as culture'],
            [
                'title' => 'Seasonal food as culture',
                'happened_on' => 'Not a prescription',
                'place' => 'China',
                'summary' => 'Warming and cooling foods are a household language. They are not a dose.',
                'practice' => 'This desk does not say what to take for an illness.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
    }
}
