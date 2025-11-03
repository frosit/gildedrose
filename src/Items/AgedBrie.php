<?php

namespace GildedRose\Items;

class AgedBrie extends Item implements ItemInterface
{

    /**
     * SellIn: decreases by 1 each day.
     * Quality before sellIn: increases by 1.
     * Quality after sellIn: increases by 2.
     *
     * @return void
     */
    public function updateQuality(): void
    {
        $this->sellIn--;

        if ($this->sellIn > 0) {
            $this->quality += 1;
        } else {
            $this->quality += 2;
        }
    }

}