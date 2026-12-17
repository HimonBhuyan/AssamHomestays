<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomestayController extends Controller
{
    private function getDestinations(): array
    {
        return [
            ['name' => 'Guwahati', 'subtitle' => 'City • Culture • Stay', 'image' => 'assets/images/stay-brahmaputra.jpg'],
            ['name' => 'Kaziranga', 'subtitle' => 'Wildlife • Nature • Safari', 'image' => 'assets/images/stay-kaziranga.jpg'],
            ['name' => 'Majuli', 'subtitle' => 'River Island • Culture • Art', 'image' => 'assets/images/stay-majuli.jpg'],
            ['name' => 'Haflong', 'subtitle' => 'Hills • Lakes • Serenity', 'image' => 'assets/images/stay-haflong.jpg'],
            ['name' => 'Sivasagar', 'subtitle' => 'Heritage • History • Temples', 'image' => 'assets/images/stay-sivasagar.jpg'],
            ['name' => 'Tezpur', 'subtitle' => 'Rivers • Ruins • Nature', 'image' => 'assets/images/stay-brahmaputra.jpg'],
            ['name' => 'Jorhat', 'subtitle' => 'Tea Capital • Heritage • Culture', 'image' => 'assets/images/stay-teagarden.jpg'],
            ['name' => 'Dibrugarh', 'subtitle' => 'Tea Estates • River • Trails', 'image' => 'assets/images/stay-dibrugarh.jpg'],
            ['name' => 'Manas', 'subtitle' => 'National Park • Wildlife • Eco', 'image' => 'assets/images/stay-kaziranga.jpg'],
            ['name' => 'Pobitora', 'subtitle' => 'Rhino Reserve • Wetlands', 'image' => 'assets/images/stay-kaziranga.jpg'],
            ['name' => 'Nameri', 'subtitle' => 'Forest • Rafting • Birding', 'image' => 'assets/images/stay-majuli.jpg'],
            ['name' => 'Sualkuchi', 'subtitle' => 'Silk Village • Handloom • River', 'image' => 'assets/images/stay-brahmaputra.jpg'],
        ];
    }

    private function getStays(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Brahmaputra Riverside Stay',
                'location' => 'Guwahati, Assam',
                'destination' => 'Guwahati',
                'type' => 'Homestay',
                'rooms' => 3,
                'guests' => 6,
                'bathrooms' => 3,
                'tag' => 'River View',
                'price' => 3500,
                'rating' => 4.8,
                'reviews' => 124,
                'image' => 'assets/images/stay-brahmaputra.jpg',
                'gallery' => [
                    'assets/images/stay-brahmaputra.jpg',
                    'assets/images/hero-assam.jpg',
                    'assets/images/stay-teagarden.jpg',
                    'assets/images/stay-majuli.jpg',
                    'assets/images/stay-kaziranga.jpg',
                ],
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Kitchen', 'Parking', 'Pet Friendly', 'Home-cooked Meals'],
                'description' => 'A peaceful riverside homestay in Guwahati, offering a perfect blend of comfort, nature and authentic Assamese hospitality. Enjoy stunning Brahmaputra views, home-cooked meals and a calm, green environment.',
            ],
            [
                'id' => 2,
                'title' => 'Tea Garden Homestay',
                'location' => 'Jorhat, Assam',
                'destination' => 'Jorhat',
                'type' => 'Heritage Stay',
                'rooms' => 2,
                'guests' => 4,
                'bathrooms' => 2,
                'tag' => 'Tea Garden',
                'price' => 4200,
                'rating' => 4.9,
                'reviews' => 89,
                'image' => 'assets/images/stay-teagarden.jpg',
                'gallery' => [
                    'assets/images/stay-teagarden.jpg',
                    'assets/images/hero-assam.jpg',
                    'assets/images/stay-brahmaputra.jpg',
                    'assets/images/stay-majuli.jpg',
                    'assets/images/stay-kaziranga.jpg',
                ],
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Parking', 'Tea Tasting', 'Home-cooked Meals'],
                'description' => 'Wake up to misty tea bushes and birdsong in this heritage Jorhat estate cottage. Includes guided morning tea walks and traditional Assamese thali.',
            ],
            [
                'id' => 3,
                'title' => 'Majuli Heritage Home',
                'location' => 'Majuli, Assam',
                'destination' => 'Majuli',
                'type' => 'Cottage',
                'rooms' => 4,
                'guests' => 8,
                'bathrooms' => 3,
                'tag' => 'Cultural Stay',
                'price' => 3800,
                'rating' => 4.7,
                'reviews' => 56,
                'image' => 'assets/images/stay-majuli.jpg',
                'gallery' => [
                    'assets/images/stay-majuli.jpg',
                    'assets/images/stay-brahmaputra.jpg',
                    'assets/images/hero-assam.jpg',
                    'assets/images/stay-teagarden.jpg',
                    'assets/images/stay-kaziranga.jpg',
                ],
                'amenities' => ['Wi-Fi', 'Kitchen', 'Pet Friendly', 'Bicycle Rental', 'Cultural Tours'],
                'description' => "Experience the world's largest river island in an authentic bamboo-and-timber Chang Ghar stilt home, minutes away from historic Satras.",
            ],
            [
                'id' => 4,
                'title' => 'Kaziranga Nature Retreat',
                'location' => 'Kaziranga, Assam',
                'destination' => 'Kaziranga',
                'type' => 'Farm Stay',
                'rooms' => 3,
                'guests' => 6,
                'bathrooms' => 3,
                'tag' => 'Nature View',
                'price' => 5200,
                'rating' => 4.8,
                'reviews' => 71,
                'image' => 'assets/images/stay-kaziranga.jpg',
                'gallery' => [
                    'assets/images/stay-kaziranga.jpg',
                    'assets/images/hero-assam.jpg',
                    'assets/images/stay-teagarden.jpg',
                    'assets/images/stay-majuli.jpg',
                    'assets/images/stay-brahmaputra.jpg',
                ],
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Parking', 'Safari Desk', 'Bonfire'],
                'description' => 'Nestled beside tall elephant grass near Kaziranga National Park, our eco-retreat offers serene thatched cottages and curated jeep safaris.',
            ],
            [
                'id' => 5,
                'title' => 'Haflong Misty Hills Villa',
                'location' => 'Haflong, Assam',
                'destination' => 'Haflong',
                'type' => 'Villa',
                'rooms' => 4,
                'guests' => 8,
                'bathrooms' => 4,
                'tag' => 'Hill View',
                'price' => 4600,
                'rating' => 4.9,
                'reviews' => 42,
                'image' => 'assets/images/stay-haflong.jpg',
                'gallery' => [
                    'assets/images/hero-assam.jpg',
                    'assets/images/stay-teagarden.jpg',
                    'assets/images/stay-brahmaputra.jpg',
                    'assets/images/stay-majuli.jpg',
                    'assets/images/stay-kaziranga.jpg',
                ],
                'amenities' => ['Wi-Fi', 'Kitchen', 'Parking', 'Pet Friendly', 'Fireplace'],
                'description' => "Overlooking Assam's only hill station, enjoy cool mountain breezes, panoramic valley views, and cozy evenings by the hearth.",
            ],
            [
                'id' => 6,
                'title' => 'Sivasagar Ahom Heritage',
                'location' => 'Sivasagar, Assam',
                'destination' => 'Sivasagar',
                'type' => 'Heritage Stay',
                'rooms' => 2,
                'guests' => 4,
                'bathrooms' => 2,
                'tag' => 'Heritage',
                'price' => 3200,
                'rating' => 4.6,
                'reviews' => 38,
                'image' => 'assets/images/stay-sivasagar.jpg',
                'gallery' => [
                    'assets/images/stay-teagarden.jpg',
                    'assets/images/stay-majuli.jpg',
                    'assets/images/hero-assam.jpg',
                    'assets/images/stay-brahmaputra.jpg',
                    'assets/images/stay-kaziranga.jpg',
                ],
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Parking', 'Guided Walks'],
                'description' => 'Stay in a restored Assamese courtyard home near Rang Ghar and Talatal Ghar, rich with Ahom history and warm hospitality.',
            ],
            [
                'id' => 7,
                'title' => 'Dibrugarh Tea Bungalow',
                'location' => 'Dibrugarh, Assam',
                'destination' => 'Dibrugarh',
                'type' => 'Heritage Stay',
                'rooms' => 3,
                'guests' => 6,
                'bathrooms' => 3,
                'tag' => 'Tea Estate',
                'price' => 4800,
                'rating' => 4.9,
                'reviews' => 64,
                'image' => 'assets/images/stay-dibrugarh.jpg',
                'gallery' => ['assets/images/stay-teagarden.jpg', 'assets/images/hero-assam.jpg', 'assets/images/stay-brahmaputra.jpg', 'assets/images/stay-majuli.jpg', 'assets/images/stay-kaziranga.jpg'],
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Parking', 'Tea Tasting', 'Home-cooked Meals'],
                'description' => 'A colonial-era planter bungalow surrounded by sprawling Upper Assam tea gardens with private veranda dining.',
            ],
            [
                'id' => 8,
                'title' => 'Manas Jungle Eco-Camp',
                'location' => 'Manas, Assam',
                'destination' => 'Manas',
                'type' => 'Farm Stay',
                'rooms' => 4,
                'guests' => 8,
                'bathrooms' => 4,
                'tag' => 'Wildlife',
                'price' => 3900,
                'rating' => 4.7,
                'reviews' => 51,
                'image' => 'assets/images/stay-kaziranga.jpg',
                'gallery' => ['assets/images/stay-kaziranga.jpg', 'assets/images/stay-majuli.jpg', 'assets/images/hero-assam.jpg', 'assets/images/stay-teagarden.jpg', 'assets/images/stay-brahmaputra.jpg'],
                'amenities' => ['Wi-Fi', 'Parking', 'Safari Desk', 'Bonfire', 'Home-cooked Meals'],
                'description' => 'Bordering Manas National Park, wake up to Himalayan foothill views and guided wildlife & river-rafting excursions.',
            ],
            [
                'id' => 9,
                'title' => 'Tezpur Brahmaputra Villa',
                'location' => 'Tezpur, Assam',
                'destination' => 'Tezpur',
                'type' => 'Villa',
                'rooms' => 3,
                'guests' => 6,
                'bathrooms' => 3,
                'tag' => 'River View',
                'price' => 4100,
                'rating' => 4.8,
                'reviews' => 47,
                'image' => 'assets/images/stay-brahmaputra.jpg',
                'gallery' => ['assets/images/stay-brahmaputra.jpg', 'assets/images/hero-assam.jpg', 'assets/images/stay-teagarden.jpg', 'assets/images/stay-majuli.jpg', 'assets/images/stay-kaziranga.jpg'],
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Kitchen', 'Parking', 'Pet Friendly'],
                'description' => 'A serene family-run villa near Agnigarh Hill and the Brahmaputra, ideal for exploring Tezpur and Nameri.',
            ],
            [
                'id' => 10,
                'title' => 'Pobitora Wetland Cottage',
                'location' => 'Pobitora, Assam',
                'destination' => 'Pobitora',
                'type' => 'Cottage',
                'rooms' => 2,
                'guests' => 4,
                'bathrooms' => 2,
                'tag' => 'Rhino Reserve',
                'price' => 3400,
                'rating' => 4.7,
                'reviews' => 33,
                'image' => 'assets/images/stay-kaziranga.jpg',
                'gallery' => ['assets/images/stay-kaziranga.jpg', 'assets/images/stay-brahmaputra.jpg', 'assets/images/hero-assam.jpg', 'assets/images/stay-teagarden.jpg', 'assets/images/stay-majuli.jpg'],
                'amenities' => ['Wi-Fi', 'Parking', 'Safari Desk', 'Home-cooked Meals'],
                'description' => 'Just 5 minutes from Pobitora Wildlife Sanctuary, enjoy morning jeep safaris and tranquil wetland sunsets.',
            ],
            [
                'id' => 11,
                'title' => 'Nameri Riverbank Retreat',
                'location' => 'Nameri, Assam',
                'destination' => 'Nameri',
                'type' => 'Cottage',
                'rooms' => 3,
                'guests' => 6,
                'bathrooms' => 2,
                'tag' => 'Forest & River',
                'price' => 3600,
                'rating' => 4.8,
                'reviews' => 29,
                'image' => 'assets/images/stay-majuli.jpg',
                'gallery' => ['assets/images/stay-majuli.jpg', 'assets/images/stay-kaziranga.jpg', 'assets/images/hero-assam.jpg', 'assets/images/stay-teagarden.jpg', 'assets/images/stay-brahmaputra.jpg'],
                'amenities' => ['Wi-Fi', 'Parking', 'Bonfire', 'Birding Tours'],
                'description' => 'Nestled beside the Jia Bhoroli river, perfect for birdwatchers, anglers, and nature lovers.',
            ],
            [
                'id' => 12,
                'title' => 'Sualkuchi Silk Weaver Home',
                'location' => 'Sualkuchi, Assam',
                'destination' => 'Sualkuchi',
                'type' => 'Homestay',
                'rooms' => 2,
                'guests' => 4,
                'bathrooms' => 2,
                'tag' => 'Cultural Stay',
                'price' => 2800,
                'rating' => 4.9,
                'reviews' => 41,
                'image' => 'assets/images/hero-assam.jpg',
                'gallery' => ['assets/images/hero-assam.jpg', 'assets/images/stay-brahmaputra.jpg', 'assets/images/stay-majuli.jpg', 'assets/images/stay-teagarden.jpg', 'assets/images/stay-kaziranga.jpg'],
                'amenities' => ['Wi-Fi', 'Kitchen', 'Handloom Workshop', 'Home-cooked Meals'],
                'description' => 'Stay with a master Muga silk weaving family in Assam’s famed silk village on the banks of the Brahmaputra.',
            ],
        ];
    }

    private function getExperiences(): array
    {
        return [
            ['title' => 'Tea Garden Trails', 'image' => 'assets/images/stay-teagarden.jpg', 'duration' => '2:15', 'summary' => 'Walk through century-old emerald tea estates at dawn, learn plucking with local artisans, and taste single-origin Assam orthodox tea.'],
            ['title' => 'Wildlife Safari', 'image' => 'assets/images/stay-kaziranga.jpg', 'duration' => '3:10', 'summary' => 'Spot the iconic one-horned rhinoceros, wild elephants, and vibrant birdlife on guided morning safaris in Kaziranga.'],
            ['title' => 'Village Life', 'image' => 'assets/images/stay-majuli.jpg', 'duration' => '2:45', 'summary' => 'Spend a day in a traditional Mising or Assamese village—try handloom weaving, pottery, and authentic bamboo-cooked delicacies.'],
            ['title' => 'Cultural Experiences', 'image' => 'assets/images/hero-assam.jpg', 'duration' => '1:55', 'summary' => "Experience Bihu folk music, Sattriya dance performances, and mask-making traditions in Majuli's historic monasteries."],
            ['title' => 'River & Island Stays', 'image' => 'assets/images/stay-brahmaputra.jpg', 'duration' => '2:30', 'summary' => 'Sail across the mighty Brahmaputra at sunset, spot river dolphins, and unwind on tranquil riverfront decks.'],
        ];
    }

    public function home()
    {
        return view('pages.home', [
            'destinations' => array_slice($this->getDestinations(), 0, 6),
            'stays' => array_slice($this->getStays(), 0, 4),
            'experiences' => $this->getExperiences(),
        ]);
    }

    public function explore(Request $request)
    {
        $stays = $this->getStays();
        $where = trim((string) $request->query('where', ''));

        if ($where !== '') {
            $q = strtolower($where);
            $stays = array_values(array_filter($stays, function ($s) use ($q) {
                return str_contains(strtolower($s['destination']), $q)
                    || str_contains(strtolower($s['location']), $q)
                    || str_contains(strtolower($s['title']), $q);
            }));
        }

        return view('pages.explore', [
            'stays' => $stays,
            'allStays' => $this->getStays(),
            'where' => $where,
        ]);
    }

    public function show(int $id)
    {
        $stays = $this->getStays();
        $stay = collect($stays)->firstWhere('id', $id) ?? $stays[0];

        return view('pages.detail', [
            'stay' => $stay,
        ]);
    }

    public function dashboard()
    {
        return view('pages.dashboard', [
            'properties' => array_slice($this->getStays(), 0, 3),
        ]);
    }

    public function destinations()
    {
        return view('pages.destinations', [
            'destinations' => $this->getDestinations(),
        ]);
    }

    public function experiences()
    {
        return view('pages.experiences', [
            'experiences' => $this->getExperiences(),
        ]);
    }

    public function howItWorks()
    {
        return view('pages.how-it-works');
    }

    public function becomeAHost()
    {
        return view('pages.become-a-host');
    }

    public function registerProperty(Request $request)
    {
        $request->validate([
            'host_name' => 'required|string|max:120',
            'property_name' => 'required|string|max:160',
            'location' => 'required|string|max:120',
            'property_type' => 'required|string|max:60',
            'phone' => 'required|string|max:30',
        ]);

        return back()->with('success', 'Property submitted! Our team will verify your homestay within 24 hours.');
    }

    public function submitEnquiry(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'message' => 'required|string|max:1000',
        ]);

        return back()->with('success', 'Enquiry sent! The host will contact you shortly.');
    }
}
