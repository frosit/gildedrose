<?php

namespace GildedRose\Items;

class BackstagePasses extends Item implements ItemInterface
{

    /**
     * SellIn: decreases by 1 each day.
     * Quality increases by 1 when there are more than 10 days left,
     * by 2 when there are 6 to 10 days left,
     * by 3 when there are 1 to 5 days left,
     * and drops to 0 after the concert (sellIn < 0).
     *
     * @return void
     */
    public function updateQuality(): void
    {
        $this->sellIn--;
        if ($this->sellIn < 0) {
            $this->quality = 0;
        } elseif ($this->sellIn < 5) {
            $this->quality += 3;
        } elseif ($this->sellIn < 10) {
            $this->quality += 2;
        } else {
            $this->quality += 1;
        }
    }

}