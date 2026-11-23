<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\View\Component;
use Symfony\Component\HttpKernel\Exception\HttpException;

class OdkazZpet extends Component
{
    private const array STRANKY = [
        'inzeraty.index' => 'Zpět na inzeráty',
        'moje-ucebnice.index' => 'Zpět na moje inzeráty',
        'home' => 'Zpět na úvod',
    ];

    public string $adresa;

    public string $text;

    public function __construct(Request $request, Router $router)
    {
        $predchozi = url()->previous(route('inzeraty.index'));
        $routa = $this->nazevRouty($predchozi, $request, $router);

        if ($routa !== null && isset(self::STRANKY[$routa])) {
            $this->adresa = $predchozi;
            $this->text = self::STRANKY[$routa];
        } else {
            $this->adresa = route('inzeraty.index');
            $this->text = self::STRANKY['inzeraty.index'];
        }
    }

    public function render(): View
    {
        return view('components.odkaz-zpet');
    }

    private function nazevRouty(string $adresa, Request $request, Router $router): ?string
    {
        if (parse_url($adresa, PHP_URL_HOST) !== $request->getHost()) {
            return null;
        }

        try {
            return $router->getRoutes()->match(Request::create($adresa))->getName();
        } catch (HttpException) {
            return null;
        }
    }
}
