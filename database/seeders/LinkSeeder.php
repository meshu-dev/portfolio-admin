<?php

namespace Database\Seeders;

use App\Models\{File, Link, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class LinkSeeder extends Seeder
{
    public function run(Collection $users): void
    {
        $data = require('data/user_data.php');
        $links = $data['links'];

        foreach ($users as $user) {
            foreach ($links as $link) {
                $this->addLink($user, $link);
            }
        }
    }

    protected function addLink(User $user, array $link): void
    {
        $params = [
            'user_id' => $user->id,
            'name'    => $link['name'],
            'url'     => $link['url'],
            'icons'   => $link['icons'],
        ];

        $linkModel = Link::create($params);
        $linkModel->types()->attach($link['types']);

        $params = [
            'user_id' => $user->id,
            'type'    => $link['file']['type'],
            'name'    => $link['file']['name'],
            'url'     => $link['file']['url'],
        ];

        $this->addFile($linkModel, $params);
    }

    protected function addFile(Link $link, array $params): void
    {
        $file = File::create($params);

        $link->file_id = $file->id;
        $link->save();
    }
}
