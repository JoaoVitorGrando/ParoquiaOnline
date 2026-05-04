<?php

namespace Database\Seeders;

use App\Models\MassSchedule;
use App\Models\ParishEvent;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'demo@paroquia.exemplo'],
            [
                'name' => 'Utilizador demonstração',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $tz = config('app.timezone');
        $now = Carbon::now($tz);

        MassSchedule::query()->delete();
        ParishEvent::query()->delete();

        $sunday = $now->copy()->next(Carbon::SUNDAY)->setTime(10, 0);
        if ($sunday->lt($now)) {
            $sunday->addWeek();
        }

        MassSchedule::create([
            'title' => 'Missa dominical',
            'starts_at' => $sunday->copy()->setTime(10, 0),
            'notes' => 'Liturgia em ucraniano e português.',
        ]);

        MassSchedule::create([
            'title' => 'Missa dominical',
            'starts_at' => $sunday->copy()->addWeek()->setTime(10, 0),
            'notes' => null,
        ]);

        MassSchedule::create([
            'title' => 'Vigília',
            'starts_at' => $sunday->copy()->subDay()->setTime(19, 0),
            'notes' => 'Sábado à noite.',
        ]);

        ParishEvent::create([
            'title' => 'Festa da Colheita',
            'description' => 'Celebração tradicional da comunidade ucraniana com música, dança e partilha.',
            'starts_at' => $now->copy()->addMonths(2)->setTime(14, 0),
            'ends_at' => $now->copy()->addMonths(2)->setTime(22, 0),
        ]);

        ParishEvent::create([
            'title' => 'Encontro do grupo de jovens',
            'description' => 'Reunião semanal para oração e convívio.',
            'starts_at' => $now->copy()->next(Carbon::FRIDAY)->setTime(20, 0),
            'ends_at' => $now->copy()->next(Carbon::FRIDAY)->setTime(21, 30),
        ]);
    }
}
