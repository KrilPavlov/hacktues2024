<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class AddBadge extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $statuses = Status::where('color', '#ff0000')->get();
        foreach($statuses as $status) {
            $status->badge = 'dark';
            $status->save();
        }
        $statuses = Status::where('color', '#3bf71e')->get();
        foreach($statuses as $status) {
            $status->badge = 'success';
            $status->save();

        }
        $statuses = Status::where('color', '#68b2e3')->get();
        foreach($statuses as $status) {
            $status->badge = 'primary';
            $status->save();

        }
        $statuses = Status::where('color', '#ff00ff')->get();
        foreach($statuses as $status) {
            $status->badge = 'danger';
            $status->save();

        }
        $statuses = Status::where('color', '#f29d09')->get();
        foreach($statuses as $status) {
            $status->badge = 'warning';
            $status->save();

        }
        $statuses = Status::where('color', '#0040ff')->get();
        foreach($statuses as $status) {
            $status->badge = 'info';
            $status->save();

        }
        $statuses = Status::where('color', '#000000')->get();
        foreach($statuses as $status) {
            $status->badge = 'light';
            $status->save();

        }
        $statuses = Status::where('color', '#54de04')->get();
        foreach($statuses as $status) {
            $status->badge = 'success';
            $status->save();

        }
        $statuses = Status::where('color', '#05abe8')->get();
        foreach($statuses as $status) {
            $status->badge = 'primary';
            $status->save();

        }
        $statuses = Status::where('color', '#f72828')->get();
        foreach($statuses as $status) {
            $status->badge = 'danger';
            $status->save();

        }
        $statuses = Status::where('color', '#332c33')->get();
        foreach($statuses as $status) {
            $status->badge = 'light';
            $status->save();

        }
        $statuses = Status::where('color', '#6cc9d9')->get();
        foreach($statuses as $status) {
            $status->badge = 'primary';
            $status->save();

        }
    }
}
