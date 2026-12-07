# Eloquent Traceable

Store traceable log items in your local database using Eloquent.

## Requirements

- PHP ^8.5
- Laravel ^13.0

## Install

First install the latest version of our package.
```bash
composer require tingo-gmbh/eloquent-traceable
```

Next we publish the migration and config files.
```bash
php artisan vendor:publish --provider="Tingo\Traceable\TraceableServiceProvider" --tag="migrations"
```

## Usage

### Model
Add the Traceable trait to your Eloquent model and implement the Creator interface for your user.

```php
<?php

namespace Tingo\Traceable\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Tingo\Traceable\Traceable;

class Entity extends Model
{
    use Traceable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'category',
        'description',
        'unit',
        'price',
    ];
    
    ...
}
```

```php
<?php

namespace Tingo\Traceable\Tests\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model implements Creator
{
    ...
    
    /**
     * @return string
     */
    public function getCreatorEmail(): string
    {
        return $this->email;
    }

    /**
     * @return string
     */
    public function getCreatorName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
```
### Creating traces
```php
$entity->createTrace($user, 'Update', 'Price changed');

// Optionally attach structured data (stored as JSON, returned as array)
$trace = $entity->createTrace($user, 'Update', 'Price changed', [
    'price' => ['old' => 25.5, 'new' => 20],
]);

$trace->data['price']['new']; // 20
```

### Upgrading
The package ships a single migration. On an existing install it adds whatever your `traces` table is missing (the `data` column, the index on `traceable_type` / `traceable_id`). Re-publish and run it:
```bash
php artisan vendor:publish --provider="Tingo\Traceable\TraceableServiceProvider" --tag="migrations"
php artisan migrate
```
