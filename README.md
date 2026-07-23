# Safi View Adapter (`safi-view-twig`)

Twig 3 view engine integration for the Safi Microframework. Implements `Safi\Core\Contracts\ViewEngineInterface` and provides deferred global variable evaluation (µADR-027).

---

## Features

* **Deferred Globals (µADR-027):** Global view context closures are resolved lazily on template render.
* **Namespace Registration:** Support for isolated module template paths (`@Module/template.twig`).

---

## License

Distributed under the **MIT License**. Author: **Jean Bruenn**
