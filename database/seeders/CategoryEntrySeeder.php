<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryEntry;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategoryEntrySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();

        $captions = [
            'cutest-dogs' => [
                'My golden retriever at the beach!',
                'Puppy eyes that could end wars',
                'Just adopted this little guy',
                'Morning cuddles with my best friend',
                'He thinks he is a lap dog. He is 80 pounds.',
                'Caught mid-zoomies',
                'This face gets all the treats',
                'Matching raincoats because we are that family',
                'First snow day ever and she lost her mind',
                'Senior dog appreciation post',
            ],
            'best-vacation-pics' => [
                'Sunset in Santorini was unreal',
                'Lost in the streets of Tokyo at 3am',
                'Found paradise and it has a swim-up bar',
                'The Dolomites hit different in person',
                'This hostel cost eight dollars and had the best view',
                'Bali rice terraces at golden hour',
                'Road trip through Iceland in a campervan',
                'Night market street food crawl in Bangkok',
                'Patagonia stole my heart and my shoe',
                'Morocco taught me to slow down',
            ],
            'hottest-selfies' => [
                'Golden hour hits different',
                'Messy hair, do not care',
                'New haircut energy',
                'Rooftop vibes at sunset',
                'Mirror selfie game strong today',
                'Post-workout glow is real',
                'Feeling myself in this lighting',
                'Beach day confidence boost',
                'Date night ready in ten minutes flat',
                'Monday morning but make it fashion',
            ],
            'funniest-memes' => [
                'When the code finally compiles',
                'Me explaining my weekend to my therapist',
                'POV: you said one more episode three hours ago',
                'Corporate wants you to find the difference',
                'This is fine dot jpg',
                'Nobody: ... Me at 3am:',
                'My bank account after the weekend',
                'When they say the meeting could have been an email',
                'Expectation vs reality energy',
                'Living rent free in my head',
            ],
            'best-food-photography' => [
                'Homemade ramen that took six hours',
                'This croissant changed my life trajectory',
                'Street tacos at midnight hit different',
                'Nonna would be proud of this pasta',
                'Sushi so pretty I almost did not eat it. Almost.',
                'Farmers market haul turned into this',
                'The cheese pull of my dreams',
                'Brunch spread for two that I ate alone',
                'First attempt at macarons and they have feet!',
                'This pizza is a work of art',
            ],
            'coolest-pets' => [
                'My cat thinks she runs this household. She does.',
                'Rescued this parrot and now he roasts me daily',
                'Hamster obstacle course champion',
                'My bearded dragon judging my life choices',
                'Three cats, one brain cell between them',
                'This bunny has more attitude than me',
                'Iguana sunbathing like she pays rent',
                'My ferret stealing socks again',
                'Tortoise speed, tortoise wisdom',
                'Fish tank glow up',
            ],
            'most-epic-adventures' => [
                'Skydiving over Dubai was a blur of adrenaline',
                'Summit of Mount Fuji at sunrise',
                'Bungee jumped and screamed the whole way down',
                'White water rafting class IV rapids',
                'Paragliding over the Swiss Alps',
                'Cage diving with great whites',
                'Zip lining through Costa Rica cloud forest',
                'Camping on a glacier in Iceland',
                'Mountain biking Moab at sunset',
                'Solo hiking the Camino de Santiago',
            ],
            'best-sunset-nature-shots' => [
                'Caught this sunset and gasped out loud',
                'Morning mist in the redwoods',
                'Northern lights in Tromso Norway',
                'Desert bloom after the rains',
                'Milky Way over Joshua Tree',
                'Autumn colors in Kyoto',
                'Thunderstorm rolling over the plains',
                'Bioluminescent waves in San Diego',
                'Cherry blossoms in full bloom',
                'Waterfall I found off the marked trail',
            ],
            'most-aesthetic-workspace' => [
                'Finally achieved desk perfection',
                'Ultrawide life changed everything',
                'Cozy corner office with a view',
                'Plants and monitors in perfect harmony',
                'Minimal setup, maximum productivity',
                'RGB everything because why not',
                'Studio apartment desk nook',
                'Standing desk convert since 2024',
                'Cable management took three hours',
                'Coffee station next to workstation',
            ],
            'wildest-party-pics' => [
                'NYE rooftop that went until sunrise',
                'Festival season is my personality',
                'The dance floor chose me',
                'House party energy at maximum capacity',
                'Pool party that nobody wanted to end',
                'Karaoke night got competitive fast',
                'Costume party commitment level: expert',
                'Bonfire on the beach until dawn',
                'Day party turned night party turned morning',
                'The vibes were immaculate',
            ],
            'best-couple-pics' => [
                'Three years and still my favorite human',
                'Adventure buddies for life',
                'Our first trip together was chaos and perfect',
                'Golden hour with my person',
                'We met on a Tuesday and nothing has been the same',
                'Matching outfits were their idea I swear',
                'Pizza date night is still the best date night',
                'Rain or shine with this one',
                'First dance practice in the kitchen',
                'Travel partners who actually agree on restaurants',
            ],
            'most-creative-outfits' => [
                'Thrifted everything except the confidence',
                'Layering season is my Super Bowl',
                'Pattern mixing is an art form',
                'Vintage finds styled modern',
                'Statement piece energy',
                'Monochrome moment',
                'Street style from the actual street',
                'Made this jacket from scratch',
                'Color blocking on a Monday morning',
                'Accessories doing all the heavy lifting',
            ],
        ];

        foreach ($categories as $category) {
            $entryUsers = $users->shuffle()->take(rand(8, 12));
            $slugCaptions = $captions[$category->slug] ?? $captions['hottest-selfies'];

            foreach ($entryUsers as $index => $user) {
                $battleCount = rand(10, 200);
                $winRate = rand(40, 80) / 100;

                CategoryEntry::create([
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'image_url' => 'https://picsum.photos/seed/' . $category->slug . $user->id . '/600/800',
                    'storage_path' => '',
                    'caption' => $slugCaptions[$index % count($slugCaptions)],
                    'score' => rand(100, 5000),
                    'xp' => rand(100, 5000),
                    'battle_count' => $battleCount,
                    'win_count' => (int) ($battleCount * $winRate),
                ]);
            }
        }
    }
}
