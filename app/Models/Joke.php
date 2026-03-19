<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Factories\JokeFactory;
use Carbon\CarbonInterface;

/**
 * @property int $id
 *
 * @property string $joke
 * @property int $category_id
 *
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */

class Joke extends Model
{
    public static function factory(): JokeFactory
    {
        return JokeFactory::new();
    }
}
