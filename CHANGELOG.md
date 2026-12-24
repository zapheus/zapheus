# Changelog

All notable changes to `Zapheus` will be documented in this file.

## 0.2.0 - Unreleased

> [!CAUTION]
> This will break your application if upgrading from `v0.1.0` release.

### Added
- `getContainer` in `Zapheus`
- HTTP factories in `Http\Factory`
- `Handler` in `Http\Server`

### Changed
- `Zapheus::run` returns `Stream` not `string`
- `Zapheus` implements `Handler`, `Writable`
- Message - Conformed to [PSR-07 standards](https://www.php-fig.org/psr/psr-7)
- Moved interfaces to `Zapheus\Contract`
- Routing - `Dispatcher` accepts `Router`
- Routing - `proteceted namespace` to `public setNamespace`
- Routing - Method names of `Route`
- Server - `container` to `setContainer` in `Dispatcher`
- Server - `pipe` to `push`
- Server - `getStack`, `setStack` in `Dispatcher`

### Removed
- `$base_namespace` parameter in `Router`
- `Coordinator`, `Middlelayer` classes
- `Ropebridge`, `Mutator` classes
- `Route::result` static method
- Implicitly nullable type hints
- Second argument in `Resolver::resolve`
- `NextHandler`, `LastMiddleware`, `ClosureMiddleware` in `Http\Server`

## 0.1.0 - 2018-04-23

### Added
- `Zapheus` framework
