<?php

namespace GildedRose\Items;

class Sulfuras extends Item implements ItemInterface
{


    /**
     * don't change quality or sellIn
     *
     * @return void
     */
    public function updateQuality(): void
    {
        // Sulfuras does not change in quality or sellIn
    }

    /**
     * Force quality 80
     *
     * @return void
     */
    public function applyRestrictions(): void
    {
        $this->quality = 80;
    }

}