<?php

declare(strict_types=1);

namespace ShinyJsonLogic\Utils;

class Arr
{
    public static function wrap(mixed $object): array
    {
        if ($object === null) {
            return [];
        }
        if (is_array($object)) {
            return $object;
        }
        return [$object];
    }

    public static function wrapNull(mixed $object): array
    {
        if ($object === null) {
            return [null];
        }
        return self::wrap($object);
    }

    public static function isAssoc(array $arr): bool
    {
        if (empty($arr)) {
            return true;
        }
        return !array_is_list($arr);
    }

    /**
     * Whether a dotted path ("user.address.city", "items.0") exists in the data.
     * A path counts as present when every segment exists, whatever its value.
     */
    public static function hasPath(array $data, string $path): bool
    {
        $current = $data;
        foreach (explode('.', $path) as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return false;
            }
            $current = $current[$segment];
        }
        return true;
    }
}
