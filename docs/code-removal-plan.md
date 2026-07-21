# Code Removal Plan (Initial)

## Confirmed dead
- `resources/views/welcome.blade.php` (Laravel starter page).
- `resources/js/app.js` (empty placeholder).

## Duplicate
- None identified yet.

## Superseded UI
- Laravel starter welcome page once new public layouts exist.

## Placeholder
- `tests/Feature/ExampleTest.php` (replace with real suite).
- Tailwind starter CSS theme tokens in `resources/css/app.css` (replace with new system).

## Unused dependency (candidate)
- None yet; review after Livewire/GSAP/Pest/PHPStan additions.

## Unused component
- None yet.

## Unused CSS
- Default Tailwind v4 starter import when replaced.

## Unused JavaScript
- `resources/js/app.js` if no global bootstrap is needed.

## Unused route
- `GET /` closure once routed via controller.

## Unused controller
- None (only base controller).

## Unused migration concept
- None (default framework tables remain).

## Unused test
- `ExampleTest` after new tests are added.

## Unsafe implementation
- None yet.

## Hardcoded content replaced by database content
- All public-facing copy and lists currently embedded in views.
