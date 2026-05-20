<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckUpdate extends Command
{
    protected $signature='update:check';

    protected $description='Check latest update';

    public function handle()
    {
        $current='v1.0.0';

        $latest='v1.0.1';

        if($current!=$latest){

            $this->info(
                "New update available: ".$latest
            );

        }else{

            $this->info(
                "Already latest version"
            );
        }

        return 0;
    }
}