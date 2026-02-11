<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserImage;
use App\Services\ScoringService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $scoringService = new ScoringService();

        $testUsers = [
            ['name' => 'Kai Nakamura', 'username' => 'neonrider', 'total_xp' => 48000, 'bio' => 'Street photographer by day, bedroom DJ by night. Currently obsessed with analog film and cold brew. Tokyo born, world raised.'],
            ['name' => 'Sofia Reyes', 'username' => 'pixelqueen', 'total_xp' => 35000, 'bio' => 'Digital artist who turned pixels into a personality. My cat judges my work harder than any client ever could.'],
            ['name' => 'Marcus Chen', 'username' => 'stormchaser', 'total_xp' => 27500, 'bio' => 'Meteorology student who drives towards the weather everyone else runs from. Three tornado touchdowns and counting.'],
            ['name' => 'Zara Johnson', 'username' => 'velvetfox', 'total_xp' => 42000, 'bio' => 'Fashion designer by ambition, thrift store archaeologist by practice. I can make anything look expensive.'],
            ['name' => 'Liam O\'Brien', 'username' => 'bassdroptk', 'total_xp' => 19000, 'bio' => 'Bass guitarist in a band nobody has heard of yet. Give us six months. We practice in my garage and the neighbors have opinions.'],
            ['name' => 'Aisha Patel', 'username' => 'cosmicaisha', 'total_xp' => 31000, 'bio' => 'Astrophysics PhD candidate who photographs galaxies for fun and writes poetry about black holes. Yes, I am this intense.'],
            ['name' => 'Diego Morales', 'username' => 'chefdiablo', 'total_xp' => 22000, 'bio' => 'Line cook with big dreams and a spice tolerance that concerns my doctor. My abuela says I got the gift.'],
            ['name' => 'Luna Kim', 'username' => 'moonlitluna', 'total_xp' => 15000, 'bio' => 'Professional daydreamer and amateur sunset chaser. My dog has more followers than me and I am genuinely okay with it.'],
            ['name' => 'Jake Thompson', 'username' => 'verticalj', 'total_xp' => 50000, 'bio' => 'Rock climber who has sent V10 and still cannot open a jar of pickles. The mountains keep calling and I keep answering.'],
            ['name' => 'Priya Sharma', 'username' => 'priyapixels', 'total_xp' => 8500, 'bio' => 'Wedding photographer who cries at every ceremony. I have seen 200 first dances and each one still gets me.'],
            ['name' => 'Ethan Moore', 'username' => 'synthwave88', 'total_xp' => 12000, 'bio' => 'Retro gaming collector and synthwave producer. My apartment is 40% CRT monitors and my landlord has questions.'],
            ['name' => 'Mia Santos', 'username' => 'wandermia', 'total_xp' => 28000, 'bio' => '32 countries and counting. I travel with one backpack and zero plans. The best stories start with a wrong turn.'],
            ['name' => 'Noah Williams', 'username' => 'noahsark', 'total_xp' => 5200, 'bio' => 'Animal shelter volunteer who fosters too many dogs. Currently at four. My couch is no longer mine.'],
            ['name' => 'Yuki Tanaka', 'username' => 'yukiboard', 'total_xp' => 16000, 'bio' => 'Snowboarder in winter, surfer in summer. I chase the cold then run from it. My tan lines tell a confusing story.'],
            ['name' => 'Ava Mitchell', 'username' => 'glitchava', 'total_xp' => 3800, 'bio' => 'Glitch artist and broken code enthusiast. I find beauty in errors. My parents wanted me to be a doctor.'],
            ['name' => 'Ravi Kapoor', 'username' => 'ravioli', 'total_xp' => 9800, 'bio' => 'Stand-up comedian with a day job in accounting. The spreadsheets write the jokes themselves.'],
            ['name' => 'Chloe Dubois', 'username' => 'chloflow', 'total_xp' => 21000, 'bio' => 'Contemporary dancer who moves like water and eats like a linebacker. My body is a temple and that temple loves carbs.'],
            ['name' => 'Omar Hassan', 'username' => 'omarchitect', 'total_xp' => 14000, 'bio' => 'Architecture student obsessed with brutalism. Yes, I think parking garages can be beautiful. No, I will not apologize.'],
            ['name' => 'Iris Chen', 'username' => 'irisblooms', 'total_xp' => 600, 'bio' => 'Botanical illustrator who talks to her plants. They have names, birthdays, and a group chat that I manage.'],
            ['name' => 'Tyler Jackson', 'username' => 'tylerdunk', 'total_xp' => 7400, 'bio' => 'Basketball coach at the local rec center. These kids are going to state or I am going to lose my voice trying.'],
        ];

        foreach ($testUsers as $data) {
            $level = $scoringService->calculateLevel($data['total_xp']);
            $user = User::factory()->create([
                'name' => $data['name'],
                'email' => strtolower(str_replace(' ', '', $data['name'])) . '@example.com',
                'username' => $data['username'],
                'total_score' => $data['total_xp'],
                'total_xp' => $data['total_xp'],
                'level' => $level,
                'bio' => $data['bio'],
                'avatar_url' => 'https://i.pravatar.cc/300?u=' . $data['username'],
            ]);

            $imageCount = rand(2, 4);
            for ($i = 1; $i <= $imageCount; $i++) {
                UserImage::create([
                    'user_id' => $user->id,
                    'image_url' => 'https://picsum.photos/seed/' . $data['username'] . $i . '/600/800',
                    'storage_path' => '',
                    'sort_order' => $i,
                ]);
            }
        }

        $this->call(CategoryEntrySeeder::class);
    }
}
