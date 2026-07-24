# µADR-027: Deferred Lazy Global Variable Evaluation in View Engine
-----
tags: #view #twig #performance #globals #lazy-evaluation
status: accepted
context: Resolving global template variables (e.g. CSRF tokens or user session states) during boot adds unnecessary overhead if a request returns early or serves non-HTML payloads.
decision:
  - TwigViewAdapter stores global variable resolvers as Closures.
  - Resolvers are evaluated on demand when render() is invoked.
consequences:
  - Zero execution overhead for API/JSON or redirected responses.
