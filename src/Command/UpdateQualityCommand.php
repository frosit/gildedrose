<?php

namespace GildedRose\Command;

use GildedRose\GildedRose;
use GildedRose\Item;
use GildedRose\ItemFactory;
use GildedRose\Items\ItemInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class UpdateQualityCommand extends Command
{

    protected static $defaultName = 'update:quality';

    protected function configure()
    {
        $this->addOption('days', 'd', \Symfony\Component\Console\Input\InputOption::VALUE_OPTIONAL, 'Number of days to simulate', 30);
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $days = (int)$input->getOption('days');
        $output = new SymfonyStyle($input, $output);

        $output->title(sprintf("<info>Updating Quality with %s days</info>", $days));

        // new method of instantiating items
        $items = ItemFactory::createFromItemArray($this->getTestData());

        $app = new GildedRose($items);

        $i = 0;
        while ($i < $days) {
            $i++;

            $output->section(sprintf("-------- day %s --------",$days));
            $table = new Table($output);
            $table->setHeaders(['Name', 'SellIn', 'Quality']);

            $app->updateQuality();

            /** @var \GildedRose\Item|ItemInterface $item */
            foreach ($items as $item) {
                $table->addRow([$item->name, $item->sellIn, $item->quality]);
            }
            $table->render();
        }

        return Command::SUCCESS;
    }

    // Sample data from texttest_fixture.php
    public function getTestData()
    {
        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Elixir of the Mongoose', 5, 7),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Sulfuras, Hand of Ragnaros', -1, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            // this conjured item does not work properly yet
            new Item('Conjured Mana Cake', 3, 6),
        ];
        return $items;
    }


}