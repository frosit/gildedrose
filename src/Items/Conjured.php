<?php

namespace GildedRose\Items;

class Conjured extends Item implements ItemInterface
{

    /**
     * SellIn: decreases by 1 each day.
     * Quality before sellIn: decreases by 2. (twice as fast as normal items)
     * Quality after sellIn: decreases by 4. (twice as fast as normal items)
     *
     * @return void
     */
    public function updateQuality(): void
    {
        $this->sellIn--;
        if ($this->sellIn < 0) {
            $this->quality -= 4;
        } else {
            $this->quality -= 2;
        }
    }
}