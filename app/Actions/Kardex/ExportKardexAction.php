<?php

declare(strict_types=1);

namespace App\Actions\Kardex;

use App\Services\Kardex\KardexService;
use Illuminate\Http\Request;

class ExportKardexAction
{
    public function __construct(
        private readonly KardexService $kardexService,
    ) {}

    /** @return array<string, mixed> */
    public function execute(Request $request): array
    {
        return $this->kardexService->exportKardex($request);
    }
}
