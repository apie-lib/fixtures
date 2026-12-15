<?php
namespace Apie\Fixtures\Php84;

use Apie\Core\Dto\DtoInterface;

class AsyncVisibility implements DtoInterface
{
    public function __construct(
        public readonly string $name,
        public private(set) string $option
    ) {
    }
}
