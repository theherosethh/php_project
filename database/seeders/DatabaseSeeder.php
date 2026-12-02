<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $make = fn ($name, $email, $pw, $role) => User::create(['name' => $name, 'email' => $email, 'password' => Hash::make($pw), 'role' => $role]);
        $make('Ada Admin', 'admin@example.com', 'Admin123!', 'admin');
        $org = $make('Olivia Organizer', 'organizer@example.com', 'Organizer123!', 'organizer');
        $sam = $make('Sam Visitor', 'user@example.com', 'User123!', 'user');
        $mia = $make('Mia Guest', 'mia@example.com', 'User123!', 'user');

        $cat = [];
        foreach (['Music', 'Tech', 'Food', 'Sports', 'Arts'] as $c) {
            $cat[$c] = Category::create(['name' => $c])->id;
        }

        // title, category, days from now, hour, venue, capacity, base price, description, ticket types [name, price, quota]
        $rows = [
            ['Riverside Jazz Night', 'Music', 3, 19, 'Sisowath Quay Terrace', 120, 25, 'An evening of live jazz on the river with local and visiting quartets.', [['General', 25, 100], ['VIP table', 60, 20]]],
            ['Web Dev Meetup: Laravel in 2026', 'Tech', 7, 18, 'Co-Work Hub, BKK1', 60, 5, 'Talks on modern Laravel, testing and shipping small apps fast. Pizza included.', [['Standard', 5, 60]]],
            ['Street Food Festival', 'Food', 10, 11, 'Olympic Stadium Grounds', 400, 8, 'Forty stalls, cooking demos and a noodle-eating contest.', [['Entry', 8, 350], ['Tasting pass', 20, 50]]],
            ['City 10K Fun Run', 'Sports', 14, 6, 'Independence Monument', 250, 15, 'A flat, fast 10K through the city centre. T-shirt for every finisher.', [['Runner', 15, 250]]],
            ['Gallery Late: Light and Shadow', 'Arts', 5, 17, 'Plum Gallery', 80, 10, 'Late-night opening with the new photography show and a talk by the artists.', [['Entry', 10, 80]]],
            ['Cloud Native Workshop', 'Tech', 21, 9, 'Tech Park Hall B', 40, 45, 'Hands-on containers workshop. Bring a laptop.', [['Workshop seat', 45, 40]]],
            ['Sunset Acoustic Session', 'Music', 2, 17, 'Bokor Rooftop', 20, 12, 'An intimate acoustic set for 20 people. Nearly full.', [['Seat', 12, 20]]],
            ['Sold-Out Comedy Night', 'Arts', 4, 20, 'The Basement Club', 10, 18, 'Stand-up from five rising comics. Join the waitlist!', [['Seat', 18, 10]]],
        ];

        $events = [];
        foreach ($rows as $x) {
            $event = Event::create([
                'user_id' => $org->id, 'category_id' => $cat[$x[1]], 'title' => $x[0], 'description' => $x[7],
                'starts_at' => now()->addDays($x[2])->setTime($x[3], 0), 'venue' => $x[4], 'capacity' => $x[5], 'price' => $x[6],
            ]);
            foreach ($x[8] as $t) {
                $event->ticketTypes()->create(['name' => $t[0], 'price' => $t[1], 'quota' => $t[2]]);
            }
            $events[] = $event;
        }

        $svc = app(BookingService::class);
        $first = fn (Event $e) => $e->ticketTypes()->orderBy('id')->value('id');
        $svc->book($sam, $events[0]->id, [$first($events[0]) => 4]);
        $svc->book($mia, $events[0]->id, [$first($events[0]) => 2]);
        $svc->book($sam, $events[2]->id, [$first($events[2]) => 3]);
        $svc->book($sam, $events[6]->id, [$first($events[6]) => 9]); // max 10 per booking
        $svc->book($mia, $events[6]->id, [$first($events[6]) => 9]);
        $svc->book($mia, $events[7]->id, [$first($events[7]) => 10]); // sold out
    }
}
