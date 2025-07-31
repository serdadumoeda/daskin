<?php

namespace Database\Seeders;

use App\Models\ChartNote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChartNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChartNote::create([
            'chart_name' => "itjen-internal-note",
            'note' => 'Testing'
        ]);
    }
}
