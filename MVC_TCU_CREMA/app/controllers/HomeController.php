<?php
declare(strict_types=1);

namespace Controllers;

final class HomeController extends BaseController
{
    public function index(): void
    {
        $this->render(
            __DIR__ . '/../views/index.html', // tu home es .html
            [],
            'Randall Arauz – Portafolio',
            '8PkBlO5JB3s'
        );
    }
}
