# Collection of useful traits for my laravel projects.

> [!WARNING]
> **This package is no longer maintained and the repository is archived.**
>
> Versions **1.0.0 to 1.4.0** contain a path traversal vulnerability in `InteractsWithFilePond`
> that lets a crafted upload request read, move or delete arbitrary files. It is fixed in **1.4.1**,
> the final release. If you use this package, upgrade now:
>
> ```bash
> composer require anuzpandey/laravel-useful-traits:^1.4.1
> ```
>
> 1.4.x reads FilePond temporary uploads from `storage/app/private/uploads/files/tmp`. If your FilePond
> process endpoint stores them elsewhere, override `filePondTemporaryPath()` in your class.
>
> See the [security advisories](https://github.com/anuzpandey/laravel-useful-traits/security/advisories)
> for details. Consider copying the traits you need into your own project.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/anuzpandey/laravel-useful-traits.svg?style=flat-square)](https://packagist.org/packages/anuzpandey/laravel-useful-traits)
[![Total Downloads](https://img.shields.io/packagist/dt/anuzpandey/laravel-useful-traits.svg?style=flat-square)](https://packagist.org/packages/anuzpandey/laravel-useful-traits)

Laravel Useful Traits is a collection of useful traits that I use in my laravel projects.

## Installation

You can install the package via composer:

```bash
composer require anuzpandey/laravel-useful-traits
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [AnuzPandey](https://github.com/anuzpandey)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
