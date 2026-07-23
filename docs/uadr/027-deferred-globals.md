# µADR-027: Deferred Globals Evaluation in View Engine
-----
tags: #view #twig #performance #deferred-evaluation #architecture
status: accepted
context: Global view variables (such as the authenticated user model or CSRF tokens) may require database queries or session access. Evaluating them eagerly during application bootstrap creates unnecessary overhead on non-rendering requests (e.g., API responses, redirects).
decisions:
  - Support closure resolvers (`callable(): mixed`) in `addGlobal()` and `addDeferredGlobal()`.
  - Defer execution of global closures until `render()` is called.
  - Skip evaluation if the variable key is already provided in the explicit render context.
consequences:
  - Avoids database/CPU overhead on requests that do not return rendered HTML templates.
