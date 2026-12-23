<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnly;

class SiteLinkPolicy
{
    use AdminOnly;
}
