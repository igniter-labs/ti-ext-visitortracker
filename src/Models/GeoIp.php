<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Models;

use Igniter\Flame\Database\Model;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table(name: 'igniterlabs_visitortracker_geoip')]
class GeoIp extends Model
{
    public $timestamps = true;
}
