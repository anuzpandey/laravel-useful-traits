# Changelog

All notable changes to `laravel-useful-traits` will be documented in this file.

## Release 1.4.1 - 2026-12-09

- 🔒 security: fix path traversal in `InteractsWithFilePond`. The `folder` and `file_name` values posted by FilePond are now validated and must resolve inside the temporary upload directory, so a crafted request can no longer attach, move or delete arbitrary files. Affects 1.0.0 to 1.4.0; please upgrade. Thanks to [@kta1kri](https://github.com/kta1kri) for the responsible report.
- 🔨 fix: the temporary FilePond folder is now actually removed after upload (it was previously deleted relative to the default disk root instead of `storage_path()`).
- ⚡ feat: override `filePondTemporaryPath()` to change where temporary FilePond uploads are read from.
- 📝 docs: add `SECURITY.md`.

## Release 1.4.0 - 2024-11-27

- 🔨 fix: update file `path` used in `InteractsWithFilePond` for Laravel 11.

## Release 1.3.2 - 2024-06-22

- Add Customizable Fallback Image Path for InteractsWithMedia Traits.

## Release 1.3.1 - 2024-03-30

- ⚡ Add `HasSeoColumns` Trait

## Release 1.3.0 - 2024-03-30

⚡ Add `HasScheduledAtColumn` Trait.
🔨 Fix `BelogsToUser` Trait typo on booting trait method.

## Release 1.2.1 - 2024-03-29

🔨 Remove `laravolt/avatar` as it does not support Laravel 11 yet.

## Release 1.2.0 - 2024-03-29

⚡ Feature: Add `spatie/laravel-medialibrary` package Helper Traits

- Add `InteractsWith16IsTo9Media` Trait
- Add `InteractsWith16IsTo9Media` Trait

## Release 1.1.0 - 2024-03-27

⚡ Add ExtendedEnum Helper Trait

- adds `array()` method.
- adds `names()` method.
- adds `values()` method.
- adds `collect()` method.

## Initial Release - 2024-03-26

Helper Traits:

- BelongsToUser
- HasActivityLog
- HasCreatedByUser
- HasDisabledAtColumn
- HasSlugFromTitle
- HasUuidAsRouteModelBinding
- InteractsWithFilePond
- SetErrorView
- SetFlashMessage
- SetPageTitle
- SetRedirectResponse
