<?php

namespace App\Modules\Core\Dtos;

use InvalidArgumentException;

/**
 * Hiding an item does not protect its page: the route keeps its own checks.
 */
final readonly class MenuItem
{
    /**
     * @param  string|null  $icon  Full Lucide name (i-lucide-house), required on the first level.
     * @param  string|null  $route  Route name, without required parameters.
     * @param  list<MenuItem>  $children
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        public string $title,
        public ?string $icon = null,
        public ?string $route = null,
        public bool $visible = true,
        public array $children = [],
    ) {
        if (trim($title) === '') {
            throw new InvalidArgumentException('The title of a menu item cannot be blank.');
        }

        if ($route === null && $children === []) {
            throw new InvalidArgumentException("The menu item [{$title}] needs a route or children.");
        }

        foreach ($children as $child) {
            // The collapsed sidebar only displays one level of children.
            if ($child->children !== []) {
                throw new InvalidArgumentException("The menu item [{$title}] has more than two levels.");
            }
        }
    }
}
