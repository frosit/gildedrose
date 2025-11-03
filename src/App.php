<?php

namespace GildedRose;

use GildedRose\Command\UpdateQualityCommand;
use Symfony\Component\Console\Application;

class App extends Application
{

    public function __construct()
    {
        parent::__construct('Gilded Rose', '1.0.0');

        $this->add(new UpdateQualityCommand());
    }

}