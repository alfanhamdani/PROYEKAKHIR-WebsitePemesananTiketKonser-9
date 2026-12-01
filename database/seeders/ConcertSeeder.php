<?php

namespace Database\Seeders;

use App\Models\Concert;
use App\Models\TicketCategory;
use Illuminate\Database\Seeder;

class ConcertSeeder extends Seeder
{
    public function run(): void
    {
        $concertsData = [
            [
                'title' => 'Jakarta Night Live 2027',
                'artist' => 'Hindia & .Feast',
                'venue' => 'ICE BSD, Tangerang',
                'event_date' => '2027-02-14 19:30:00',
                'description' => 'Malam penuh energi bersama Hindia dan .Feast dengan tata panggung dan lampu megah.',
                'image' => 'konser1.jpeg',
                'is_published' => true,
                'categories' => [
                    ['name' => 'Reguler', 'price' => 350000, 'total_quota' => 500, 'available_quota' => 498],
                    ['name' => 'VIP', 'price' => 550000, 'total_quota' => 200, 'available_quota' => 198],
                    ['name' => 'VVIP', 'price' => 850000, 'total_quota' => 50, 'available_quota' => 50],
                ],
            ],
            [
                'title' => 'Indie Pop Sunset Fest',
                'artist' => 'Nadin Amizah',
                'venue' => 'Beach City International Stadium, Jakarta',
                'event_date' => '2027-03-20 16:00:00',
                'description' => 'Pertunjukan hangat senja hari bersama Nadin Amizah dengan nuansa akustik dan panggung intim.',
                'image' => 'konser2.jpeg',
                'is_published' => true,
                'categories' => [
                    ['name' => 'Reguler', 'price' => 300000, 'total_quota' => 400, 'available_quota' => 398],
                    ['name' => 'VIP', 'price' => 500000, 'total_quota' => 150, 'available_quota' => 150],
                    ['name' => 'VVIP', 'price' => 750000, 'total_quota' => 40, 'available_quota' => 40],
                ],
            ],
            [
                'title' => 'Rock Symphony Arena',
                'artist' => 'Reality Club',
                'venue' => 'GBK Madya Stadium, Jakarta',
                'event_date' => '2027-04-10 20:00:00',
                'description' => 'Malam pertunjukan live Reality Club dengan aransemen penuh dan visual panggung spektakuler.',
                'image' => 'konser3.jpeg',
                'is_published' => true,
                'categories' => [
                    ['name' => 'Reguler', 'price' => 400000, 'total_quota' => 600, 'available_quota' => 599],
                    ['name' => 'VIP', 'price' => 650000, 'total_quota' => 180, 'available_quota' => 180],
                    ['name' => 'VVIP', 'price' => 950000, 'total_quota' => 60, 'available_quota' => 60],
                ],
            ],
            [
                'title' => 'Malibu Nights Live Tour',
                'artist' => 'LANY',
                'venue' => 'Hall D2 JIExpo Kemayoran, Jakarta',
                'event_date' => '2027-05-08 20:00:00',
                'description' => 'Nikmati hits synth-pop ikonik dari LANY secara langsung dengan tata cahaya arena.',
                'image' => 'konser4.jpeg',
                'is_published' => true,
                'categories' => [
                    ['name' => 'Reguler', 'price' => 450000, 'total_quota' => 500, 'available_quota' => 500],
                    ['name' => 'VIP', 'price' => 750000, 'total_quota' => 200, 'available_quota' => 200],
                    ['name' => 'VVIP', 'price' => 1150000, 'total_quota' => 75, 'available_quota' => 75],
                ],
            ],
            [
                'title' => 'Hipdut & Bass Carnival',
                'artist' => 'NDX AKA',
                'venue' => 'JEC Arena, Yogyakarta',
                'event_date' => '2027-06-19 19:00:00',
                'description' => 'Joget bareng dan sing-along sepanjang malam bersama NDX AKA dalam festival musik paling meriah.',
                'image' => 'ndx.jpeg',
                'is_published' => true,
                'categories' => [
                    ['name' => 'Reguler', 'price' => 250000, 'total_quota' => 700, 'available_quota' => 700],
                    ['name' => 'VIP', 'price' => 450000, 'total_quota' => 250, 'available_quota' => 250],
                    ['name' => 'VVIP', 'price' => 700000, 'total_quota' => 80, 'available_quota' => 80],
                ],
            ],
            [
                'title' => 'Blue Waves Seoul to Jakarta',
                'artist' => 'Wave to Earth',
                'venue' => 'Tennis Indoor Senayan, Jakarta',
                'event_date' => '2027-07-17 19:30:00',
                'description' => 'Pengalaman musik dream-pop dan jazz-indie yang memukau bersama Wave to Earth.',
                'image' => 'konser5.jpeg',
                'is_published' => true,
                'categories' => [
                    ['name' => 'Reguler', 'price' => 420000, 'total_quota' => 450, 'available_quota' => 450],
                    ['name' => 'VIP', 'price' => 700000, 'total_quota' => 175, 'available_quota' => 175],
                    ['name' => 'VVIP', 'price' => 1050000, 'total_quota' => 50, 'available_quota' => 50],
                ],
            ],
        ];

        foreach ($concertsData as $data) {
            $categories = $data['categories'];
            unset($data['categories']);

            $concert = Concert::updateOrCreate(
                ['title' => $data['title']],
                $data
            );

            foreach ($categories as $cat) {
                TicketCategory::updateOrCreate(
                    [
                        'concert_id' => $concert->id,
                        'name' => $cat['name'],
                    ],
                    [
                        'price' => $cat['price'],
                        'total_quota' => $cat['total_quota'],
                        'available_quota' => $cat['available_quota'],
                    ]
                );
            }
        }
    }
}