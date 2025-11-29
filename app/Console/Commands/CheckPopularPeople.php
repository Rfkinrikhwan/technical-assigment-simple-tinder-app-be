<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Person;
use App\Models\Like;
use App\Mail\PopularPersonNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class CheckPopularPeople extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:popular-people';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if any person has received more than 50 likes and send email notification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for popular people...');

        // Get people with more than 50 likes
        $popularPeople = Person::select('people.*', DB::raw('COUNT(likes.id) as likes_count'))
            ->join('likes', 'people.id', '=', 'likes.liked_id')
            ->where('likes.is_like', true)
            ->groupBy('people.id')
            ->having('likes_count', '>', 50)
            ->get();

        if ($popularPeople->isEmpty()) {
            $this->info('No popular people found (no one has more than 50 likes).');
            return Command::SUCCESS;
        }

        $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL'));

        if (empty($adminEmail)) {
            $this->error('Admin email is not configured!');
            return Command::FAILURE;
        }

        foreach ($popularPeople as $person) {
            try {
                Mail::to($adminEmail)->send(
                    new PopularPersonNotification($person, $person->likes_count)
                );

                $this->info("Email sent for {$person->name} ({$person->likes_count} likes)");
            } catch (\Exception $e) {
                $this->error("Failed to send email for {$person->name}: {$e->getMessage()}");
            }
        }

        $this->info("Total popular people found: {$popularPeople->count()}");

        return Command::SUCCESS;
    }
}
