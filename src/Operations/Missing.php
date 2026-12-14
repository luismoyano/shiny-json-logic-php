<?php

declare(strict_types=1);

namespace ShinyJsonLogic\Operations;

use ShinyJsonLogic\ScopeStack;
use ShinyJsonLogic\Utils\Arr;

class Missing extends AbstractOperation
{
    protected static function execute(mixed $rules, ScopeStack $scopeStack): mixed
    {
        $items = Arr::wrapNull($rules);
        $keys = [];
        foreach ($items as $rule) {
            $evaluated = static::evaluate($rule, $scopeStack);
            foreach (Arr::wrapNull($evaluated) as $v) {
                $keys[] = (string)$v;
            }
        }

        $currentData = $scopeStack->current();
        if (!is_array($currentData)) {
            return $keys;
        }

        $missing = [];
        foreach ($keys as $key) {
            if (!Arr::hasPath($currentData, $key)) {
                $missing[] = $key;
            }
        }
        return $missing;
    }
}
