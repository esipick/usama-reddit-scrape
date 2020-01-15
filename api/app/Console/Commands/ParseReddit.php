<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use App\Models\User;
use App\Libraries\RedditClient;
use Illuminate\Support\Facades\Log;

class ParseReddit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:parse-r {pages=2}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This is a command that parses Reddit';
    /**
     * @var RedditClient
     */
    protected $redditClient = 'Reddit Parser Client';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$pages = $this->argument('pages');
        $this->redditClient = new RedditClient(2);
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
       $index = 1;

        $IsNewPostsPending = true;

        do {
            $posts = $this->redditClient->getPosts();
            /*$posts = [
                'data' => [
                    'author' => 'usama',
                    'title' => 'title',
                    'rid' => '9',
                    'user_id' => '1',
                ]
            ];*/

            foreach ($posts as $post) {
                echo "\n{$index}. " . $post['data']['id'] . " " . $post['data']['title'];
                ++$index;

                $username = $post['data']['author'];
                $user = User::findOrCreate($username);
                $user->username = $username;
                $user->guid = '';
                $user->save();

                $title = $post['data']['title'];
                $content = $post['data']['selftext'];
                $user_id = $user->id;
                $rid = $post['data']['id'];
                $savedPost = Post::where('rid',$rid)->first();
                if ($savedPost == null) {
                    Post::create([
                        'headline' => $title,
                        'content'   => $content,
                        'user_id' => $user_id,
                        'rid' => $rid
                    ]);

                } else {
                    echo "\nAll new posts saved";
                    $IsNewPostsPending = false;
                    break;
                }
            }
        } while(count($posts) > 0 && $IsNewPostsPending);



    }
}
