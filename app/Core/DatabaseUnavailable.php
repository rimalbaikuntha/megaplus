<?php

declare(strict_types=1);

namespace App\Core;

/**
 * The database could not be reached, or has not been set up yet.
 *
 * Its own class so the front controller can tell "this deployment is not
 * finished" apart from "the code has a bug", and show the right page.
 */
final class DatabaseUnavailable extends \RuntimeException
{
}
