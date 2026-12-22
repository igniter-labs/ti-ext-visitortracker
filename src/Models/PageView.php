<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Models;

use Igniter\Flame\Database\Model;
use Igniter\User\Models\Customer;
use Illuminate\Database\Eloquent\Attributes\Table;

/**
 * PageVisit Model Class.
 */
#[Table(name: 'igniterlabs_visitortracker_tracker', key: 'activity_id')]
class PageView extends Model
{
    public $timestamps = true;

    public $relation = [
        'belongsTo' => [
            'geoip' => [GeoIp::class],
            'customer' => [Customer::class, 'foreignKey' => 'customer_id'],
        ],
    ];
}
