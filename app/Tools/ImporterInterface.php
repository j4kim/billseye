<?php

namespace App\Tools;

interface ImporterInterface
{
    public function getContent();
    public function startDate();
    public function endDate();
}
